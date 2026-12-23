<?php $active = 'foliarium'; ?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Foliarium — Gestione Archivi Catastali Storici | Algora Studio</title>
<meta name="description" content="Foliarium è il software desktop per la gestione e consultazione degli archivi catastali storici italiani. Sviluppato da Algora Studio.">
<link rel="canonical" href="https://algorastudio.it/foliarium.php">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Algora Studio">
<meta property="og:locale" content="it_IT">
<meta property="og:title" content="Foliarium — Gestione Archivi Catastali Storici | Algora Studio">
<meta property="og:description" content="Foliarium è il software desktop per la gestione e consultazione degli archivi catastali storici italiani. Sviluppato da Algora Studio.">
<meta property="og:url" content="https://algorastudio.it/foliarium.php">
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

<header class="testata prodotto zafferano">
  <div class="w due centro">
    <div>
      <h1>Foliarium</h1>
      <p class="motto">dove il tempo incontra i dati</p>
      <p class="grande">Digitalizza, gestisce e consulta gli archivi catastali storici italiani. In uso presso l’Archivio di Stato di Savona dalla versione 1.0.</p>
      <a class="btn" href="contatti.php#demo">Richiedi una demo</a>
    </div>
    <figure>
      <?php /* Nessun autoplay e preload="none": il filmato (1,5 MB) si scarica
               solo se lo si avvia. Il WebM va per primo perche' lo leggono
               anche i browser senza codec proprietari; l'MP4 e' il ripiego. */ ?>
      <video controls preload="none" playsinline
             poster="img/foliarium-demo-poster.jpg" width="1280" height="686"
             aria-label="Foliarium in funzione, filmato muto">
        <source src="video/foliarium-demo.webm" type="video/webm">
        <source src="video/foliarium-demo.mp4" type="video/mp4">
        <a href="video/foliarium-demo.mp4">Scarica il filmato</a> (1,6 MB)
      </video>
      <figcaption>
        Un minuto e diciotto, senza audio: dalla ricerca di una partita alla sua storia, fino all’esportazione. Le immagini vengono dall’archivio dimostrativo, più piccolo di quello in produzione.
        <?php /* Alternativa testuale al filmato muto (WCAG 1.2.1). */ ?>
        <details>
          <summary>Che cosa mostra, passaggio per passaggio</summary>
          <ol>
            <li>La schermata iniziale: ricerca rapida su tutto il catasto, i quattro contatori dell’archivio dimostrativo (69 comuni, 330 partite, 120 possessori, 660 immobili), gli ultimi inserimenti e il registro delle attività.</li>
            <li>L’elenco dei comuni registrati; da Carcare si aprono le partite del comune.</li>
            <li>La scheda della partita 3003 bis, con le linguette per dati generali, possessori, immobili, variazioni e documenti allegati.</li>
            <li>L’albero genealogico della partita: predecessori e successori ricostruiti all’indietro nel tempo, con il report testuale che se ne ricava.</li>
            <li>La ricerca delle partite, filtrabile per comune, numero, possessore e natura dell’immobile.</li>
            <li>L’esportazione in CSV, Excel e PDF, con il file salvato e riaperto nel foglio di calcolo.</li>
            <li>Reportistica e statistiche: partite per comune, stato delle partite, variazioni per anno.</li>
          </ol>
        </details>
      </figcaption>
    </figure>
  </div>
</header>

<section class="fascia" id="funzioni">
  <div class="w">
    <h2>Che cosa sa fare</h2>
    <ul class="funzioni">
      <li>
        <div>
          <h3>Trova un cognome anche se è scritto in un altro modo</h3>
          <p>La ricerca confronta le grafie e riconosce errori di battitura, varianti storiche dei cognomi e forme tipiche dei documenti dell’Ottocento. La soglia di similarità la regoli tu.</p>
          <ul class="punti">
            <li>Tutti i campi in una sola ricerca</li>
            <li>Filtro per comune, partita o possessore</li>
            <li>Risultati esportabili in CSV e PDF</li>
          </ul>
        </div>
        <img src="img/foliarium-dettaglio-partita.png" width="938" height="577" loading="lazy" decoding="async" alt="Scheda della partita 3003 bis di Carcare in Foliarium: dati generali, impianto del 1951 e possessore Gaggero Antonio di Marco.">
      </li>
      <li>
        <div>
          <h3>Ricostruisce i passaggi di proprietà</h3>
          <p>Dal primo impianto catastale in avanti, ogni variazione è collegata al suo atto notarile: data, notaio, repertorio.</p>
          <ul class="punti">
            <li>Lettura in avanti e all’indietro nel tempo</li>
            <li>Trasferimenti parziali e volture complete</li>
            <li>Report genealogico in PDF</li>
          </ul>
        </div>
        <img src="img/foliarium-dettaglio-albero.png" width="622" height="335" loading="lazy" decoding="async" alt="Albero genealogico della partita 1001 di Savona: la partita precedente, intestata a Bolla Teresa fu Luigi, passa per vendita il 15 giugno 1891.">
      </li>
      <li>
        <div>
          <h3>Parla la lingua del catasto storico</h3>
          <p>Comuni con le loro denominazioni storiche, partite, possessori, immobili, variazioni, contratti e consultazioni: la struttura è quella del registro, non quella di un gestionale generico.</p>
          <ul class="punti">
            <li>Procedura guidata per le nuove partite</li>
            <li>Suffissi e partite secondarie</li>
            <li>Importazione massiva da CSV</li>
          </ul>
        </div>
        <img src="img/foliarium-ricerca-partite.png" width="1917" height="1032" loading="lazy" decoding="async" alt="Elenco delle partite in Foliarium, filtrabile per comune, numero e possessore.">
      </li>
      <li>
        <div>
          <h3>Prepara il documento da consegnare</h3>
          <p>Report in PDF ed Excel con un clic, completi di metadati: per una ricerca storica, una pratica notarile o la risposta a una richiesta esterna.</p>
          <ul class="punti">
            <li>Dettaglio completo della partita</li>
            <li>Anagrafica e patrimonio del possessore</li>
            <li>Esportazione massiva per comune</li>
          </ul>
        </div>
        <img src="img/foliarium-dettaglio-report.png" width="600" height="650" loading="lazy" decoding="async" alt="Report genealogico testuale della partita 1001 di Savona, con intestatari, predecessori e successori.">
      </li>
      <li>
        <div>
          <h3>Registra chi ha fatto che cosa</h3>
          <p>Tre ruoli distinti e un registro delle operazioni permanente e non modificabile, con il dato prima e dopo ogni intervento.</p>
          <ul class="punti">
            <li>Consultatore, Operatore, Amministratore</li>
            <li>Log filtrabili per utente, data, operazione</li>
            <li>Sessioni tracciate</li>
          </ul>
        </div>
        <img src="img/foliarium-cruscotto.png" width="1915" height="1031" loading="lazy" decoding="async" alt="Schermata iniziale di Foliarium: ricerca rapida, contatori dell’archivio dimostrativo e attività recenti degli utenti.">
      </li>
      <li>
        <div>
          <h3>Si mantiene senza competenze tecniche</h3>
          <p>Backup, ripristino guidato e manutenzione del database si fanno dall’interfaccia del programma.</p>
          <ul class="punti">
            <li>Backup completo con un clic</li>
            <li>Ripristino guidato da file</li>
            <li>Suggerimenti automatici di manutenzione</li>
          </ul>
        </div>
        <img src="img/foliarium-statistiche.png" width="1908" height="978" loading="lazy" decoding="async" alt="Statistiche di Foliarium: partite per comune, stato delle partite e variazioni registrate per anno.">
      </li>
    </ul>
  </div>
