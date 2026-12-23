<?php $active = 'home'; ?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Algora Studio — Software per il Patrimonio Culturale</title>
<meta name="description" content="Algora Studio sviluppa software specializzato per archivi, enti culturali e professionisti del patrimonio documentale italiano.">
<link rel="canonical" href="https://algorastudio.it/">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Algora Studio">
<meta property="og:locale" content="it_IT">
<meta property="og:title" content="Algora Studio — Software per il Patrimonio Culturale">
<meta property="og:description" content="Algora Studio sviluppa software specializzato per archivi, enti culturali e professionisti del patrimonio documentale italiano.">
<meta property="og:url" content="https://algorastudio.it/">
<meta property="og:image" content="https://algorastudio.it/img/marchi/icona-512.png">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"Organization","name":"Algora Studio","url":"https://algorastudio.it/","logo":"https://algorastudio.it/img/marchi/icona-512.png"}
</script>
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="icon" href="img/marchi/favicon-32.png" type="image/png" sizes="32x32">
<link rel="apple-touch-icon" href="img/marchi/apple-touch-icon.png">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#3a0f33">
<link rel="stylesheet" href="style.css">
</head>
<body>

<a class="salta" href="#contenuto">Vai al contenuto</a>

<?php include 'nav.php'; ?>

<main id="contenuto">

<!-- MAPPA E PERCORSO: la mappa resta ferma, le tappe le scorrono davanti -->
<div class="viaggio">
  <div class="scena" aria-hidden="true">
    <?php readfile(__DIR__ . '/img/mappa-percorso.svg'); ?>
    <span class="etichetta">Registrare</span>
    <span class="etichetta">Cercare</span>
    <span class="etichetta">Ricostruire</span>
    <span class="etichetta">Consegnare</span>
  </div>

  <div class="sopra">
    <header class="apertura">
      <div class="titolo melanzana">
        <h1>Strumenti digitali per chi custodisce la conoscenza</h1>
        <p>Algora Studio sviluppa Foliarium, il programma per gestire e consultare gli archivi catastali storici italiani. Segui il percorso di una proprietà, dal registro al documento.</p>
        <div><a class="btn" href="#registrare">Segui il percorso</a></div>
      </div>
      <p class="sr">La mappa sullo sfondo è illustrativa.</p>
    </header>

    <section class="tappa" id="registrare">
      <div class="scheda">
        <h2>Il registro diventa una base dati</h2>
        <p>Comuni con le loro denominazioni storiche, partite, possessori, immobili, variazioni, contratti e consultazioni: la struttura è quella del registro, non quella di un gestionale generico.</p>
        <img src="img/foliarium-ricerca-partite.png" width="1917" height="1032" decoding="async" alt="Elenco delle partite in Foliarium, filtrabile per comune, numero e possessore.">
      </div>
    </section>

    <section class="tappa" id="cercare">
      <div class="scheda">
        <h2>Un cognome si trova in tutte le sue grafie</h2>
        <p>La ricerca confronta le grafie e riconosce errori di battitura, varianti storiche dei cognomi e forme tipiche dei documenti dell’Ottocento. La soglia di similarità la regoli tu.</p>
        <img src="img/foliarium-dettaglio-partita.png" width="938" height="577" loading="lazy" decoding="async" alt="Scheda della partita 3003 bis di Carcare in Foliarium: dati generali, impianto del 1951 e possessore Gaggero Antonio di Marco.">
      </div>
    </section>

    <section class="tappa" id="ricostruire">
      <div class="scheda">
        <h2>I passaggi di proprietà si leggono in ordine</h2>
        <p>Dal primo impianto catastale in avanti, ogni variazione è collegata al suo atto notarile: data, notaio, repertorio.</p>
        <ol class="atti">
          <li><b>1006</b><div><h3>Bolla Teresa fu Luigi</h3><p>Savona, partita oggi inattiva</p></div></li>
          <li><b>1891</b><div><h3>Vendita</h3><p>15 giugno, la proprietà cambia mano</p></div></li>
          <li><b>1001</b><div><h3>Bruzzone Giovanni fu Giovanni</h3><p>Savona, partita attiva</p></div></li>
        </ol>
        <p class="nota">Esempio dall’archivio dimostrativo di Foliarium.</p>
      </div>
    </section>

    <section class="tappa" id="consegnare">
      <div class="scheda">
        <h2>Il documento è pronto per chi lo ha chiesto</h2>
        <p>Report in PDF ed Excel con un clic, completi di metadati: per una ricerca storica, una pratica notarile o la risposta a una richiesta esterna.</p>
        <img src="img/foliarium-esportazione.png" width="1910" height="999" loading="lazy" decoding="async" alt="Esportazione di un documento da Foliarium.">
        <a class="btn" href="foliarium.php">Scopri Foliarium</a>
      </div>
    </section>
  </div>
