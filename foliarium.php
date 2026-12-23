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
<h1 class="solo-lettori">Foliarium</h1>

<div class="pila">

<section class="sk ap">
  <h2 id="prodotto"><button type="button" aria-expanded="true" aria-controls="c-prodotto">Foliarium</button></h2>
  <div class="co" id="c-prodotto">
    <div class="due">
      <div class="testo">
        <h3 class="titolone">Foliarium, dove il tempo incontra i dati</h3>
        <p class="grande">Digitalizza, gestisce e rende consultabili gli archivi catastali storici italiani. Sviluppato su commissione dell'Archivio di Stato di Savona, dove è in uso dalla versione 1.0.</p>
        <div class="azioni">
          <a href="#demo" class="btn">Richiedi una demo gratuita</a>
          <a href="#prezzi" class="btn btn-outline">Vedi i prezzi</a>
        </div>
      </div>
      <div class="vista">
        <img src="img/foliarium-ricerca-partite.png"
             alt="Elenco delle partite catastali, filtrabile per comune, numero e possessore. In primo piano la scheda della partita 3003 bis di Carcare, impiantata nel 1951, con il nome del possessore e le linguette per immobili, variazioni e documenti allegati."
             width="1917" height="1032" fetchpriority="high" decoding="async">
      </div>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="funzioni"><button type="button" aria-expanded="true" aria-controls="c-funzioni">Funzioni</button></h2>
  <div class="co" id="c-funzioni">
    <div>
      <div class="due alto blocco">
        <h3>Costruito per la complessità del catasto storico</h3>
        <div class="testo">
          <p class="grande">Non è un gestionale generico adattato. Conosce le denominazioni storiche dei comuni, le varianti grafiche dei cognomi e i passaggi di proprietà lungo più di un secolo.</p>
        </div>
      </div>
      <ul class="righe tris blocco">
        <li>
          <h4>Ricerca tollerante</h4>
          <p>Trova possessori e partite anche con errori di battitura e grafie tipiche dei documenti dell'Ottocento, grazie all'algoritmo di Levenshtein.</p>
          <ul class="punti">
            <li>Ricerca su tutti i campi insieme</li>
            <li>Filtro per comune, partita o possessore</li>
            <li>Soglia di similarità regolabile</li>
            <li>Risultati esportabili in CSV e PDF</li>
          </ul>
        </li>
        <li>
          <h4>Albero delle proprietà</h4>
          <p>Ricostruisce la catena completa dei passaggi dal primo impianto catastale a oggi. Ogni variazione è collegata al suo atto notarile.</p>
          <ul class="punti">
            <li>Vista ascendente e discendente</li>
            <li>Contratti: data, notaio, repertorio</li>
            <li>Trasferimenti parziali e volture complete</li>
            <li>Report genealogico in PDF</li>
          </ul>
        </li>
        <li>
          <h4>Modello dati completo</h4>
          <p>Uno schema relazionale fedele alla struttura del catasto storico: comuni con i loro nomi nel tempo, partite, possessori, immobili, variazioni, contratti, consultazioni.</p>
          <ul class="punti">
            <li>Percorso guidato per le nuove partite</li>
            <li>Operazioni transazionali sicure</li>
            <li>Suffissi e partite secondarie</li>
            <li>Importazione massiva da CSV</li>
          </ul>
        </li>
        <li>
          <h4>Report archivistici</h4>
          <p>Report PDF ed Excel con un clic, secondo gli standard archivistici e con metadati di autenticità. Per ricerche storiche, pratiche notarili e documentazione ufficiale.</p>
          <ul class="punti">
            <li>Dettaglio completo della partita</li>
            <li>Possessore: anagrafica e patrimonio</li>
            <li>Albero genealogico della proprietà</li>
            <li>Esportazione massiva per comune</li>
          </ul>
        </li>
        <li>
          <h4>Accessi e registro delle operazioni</h4>
          <p>Tre ruoli distinti per lavorare in più persone. Ogni operazione resta registrata in modo permanente e non modificabile, come serve agli archivi pubblici.</p>
          <ul class="punti">
            <li>Consultatore, operatore, amministratore</li>
            <li>Dati prima e dopo ogni modifica, in JSON</li>
            <li>Log filtrabili per utente, data, operazione</li>
            <li>Sessioni tracciate con IP e applicazione</li>
          </ul>
        </li>
        <li>
          <h4>Backup e manutenzione</h4>
          <p>Backup, ripristino e ottimizzazione del database si fanno dall'interfaccia, senza competenze tecniche. Il programma suggerisce quando serve intervenire.</p>
          <ul class="punti">
            <li>Backup completo con un clic</li>
            <li>Ripristino guidato da file</li>
            <li>Aggiornamento delle viste materializzate</li>
            <li>Pulizia automatica dei log di sistema</li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="in-funzione"><button type="button" aria-expanded="true" aria-controls="c-in-funzione">In funzione</button></h2>
  <div class="co" id="c-in-funzione">
    <div>
      <div class="due alto blocco">
        <h3>Guardalo lavorare</h3>
        <div class="testo">
          <p class="grande">Filmato e schermate vengono dall'archivio che usiamo durante le demo: dati storici reali della provincia di Savona, in quantità ridotta rispetto all'archivio in produzione.</p>
        </div>
      </div>
      <div class="galleria blocco">
        <?php /* Nessun autoplay. preload="none" e non "metadata": per leggere
                 la durata il browser scaricherebbe l'intero file (1,5 MB)
                 anche a chi il filmato non lo guarda. */ ?>
        <figure class="larga">
          <video controls preload="none" playsinline poster="img/foliarium-demo-poster.jpg" width="1280" height="686">
            <?php /* Il WebM va per primo: pesa meno e copre i browser senza
                     codec proprietari. L'MP4 resta come rete di sicurezza. */ ?>
            <source src="video/foliarium-demo.webm" type="video/webm">
            <source src="video/foliarium-demo.mp4" type="video/mp4">
            <p>Il browser non riesce a riprodurre il filmato:
               <a href="video/foliarium-demo.mp4">scaricalo per vederlo</a> (1,6 MB).</p>
          </video>
          <figcaption>
            Un minuto e diciotto, senza sonoro: dalla ricerca di una partita alla sua storia completa, fino all'esportazione dei dati.
            <?php /* Il filmato e' muto: questa e' l'alternativa testuale al
                     contenuto temporale (WCAG 1.2.1). */ ?>
            <details>
              <summary>Che cosa mostra, passaggio per passaggio</summary>
              <ol class="passaggi">
                <li>La schermata iniziale: ricerca rapida su tutto il catasto, i quattro contatori dell'archivio dimostrativo (69 comuni, 330 partite, 120 possessori, 660 immobili), gli ultimi inserimenti e il registro delle attività.</li>
                <li>L'elenco dei comuni registrati; da Carcare si aprono le partite del comune.</li>
                <li>La scheda della partita 3003 bis, con le linguette per dati generali, possessori, immobili, variazioni e documenti allegati.</li>
                <li>L'albero genealogico della partita: predecessori e successori ricostruiti all'indietro nel tempo, con il report testuale che se ne ricava.</li>
                <li>La ricerca delle partite, filtrabile per comune, numero, possessore e natura dell'immobile.</li>
                <li>L'esportazione in CSV, Excel e PDF, con il file salvato e riaperto nel foglio di calcolo.</li>
                <li>Reportistica e statistiche: partite per comune, stato delle partite, variazioni per anno.</li>
              </ol>
            </details>
          </figcaption>
        </figure>
        <figure>
          <img src="img/foliarium-cruscotto.png"
               alt="Schermata iniziale di Foliarium: una barra di ricerca rapida sull'intero catasto e quattro contatori, 69 comuni, 330 partite, 120 possessori e 660 immobili, seguiti dagli ultimi inserimenti e dal registro delle attività degli utenti."
               width="1915" height="1031" loading="lazy" decoding="async">
          <figcaption>All'apertura: quanto contiene l'archivio, che cosa è stato inserito di recente e chi vi ha lavorato.</figcaption>
        </figure>
        <figure>
          <img src="img/foliarium-albero-genealogico.png"
               alt="Ricostruzione della storia di una proprietà: l'albero della partita 1001 di Savona mostra la partita che l'ha preceduta, estinta da una vendita del 1891. Accanto, il report testuale con intestatari, predecessori e successori."
               width="1908" height="996" loading="lazy" decoding="async">
          <figcaption>La catena delle variazioni, ricostruita all'indietro nel tempo: sui registri cartacei costava giorni di lavoro.</figcaption>
        </figure>
        <figure>
          <img src="img/foliarium-statistiche.png"
               alt="Tre grafici: le partite per comune nei primi dieci comuni, la quota di partite attive e inattive, 84,8 per cento contro 15,2, e il numero di variazioni registrate anno per anno dal 1876 al 1984."
               width="1908" height="978" loading="lazy" decoding="async">
          <figcaption>Una lettura d'insieme del fondo, difficile da ricavare quando i dati stanno solo sui volumi.</figcaption>
        </figure>
        <figure>
          <img src="img/foliarium-esportazione.png"
               alt="La stessa selezione esportata in un foglio di calcolo: il registro dell'operazione riporta 33 partite, 12 possessori, 66 immobili e 9 variazioni, e il file aperto mostra la scheda delle partite con numero, stato e data di impianto."
               width="1910" height="999" loading="lazy" decoding="async">
          <figcaption>Ogni selezione esce in CSV, Excel o PDF, pronta da allegare a una risposta.</figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="prezzi"><button type="button" aria-expanded="true" aria-controls="c-prezzi">Prezzi</button></h2>
  <div class="co" id="c-prezzi">
    <div>
      <div class="blocco">
        <h3>La licenza si paga una volta</h3>
        <div class="testo"><p class="grande">Prezzi di lancio, IVA 22% esclusa.</p></div>
      </div>
      <div class="tre blocco">
        <div>
          <p class="prezzo">€ 1.200</p>
          <h4>Una postazione</h4>
          <p>Studi professionali, genealogisti, piccoli archivi.</p>
        </div>
        <div>
          <p class="prezzo">€ 1.800</p>
          <h4>Fino a 5 postazioni</h4>
          <p>Studi strutturati e archivi con più operatori.</p>
        </div>
        <div>
          <p class="prezzo">€ 3.600</p>
          <h4>Postazioni illimitate</h4>
          <p>Licenza Sito, per enti, archivi di Stato e PA strutturate.</p>
        </div>
      </div>
      <div class="due alto blocco">
        <h4>Che cosa comprende ogni licenza</h4>
        <ul class="punti">
          <li>Installazione, da remoto o in sede (<a href="#requisiti">vedi le condizioni</a>)</li>
          <li>Database dimostrativo precaricato</li>
          <li>Manuale utente completo</li>
          <li>Aggiornamenti di sicurezza per 12 mesi</li>
          <li>Supporto all'avvio nelle prime 4 settimane</li>
        </ul>
      </div>
      <div class="blocco">
        <h3>L'assistenza è facoltativa</h3>
        <div class="testo"><p class="grande">Continuità operativa, aggiornamenti e formazione. Il contratto è annuale e si rinnova da solo; per disdirlo bastano 30 giorni di preavviso.</p></div>
      </div>
      <div class="tre blocco">
        <div>
          <p class="prezzo">€ 1.200</p>
          <h4>Base, all'anno</h4>
          <ul class="punti mt-15">
            <li>Supporto via email</li>
            <li>Risposta entro 72 ore lavorative</li>
            <li>1 sessione di formazione all'anno</li>
            <li>Correzione garantita dei bug critici</li>
          </ul>
        </div>
        <div>
          <p class="prezzo">€ 2.400</p>
          <h4>Standard, all'anno</h4>
          <p>Il più scelto. Tutto il piano Base, più:</p>
          <ul class="punti mt-15">
            <li>Risposta prioritaria in 24 ore</li>
            <li>Aggiornamenti funzionali</li>
            <li>2 sessioni di formazione all'anno</li>
            <li>Accesso remoto assistito</li>
          </ul>
        </div>
        <div>
          <p class="prezzo">€ 3.600</p>
          <h4>Premium, all'anno</h4>
          <p>Tutto il piano Standard, più:</p>
          <ul class="punti mt-15">
            <li>Risposta in 4 ore lavorative</li>
            <li>Interventi in sede (massimo 2 all'anno)</li>
            <li>Sviluppo di funzioni su misura</li>
            <li>Priorità assoluta</li>
          </ul>
        </div>
      </div>
      <div class="nota blocco">
        <h4>Per la Pubblica Amministrazione</h4>
        <p>Si applica lo split payment (art. 17-ter DPR 633/1972): l'IVA viene versata direttamente dall'ente all'Erario. Per la procedura di acquisto e un preventivo sulla combinazione che ti serve, <a href="contatti.php">scrivici</a>.</p>
      </div>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="requisiti"><button type="button" aria-expanded="true" aria-controls="c-requisiti">Requisiti</button></h2>
  <div class="co" id="c-requisiti">
    <div class="due alto">
      <div class="testo">
        <h3>Che cosa serve per installarlo</h3>
        <p class="grande">All'installazione pensiamo noi.</p>
        <p>Si può fare da remoto, se hai dimestichezza con gli strumenti di accesso remoto, oppure presso la tua sede. Tempi e costi dipendono dalla modalità: <a href="contatti.php">chiedici un preventivo</a>.</p>
      </div>
      <dl class="dati">
        <dt>Sistema operativo</dt><dd>Windows 10/11, Linux, macOS</dd>
        <dt>RAM</dt><dd>4 GB, consigliati 8 GB</dd>
        <dt>Disco</dt><dd>Almeno 10 GB liberi</dd>
        <dt>Schermo</dt><dd>Almeno 1366 × 768</dd>
        <dt>Database</dt><dd>PostgreSQL 15 o superiore</dd>
        <dt>Python</dt><dd>3.11 o superiore</dd>
        <dt>Interfaccia</dt><dd>Desktop nativa (PyQt6)</dd>
      </dl>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="demo"><button type="button" aria-expanded="true" aria-controls="c-demo">Demo</button></h2>
  <div class="co" id="c-demo">
    <div class="due alto">
      <div class="testo">
        <?php /* alt vuoto: il nome del prodotto e' gia' nel testo. */ ?>
        <img class="marchio" src="img/marchi/foliarium-logo.png" alt="" width="800" height="308" loading="lazy" decoding="async">
        <h3>Vedilo in 45 minuti</h3>
        <p class="grande">In videochiamata, gratis e senza installare nulla. Usiamo dati storici realistici della provincia di Savona, non dati di fantasia.</p>
        <ol class="passi mt-25">
          <li><div><h4>Ci scrivi</h4><p>Bastano due righe sulla tua situazione, qui o via email.</p></div></li>
          <li><div><h4>Scegliamo un orario</h4><p>Ti proponiamo 2 o 3 orari entro la settimana successiva.</p></div></li>
          <li><div><h4>Vedi Foliarium in azione</h4><p>Puoi fare tutte le domande che vuoi.</p></div></li>
          <li><div><h4>Ricevi un preventivo</h4><p>Se ti convince, lo prepariamo su misura entro 48 ore.</p></div></li>
        </ol>
      </div>
      <?php $provenienza = 'demo'; include 'modulo.php'; ?>
    </div>
  </div>
</section>

</div>

</main>

<?php include 'footer.php'; ?>

<script src="main.js"></script>
</body>
</html>
