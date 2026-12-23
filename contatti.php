<?php $active = 'contatti'; ?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contatti — Algora Studio</title>
<meta name="description" content="Contatta Algora Studio per una demo gratuita di 45 minuti di Foliarium, il software per la gestione degli archivi catastali storici.">
<link rel="canonical" href="https://algorastudio.it/contatti.php">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Algora Studio">
<meta property="og:locale" content="it_IT">
<meta property="og:title" content="Contatti — Algora Studio">
<meta property="og:description" content="Contatta Algora Studio per una demo gratuita di 45 minuti di Foliarium, il software per la gestione degli archivi catastali storici.">
<meta property="og:url" content="https://algorastudio.it/contatti.php">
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
<h1 class="solo-lettori">Contatti</h1>

<div class="pila corta">

<section class="sk ap">
  <h2 id="scrivici"><button type="button" aria-expanded="true" aria-controls="c-scrivici">Scrivici</button></h2>
  <div class="co" id="c-scrivici">
    <div class="due alto">
      <div class="testo">
        <h3 class="titolone">Parliamo del tuo archivio</h3>
        <p class="grande">Rispondiamo entro 24 ore lavorative.</p>
        <dl class="dati mt-25">
          <dt>Email</dt><dd><a href="mailto:info@algorastudio.it">info@algorastudio.it</a></dd>
          <dt>Referente</dt><dd>Marco Santoro, fondatore</dd>
          <dt>Sede</dt><dd>Savona, Liguria</dd>
          <dt>Foliarium</dt><dd><a href="https://foliarium.it" target="_blank" rel="noopener">foliarium.it</a></dd>
        </dl>
        <?php /* id="demo": il modulo per la demo stava qui. I vecchi
                 collegamenti a contatti.php#demo vengono rimandati alla
                 nuova posizione da main.js; senza JavaScript portano a
                 questo collegamento. */ ?>
        <p>Vuoi vedere Foliarium in funzione? <a id="demo" data-spostato href="foliarium.php#demo">Richiedi una demo gratuita</a>.</p>
      </div>
      <?php $provenienza = 'contatti'; include 'modulo.php'; ?>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="perche-noi"><button type="button" aria-expanded="true" aria-controls="c-perche-noi">Perché noi</button></h2>
  <div class="co" id="c-perche-noi">
    <ul class="righe">
      <li>
        <h3>Una referenza vera</h3>
        <p>L'Archivio di Stato di Savona usa Foliarium ogni giorno, su un archivio reale di 69 comuni. Non è un prodotto in beta, e puoi chiederci una referenza diretta.</p>
      </li>
      <li>
        <h3>Nulla di tecnico da gestire</h3>
        <p>All'installazione pensiamo noi, da remoto o presso la tua sede. Modalità e costi si concordano nel preventivo.</p>
      </li>
      <li>
        <h3>Parli con chi l'ha sviluppato</h3>
        <p>Nessun call center, nessuna segnalazione che resta senza risposta. Il supporto lo dà direttamente Marco Santoro, che conosce ogni riga di codice.</p>
      </li>
    </ul>
  </div>
</section>

<section class="sk">
  <h2 id="domande"><button type="button" aria-expanded="true" aria-controls="c-domande">Domande frequenti</button></h2>
  <div class="co" id="c-domande">
    <div class="faq">
      <details name="faq" open>
        <summary>Quanto tempo ci vuole per installare Foliarium?</summary>
        <p>Da remoto, con strumenti come TeamViewer o AnyDesk, circa 1-2 ore in videochiamata. In sede, tempi e costi si concordano nel preventivo in base a distanza e complessità. In entrambi i casi installiamo PostgreSQL, il database e l'applicazione, e configuriamo tutto noi: non servono competenze tecniche.</p>
      </details>
      <details name="faq">
        <summary>Funziona anche con archivi molto grandi?</summary>
        <p>Sì. Foliarium usa PostgreSQL, un database relazionale adottato in produzione anche da grandi aziende. A Savona gestisce oltre 12.000 partite e 8.500 possessori senza problemi di prestazioni. Per archivi più grandi ottimizziamo la configurazione del server durante l'installazione.</p>
      </details>
      <details name="faq">
        <summary>Possiamo importare i dati che abbiamo già in Excel o CSV?</summary>
        <p>Sì. Foliarium importa in blocco da CSV e segnala gli errori con un report dettagliato. Se i dati sono in altri formati (Excel, database proprietari, altri sistemi) li valutiamo caso per caso nell'analisi preliminare, inclusa gratuitamente nel preventivo.</p>
      </details>
      <details name="faq">
        <summary>Un ente pubblico può acquistare Foliarium?</summary>
        <p>Sì. Algora Studio emette regolare fattura con partita IVA e può operare con gli strumenti di acquisto della PA. Si applica lo split payment: l'IVA viene versata direttamente dall'ente all'Erario. I costi sono nella pagina <a href="foliarium.php#prezzi">Prezzi</a>.</p>
      </details>
      <details name="faq">
        <summary>Che cosa succede se avete problemi o chiudete?</summary>
        <p>I dati restano sempre tuoi. Foliarium usa solo tecnologie open source (PostgreSQL, Python, PyQt6), il codice non è criptato né legato a licenze proprietarie di terzi, e in qualsiasi momento puoi fare un backup completo del database e dell'applicazione.</p>
      </details>
      <details name="faq">
        <summary>Si può personalizzare per esigenze specifiche?</summary>
        <p>Sì, con l'assistenza Premium o con un preventivo separato. Ogni personalizzazione viene valutata in base alla complessità e documentata. Le più richieste diventano spesso funzioni standard nelle versioni successive.</p>
      </details>
    </div>
  </div>
</section>

</div>

</main>

<?php include 'footer.php'; ?>

<script src="main.js"></script>
</body>
</html>