</div>

<!-- SAVONA -->
<section class="cielo fascia" id="savona">
  <div class="w">
    <h2>All’Archivio di Stato di Savona, dal</h2>
    <div class="savona">
      <p class="anno">1830</p>
      <dl class="cifre">
        <div><dt>comuni</dt><dd>69</dd></div>
        <div><dt>partite</dt><dd>12.000+</dd></div>
        <div><dt>possessori</dt><dd>8.500+</dd></div>
      </dl>
      <p class="grande">Custodisce i registri catastali storici della provincia. Prima ogni ricerca passava per i volumi cartacei, e la storia di una sola proprietà poteva richiedere giorni. Foliarium è nato su sua commissione, lavorando con chi quei registri li consulta.</p>
      <p><a class="btn" href="caso-studio.php">Leggi il caso studio</a></p>
    </div>
  </div>
</section>

<!-- CONFRONTO -->
<section class="fascia">
  <div class="w">
    <h2>Che cosa cambia per chi ci lavora</h2>
    <table class="confronto stacco">
      <thead><tr><th scope="col">Lavoro</th><th scope="col">Sulla carta</th><th scope="col">Con Foliarium</th></tr></thead>
      <tbody>
        <tr><th scope="row">Ricostruire la storia di una proprietà</th><td>Giorni o settimane tra i volumi</td><td>Albero delle proprietà generato dal programma</td></tr>
        <tr><th scope="row">Cercare un possessore</th><td>Un registro alla volta</td><td>Su tutte le partite, varianti del cognome comprese</td></tr>
        <tr><th scope="row">Incrociare comuni diversi</th><td>Non praticabile</td><td>Comuni, possessori e periodi nella stessa ricerca</td></tr>
        <tr><th scope="row">Rispondere a una richiesta esterna</th><td>Nessun report strutturato</td><td>Report in PDF o Excel</td></tr>
        <tr><th scope="row">Proteggere gli originali</th><td>Ogni ricerca passa per la carta</td><td>Si consulta il dato, non il volume</td></tr>
      </tbody>
    </table>
  </div>
</section>

<!-- A CHI SERVE: i collegamenti preselezionano la categoria nel modulo -->
<section class="fascia tinta">
  <div class="w">
    <h2>A chi serve</h2>
    <ul class="voci stacco">
      <li><h3>Archivi di Stato</h3><p>Struttura del registro, tre ruoli di accesso e registro delle operazioni.</p><a class="link" href="contatti.php?tipo=stato#demo">Richiedi una demo<span class="sr"> per archivi di Stato</span></a></li>
      <li><h3>Archivi comunali</h3><p>Ricerca per comune e possessore, backup senza competenze tecniche.</p><a class="link" href="contatti.php?tipo=comune#demo">Richiedi una demo<span class="sr"> per archivi comunali</span></a></li>
      <li><h3>Studi notarili</h3><p>Passaggi di proprietà collegati agli atti, con report in PDF.</p><a class="link" href="contatti.php?tipo=notaio#demo">Richiedi una demo<span class="sr"> per studi notarili</span></a></li>
      <li><h3>Genealogisti</h3><p>Varianti dei cognomi e storia delle proprietà di famiglia.</p><a class="link" href="contatti.php?tipo=genealogista#demo">Richiedi una demo<span class="sr"> per genealogisti</span></a></li>
    </ul>
  </div>
</section>

<!-- STUDIO -->
<section class="fascia" id="studio">
  <div class="w">
    <div class="due basso">
      <h2>Uno studio piccolo, un dominio alla volta</h2>
      <div>
        <p class="grande">Marco Santoro ha fondato Algora Studio a Savona e sviluppa Foliarium in prima persona. Chi chiama parla con chi ha scritto il programma.</p>
        <a class="link" href="chi-siamo.php">Chi siamo</a>
      </div>
    </div>
    <ul class="valori">
      <li><h3>Verticale prima di tutto</h3><p>Software costruito per domini precisi. La profondità conta più della larghezza.</p></li>
      <li><h3>Il cliente come co-progettista</h3><p>Ogni prodotto nasce lavorando a fianco di chi userà il software ogni giorno.</p></li>
      <li><h3>Tecnologie durevoli</h3><p>Python, PostgreSQL e componenti open source consolidati, manutenibili nel tempo.</p></li>
    </ul>
  </div>
</section>

<section class="melanzana fascia invito">
  <div class="w">
    <h2>Hai un archivio da digitalizzare?</h2>
    <p class="grande">La demo di Foliarium è gratuita e dura 45 minuti, in videochiamata.</p>
    <a class="btn" href="contatti.php#demo">Richiedi una demo</a>
  </div>
</section>

</main>

<?php include 'footer.php'; ?>

<script src="main.js"></script>
</body>
</html>
