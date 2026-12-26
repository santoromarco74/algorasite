<?php
$active      = 'home';
$titolo      = 'Algora Studio — Software per il Patrimonio Culturale';
$descrizione = 'Algora Studio sviluppa software specializzato per archivi, enti culturali e professionisti del patrimonio documentale italiano.';
$percorso    = '';
$script      = true;

/*
 * Prova di ricerca per somiglianza.
 *
 * Cognomi liguri con grafie alternative, scritti per questa pagina: non
 * vengono dai registri. La pagina arriva gia' con un risultato calcolato qui;
 * main.js ripete lo stesso calcolo a ogni tasto, senza inviare nulla. Senza
 * JavaScript il modulo funziona lo stesso, ricaricando la pagina.
 */
$cognomi = [
    'Gaggero', 'Parodo', 'Astengo', 'Siri', 'Bruzzon', 'Rebagliati', 'Canepa',
    'Delfino', 'Vallarino', 'Ferrando', 'Bolla', 'Pastorini', 'Parodi', 'Gagero',
    'Sirri', 'Brusone', 'Caneva', 'Ribagliati', 'Bruzzone', 'Astengho', 'Bola',
    'Dolfino', 'Pastorino', 'Gaggiero', 'Valarino', 'Ferando', 'Bruzoni', 'Bruzone',
    'Rebaliati', 'Caneppa', 'Bolle', 'Parrodi', 'Delphino', 'Ferrandi', 'Caggero',
    'Pasturino', 'Brussone', 'Ciri', 'Vallerino', 'Stengo', 'Gagiero', 'Bollo',
];

$cognome = is_string($_GET['cognome'] ?? null) ? mb_substr(trim($_GET['cognome']), 0, 30) : 'Bruzzone';
$soglia  = 70;

/** Somiglianza percentuale fra due cognomi: distanza di Levenshtein sulla lunghezza. */
function somiglianza(string $a, string $b): int
{
    $piano = static fn (string $s): string => strtr(mb_strtolower($s), [
        'à' => 'a', 'è' => 'e', 'é' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
    ]);
    [$a, $b] = [$piano($a), $piano($b)];
    $lunga = max(strlen($a), strlen($b));

    return $a === '' ? 0 : (int) round(100 * (1 - levenshtein($a, $b) / $lunga));
}

$trovati = [];
foreach ($cognomi as $nome) {
    $punti = somiglianza($cognome, $nome);
    if ($punti >= $soglia) {
        $trovati[$nome] = $punti;
    }
}
arsort($trovati);
?>
<!DOCTYPE html>
<html lang="it">
<head>
<?php include_once 'head.php'; ?>
<title><?= htmlspecialchars($titolo, ENT_QUOTES, 'UTF-8') ?></title>
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"Organization","name":"Algora Studio","url":"https://algorastudio.it/","logo":"https://algorastudio.it/img/marchi/icona-512.png","email":"info@algorastudio.it","vatID":"IT01925090092","founder":{"@type":"Person","name":"Marco Santoro"},"address":{"@type":"PostalAddress","addressLocality":"Savona","addressRegion":"Liguria","addressCountry":"IT"}}
</script>
</head>
<body>

<a class="salta" href="#contenuto">Vai al contenuto</a>

<?php include_once 'nav.php'; ?>

<main id="contenuto">

<!-- REGISTRO: i cognomi sono sfocati, la lente va su quello cercato.
     E' una scena: gli stessi nomi trovati si leggono accanto al campo. -->
<div class="registro" aria-hidden="true">
  <ul>
    <?php foreach ($cognomi as $nome): ?>
    <li<?= isset($trovati[$nome]) ? ' class="si"' : '' ?>><?= $nome ?></li>
    <?php endforeach; ?>
  </ul>
</div>

<div class="w apertura">
  <div>
    <h1>Il catasto storico si cerca, non si sfoglia</h1>
    <div class="azioni"><a class="btn" href="contatti.php#demo">Richiedi una demo</a><a class="link" href="foliarium.php">Scopri Foliarium</a></div>
  </div>
  <form class="prova" action="index.php" method="get" data-soglia="<?= $soglia ?>">
    <label for="cognome">Scrivi un cognome: la lente lo trova</label>
    <input type="search" id="cognome" name="cognome" value="<?= $e($cognome) ?>" maxlength="30" autocomplete="off" spellcheck="false">
    <output class="grafie" id="grafie" for="cognome">
      <?php foreach ($trovati as $nome => $punti): ?>
      <span><?= $nome ?> <?= $punti ?>%</span>
      <?php endforeach; ?>
      <?= $trovati === [] ? 'Nessuna grafia simile: prova Parodi o Gaggero.' : '' ?>
    </output>
    <noscript><button class="btn" type="submit">Cerca</button></noscript>
    <p class="nota">Cognomi di esempio, non tratti dai registri. In Foliarium la ricerca lavora sull’intero archivio e la soglia di somiglianza la regoli tu.</p>
  </form>
</div>

<section class="fascia filo" id="savona">
  <div class="w">
    <h2 class="dichiarazione">All’Archivio di Stato di Savona, <strong>69 comuni</strong>, oltre <strong>12.000 partite</strong> e <strong>8.500 possessori</strong> dal <strong>1830</strong> stanno in un solo sistema</h2>
    <div class="due stacco">
      <p>Algora Studio sviluppa Foliarium, il programma per gestire e consultare gli archivi catastali storici italiani. È nato su commissione dell’Archivio di Stato di Savona.</p>
      <div>
        <p>Prima ogni ricerca passava per i volumi cartacei, e la storia di una sola proprietà poteva richiedere giorni.</p>
        <a class="link" href="caso-studio.php">Leggi il caso studio</a>
      </div>
    </div>
  </div>