</section>

<section class="cielo fascia" id="prezzi">
  <div class="w">
    <div class="due basso">
      <h2>La licenza si paga una volta</h2>
      <p class="grande">Comprende installazione, database dimostrativo, manuale utente, 12 mesi di aggiornamenti di sicurezza e il supporto delle prime 4 settimane. Prezzi più IVA.</p>
    </div>
    <ul class="listino">
      <li><h3>Singola postazione</h3><p>Una postazione. Studi professionali, genealogisti, piccoli archivi.</p><strong>€ 1.200</strong></li>
      <li><h3>Multi-postazione</h3><p>Fino a 5 postazioni. Studi strutturati e archivi con più operatori.</p><strong>€ 1.800</strong></li>
      <li><h3>Sito</h3><p>Postazioni illimitate. Enti, Archivi di Stato, PA strutturate.</p><strong>€ 3.600</strong></li>
    </ul>
    <p class="nota">Per la Pubblica Amministrazione si applica lo split payment (art. 17-ter DPR 633/1972): l’IVA viene versata direttamente dall’ente all’Erario.</p>
  </div>
</section>

<section class="fascia" id="assistenza">
  <div class="w">
    <div class="due basso">
      <h2>L’assistenza è annua e facoltativa</h2>
      <p class="grande">Il contratto si rinnova automaticamente, con 30 giorni di preavviso per la disdetta. Prezzi all’anno, più IVA.</p>
    </div>
    <ul class="listino">
      <li><h3>Base</h3><p>Supporto email. Risposta entro 72 ore lavorative. 1 sessione di formazione l’anno. Correzione dei bug critici.</p><strong>€ 1.200</strong></li>
      <li><h3>Standard</h3><p>Tutto di Base. Risposta prioritaria in 24 ore. Aggiornamenti funzionali. 2 sessioni di formazione l’anno. Accesso remoto assistito.</p><strong>€ 2.400</strong></li>
      <li><h3>Premium</h3><p>Tutto di Standard. Risposta in 4 ore lavorative, con priorità assoluta. Fino a 2 interventi in sede l’anno. Sviluppo di funzioni su misura.</p><strong>€ 3.600</strong></li>
    </ul>
  </div>
</section>

<section class="tinta fascia" id="requisiti">
  <div class="w">
    <h2>Che cosa serve per installarlo</h2>
    <dl class="scheda-dati">
      <div><dt>Sistema operativo</dt><dd>Windows 10/11, Linux, macOS</dd></div>
      <div><dt>Memoria</dt><dd>4 GB, consigliati 8 GB</dd></div>
      <div><dt>Spazio su disco</dt><dd>Almeno 10 GB liberi</dd></div>
      <div><dt>Schermo</dt><dd>Almeno 1366 × 768</dd></div>
      <div><dt>Database</dt><dd>PostgreSQL 15 o superiore</dd></div>
      <div><dt>Python</dt><dd>3.11 o superiore</dd></div>
    </dl>
    <p class="stacco prosa">L’installazione si fa da remoto oppure in sede. Tempi e costi cambiano con la modalità e si concordano nel preventivo.</p>
  </div>
</section>

<section class="melanzana fascia invito">
  <div class="w">
    <h2>Guardalo in funzione, con noi</h2>
    <p class="grande">Una dimostrazione gratuita di 45 minuti in videochiamata, su dati storici della provincia di Savona.</p>
    <div class="azioni"><a class="btn" href="contatti.php#demo">Richiedi una demo</a><a class="btn vuoto" href="caso-studio.php">Leggi il caso studio</a></div>
  </div>
</section>

</main>

<?php include 'footer.php'; ?>
</body>
</html>
