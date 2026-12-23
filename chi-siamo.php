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
<meta name="theme-color" content="#17130f">
<link rel="preload" href="fonts/young-serif-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="style.css">
</head>
<body>

<a class="skip-link" href="#contenuto">Vai al contenuto</a>

<?php include 'nav.php'; ?>

<main id="contenuto">

<?php /* Fuori dalle cartelle: il titolo della pagina deve restare
         disponibile ai lettori di schermo qualunque cartella sia aperta. */ ?>
<h1 class="solo-lettori">Chi siamo</h1>

<div class="pila">

<section class="sk ap">
  <h2 id="studio"><button type="button" aria-expanded="true" aria-controls="c-studio">Studio</button></h2>
  <div class="co" id="c-studio">
    <div class="due">
      <div class="testo">
        <h3 class="titolone">Uno studio piccolo. Software verticale, fatto bene</h3>
        <p class="grande">Non facciamo tutto. Costruiamo strumenti precisi per chi ha esigenze che il software generico non riesce a soddisfare.</p>
        <div class="azioni"><a href="contatti.php" class="btn">Scrivici</a></div>
      </div>
      <div class="testo">
        <h3 class="piccolo">Marco Santoro, fondatore e sviluppatore</h3>
        <p>Sviluppa applicazioni gestionali per enti pubblici e privati, con Python, database relazionali e interfacce desktop native. Ha progettato e realizzato Foliarium su commissione dell'Archivio di Stato di Savona.</p>
        <dl class="dati mt-25">
          <dt>Sede</dt><dd>Savona, Liguria</dd>
          <dt>Fondato</dt><dd>2025</dd>
          <dt>Attività</dt><dd>Software, formazione, consulenza IT</dd>
          <dt>Cliente</dt><dd>Archivio di Stato di Savona</dd>
        </dl>
      </div>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="valori"><button type="button" aria-expanded="true" aria-controls="c-valori">Valori</button></h2>
  <div class="co" id="c-valori">
    <ul class="righe">
      <li>
        <h3>Verticale prima di tutto</h3>
        <p>La profondità conta più della larghezza. Ogni settore ha le sue regole, e il software deve rifletterle invece di costringere chi lo usa ad adattarsi a un modello che non gli appartiene.</p>
      </li>
      <li>
        <h3>Il cliente progetta con noi</h3>
        <p>Non sviluppiamo ipotesi di prodotto. Ogni strumento nasce a fianco di chi lo userà ogni giorno: Foliarium viene dall'Archivio di Stato di Savona, non da una ricerca di mercato astratta.</p>
      </li>
      <li>
        <h3>Tecnologie che durano</h3>
        <p>Python, PostgreSQL, strumenti open source consolidati. Niente framework del momento, niente vincoli proprietari. Quello che costruiamo deve poter essere mantenuto da chiunque anche tra dieci anni.</p>
      </li>
    </ul>
  </div>
</section>

<section class="sk">
  <h2 id="approccio"><button type="button" aria-expanded="true" aria-controls="c-approccio">Approccio</button></h2>
  <div class="co" id="c-approccio">
    <div>
      <div class="due alto blocco">
        <h3>Non adattiamo. Progettiamo</h3>
        <div class="testo">
          <p class="grande">Agli enti culturali si propongono spesso gestionali, database e fogli di calcolo generici, adattati per forza a esigenze che nessuno aveva previsto.</p>
          <p>Noi partiamo dal dominio. Per il catasto storico ha significato un modello dati che gestisce le denominazioni storiche dei comuni, le varianti dei cognomi dell'Ottocento, catene di passaggi di proprietà lunghe secoli, atti notarili con repertori e notai.</p>
        </div>
      </div>
      <div class="tre blocco">
        <div>
          <h4>Ascolto prima del codice</h4>
          <p>Prima di scrivere una riga passiamo tempo sul campo a capire come funziona davvero il lavoro. Con gli archivisti, non a distanza.</p>
        </div>
        <div>
          <h4>Iterazioni brevi, riscontri frequenti</h4>
          <p>Il cliente vede il prodotto mentre si costruisce. Così il risultato è utile, non solo corretto.</p>
        </div>
        <div>
          <h4>Rapporto continuativo dopo il lancio</h4>
          <p>Ogni nuova versione di Foliarium nasce dai riscontri dell'Archivio di Savona. È il modello che vogliamo replicare con ogni cliente.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="strumenti"><button type="button" aria-expanded="true" aria-controls="c-strumenti">Strumenti</button></h2>
  <div class="co" id="c-strumenti">
    <div class="due alto">
      <div class="testo">
        <h3>Tecnologie note, documentate, aperte</h3>
        <p class="grande">Nessuna dipendenza esotica.</p>
        <p>Python è leggibile e ha un ecosistema maturo per le applicazioni gestionali. PostgreSQL è un database relazionale open source affidabile e performante. PyQt6 dà interfacce native su tutti i sistemi operativi.</p>
      </div>
      <dl class="dati">
        <dt>Python 3.11+</dt><dd>Logica applicativa</dd>
        <dt>PostgreSQL 15+</dt><dd>Database relazionale</dd>
        <dt>PL/pgSQL</dt><dd>Stored procedure e trigger</dd>
        <dt>PyQt6</dt><dd>Interfaccia desktop nativa</dd>
        <dt>psycopg2</dt><dd>Collegamento tra Python e PostgreSQL</dd>
        <dt>fpdf2</dt><dd>Report PDF</dd>
        <dt>openpyxl</dt><dd>Esportazione Excel</dd>
        <dt>PyInstaller</dt><dd>Pacchetto dell'applicazione desktop</dd>
      </dl>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="futuro"><button type="button" aria-expanded="true" aria-controls="c-futuro">Futuro</button></h2>
  <div class="co" id="c-futuro">
    <div>
      <div class="due alto blocco">
        <h3>Foliarium è il primo prodotto, non l'unico</h3>
        <div class="testo">
          <p class="grande">Vogliamo costruire una famiglia di strumenti per il patrimonio culturale e documentale italiano, ciascuno nato da un'esigenza reale.</p>
        </div>
      </div>
      <div class="tre blocco">
        <div>
          <h4>Oggi: Foliarium 1.0</h4>
          <p>Gestione degli archivi catastali storici. In uso a Savona, in evoluzione, disponibile per nuovi clienti.</p>
        </div>
        <div>
          <h4>In ascolto: il secondo prodotto</h4>
          <p>Hai un'esigenza specifica nel settore archivistico o documentale? <a href="contatti.php">Raccontacela</a>: potrebbe diventare il nostro prossimo progetto.</p>
        </div>
        <div>
          <h4>Allo studio: formazione digitale</h4>
          <p>Percorsi su digitalizzazione archivistica, gestione documentale e intelligenza artificiale per chi lavora nel patrimonio culturale.</p>
        </div>
      </div>
      <div class="testo blocco">
        <h3 class="piccolo">Hai un progetto che richiede precisione?</h3>
        <p>Una conversazione di 30 minuti basta per capire se possiamo aiutarti.</p>
        <div class="azioni"><a href="contatti.php" class="btn">Parliamone</a></div>
      </div>
    </div>
  </div>
</section>

</div>

</main>

<?php include 'footer.php'; ?>

<script src="main.js"></script>
</body>
</html>
