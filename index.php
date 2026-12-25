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
    'Gaggero', 'Bruzone', 'Parodo', 'Astengo', 'Siri', 'Bruzzon', 'Rebagliati',
    'Canepa', 'Delfino', 'Bruzzone', 'Vallarino', 'Ferrando', 'Bolla', 'Pastorini',
    'Parodi', 'Gagero', 'Sirri', 'Brusone', 'Caneva', 'Ribagliati', 'Astengho',
    'Bola', 'Dolfino', 'Pastorino', 'Gaggiero', 'Valarino', 'Ferando', 'Bruzoni',
    'Rebaliati', 'Caneppa', 'Bolle', 'Parrodi', 'Delphino', 'Ferrandi', 'Caggero',
    'Pasturino', 'Brussone', 'Ciri', 'Vallerino', 'Stengo', 'Gagiero', 'Bollo',
];

$cognome = is_string($_GET['cognome'] ?? null) ? mb_substr(trim($_GET['cognome']), 0, 30) : 'Bruzzone';
$soglia  = is_numeric($_GET['soglia'] ?? null) ? max(50, min(100, (int) $_GET['soglia'])) : 75;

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

$punti   = array_map(static fn (string $c): int => somiglianza($cognome, $c), $cognomi);
$trovati = count(array_filter($punti, static fn (int $p): bool => $p >= $soglia));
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

<div class="apertura verde">
  <div class="w">
    <div class="apertura-testo">
      <h1>Il catasto storico si cerca, non si sfoglia</h1>
      <div>
        <p class="grande">Algora Studio sviluppa Foliarium, il programma per gestire e consultare gli archivi catastali storici italiani. È nato su commissione dell’Archivio di Stato di Savona.</p>
        <div class="azioni"><a class="btn" href="contatti.php#demo">Richiedi una demo</a><a class="btn vuoto" href="foliarium.php">Scopri Foliarium</a></div>
      </div>
    </div>

    <!-- PROVA DI RICERCA: ogni cella e' una particella, si tinge se somiglia -->
    <section class="prova" aria-labelledby="prova-titolo">
      <h2 id="prova-titolo">Prova: scrivi un cognome, si accendono le sue grafie</h2>
      <form class="prova-comandi" action="index.php" method="get">
        <div class="prova-cognome">
          <label for="cognome">Cognome</label>
          <input type="search" id="cognome" name="cognome" value="<?= $e($cognome) ?>" maxlength="30" autocomplete="off" spellcheck="false">
        </div>
        <div class="prova-soglia">
          <label for="soglia">Somiglianza minima <b id="valore-soglia"><?= $soglia ?>%</b></label>
          <input type="range" id="soglia" name="soglia" min="50" max="100" step="5" value="<?= $soglia ?>">
        </div>
        <output class="prova-esito" id="esito" for="cognome soglia"><?= $trovati ?> nomi su <?= count($cognomi) ?></output>
        <noscript><button class="btn" type="submit">Cerca</button></noscript>
      </form>
      <ul class="foglio" id="foglio">
        <?php foreach ($cognomi as $i => $nome): ?>
        <li<?= $punti[$i] >= $soglia ? ' class="trovato"' : '' ?>><span><?= $nome ?></span><b><?= $punti[$i] >= $soglia ? $punti[$i] . '%' : '' ?></b></li>
        <?php endforeach; ?>
      </ul>
      <p class="nota">Dimostrazione con cognomi di esempio, non tratti dai registri. In Foliarium la ricerca lavora sull’intero archivio e la soglia la regoli tu.</p>
    </section>
  </div>
</div>

<section class="fascia" id="savona">
  <div class="w">
    <h2 class="dichiarazione">All’Archivio di Stato di Savona, <strong>69 comuni</strong>, oltre <strong>12.000 partite</strong> e <strong>8.500 possessori</strong> dal <strong>1830</strong> stanno in un solo sistema.</h2>
    <div class="due stacco">
      <p>Prima ogni ricerca passava per i volumi cartacei, e la storia di una sola proprietà poteva richiedere giorni. Foliarium è nato lavorando con chi quei registri li consulta.</p>
      <div><a class="link" href="caso-studio.php">Leggi il caso studio</a></div>
    </div>
  </div>
</section>

