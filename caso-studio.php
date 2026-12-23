<?php $active = 'caso-studio'; ?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Caso Studio — Archivio di Stato di Savona | Algora Studio</title>
<meta name="description" content="Come Foliarium ha digitalizzato 190 anni di storia catastale per l'Archivio di Stato di Savona. Il caso studio completo.">
<link rel="canonical" href="https://algorastudio.it/caso-studio.php">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Algora Studio">
<meta property="og:locale" content="it_IT">
<meta property="og:title" content="Caso Studio — Archivio di Stato di Savona | Algora Studio">
<meta property="og:description" content="Come Foliarium ha digitalizzato 190 anni di storia catastale per l'Archivio di Stato di Savona. Il caso studio completo.">
<meta property="og:url" content="https://algorastudio.it/caso-studio.php">
<meta property="og:image" content="https://algorastudio.it/img/marchi/icona-512.png">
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

<header class="testata cielo">
  <div class="w">
    <h1>Archivio di Stato di Savona, dal</h1>
    <div class="savona">
      <p class="anno">1830</p>
      <dl class="cifre">
        <div><dt>comuni gestiti</dt><dd>69</dd></div>
        <div><dt>partite catastali</dt><dd>12.000+</dd></div>
        <div><dt>possessori</dt><dd>8.500+</dd></div>
      </dl>
      <p class="grande">Come Foliarium ha digitalizzato 190 anni di storia catastale, trasformando settimane di ricerca manuale in pochi secondi di consultazione digitale.</p>
    </div>
  </div>
</header>

<section class="fascia" id="problema">
  <div class="w">
    <div class="due basso">
      <h2>190 anni di storia chiusi nei volumi</h2>
      <p class="grande">L’Archivio di Stato di Savona, istituto del Ministero della Cultura, custodisce i registri catastali storici dell’intera provincia. Una documentazione che risale al 1830, su carta, quasi impossibile da consultare in modo efficiente.</p>
    </div>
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

<div class="fascia corallo">
  <div class="w">
    <figure class="citazione">
      <blockquote><p>«In pochi secondi troviamo qualsiasi partita catastale. Quello che prima richiedeva ore di ricerca manuale oggi è immediato.»</p></blockquote>
      <figcaption>Archivio di Stato di Savona</figcaption>
    </figure>
  </div>
</div>

<section class="fascia" id="soluzione">
  <div class="w">
    <div class="due">
      <h2>Progettato per il catasto storico</h2>
      <div class="prosa">
        <p>Siamo partiti dall’analisi delle specificità del catasto storico italiano: non uno strumento generico adattato, ma un sistema che rispecchia la struttura reale dell’archivio.</p>
        <p>Il modello dati gestisce comuni con denominazioni storiche diverse, partite con suffissi e partite secondarie, possessori con paternità, variazioni di proprietà con gli atti notarili collegati, immobili con classificazioni d’epoca.</p>
        <p>La ricerca è stata progettata per le varianti grafiche dei cognomi liguri dell’Ottocento, uno dei problemi più critici nella ricerca archivistica storica.</p>
      </div>
    </div>
    <ul class="voci stacco">
      <li><h3>Schema relazionale su misura</h3><p>15 tabelle normalizzate che rispecchiano la struttura reale del catasto storico italiano.</p></li>
      <li><h3>Ricerca con soglia regolabile</h3><p>L’archivista regola la soglia di similarità (distanza di Levenshtein) in base alla specificità della ricerca.</p></li>
      <li><h3>Storia automatica delle proprietà</h3><p>La catena completa dei passaggi dal 1830 si ricostruisce con un clic.</p></li>
      <li><h3>Formazione inclusa nel progetto</h3><p>Sessioni per tutto il personale archivistico, con documentazione completa.</p></li>
    </ul>
  </div>
</section>

<section class="fascia melanzana" id="fasi">
  <div class="w due">
    <div>
      <h2>Dal primo incontro all’archivio in funzione</h2>
      <p class="grande">Sei fasi in sequenza, con il personale dell’Archivio coinvolto in ogni passaggio chiave.</p>
    </div>
    <ol class="tragitto">
      <li><h3>Analisi preliminare</h3><p class="quando">Aprile 2025, 2 settimane</p><p>Requisiti raccolti con il personale dell’Archivio e studio dei registri cartacei originali, per capire la struttura del dato.</p></li>
      <li><h3>Struttura dei dati</h3><p class="quando">Aprile 2025, 1 settimana</p><p>Tabelle gerarchiche, relazioni e vincoli di integrità referenziale.</p></li>
      <li><h3>Implementazione centrale</h3><p class="quando">Aprile 2025, 1 settimana</p><p>Trigger di audit, stored procedure e logica del catasto storico.</p></li>
      <li><h3>Sistema di ricerca</h3><p class="quando">Aprile e maggio 2025, 1 settimana</p><p>Indici GIN, funzioni di ricerca per somiglianza e viste materializzate per le interrogazioni frequenti.</p></li>
      <li><h3>Test e ottimizzazione</h3><p class="quando">Maggio 2025, 2 settimane</p><p>Prove con dati estesi, stress test del database e documentazione tecnica completa.</p></li>
      <li><h3>Pilota e formazione</h3><p class="quando">Maggio e giugno 2025, 2 settimane</p><p>Installazione sul sistema dell’Archivio, sessioni dedicate ad archivisti e funzionari, aggiustamenti finali e verifica.</p></li>
    </ol>
  </div>
</section>

<section class="fascia" id="risultati">
  <div class="w">
    <div class="due basso">
      <h2>L’archivio storico oggi si consulta</h2>
      <p class="grande">Un patrimonio quasi inaccessibile è diventato un sistema che tutto il personale autorizzato dell’Archivio consulta in tempo reale.</p>
    </div>
    <ul class="valori">
      <li><h3>Secondi invece di giorni</h3><p>Per trovare qualsiasi partita catastale, dove prima serviva la ricerca manuale.</p></li>
      <li><h3>190 anni in un solo sistema</h3><p>Il patrimonio catastale dal 1830 è strutturato e consultabile in un unico posto.</p></li>
      <li><h3>Un rapporto che continua</h3><p>Dalla versione 1.0 il software è in uso continuativo e ogni nuova versione nasce dai riscontri dell’Archivio.</p></li>
    </ul>
  </div>
</section>

<section class="zafferano fascia invito">
  <div class="w">
    <h2>Hai un archivio storico da rendere consultabile?</h2>
    <p class="grande">Il primo passo è una conversazione: raccontaci la tua situazione e capiamo insieme se Foliarium fa per te.</p>
    <div class="azioni"><a class="btn" href="contatti.php#demo">Richiedi una demo</a><a class="btn vuoto" href="foliarium.php">Scopri Foliarium</a></div>
  </div>
</section>

</main>

<?php include 'footer.php'; ?>
</body>
</html>
