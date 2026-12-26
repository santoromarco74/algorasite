<?php
/*
 * Elaborazione lato server del modulo di contatto.
 *
 * Flusso: verifica del metodo HTTP -> antispam e validazione -> inserimento con
 * istruzione preparata -> avviso email -> pagina di esito.
 *
 * Nota sulla sanitizzazione: i dati vengono salvati nel database cosi'
 * come l'utente li ha scritti, e l'escaping HTML avviene soltanto al
 * momento di stamparli a video. Applicarlo anche in ingresso salverebbe
 * nel database entita' HTML al posto dei caratteri reali: un cognome come
 * "Sant'Angelo" verrebbe memorizzato come "Sant&#039;Angelo" e ristampato
 * come "Sant&amp;#039;Angelo". La regola e' "escape all'output, una volta sola".
 */

$active = 'contatti';

// Un accesso diretto via URL (GET) non ha dati da elaborare: si torna al modulo.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contatti.php', true, 303);
    exit;
}

$successo = false;
$errore   = '';

// ── Validazione ───────────────────────────────────────────────────────
// I dati restano grezzi: nessun escaping in questa fase.
$nome      = trim($_POST['nome']      ?? '');
$ente      = trim($_POST['ente']      ?? '');
$emailRaw  = trim($_POST['email']     ?? '');
$tipo      = trim($_POST['tipo']      ?? '');
$messaggio = trim($_POST['messaggio'] ?? '');

$email = filter_var($emailRaw, FILTER_VALIDATE_EMAIL);

// Il consenso al trattamento e' la base giuridica su cui poggia tutto il
// trattamento: senza, il dato non va scritto. La casella e' marcata
// required nel modulo, ma il controllo lato client si aggira banalmente,
// quindi la verifica che conta e' questa.
$consenso = isset($_POST['consenso']) && $_POST['consenso'] === '1';

// Antispam senza CAPTCHA. I programmi automatici riempiono anche il campo
// che le persone non vedono, oppure inviano senza aprire la pagina o un
// istante dopo averla aperta. Una pagina senza orario vale come aperta ora.
$trappola = $_POST['sito_web'] ?? '';
$secondi  = time() - (int) ($_POST['aperto'] ?? time());
$sospetta = $trappola !== '' || $secondi < 3;

if ($sospetta) {
    // Si dice apertamente che non e' partita: se il filtro sbagliasse, una
    // persona saprebbe come rimediare. Nel log nessun dato personale.
    error_log('[algora] richiesta fermata dal filtro antispam: '
            . ($trappola !== '' ? 'campo trappola compilato' : 'invio troppo rapido'));
    $errore = 'Il filtro antispam ha fermato l\'invio. Torna indietro con il browser, '
            . 'attendi qualche secondo e riprova, oppure scrivici a info@algorastudio.it.';
} elseif ($nome === '' || $messaggio === '') {
    $errore = 'Per favore compila tutti i campi obbligatori: nome, email e messaggio.';
} elseif ($email === false) {
    $errore = 'L\'indirizzo email inserito non sembra valido. Controllalo e riprova.';
} elseif (!$consenso) {
    $errore = 'Per poterti rispondere dobbiamo registrare i tuoi dati: '
            . 'serve il consenso al trattamento indicato nell\'informativa privacy.';
} else {
    // ── Inserimento con istruzione preparata ──────────────────────────
    // I segnaposto "?" tengono separati comandi SQL e dati utente:
    // il contenuto dei campi non puo' essere interpretato come SQL.
    // Con PHP 8.1+ mysqli segnala gli errori sollevando eccezioni: senza
    // un try/catch un errore di connessione stamperebbe a video una
    // traccia contenente i parametri del database.
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        // config-db.php non sta in repository (vedi .gitignore): dopo un
        // clone va creato copiando config-db.esempio.php. Senza questo
        // controllo un require su un file assente fermerebbe lo script, e
        // all'utente resterebbe una pagina bianca invece di un messaggio.
        if (!is_file(__DIR__ . '/config-db.php')) {
            throw new RuntimeException('config-db.php assente: copiare config-db.esempio.php');
        }
        $cfg = require __DIR__ . '/config-db.php';

        $conn = new mysqli($cfg['host'], $cfg['user'], $cfg['password'], $cfg['dbname']);
        $conn->set_charset($cfg['charset']);

        // Il consenso viene registrato con il momento in cui e' stato
        // prestato: l'art. 7 del GDPR richiede di poterlo dimostrare.
        $stmt = $conn->prepare(
            'INSERT INTO contatti (nome, ente, email, tipo, messaggio,
                                   consenso_privacy, data_consenso)
             VALUES (?, ?, ?, ?, ?, 1, NOW())'
        );
        $stmt->bind_param('sssss', $nome, $ente, $email, $tipo, $messaggio);
        $stmt->execute();
        $id = $conn->insert_id;
        $stmt->close();
        $conn->close();

        $successo = true;
    } catch (mysqli_sql_exception | RuntimeException $e) {
        // All'utente un messaggio generico, il dettaglio tecnico nel log
        // del server: i messaggi del DBMS rivelano struttura e credenziali.
        error_log('[algora] inserimento contatto fallito: ' . $e->getMessage());
        $errore = 'Non siamo riusciti a registrare la richiesta per un problema tecnico. '
                . 'Riprova fra qualche minuto oppure scrivici a info@algorastudio.it.';
    }
}

// Fuori dal blocco del database: la richiesta e' gia' al sicuro, e un avviso
// non partito non deve trasformare la conferma in un errore.
if ($successo) {
    require_once 'avviso-email.php';
    avvisaRichiesta($id, $nome, $ente, $email, $tipo, $messaggio);
}

// Senza $descrizione: la pagina di esito non va indicizzata.
$titolo = ($successo ? 'Richiesta inviata' : 'Invio non riuscito') . ' — Algora Studio';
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
  <div class="riquadro">
    <?php if ($successo): ?>
      <h1>Grazie, <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>!</h1>
      <p>
        La tua richiesta<?= $ente !== '' ? ' per ' . htmlspecialchars($ente, ENT_QUOTES, 'UTF-8') : '' ?>
        è stata registrata correttamente.
      </p>
      <p>
        Ti rispondiamo all'indirizzo
        <em><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></em>
        entro 24 ore lavorative.
      </p>
      <a href="index.php" class="btn">Torna alla home</a>
    <?php else: ?>
      <h1>La richiesta non è partita</h1>
      <p><?= htmlspecialchars($errore, ENT_QUOTES, 'UTF-8') ?></p>
      <a href="contatti.php" class="btn vuoto">Torna al modulo</a>
    <?php endif; ?>
  </div>
  </div>
</section>

</main>

<?php include_once 'footer.php'; ?>
</body>
</html>