</section>

<section class="fascia chiaro" id="prodotto">
  <div class="w">
    <h2>Dal registro al documento da consegnare</h2>
    <article class="tavola">
      <header>
        <h3>Registrare</h3>
        <p>Comuni con le loro denominazioni storiche, partite, possessori, immobili, variazioni, contratti e consultazioni: la struttura è quella del registro, non quella di un gestionale generico.</p>
      </header>
      <div class="zoom" data-x=".44" data-y=".52"><img src="img/foliarium-ricerca-partite.png" width="1917" height="1032" loading="lazy" decoding="async" alt="Elenco delle partite in Foliarium, filtrabile per comune, numero e possessore."></div>
    </article>
    <article class="tavola">
      <header>
        <h3>Cercare</h3>
        <p>La ricerca riconosce errori di battitura, varianti storiche dei cognomi e forme tipiche dei documenti dell’Ottocento, su tutto l’archivio insieme.</p>
      </header>
      <div class="zoom" data-x=".29" data-y=".3"><img src="img/foliarium-cruscotto.png" width="1915" height="1031" loading="lazy" decoding="async" alt="Schermata iniziale di Foliarium: ricerca rapida, contatori dell’archivio dimostrativo e attività recenti degli utenti."></div>
    </article>
    <article class="tavola">
      <header>
        <h3>Ricostruire</h3>
        <p>Dal primo impianto catastale in avanti, ogni variazione è collegata al suo atto notarile: data, notaio, repertorio.</p>
      </header>
      <div class="zoom" data-x=".4" data-y=".52"><img src="img/foliarium-albero-genealogico.png" width="1908" height="996" loading="lazy" decoding="async" alt="Albero genealogico della partita 1001 di Savona e report testuale con intestatari, predecessori e successori."></div>
    </article>
    <article class="tavola">
      <header>
        <h3>Consegnare</h3>
        <p>Report in PDF ed Excel con un clic, completi di metadati: per una ricerca storica, una pratica notarile o la risposta a una richiesta esterna.</p>
      </header>
      <div class="zoom" data-x=".76" data-y=".5"><img src="img/foliarium-esportazione.png" width="1910" height="999" loading="lazy" decoding="async" alt="Esportazione di un documento da Foliarium."></div>
    </article>
    <p class="nota">Passa sulle schermate per ingrandirle. Vengono dall’archivio dimostrativo, più piccolo di quello in produzione.</p>
  </div>
</section>

<section class="fascia" id="passaggi">
  <div class="w">
    <h2>Ogni proprietà ha una storia, e si legge in ordine</h2>
    <ol class="passaggio">
      <li class="cerchio">
        <h3>Bolla Teresa fu Luigi</h3>
        <p>Savona, partita 1006<br>oggi inattiva</p>
      </li>
      <li class="atto">Vendita, <time datetime="1891-06-15">15 giugno 1891</time></li>
      <li class="cerchio attiva">
        <h3>Bruzzone Giovanni fu Giovanni</h3>
        <p>Savona, partita 1001<br>attiva</p>
      </li>
    </ol>
    <p class="nota">Esempio dall’archivio dimostrativo di Foliarium.</p>
  </div>
</section>

<!-- A CHI SERVE: i collegamenti preselezionano la categoria nel modulo -->
<section class="fascia scuro" id="destinatari">
  <div class="w">
    <h2>Per chi lavora con i registri</h2>
    <p class="grande">Scegli il tuo caso: il modulo per la demo si apre con la categoria già scelta.</p>
    <ul class="destinatari">
      <li><a href="contatti.php?tipo=stato#demo"><h3>Archivi di Stato</h3><p>Struttura del registro, tre ruoli di accesso e registro delle operazioni.</p></a></li>
      <li><a href="contatti.php?tipo=comune#demo"><h3>Archivi comunali</h3><p>Ricerca per comune e possessore, backup senza competenze tecniche.</p></a></li>
      <li><a href="contatti.php?tipo=notaio#demo"><h3>Studi notarili</h3><p>Passaggi di proprietà collegati agli atti, con report in PDF.</p></a></li>
      <li><a href="contatti.php?tipo=genealogista#demo"><h3>Genealogisti</h3><p>Varianti dei cognomi e storia delle proprietà di famiglia.</p></a></li>
    </ul>
  </div>
</section>

<section class="fascia" id="studio">
  <div class="w due">
    <div>
      <h2>Hai un archivio da digitalizzare?</h2>
      <p>La demo di Foliarium è gratuita e dura 45 minuti, in videochiamata.</p>
      <div class="azioni"><a class="btn" href="contatti.php#demo">Richiedi una demo</a><a class="link" href="foliarium.php#prezzi">Vedi i prezzi</a></div>
    </div>
    <div>
      <h2>Chi chiama parla con chi ha scritto il programma</h2>
      <p>Marco Santoro ha fondato Algora Studio a Savona e sviluppa Foliarium in prima persona. Uno studio piccolo, che lavora su un dominio alla volta e con tecnologie open source consolidate, manutenibili nel tempo.</p>
      <a class="link" href="chi-siamo.php">Conosci lo studio</a>
    </div>
  </div>
</section>

</main>

<?php include_once 'footer.php'; ?>
</body>
</html>
