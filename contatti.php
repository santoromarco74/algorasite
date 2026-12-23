<?php
$active = 'contatti';

// Categorie del modulo. La chiave serve ai collegamenti "A chi serve" della
// home (contatti.php?tipo=notaio), che aprono il modulo con la voce gia'
// scelta; nel database si salva il nome per esteso. Un valore fuori elenco
// non seleziona nulla. Lo stesso elenco di nomi sta in archivio.php.
$categorie = [
    'stato'        => 'Archivio di Stato',
    'comune'       => 'Archivio storico comunale',
    'notaio'       => 'Studio notarile',
    'genealogista' => 'Genealogista professionista',
    'fondazione'   => 'Fondazione culturale',
    'universita'   => 'Università / Centro di ricerca',
    'altro'        => 'Altro',
];
$scelta = $_GET['tipo'] ?? '';
?>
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
<meta name="theme-color" content="#3a0f33">
<link rel="stylesheet" href="style.css">
</head>
<body>

<a class="salta" href="#contenuto">Vai al contenuto</a>

<?php include 'nav.php'; ?>

<main id="contenuto">

<header class="testata melanzana" id="demo">
  <div class="w due">
    <div>
      <h1>Parliamo del tuo archivio</h1>
      <p class="grande">La demo di Foliarium è gratuita, dura 45 minuti e si fa in videochiamata, senza installare nulla. Usiamo un archivio dimostrativo con dati storici della provincia di Savona, più piccolo di quello in produzione.</p>
      <h2>Come funziona</h2>
      <ol class="tragitto">
        <li><h3>Ci scrivi</h3><p>Dal modulo o per email. Due righe sulla tua situazione bastano.</p></li>
        <li><h3>Concordiamo un orario</h3><p>Ti proponiamo 2 o 3 orari entro la settimana successiva.</p></li>
        <li><h3>45 minuti di demo</h3><p>Vedi Foliarium in funzione e fai tutte le domande che vuoi.</p></li>
        <li><h3>Preventivo</h3><p>Se ti convince, lo ricevi su misura entro 48 ore.</p></li>
      </ol>
    </div>

    <form class="modulo riquadro" action="invia-contatto.php" method="POST" id="contactForm">
      <div class="campo">
        <label for="nome">Nome e cognome</label>
        <input type="text" id="nome" name="nome" autocomplete="name" required>
      </div>
      <div class="campo">
        <label for="ente">Ente, studio o organizzazione</label>
        <input type="text" id="ente" name="ente" autocomplete="organization">
      </div>
      <div class="campo">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" required>
      </div>
      <div class="campo">
        <label for="tipo">Sei</label>
        <select id="tipo" name="tipo">
          <option value="">Seleziona una categoria</option>
          <?php foreach ($categorie as $chiave => $nome): ?>
          <option<?= $scelta === $chiave ? ' selected' : '' ?>><?= $nome ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="campo largo">
        <label for="messaggio">Di che cosa hai bisogno?</label>
        <textarea id="messaggio" name="messaggio" placeholder="Es: gestiamo l’archivio catastale di 15 comuni e vogliamo renderlo consultabile" required></textarea>
      </div>
      <div class="consenso largo">
        <input type="checkbox" id="consenso" name="consenso" value="1" required>
        <label for="consenso">Ho letto l’<a href="privacy.php">informativa privacy</a> e acconsento al trattamento dei miei dati personali per ricevere una risposta a questa richiesta.</label>
      </div>
      <div class="largo"><button type="submit" class="btn">Invia la richiesta</button></div>
      <p class="largo nota">Rispondiamo entro 24 ore lavorative, senza impegno.</p>
    </form>
  </div>
</header>

<section class="fascia" id="recapiti">
  <div class="w due">
    <h2>Rispondiamo di persona</h2>
    <dl class="recapiti">
      <div><dt>Email</dt><dd><a href="mailto:info@algorastudio.it">info@algorastudio.it</a></dd></div>
      <div><dt>Chi risponde</dt><dd>Marco Santoro, che ha scritto Foliarium. Nessun call center.</dd></div>
      <div><dt>Sede</dt><dd>Savona, Liguria</dd></div>
      <div><dt>Sito del prodotto</dt><dd><a href="https://foliarium.it" rel="noopener">foliarium.it</a></dd></div>
    </dl>
  </div>
</section>

<section class="fascia tinta" id="domande">
  <div class="w">
    <h2>Domande frequenti</h2>
    <div class="domande">
      <details><summary><h3>Quanto tempo ci vuole per installare Foliarium?</h3></summary><p>Da remoto circa 1 o 2 ore, in videochiamata, se usi già strumenti come TeamViewer o AnyDesk. In sede, tempi e costi si concordano nel preventivo in base alla distanza e alla complessità. In entrambi i casi installiamo e configuriamo tutto noi: non servono competenze tecniche.</p></details>
      <details><summary><h3>Funziona anche con archivi molto grandi?</h3></summary><p>Sì. Il database è PostgreSQL. L’archivio di Savona conta oltre 12.000 partite e 8.500 possessori, senza problemi di prestazioni; per archivi più grandi la configurazione del server si adatta in fase di installazione.</p></details>
      <details><summary><h3>Possiamo importare i dati che abbiamo già in Excel o CSV?</h3></summary><p>Sì. L’importazione da CSV è massiva e produce un report dettagliato degli errori. Excel, database proprietari e altri sistemi si valutano caso per caso nell’analisi preliminare, inclusa gratuitamente nel preventivo.</p></details>
      <details><summary><h3>Un ente pubblico può acquistare Foliarium?</h3></summary><p>Sì. Algora Studio emette fattura con partita IVA e può operare con gli strumenti di acquisto della Pubblica Amministrazione. Si applica lo split payment: l’IVA viene versata direttamente dall’ente all’Erario.</p></details>
      <details><summary><h3>Che cosa succede se avete problemi o chiudete?</h3></summary><p>Foliarium usa solo tecnologie open source (PostgreSQL, Python, PyQt6) e il codice non è criptato né legato a licenze proprietarie di terzi. In ogni momento puoi fare un backup completo del database e dell’applicazione. I dati restano tuoi.</p></details>
      <details><summary><h3>Si può personalizzare per esigenze specifiche?</h3></summary><p>Sì, con l’assistenza Premium o con un preventivo separato. Ogni personalizzazione viene valutata in base alla complessità e documentata.</p></details>
    </div>
  </div>
</section>

</main>

<?php include 'footer.php'; ?>
</body>
</html>
