<?php
/*
 * Informativa privacy.
 *
 * ─────────────────────────────────────────────────────────────────────
 * DA COMPILARE PRIMA DELLA PUBBLICAZIONE
 * I punti marcati nel testo con la classe .da-compilare contengono
 * segnaposto: vanno sostituiti con i dati reali del titolare. Sono resi
 * con uno stile evidente proprio per non passare inosservati.
 *
 *   1. Ragione sociale e forma giuridica del titolare
 *   2. Indirizzo completo della sede
 *
 * La partita IVA e' la stessa di footer.php: se cambia, va aggiornata in
 * entrambi i file.
 * ─────────────────────────────────────────────────────────────────────
 *
 * NOTA SUI COOKIE: le pagine pubbliche non impostano alcun cookie e non
 * effettuano richieste a domini terzi (i caratteri tipografici sono
 * ospitati localmente).
 *
 * Il caso previsto da questa nota si e' poi verificato: con l'area
 * riservata (archivio.php) e' arrivato il token anti-CSRF basato su
 * sessione PHP, e con esso il cookie tecnico PHPSESSID. Non richiede
 * consenso perche' e' strettamente necessario a un servizio richiesto
 * dall'utente, ma va dichiarato, ed e' dichiarato nella sezione "Cookie"
 * qui sotto. Viene impostato solo all'accesso al pannello: chi si limita a
 * consultare il sito non lo riceve.
 */

