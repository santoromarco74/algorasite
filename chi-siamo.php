<?php $active = 'chi-siamo'; ?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chi Siamo — Algora Studio</title>
<meta name="description" content="Algora Studio è uno studio di sviluppo software che progetta applicazioni verticali per archivi, enti culturali e professionisti con esigenze specifiche.">
<link rel="canonical" href="https://algorastudio.it/chi-siamo.php">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Algora Studio">
<meta property="og:locale" content="it_IT">
<meta property="og:title" content="Chi Siamo — Algora Studio">
<meta property="og:description" content="Algora Studio è uno studio di sviluppo software che progetta applicazioni verticali per archivi, enti culturali e professionisti con esigenze specifiche.">
<meta property="og:url" content="https://algorastudio.it/chi-siamo.php">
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

<header class="testata corallo">
  <div class="w">
    <h1>Uno studio piccolo, un dominio alla volta</h1>
    <p class="grande">Algora Studio progetta applicazioni verticali per domini specifici. Non facciamo tutto: costruiamo strumenti precisi per chi ha esigenze che il software generico non riesce a soddisfare.</p>
  </div>
</header>

<section class="fascia" id="fondatore">
  <div class="w due">
    <div>
      <h2>Marco Santoro, fondatore e sviluppatore</h2>
      <p>Sviluppatore software con esperienza in applicazioni gestionali per enti pubblici e privati. Ha progettato e sviluppato Foliarium su commissione dell’Archivio di Stato di Savona, dove il software è attivo dalla versione 1.0. Lo studio è nato nel 2025 e ha sede a Savona.</p>
    </div>
    <figure class="citazione">
      <blockquote><p>«Nasce per colmare il vuoto tra la ricchezza del patrimonio storico italiano e la povertà degli strumenti digitali disponibili per gestirlo.»</p></blockquote>
      <figcaption>Marco Santoro</figcaption>
    </figure>
  </div>
</section>

<section class="fascia tinta" id="valori">
  <div class="w">
    <h2>Che cosa guida ogni scelta</h2>
    <ul class="valori">
      <li><h3>Specializzazione verticale</h3><p>Software costruito per domini precisi: la profondità conta più della larghezza. Ogni settore ha le sue regole e il software deve rifletterle, non costringere chi lo usa ad adattarsi.</p></li>
      <li><h3>Il cliente come co-progettista</h3><p>Non sviluppiamo ipotesi di prodotto. Foliarium nasce dall’Archivio di Stato di Savona, fianco a fianco con chi lo usa, non da una ricerca di mercato astratta.</p></li>
      <li><h3>Tecnologie durevoli</h3><p>Python, PostgreSQL, componenti open source consolidati. Niente framework del momento e niente vincoli proprietari: il software deve essere mantenibile tra dieci anni da chiunque.</p></li>
    </ul>
  </div>
</section>

<section class="fascia" id="approccio">
  <div class="w due">
    <div class="prosa">
      <h2>Non adattiamo, progettiamo</h2>
      <p>Nel software per enti culturali vediamo spesso strumenti generalisti (gestionali, database, fogli di calcolo) adattati per forza a esigenze che il progetto originale non aveva previsto.</p>
      <p>Noi partiamo da un assunto diverso: ogni dominio ha le sue regole, la sua struttura, la sua storia, e il software deve rispecchiarle.</p>
      <p>Per il catasto storico italiano questo ha significato progettare un modello dati che gestisce denominazioni storiche dei comuni, varianti grafiche dei cognomi dell’Ottocento, catene di passaggi di proprietà lunghe secoli, atti notarili con repertori e notai.</p>
    </div>
    <ol class="tragitto">
      <li><h3>Ascolto prima del codice</h3><p>Prima di scrivere una riga passiamo tempo sul campo, con gli archivisti, per capire come funziona davvero il dominio.</p></li>
      <li><h3>Iterazioni brevi e riscontri frequenti</h3><p>Il cliente vede il prodotto mentre si costruisce. Il risultato è utile, non solo corretto, e non ci sono sorprese.</p></li>
      <li><h3>Rapporto continuativo dopo il lancio</h3><p>Ogni nuova versione di Foliarium nasce dai riscontri dell’Archivio di Savona. È il modello che vogliamo ripetere con ogni cliente.</p></li>
    </ol>
  </div>
</section>

<section class="fascia cielo" id="tecnologie">
  <div class="w due">
    <div>
      <h2>Le tecnologie che usiamo</h2>
      <p>Python è leggibile e ha un ecosistema maturo per le applicazioni gestionali. PostgreSQL è un database relazionale open source affidabile e performante. PyQt6 dà interfacce desktop native su tutti i sistemi operativi. Componenti consolidati e documentati, senza dipendenze esotiche.</p>
    </div>
    <dl class="tecnologie">
      <div><dt>Python 3.11+</dt><dd>Logica applicativa</dd></div>
      <div><dt>PostgreSQL 15+</dt><dd>Database relazionale</dd></div>
      <div><dt>PyQt6</dt><dd>Interfaccia desktop nativa</dd></div>
      <div><dt>PL/pgSQL</dt><dd>Stored procedure e trigger</dd></div>
      <div><dt>psycopg2</dt><dd>Connettore tra Python e PostgreSQL</dd></div>
      <div><dt>fpdf2</dt><dd>Generazione dei report PDF</dd></div>
      <div><dt>openpyxl</dt><dd>Esportazione in Excel</dd></div>
      <div><dt>PyInstaller</dt><dd>Pacchetto dell’applicazione desktop</dd></div>
    </dl>
  </div>
</section>

<section class="fascia" id="futuro">
  <div class="w">
    <div class="due basso">
      <h2>Foliarium è il primo, non l’unico</h2>
      <p class="grande">Vogliamo costruire strumenti specializzati per il patrimonio culturale e documentale italiano, ciascuno nato da un’esigenza reale.</p>
    </div>
    <ul class="valori">
      <li><h3>Oggi: Foliarium 1.0</h3><p>Gestione degli archivi catastali storici. In uso presso l’Archivio di Stato di Savona, disponibile per nuovi clienti.</p></li>
      <li><h3>In ascolto: il secondo prodotto</h3><p>Se hai un’esigenza specifica nel settore documentale, raccontacela: potrebbe diventare il nostro prossimo progetto.</p></li>
      <li><h3>In definizione: formazione digitale</h3><p>Percorsi su digitalizzazione archivistica, gestione documentale e intelligenza artificiale per i professionisti del patrimonio culturale.</p></li>
    </ul>
  </div>
</section>

<section class="melanzana fascia invito">
  <div class="w">
    <h2>Hai un progetto che richiede precisione?</h2>
    <p class="grande">Se gestisci un archivio storico, uno studio con esigenze documentali complesse o un ente culturale, parliamone. Bastano 30 minuti per capire se possiamo aiutarti.</p>
    <div class="azioni"><a class="btn" href="contatti.php">Scrivici</a><a class="btn vuoto" href="foliarium.php">Scopri Foliarium</a></div>
  </div>
</section>

</main>

<?php include 'footer.php'; ?>
</body>
</html>
