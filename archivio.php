<?php
/*
 * Area riservata — gestione dell'archivio dei contatti.
 *
 * Il modulo pubblico (contatti.php -> invia-contatto.php) sa fare una sola
 * delle quattro operazioni fondamentali su una tabella: l'inserimento.
 * Questa pagina completa il quadro con le altre tre — lettura, modifica ed
 * eliminazione — in un'unica schermata a uso di chi gestisce il sito.
 *
 * Scelte di impianto, tutte volutamente minime:
 *
 *  - un solo file. Le tre viste (elenco, modifica, conferma eliminazione)
 *    sono rami della stessa pagina: cosi' la sequenza richiesta -> azione
 *    -> risposta resta leggibile dall'alto in basso senza rimbalzare fra
 *    sorgenti diversi;
 *
 *  - le operazioni che cambiano i dati viaggiano solo in POST. Un
 *    collegamento in GET viene seguito dai crawler e ripetuto dal tasto
 *    "aggiorna" del browser: un archivio non puo' dipendere da questo.
 *    I collegamenti "Modifica" ed "Elimina" in GET non toccano nulla,
 *    aprono soltanto la vista corrispondente;
 *
 *  - dopo ogni scrittura si risponde con un redirect 303 (schema
 *    Post/Redirect/Get): ricaricare la pagina di esito non riesegue
 *    l'operazione;
 *
 *  - ogni interrogazione passa da un'istruzione preparata, e ogni dato
 *    stampato a video passa da htmlspecialchars(). Le stesse due regole
 *    di invia-contatto.php: parametri separati dal comando SQL in
 *    ingresso, escaping una volta sola in uscita.
 *
 * Nota sull'autenticazione: una password unica, confrontata con la sua
 * impronta, HTTPS obbligatorio, blocco dopo 5 errori in 15 minuti dallo
 * stesso indirizzo e registro dei tentativi. La password unica non distingue
 * chi entra: con piu' persone servono utenze nominali.
 */

const MAX_ERRORI     = 5;
const MINUTI_BLOCCO  = 15;
const GIORNI_ACCESSI = 90;

// Password e dati dei contatti non viaggiano in chiaro. In locale HTTPS di
// solito non c'e', quindi li' non si pretende. L'indirizzo di arrivo e'
// scritto per esteso: quello della richiesta lo decide chi la invia.
$https  = ($_SERVER['HTTPS'] ?? 'off') !== 'off'
       || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
$locale = preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $_SERVER['HTTP_HOST'] ?? '') === 1;
if (!$https && !$locale) {
    header('Location: https://algorastudio.it/archivio.php', true, 303);
    exit;
}