$active      = 'privacy';
$titolo      = 'Informativa privacy — Algora Studio';
$descrizione = 'Come Algora Studio tratta i dati personali raccolti tramite il modulo di contatto del sito.';
$percorso    = 'privacy.php';
?>
<!DOCTYPE html>
<html lang="it">
<head>
<?php include_once 'head.php'; ?>
<title><?= htmlspecialchars($titolo, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>

<a class="salta" href="#contenuto">Vai al contenuto</a>

<?php include_once 'nav.php'; ?>

<main id="contenuto">

<header class="testata">
  <div class="w">
  <h1>Informativa privacy</h1>
  <p class="grande">Questa pagina spiega quali dati personali raccogliamo attraverso il sito, perché li raccogliamo, per quanto tempo li conserviamo e quali diritti puoi esercitare. È redatta ai sensi degli articoli 13 e 14 del Regolamento (UE) 2016/679.</p>
  <p class="stacco">Ultimo aggiornamento: dicembre 2026</p>
  </div>
</header>

<section class="fascia filo">
  <div class="w con-sommario">
  <nav class="sommario" aria-label="Sezioni dell’informativa">
    <ol>
      <li><a href="#titolare">Titolare del trattamento</a></li>
      <li><a href="#dati">Quali dati raccogliamo</a></li>
      <li><a href="#finalita">Perché trattiamo i dati e su quale base giuridica</a></li>
      <li><a href="#conservazione">Per quanto tempo li conserviamo</a></li>
      <li><a href="#destinatari">A chi vengono comunicati</a></li>
      <li><a href="#cookie">Cookie e servizi di terze parti</a></li>
      <li><a href="#diritti">I tuoi diritti</a></li>
      <li><a href="#modifiche">Modifiche a questa informativa</a></li>
    </ol>
  </nav>
  <div class="documento">

    <h2 id="titolare">1. Titolare del trattamento</h2>
    <p>Il titolare del trattamento è <span class="da-compilare">[ragione sociale e forma giuridica]</span>, con sede in <span class="da-compilare">[indirizzo completo]</span>, Savona (Liguria), partita IVA 01925090092.</p>
    <p>Per qualsiasi questione relativa ai tuoi dati puoi scrivere a <a href="mailto:info@algorastudio.it">info@algorastudio.it</a>.</p>
    <p>Il titolare non ha nominato un Responsabile della protezione dei dati (DPO), non ricorrendone i presupposti previsti dall'articolo 37 del Regolamento.</p>

    <h2 id="dati">2. Quali dati raccogliamo</h2>
    <p>Il sito raccoglie dati personali in un solo punto: il modulo di contatto della pagina <a href="contatti.php">Contatti</a>. I dati sono quelli che inserisci tu:</p>
    <!-- Una tabella non si comprime sotto la larghezza minima del proprio
         contenuto: sotto i 390px sfonderebbe la pagina. Il contenitore la
         rende scorrevole, ed e' raggiungibile da tastiera (tabindex="0")
         perche' altrimenti chi non usa il mouse non potrebbe scorrerla. -->
    <section class="scorre" tabindex="0" aria-labelledby="tab-dati-cap">
    <h3 id="tab-dati-cap">Dati raccolti dal modulo di contatto</h3>
    <table aria-labelledby="tab-dati-cap">
      <thead>
        <tr><th scope="col">Dato</th><th scope="col">Obbligatorio</th><th scope="col">Perché lo chiediamo</th></tr>
      </thead>
      <tbody>
        <tr><td>Nome e cognome</td><td>Sì</td><td>Per rivolgerci a te nella risposta</td></tr>
        <tr><td>Indirizzo email</td><td>Sì</td><td>È il recapito a cui rispondiamo</td></tr>
        <tr><td>Messaggio</td><td>Sì</td><td>È la richiesta a cui dobbiamo rispondere</td></tr>
        <tr><td>Ente o organizzazione</td><td>No</td><td>Per capire il contesto della richiesta</td></tr>
        <tr><td>Categoria di appartenenza</td><td>No</td><td>Per capire il contesto della richiesta</td></tr>
      </tbody>
    </table>
    </section>
    <p>Al momento dell'invio registriamo anche la data e l'ora della richiesta e il fatto che tu abbia prestato il consenso a questa informativa. Una copia della richiesta ci arriva per email, così possiamo risponderti presto.</p>
    <p>Non raccogliamo categorie particolari di dati (articolo 9 del Regolamento) e non ti chiediamo di fornirne: ti preghiamo di non inserirne nel campo del messaggio.</p>

    <h2 id="finalita">3. Perché trattiamo i dati e su quale base giuridica</h2>
    <p>Trattiamo i dati per una sola finalità: <strong>rispondere alla richiesta che ci hai inviato</strong> ed eventualmente proseguire la conversazione che ne nasce, per esempio fissando una dimostrazione del prodotto o preparando un preventivo.</p>
    <p>La base giuridica è il <strong>consenso</strong> che presti spuntando l'apposita casella prima dell'invio (articolo 6, paragrafo 1, lettera a del Regolamento). Puoi revocarlo in qualsiasi momento scrivendo a <a href="mailto:info@algorastudio.it">info@algorastudio.it</a>: la revoca non pregiudica la liceità del trattamento svolto prima della revoca stessa.</p>
    <p>Non usiamo i tuoi dati per inviarti comunicazioni commerciali non richieste, non facciamo profilazione e non prendiamo decisioni automatizzate.</p>

    <h2 id="conservazione">4. Per quanto tempo li conserviamo</h2>
      <p>Conserviamo le richieste di contatto per <strong>24 mesi</strong> dall'ultimo scambio, dopodiché vengono cancellate dal database e dalla casella email che ne ha ricevuto copia. Se dalla richiesta nasce un rapporto contrattuale, i dati necessari alla sua gestione seguono i termini di conservazione previsti dalla normativa fiscale e civilistica.</p>

    <h2 id="destinatari">5. A chi vengono comunicati</h2>
    <p>I dati non vengono diffusi né ceduti a terzi per finalità commerciali. Possono essere trattati, per nostro conto e su nostra istruzione, dai soggetti che ci forniscono servizi tecnici, nominati responsabili del trattamento ai sensi dell'articolo 28 del Regolamento:</p>
    <ul>
      <li><strong>VHosting Solution s.r.l.</strong>, che ospita il sito e il database su cui le richieste vengono salvate;</li>
      <li><strong>VHosting Solution s.r.l.</strong>, attraverso cui passano l'avviso email della tua richiesta e la nostra risposta.</li>
    </ul>
    <p>Non trasferiamo dati personali fuori dallo Spazio economico europeo.</p>

    <h2 id="cookie">6. Cookie e servizi di terze parti</h2>
    <p><strong>Navigando su questo sito non ricevi alcun cookie.</strong> Le pagine non ne impostano di propri, non ne impostano di terze parti, non usano strumenti di analisi statistica né pulsanti di condivisione sui social network. Per questo non trovi alcun banner di consenso: non c'è nulla da consentire.</p>
    <p>Un'unica eccezione esiste e non ti riguarda: l'area riservata da cui il titolare gestisce le richieste ricevute imposta, al momento dell'accesso, un cookie tecnico di sessione (<code>PHPSESSID</code>) che serve soltanto a mantenere riconosciuto chi ha inserito la password. Viene cancellato alla chiusura del browser, non registra alcun comportamento e non viene mai impostato a chi si limita a consultare il sito. I cookie strettamente necessari a fornire un servizio richiesto dall'utente non richiedono consenso, ai sensi dell'articolo 122 del Codice in materia di protezione dei dati personali.</p>
    <p>Il sito non effettua inoltre alcuna richiesta a domini esterni. I caratteri tipografici usati nelle pagine sono ospitati sul server del sito stesso: navigando non comunichi il tuo indirizzo IP a nessun fornitore terzo.</p>
    <p>L'unico trattamento tecnico che avviene a tua insaputa è quello svolto dal server web, che registra nei propri file di log gli accessi ricevuti (indirizzo IP, data e ora, pagina richiesta) per finalità di sicurezza e diagnostica, secondo le impostazioni del fornitore di hosting.</p>
    <p>Solo chi prova a entrare nell'area riservata lascia una traccia in più: registriamo indirizzo IP, data, ora ed esito del tentativo, per riconoscere e bloccare gli accessi abusivi. La base giuridica è il legittimo interesse alla sicurezza del sito (articolo 6, paragrafo 1, lettera f del Regolamento). Questi dati si conservano 90 giorni e vengono cancellati al primo tentativo di accesso successivo.</p>

    <h2 id="diritti">7. I tuoi diritti</h2>
    <p>In relazione ai dati che ti riguardano puoi in ogni momento chiedere:</p>
    <ul>
      <li>di <strong>accedere</strong> ai dati e ottenerne una copia (articolo 15);</li>
      <li>di <strong>rettificarli</strong> se inesatti o incompleti (articolo 16);</li>
      <li>di <strong>cancellarli</strong> (articolo 17);</li>
      <li>di <strong>limitarne il trattamento</strong> (articolo 18);</li>
      <li>di <strong>riceverli</strong> in formato strutturato e leggibile da un dispositivo automatico (articolo 20);</li>
      <li>di <strong>revocare il consenso</strong> prestato, in qualsiasi momento.</li>
    </ul>
    <p>È sufficiente scrivere a <a href="mailto:info@algorastudio.it">info@algorastudio.it</a>. Rispondiamo entro un mese dalla richiesta.</p>
    <p>Se ritieni che il trattamento dei tuoi dati violi il Regolamento, hai diritto di proporre reclamo al <strong>Garante per la protezione dei dati personali</strong> (<a href="https://www.garanteprivacy.it" target="_blank" rel="noopener">garanteprivacy.it</a>) oppure di ricorrere all'autorità giudiziaria.</p>

    <h2 id="modifiche">8. Modifiche a questa informativa</h2>
    <p>Se cambieranno le modalità di trattamento, aggiorneremo questa pagina e ne modificheremo la data di ultimo aggiornamento indicata in apertura.</p>

  </div>
  </div>
</section>

</main>

<?php include_once 'footer.php'; ?>
</body>
</html>