<section class="fascia chiaro" id="prodotto">
  <div class="w">
    <div class="due basso">
      <h2>Dal registro al documento da consegnare</h2>
      <p class="grande">Foliarium segue il lavoro d’archivio dall’inizio alla fine, con la struttura e i termini del catasto storico.</p>
    </div>
    <?php /* <details> con lo stesso "name": il browser ne tiene aperto uno solo.
             main.js impedisce soltanto di chiuderli tutti. */ ?>
    <div class="giro" id="giro">
      <details name="giro" open>
        <summary><h3>Registrare</h3></summary>
        <div>
          <p>Comuni con le loro denominazioni storiche, partite, possessori, immobili, variazioni, contratti e consultazioni: la struttura è quella del registro, non quella di un gestionale generico.</p>
          <img src="img/foliarium-ricerca-partite.png" width="1917" height="1032" loading="lazy" decoding="async" alt="Elenco delle partite in Foliarium, filtrabile per comune, numero e possessore.">
        </div>
      </details>
      <details name="giro">
        <summary><h3>Cercare</h3></summary>
        <div>
          <p>La ricerca riconosce errori di battitura, varianti storiche dei cognomi e forme tipiche dei documenti dell’Ottocento, su tutto l’archivio insieme.</p>
          <img src="img/foliarium-cruscotto.png" width="1915" height="1031" loading="lazy" decoding="async" alt="Schermata iniziale di Foliarium: ricerca rapida, contatori dell’archivio dimostrativo e attività recenti degli utenti.">
        </div>
      </details>
      <details name="giro">
        <summary><h3>Ricostruire</h3></summary>
        <div>
          <p>Dal primo impianto catastale in avanti, ogni variazione è collegata al suo atto notarile: data, notaio, repertorio.</p>
          <img src="img/foliarium-albero-genealogico.png" width="1908" height="996" loading="lazy" decoding="async" alt="Albero genealogico della partita 1001 di Savona e report testuale con intestatari, predecessori e successori.">
        </div>
      </details>
      <details name="giro">
        <summary><h3>Consegnare</h3></summary>
        <div>
          <p>Report in PDF ed Excel con un clic, completi di metadati: per una ricerca storica, una pratica notarile o la risposta a una richiesta esterna.</p>
          <img src="img/foliarium-esportazione.png" width="1910" height="999" loading="lazy" decoding="async" alt="Esportazione di un documento da Foliarium.">
        </div>
      </details>
    </div>
    <p class="nota stacco">Schermate dall’archivio dimostrativo, più piccolo di quello in produzione.</p>
  </div>
</section>

<section class="fascia" id="passaggi">
  <div class="w">
    <div class="due basso">
      <h2>Ogni proprietà ha una storia, e si legge in ordine</h2>
      <p class="grande">Due partite di Savona e l’atto che le lega, come li ricostruisce l’albero delle proprietà.</p>
    </div>
    <ol class="passaggio">
      <li class="particella">
        <h3>Bolla Teresa fu Luigi</h3>
        <p>Savona, partita 1006<br>oggi inattiva</p>
      </li>
      <li class="atto">
        <h3>Vendita</h3>
        <p><time datetime="1891-06-15">15 giugno 1891</time></p>
      </li>
      <li class="particella attiva">
        <h3>Bruzzone Giovanni fu Giovanni</h3>
        <p>Savona, partita 1001<br>attiva</p>
      </li>
    </ol>
    <p class="nota">Esempio dall’archivio dimostrativo di Foliarium.</p>
  </div>
</section>

<!-- A CHI SERVE: i collegamenti preselezionano la categoria nel modulo -->
<section class="fascia rosa" id="destinatari">
  <div class="w due">
    <div>
      <h2>Per chi lavora con i registri</h2>
      <p class="grande">Scegli il tuo caso: il modulo per la demo si apre con la categoria già scelta.</p>
    </div>
    <ul class="righe">
      <li><a href="contatti.php?tipo=stato#demo"><h3>Archivi di Stato</h3><p>Struttura del registro, tre ruoli di accesso e registro delle operazioni.</p></a></li>
      <li><a href="contatti.php?tipo=comune#demo"><h3>Archivi comunali</h3><p>Ricerca per comune e possessore, backup senza competenze tecniche.</p></a></li>
      <li><a href="contatti.php?tipo=notaio#demo"><h3>Studi notarili</h3><p>Passaggi di proprietà collegati agli atti, con report in PDF.</p></a></li>
      <li><a href="contatti.php?tipo=genealogista#demo"><h3>Genealogisti</h3><p>Varianti dei cognomi e storia delle proprietà di famiglia.</p></a></li>
    </ul>
  </div>
</section>

<section class="fascia" id="studio">
  <div class="w due">
    <h2>Chi chiama parla con chi ha scritto il programma</h2>
    <div>
      <p class="grande">Marco Santoro ha fondato Algora Studio a Savona e sviluppa Foliarium in prima persona. Uno studio piccolo, che lavora su un dominio alla volta e con tecnologie open source consolidate, manutenibili nel tempo.</p>
      <a class="link" href="chi-siamo.php">Conosci lo studio</a>
    </div>
  </div>
</section>

<section class="invito">
  <div class="w">
    <h2>Hai un archivio da digitalizzare?</h2>
    <p class="grande">La demo di Foliarium è gratuita e dura 45 minuti, in videochiamata.</p>
    <div class="azioni"><a class="btn" href="contatti.php#demo">Richiedi una demo</a><a class="btn vuoto" href="foliarium.php#prezzi">Vedi i prezzi</a></div>
  </div>
</section>

</main>

<?php include_once 'footer.php'; ?>
</body>
</html>