// Il cookie di sessione non e' leggibile da JavaScript, non parte da moduli
// di altri siti e non viaggia mai in chiaro. I browser lo accettano anche da
// localhost senza HTTPS, tranne Safari.
session_start([
    'cookie_secure'   => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

$active   = '';   // di proposito: nel menu pubblico questa pagina non c'e'
$titolo   = 'Archivio contatti — Algora Studio';   // senza $descrizione: noindex

// Categorie proposte nel modulo pubblico: qui servono per la stessa
// tendina, in modo che i valori salvati restino gli stessi.
$TIPI = [
    'Archivio di Stato',
    'Archivio storico comunale',
    'Studio notarile',
    'Genealogista professionista',
    'Fondazione culturale',
    'Università / Centro di ricerca',
    'Altro',
];

/*
 * Token anti-CSRF.
 *
 * Senza, una pagina ostile aperta in un'altra scheda potrebbe inviare di
 * nascosto un POST a questo indirizzo: il browser vi allegherebbe il
 * cookie di sessione e l'eliminazione andrebbe a buon fine. Il token e'
 * noto solo alla sessione e viene ricopiato in ogni modulo: una pagina di
 * terzi non puo' leggerlo.
 */
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

/** Escaping per l'output: usato a ogni stampa di dato proveniente dal DB. */
function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/**
 * Vero se nessuno ha ancora segnato la richiesta come letta. Su un database
 * non ancora aggiornato la colonna manca, e l'elenco funziona lo stesso.
 */
function nuova(array $c): bool
{
    return array_key_exists('data_lettura', $c) && $c['data_lettura'] === null;
}

/** Connessione al database, con gli stessi parametri del modulo pubblico. */
function apriConnessione(): mysqli
{
    // config-db.php non sta in repository (vedi .gitignore): dopo un clone
    // va creato copiando config-db.esempio.php.
    if (!is_file(__DIR__ . '/config-db.php')) {
        throw new RuntimeException('config-db.php assente: copiare config-db.esempio.php');
    }
    $cfg = require __DIR__ . '/config-db.php';

    // Con PHP 8.1+ mysqli solleva eccezioni invece di restituire false:
    // gli errori vengono raccolti dal try/catch di chi chiama.
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = new mysqli($cfg['host'], $cfg['user'], $cfg['password'], $cfg['dbname']);
    $conn->set_charset($cfg['charset']);

    return $conn;
}

/**
 * Indirizzo da cui arriva la richiesta. Di un IPv6 si tiene la rete (/64):
 * chi ne ha una dispone di miliardi di indirizzi, e cambiandolo a ogni
 * tentativo aggirerebbe il blocco.
 */
function indirizzo(): string
{
    $ip  = preg_replace('/^::ffff:(?=\d+\.)/i', '', $_SERVER['REMOTE_ADDR'] ?? '');
    $bin = inet_pton($ip);

    return $bin !== false && strlen($bin) === 16
        ? inet_ntop(substr($bin, 0, 8) . str_repeat("\0", 8)) . '/64'
        : $ip;
}

/** Verifica la password e registra il tentativo. Restituisce l'errore, o ''. */
function accedi(string $password): string
{
    // Come config-db.php, non sta in repository: vedi config-admin.esempio.php.
    if (!is_file(__DIR__ . '/config-admin.php')) {
        return 'Accesso non configurato: sul server manca config-admin.php.';
    }
    $cfg  = require_once __DIR__ . '/config-admin.php';
    $ip   = indirizzo();
    $conn = apriConnessione();
    $conn->query('DELETE FROM accessi WHERE momento < NOW() - INTERVAL ' . GIORNI_ACCESSI . ' DAY');

    // Il tentativo si registra come errato prima di verificarlo: cosi' anche
    // molte richieste nello stesso istante si contano a vicenda.
    $stmt = $conn->prepare('INSERT INTO accessi (ip) VALUES (?)');
    $stmt->bind_param('s', $ip);
    $stmt->execute();
    $id = $conn->insert_id;

    $stmt = $conn->prepare(
        'SELECT COUNT(*) FROM accessi
          WHERE ip = ? AND riuscito = 0 AND momento > NOW() - INTERVAL ' . MINUTI_BLOCCO . ' MINUTE'
    );
    $stmt->bind_param('s', $ip);
    $stmt->execute();
    $errori = (int) $stmt->get_result()->fetch_row()[0];

    $errore = '';
    if ($errori > MAX_ERRORI) {
        // Un tentativo respinto non si conta, o il blocco non finirebbe mai.
        $conn->query('DELETE FROM accessi WHERE id = ' . $id);
        $errore = 'Troppi tentativi errati: riprova fra ' . MINUTI_BLOCCO . ' minuti.';
    } elseif ($password === '' || !password_verify($password, $cfg['password_hash'])) {
        // La password vuota si rifiuta sempre: anche il vuoto ha un'impronta
        // valida, e incollarla per errore aprirebbe l'area a chiunque.
        // Il registro degli errori riceve una riga sola per blocco.
        if ($errori === MAX_ERRORI) {
            error_log('[algora] area riservata: accesso bloccato dopo ' . MAX_ERRORI . ' tentativi errati');
        }
        $errore = 'Password non riconosciuta.';
    } elseif ($password === 'algora2025') {
        // E' nella storia del repository, che e' pubblico: non vale piu'.
        $errore = 'Questa password è pubblica e non è più accettata: va sostituita in config-admin.php.';
    } else {
        $conn->query('UPDATE accessi SET riuscito = 1 WHERE id = ' . $id);
    }
    $conn->close();

    return $errore;
}

/** Messaggio da mostrare dopo il redirect e ritorno alla pagina (303). */
function rimanda(string $testo = '', string $tipo = 'ok', string $query = ''): never
{
    if ($testo !== '') {
        $_SESSION['avviso'] = ['testo' => $testo, 'tipo' => $tipo];
    }
    header('Location: archivio.php' . $query, true, 303);
    exit;
}

/**
 * Legge e valida i campi comuni a inserimento e modifica.
 * Restituisce [dati grezzi, messaggio di errore]; l'errore vuoto significa
 * che i dati sono utilizzabili.
 */
function leggiCampi(): array
{
    $dati = [
        'nome'      => trim($_POST['nome']      ?? ''),
        'ente'      => trim($_POST['ente']      ?? ''),
        'email'     => trim($_POST['email']     ?? ''),
        'tipo'      => trim($_POST['tipo']      ?? ''),
        'messaggio' => trim($_POST['messaggio'] ?? ''),
        // Una casella non spuntata non viene inviata affatto: l'assenza
        // della chiave e' essa stessa il valore "no".
        'consenso'  => isset($_POST['consenso']) ? 1 : 0,
    ];

    $errore = '';
    if ($dati['nome'] === '' || $dati['messaggio'] === '') {
        $errore = 'Nome e messaggio sono obbligatori.';
    } elseif (filter_var($dati['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errore = 'L\'indirizzo email non è valido.';
    }

    return [$dati, $errore];
}

$autenticato = !empty($_SESSION['archivio_admin']);

// ══════════════════════════════════════════════════════════════════════
//  AZIONI (POST)
// ══════════════════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $azione = $_POST['azione'] ?? '';

    // ── Accesso ───────────────────────────────────────────────────────
    if ($azione === 'accedi') {
        try {
            $password = $_POST['password'] ?? '';
            $errore   = accedi(is_string($password) ? $password : '');
        } catch (mysqli_sql_exception | RuntimeException $e) {
            // Senza database non si contano i tentativi: non si entra.
            error_log('[algora] archivio, accesso fallito: ' . $e->getMessage());
            $errore = 'Accesso non disponibile: verifica il database e la tabella "accessi" (crea_db.sql).';
        }

        if ($errore === '') {
            // Rigenerare l'identificativo al cambio di privilegi impedisce
            // il "session fixation": un identificativo eventualmente
            // imposto prima dell'accesso non vale piu' nulla.
            session_regenerate_id(true);
            $_SESSION['archivio_admin'] = true;
            rimanda();
        }
        rimanda($errore, 'errore');
    }

    // Da qui in poi si scrive sull'archivio: servono sessione valida e token.
    if (!$autenticato) {
        rimanda('Sessione scaduta: accedi di nuovo.', 'errore');
    }

    // hash_equals confronta in tempo costante, senza fermarsi al primo
    // carattere diverso: il tempo di risposta non rivela quanto ci si e'
    // avvicinati al token.
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        rimanda('Richiesta non valida (token mancante o scaduto).', 'errore');
    }

    // ── Uscita ────────────────────────────────────────────────────────
    if ($azione === 'esci') {
        $_SESSION = [];
        session_destroy();
        rimanda();
    }

    $id = (int) ($_POST['id'] ?? 0);
    $richiesta = 'Richiesta n. ' . $id;

    try {
        $conn = apriConnessione();

        switch ($azione) {

            // ── CREATE ────────────────────────────────────────────────
            case 'crea':
                [$dati, $errore] = leggiCampi();
                if ($errore !== '') {
                    // I valori digitati tornano indietro con l'errore:
                    // nessuno deve riscrivere il modulo da capo.
                    $_SESSION['bozza'] = $dati;
                    rimanda($errore, 'errore');
                }

                $stmt = $conn->prepare(
                    'INSERT INTO contatti (nome, ente, email, tipo, messaggio,
                                           consenso_privacy, data_consenso)
                     VALUES (?, ?, ?, ?, ?, ?, IF(? = 1, NOW(), NULL))'
                );
                $stmt->bind_param(
                    'sssssii',
                    $dati['nome'], $dati['ente'], $dati['email'],
                    $dati['tipo'], $dati['messaggio'],
                    $dati['consenso'], $dati['consenso']
                );
                $stmt->execute();
                $stmt->close();
                $conn->close();

                rimanda('Richiesta inserita nell\'archivio.');

            // ── UPDATE ────────────────────────────────────────────────
            case 'aggiorna':
                [$dati, $errore] = leggiCampi();
                if ($errore !== '') {
                    $_SESSION['bozza'] = $dati;
                    rimanda($errore, 'errore', '?azione=modifica&id=' . $id);
                }

                // La data del consenso non si riscrive a ogni salvataggio:
                // se il consenso c'era gia', si conserva il momento in cui
                // e' stato prestato (art. 7 GDPR); se viene revocato, il
                // campo torna vuoto.
                $stmt = $conn->prepare(
                    'UPDATE contatti
                        SET nome = ?, ente = ?, email = ?, tipo = ?, messaggio = ?,
                            consenso_privacy = ?,
                            data_consenso = IF(? = 1, COALESCE(data_consenso, NOW()), NULL)
                      WHERE id = ?'
                );
                $stmt->bind_param(
                    'sssssiii',
                    $dati['nome'], $dati['ente'], $dati['email'],
                    $dati['tipo'], $dati['messaggio'],
                    $dati['consenso'], $dati['consenso'], $id
                );
                $stmt->execute();
                $stmt->close();
                $conn->close();

                rimanda($richiesta . ' aggiornata.');

            // ── DELETE ────────────────────────────────────────────────
            case 'elimina':
                $stmt = $conn->prepare('DELETE FROM contatti WHERE id = ?');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $eliminate = $stmt->affected_rows;
                $stmt->close();
                $conn->close();

                rimanda(
                    $eliminate > 0
                        ? $richiesta . ' eliminata definitivamente.'
                        : 'Nessuna richiesta con numero ' . $id . '.',
                    $eliminate > 0 ? 'ok' : 'errore'
                );

            // ── LETTURA ───────────────────────────────────────────────
            case 'letta':
                $stmt = $conn->prepare(
                    'UPDATE contatti SET data_lettura = NOW()
                      WHERE id = ? AND data_lettura IS NULL'
                );
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                $conn->close();

                rimanda($richiesta . ' segnata come letta.');
                break;

            default:
                $conn->close();
                rimanda('Operazione sconosciuta.', 'errore');
        }
    } catch (mysqli_sql_exception | RuntimeException $e) {
        // Il dettaglio tecnico va nel log del server: i messaggi del DBMS
        // descrivono la struttura del database a chiunque li legga.
        error_log('[algora] archivio, operazione "' . $azione . '" fallita: ' . $e->getMessage());
        rimanda('Operazione non riuscita per un problema tecnico sul database.', 'errore');
    }
}

// ══════════════════════════════════════════════════════════════════════
//  LETTURA (GET)
// ══════════════════════════════════════════════════════════════════════
$avviso = $_SESSION['avviso'] ?? null;
$bozza  = $_SESSION['bozza']  ?? null;
unset($_SESSION['avviso'], $_SESSION['bozza']);

$vuoto = ['nome' => '', 'ente' => '', 'email' => '', 'tipo' => '',
          'messaggio' => '', 'consenso' => 1];

$vista     = 'elenco';
$contatti  = [];
$scheda    = null;              // riga su cui si sta lavorando
$erroreDb  = '';
$nuove     = 0;
$accessi   = [];

if ($autenticato) {
    $azione = $_GET['azione'] ?? '';
    $id     = (int) ($_GET['id'] ?? 0);

    try {
        $conn = apriConnessione();

        if (($azione === 'modifica' || $azione === 'elimina') && $id > 0) {
            $stmt = $conn->prepare('SELECT * FROM contatti WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $scheda = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($scheda === null) {
                $avviso = ['testo' => 'La richiesta n. ' . $id . ' non esiste più.', 'tipo' => 'errore'];
            } else {
                $vista = $azione;
            }
        }

        if ($vista === 'elenco') {
            // Nessun parametro dall'esterno: query diretta, la piu' recente
            // in cima.
            $ris = $conn->query('SELECT * FROM contatti ORDER BY data_invio DESC, id DESC');
            $contatti = $ris->fetch_all(MYSQLI_ASSOC);
            $ris->free();
            $nuove = count(array_filter($contatti, 'nuova'));

            $accessi = $conn->query('SELECT momento, ip, riuscito FROM accessi ORDER BY id DESC LIMIT 10')
                            ->fetch_all(MYSQLI_ASSOC);
        }

        $conn->close();
    } catch (mysqli_sql_exception | RuntimeException $e) {
        error_log('[algora] archivio, lettura fallita: ' . $e->getMessage());
        $erroreDb = 'Archivio non raggiungibile: verifica che il server MySQL sia avviato '
                  . 'e che il database sia stato creato con crea_db.sql.';
    }
}

/** Campi del contatto, condivisi da inserimento e modifica. */
function campiContatto(array $d, array $tipi): void
{ ?>
  <div class="campo">
    <label for="nome">Nome e cognome</label>
    <input type="text" id="nome" name="nome" value="<?= h($d['nome']) ?>" required>
  </div>
  <div class="campo">
    <label for="ente">Ente / Studio</label>
    <input type="text" id="ente" name="ente" value="<?= h($d['ente']) ?>">
  </div>
  <div class="campo">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= h($d['email']) ?>" required>
  </div>
  <div class="campo">
    <label for="tipo">Categoria</label>
    <select id="tipo" name="tipo">
      <option value="">Non indicata</option>
      <?php foreach ($tipi as $t): ?>
        <option<?= $d['tipo'] === $t ? ' selected' : '' ?>><?= h($t) ?></option>
      <?php endforeach; ?>
      <?php /* Un valore salvato in passato e non piu' in elenco resta
               comunque selezionabile: la modifica non deve alterarlo di
               nascosto. */ ?>
      <?php if ($d['tipo'] !== '' && !in_array($d['tipo'], $tipi, true)): ?>
        <option selected><?= h($d['tipo']) ?></option>
      <?php endif; ?>
    </select>
  </div>
  <div class="campo largo">
    <label for="messaggio">Messaggio</label>
    <textarea id="messaggio" name="messaggio" required><?= h($d['messaggio']) ?></textarea>
  </div>
  <div class="consenso largo">
    <input type="checkbox" id="consenso" name="consenso" value="1"<?= $d['consenso'] ? ' checked' : '' ?>>
    <label for="consenso">Consenso al trattamento dei dati prestato dall'interessato</label>
  </div>
<?php }
?>
<!DOCTYPE html>
<html lang="it">
<head>
<?php include_once 'head.php'; ?>
<title><?= htmlspecialchars($titolo, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>

<a class="salta" href="#contenuto">Vai al contenuto</a>

<?php include_once 'nav.php'; ?>

<main id="contenuto">

<section class="servizio">
  <div class="w">

  <?php if ($avviso !== null): ?>
    <?php /* <output> (ruolo "status") fa annunciare il messaggio dai lettori di schermo
             appena la pagina si carica, senza rubare il focus. */ ?>
    <output class="avviso<?= $avviso['tipo'] === 'errore' ? ' errore' : '' ?>">
      <?= h($avviso['testo']) ?>
    </output>
  <?php endif; ?>

<?php if (!$autenticato): ?>

  <!-- ── ACCESSO ──────────────────────────────────────────────────── -->
  <div class="riquadro">
    <h1>Archivio contatti</h1>
    <p>
      Le richieste raccolte dal modulo pubblico. L'accesso è riservato a chi gestisce il sito.
    </p>
    <form method="POST" action="archivio.php" class="modulo">
      <input type="hidden" name="azione" value="accedi">
      <div class="campo largo">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
      </div>
      <div class="largo"><button type="submit" class="btn">Entra</button></div>
    </form>
  </div>

<?php elseif ($erroreDb !== ''): ?>

  <div class="riquadro">
    <h1>Archivio non disponibile</h1>
    <p><?= h($erroreDb) ?></p>
  </div>

<?php elseif ($vista === 'modifica'): ?>

  <!-- ── MODIFICA ─────────────────────────────────────────────────── -->
  <div class="riquadro">
    <h1>Modifica la richiesta n. <?= (int) $scheda['id'] ?></h1>
    <p>
      Ricevuta il <?= h(date('d/m/Y \a\l\l\e H:i', strtotime($scheda['data_invio']))) ?>.
    </p>

    <form method="POST" action="archivio.php" class="modulo">
      <input type="hidden" name="azione" value="aggiorna">
      <input type="hidden" name="id" value="<?= (int) $scheda['id'] ?>">
      <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
      <?php
        // Se il salvataggio precedente e' stato respinto, in pagina tornano
        // i valori digitati; altrimenti quelli in archivio.
        campiContatto($bozza ?? [
            'nome'      => $scheda['nome'],
            'ente'      => $scheda['ente'],
            'email'     => $scheda['email'],
            'tipo'      => $scheda['tipo'],
            'messaggio' => $scheda['messaggio'],
            'consenso'  => (int) $scheda['consenso_privacy'],
        ], $TIPI);
      ?>
      <div class="largo"><button type="submit" class="btn">Salva le modifiche</button></div>
    </form>
    <a href="archivio.php" class="btn vuoto">Annulla</a>
  </div>

<?php elseif ($vista === 'elimina'): ?>

  <!-- ── CONFERMA ELIMINAZIONE ────────────────────────────────────── -->
  <?php /* La conferma e' una pagina a se' e non una finestra di dialogo del
           browser: funziona anche senza JavaScript, e mostra per esteso il
           dato che sta per sparire. */ ?>
  <div class="riquadro">
    <h1>Eliminare la richiesta n. <?= (int) $scheda['id'] ?>?</h1>
    <p>
      Stai per eliminare definitivamente la richiesta n. <?= (int) $scheda['id'] ?>
      di <strong><?= h($scheda['nome']) ?></strong>
      (<?= h($scheda['email']) ?>), ricevuta il
      <?= h(date('d/m/Y', strtotime($scheda['data_invio']))) ?>.
      L'operazione non è reversibile.
    </p>
    <blockquote class="ar-messaggio"><?= nl2br(h($scheda['messaggio'])) ?></blockquote>

    <form method="POST" action="archivio.php" class="modulo">
      <input type="hidden" name="azione" value="elimina">
      <input type="hidden" name="id" value="<?= (int) $scheda['id'] ?>">
      <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
      <div class="largo"><button type="submit" class="btn elimina">Elimina definitivamente</button></div>
    </form>
    <a href="archivio.php" class="btn vuoto">Annulla</a>
  </div>

<?php else: ?>

  <!-- ── ELENCO ───────────────────────────────────────────────────── -->
  <div class="ar-testata">
    <div>
      <h1>Archivio contatti</h1>
      <p>
        <?= count($contatti) ?>
        <?= count($contatti) === 1 ? 'richiesta registrata' : 'richieste registrate' ?><?php
          if ($nuove > 0): ?>, <strong><?= $nuove ?> <?= $nuove === 1 ? 'nuova' : 'nuove' ?></strong><?php endif; ?>.
      </p>
      <?php if (!is_file(__DIR__ . '/config-email.php')): ?>
        <p>Gli avvisi email non sono attivi: sul server manca <code>config-email.php</code>.</p>
      <?php endif; ?>
    </div>
    <form method="POST" action="archivio.php">
      <input type="hidden" name="azione" value="esci">
      <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
      <button type="submit" class="btn vuoto">Esci</button>
    </form>
  </div>

  <?php if ($contatti === []): ?>
    <p class="riquadro">Nessuna richiesta in archivio: le prime arriveranno dal modulo di contatto.</p>
  <?php else: ?>
    <?php /* La tabella non si comprime sotto una certa larghezza: su schermo
             stretto scorre orizzontalmente dentro il proprio contenitore,
             che e' focalizzabile da tastiera per poterlo scorrere senza mouse. */ ?>
    <section class="scorre ar-tabella" tabindex="0" aria-label="Elenco delle richieste">
      <table>
        <caption>Richieste di contatto, dalla più recente</caption>
        <thead>
          <tr>
            <th scope="col">N.</th>
            <th scope="col">Ricevuta</th>
            <th scope="col">Nome</th>
            <th scope="col">Ente</th>
            <th scope="col">Email</th>
            <th scope="col">Categoria</th>
            <th scope="col">Messaggio</th>
            <th scope="col">Consenso</th>
            <th scope="col">Azioni</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($contatti as $c): ?>
          <tr<?= nuova($c) ? ' class="nuova"' : '' ?>>
            <td><?= (int) $c['id'] ?><?php if (nuova($c)): ?> <small>Nuova</small><?php endif; ?></td>
            <td><?= h(date('d/m/Y H:i', strtotime($c['data_invio']))) ?></td>
            <td><?= h($c['nome']) ?></td>
            <td><?= $c['ente'] !== '' && $c['ente'] !== null ? h($c['ente']) : '—' ?></td>
            <td><a href="mailto:<?= h($c['email']) ?>"><?= h($c['email']) ?></a></td>
            <td><?= $c['tipo'] !== '' && $c['tipo'] !== null ? h($c['tipo']) : '—' ?></td>
            <td>
              <?php
                // In elenco basta l'inizio del messaggio: il testo completo
                // e' nella vista di modifica.
                $testo = trim(preg_replace('/\s+/u', ' ', $c['messaggio']));
                echo h(mb_strimwidth($testo, 0, 90, '…', 'UTF-8'));
              ?>
            </td>
            <td>
              <?php if ((int) $c['consenso_privacy'] === 1): ?>
                sì
                <?php if ($c['data_consenso'] !== null): ?>
                  <small><?= h(date('d/m/Y', strtotime($c['data_consenso']))) ?></small>
                <?php endif; ?>
              <?php else: ?>
                no
              <?php endif; ?>
            </td>
            <td>
              <a href="archivio.php?azione=modifica&amp;id=<?= (int) $c['id'] ?>">Modifica</a>
              <a href="archivio.php?azione=elimina&amp;id=<?= (int) $c['id'] ?>" class="rosso">Elimina</a>
              <?php if (nuova($c)): ?>
                <form method="POST" action="archivio.php">
                  <input type="hidden" name="azione" value="letta">
                  <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                  <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
                  <button type="submit">Segna come letta</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </section>
    <?php /* Il suggerimento riguarda solo lo schermo stretto, dove la tabella
             scorre: il foglio di stile lo nasconde da 1160px in su. */ ?>
    <p class="ar-scorri nota">Scorri la tabella lateralmente per vedere tutte le colonne.</p>
  <?php endif; ?>

  <!-- ── INSERIMENTO ──────────────────────────────────────────────── -->
  <div class="riquadro ar-nuovo">
    <h2>Nuova richiesta</h2>
    <p>
      Per annotare a mano una richiesta arrivata per telefono o di persona.
      Il consenso va spuntato solo se l'interessato lo ha effettivamente prestato.
    </p>
    <form method="POST" action="archivio.php" class="modulo">
      <input type="hidden" name="azione" value="crea">
      <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
      <?php campiContatto($bozza ?? $vuoto, $TIPI); ?>
      <div class="largo"><button type="submit" class="btn">Inserisci in archivio</button></div>
    </form>
  </div>

  <!-- ── REGISTRO ─────────────────────────────────────────────────── -->
  <div class="riquadro ar-nuovo">
    <h2>Ultimi accessi</h2>
    <p>
      Se non riconosci un accesso riuscito, cambia subito la password in <code>config-admin.php</code>.
    </p>
    <ul class="ar-accessi">
      <?php foreach ($accessi as $a): ?>
        <li>
          <?= h(date('d/m/Y H:i', strtotime($a['momento']))) ?>,
          <?php if ((int) $a['riuscito'] === 1): ?>riuscito<?php else: ?><strong class="rosso">respinto</strong><?php endif; ?>,
          da <?= h($a['ip']) ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

<?php endif; ?>

  </div>
</section>

</main>

<?php include_once 'footer.php'; ?>
</body>
</html>
