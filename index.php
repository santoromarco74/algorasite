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
<h1 class="solo-lettori">Algora Studio</h1>

<div class="pila">

<section class="sk ap">
  <h2 id="studio"><button type="button" aria-expanded="true" aria-controls="c-studio">Studio</button></h2>
  <div class="co" id="c-studio">
    <div class="due">
      <div class="testo">
        <h3 class="titolone">Strumenti digitali per chi custodisce la conoscenza</h3>
        <p class="grande">Algora Studio progetta software per domini precisi, pensato per rispettare la complessità reale di ciò che gestisce. Il primo prodotto, Foliarium, è dedicato al catasto storico italiano.</p>
        <div class="azioni">
          <a href="foliarium.php" class="btn">Scopri Foliarium</a>
          <a href="caso-studio.php" class="btn btn-outline">Leggi il caso Savona</a>
        </div>
      </div>
      <div class="ventaglio" role="img" aria-label="Scheda di una partita catastale dell'archivio dimostrativo: partita 1001 di Savona, impianto 1870, intestatario Bruzzone Giovanni, attiva">
        <div></div>
        <div></div>
        <div>
          <p class="nome">Partita 1001</p>
          <dl class="dati">
            <dt>Comune</dt><dd>Savona</dd>
            <dt>Impianto</dt><dd>1870</dd>
            <dt>Intestatario</dt><dd>Bruzzone Giovanni</dd>
            <dt>Stato</dt><dd>attiva</dd>
          </dl>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="metodo"><button type="button" aria-expanded="true" aria-controls="c-metodo">Metodo</button></h2>
  <div class="co" id="c-metodo">
    <div>
      <div class="due alto blocco">
        <h3>Pochi domini, uno alla volta, bene</h3>
        <div class="testo">
          <p class="grande">Non siamo una software house generalista. Siamo uno studio piccolo che lavora in profondità, perché certi settori hanno regole e sfumature che nessun gestionale preconfezionato ha mai previsto.</p>
          <p>Partiamo da un problema reale, costruiamo una soluzione su misura e manteniamo un rapporto continuativo con chi la usa.</p>
        </div>
      </div>
      <div class="tre blocco">
        <div>
          <h4>Ascolto prima del codice</h4>
          <p>Prima di scrivere una riga passiamo tempo sul campo, con gli archivisti, a capire come funziona davvero il dominio.</p>
        </div>
        <div>
          <h4>Iterazioni brevi</h4>
          <p>Il cliente vede il prodotto mentre si costruisce. Niente sorprese alla consegna.</p>
        </div>
        <div>
          <h4>Rapporto continuativo</h4>
          <p>Ogni nuova versione nasce dai riscontri di chi usa il software ogni giorno.</p>
        </div>
      </div>
      <div class="azioni"><a href="chi-siamo.php#approccio" class="btn btn-outline">Il nostro approccio</a></div>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="foliarium"><button type="button" aria-expanded="true" aria-controls="c-foliarium">Foliarium</button></h2>
  <div class="co" id="c-foliarium">
    <div class="due">
      <div class="testo">
        <h3>Il catasto storico, in pochi secondi</h3>
        <p class="grande">Digitalizza, gestisce e rende consultabili gli archivi catastali storici italiani. È in uso all'Archivio di Stato di Savona dalla versione 1.0.</p>
        <div class="azioni">
          <a href="foliarium.php" class="btn">Apri Foliarium</a>
          <a href="foliarium.php#prezzi" class="btn btn-outline">Vedi i prezzi</a>
        </div>
        <p>È il nostro primo prodotto, non l'unico che faremo: <a href="chi-siamo.php#futuro">che cosa viene dopo</a>.</p>
      </div>
      <div class="vista">
        <img src="img/foliarium-ricerca-partite.png" alt="Foliarium: elenco delle partite e, in primo piano, la scheda della partita 3003 bis di Carcare" width="1917" height="1032" loading="lazy" decoding="async">
      </div>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="savona"><button type="button" aria-expanded="true" aria-controls="c-savona">Savona</button></h2>
  <div class="co" id="c-savona">
    <div class="due">
      <div class="testo">
        <blockquote>«In pochi secondi troviamo qualsiasi partita catastale. Quello che prima richiedeva ore di ricerca manuale oggi è immediato.»</blockquote>
        <p class="fonte">Archivio di Stato di Savona</p>
        <p>L'Archivio custodisce i registri catastali storici di tutta la provincia. Prima di Foliarium si consultavano solo a mano, volume per volume: ricostruire la storia di una singola proprietà poteva richiedere giorni.</p>
        <div class="azioni"><a href="caso-studio.php" class="btn">Leggi il caso studio</a></div>
      </div>
      <ul class="numeri">
        <li><strong>69</strong>comuni</li>
        <li><strong>12.000+</strong>partite</li>
        <li><strong>8.500+</strong>possessori</li>
        <li><strong>1830</strong>inizio della copertura</li>
      </ul>
    </div>
  </div>
</section>

<section class="sk">
  <h2 id="chi-siamo"><button type="button" aria-expanded="true" aria-controls="c-chi-siamo">Chi siamo</button></h2>
  <div class="co" id="c-chi-siamo">
    <div class="due">
      <div>
        <blockquote>«Nasce per colmare il vuoto tra la ricchezza del patrimonio storico italiano e la povertà degli strumenti digitali disponibili per gestirlo.»</blockquote>
        <p class="fonte">Marco Santoro, fondatore</p>
      </div>
      <div class="testo">
        <h3 class="piccolo">Parli con chi scrive il codice</h3>
        <p>Marco Santoro sviluppa applicazioni gestionali per enti pubblici e privati. Ha progettato e realizzato Foliarium su commissione dell'Archivio di Stato di Savona.</p>
        <p>Hai un archivio da digitalizzare? Che tu sia un archivio pubblico, uno studio notarile o un ente culturale, il primo passo è una conversazione.</p>
        <div class="azioni">
          <a href="contatti.php" class="btn">Scrivici</a>
          <a href="chi-siamo.php" class="btn btn-outline">Conosci lo studio</a>
        </div>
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
