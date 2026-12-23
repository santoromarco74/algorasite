# RELAZIONE TECNICA DI PROGETTO

*Versione italiana — [English version ↓](#project-technical-report)*

**Corso:** Web and Multimedia Technologies (Laurea Magistrale)
**Docente:** Prof. Marco Porta — Università degli Studi di Pavia
**Studente:** Marco Santoro
**Progetto:** Algora Studio — sito istituzionale e piattaforma di contatto
**Anno Accademico:** 2025/2026

---

## 1. INTRODUZIONE E CONTESTO APPLICATIVO

Questa relazione descrive la progettazione e le scelte tecniche del sito web di **Algora Studio**, uno studio di sviluppo software specializzato in soluzioni verticali per il patrimonio culturale e la memoria storica documentale italiana (Archivi di Stato, archivi storici comunali, studi notarili, fondazioni).

Il prodotto attorno a cui ruota la comunicazione del sito è **Foliarium**, un gestionale sviluppato per l'Archivio di Stato di Savona per la digitalizzazione, la modellazione relazionale e la consultazione *fuzzy* degli archivi catastali storici (dal 1830 a oggi).

### Motivazione della scelta

La maggior parte dei siti per software house si appoggia a template generici o a CMS che frammentano il controllo sul codice. Realizzare un portale ad hoc risponde all'obiettivo di dimostrare che la programmazione web nativa (**HTML5, CSS3, JavaScript Vanilla, PHP e MySQL/MariaDB**) permette di ottenere:

1. un'estetica caratterizzata ("Schedario") coerente con il dominio trattato;
2. un carico di rete ridotto, con un solo foglio di stile e un solo file JavaScript;
3. conformità alla validazione W3C e alle regole di base di usabilità e accessibilità viste a lezione.

---

## 2. ARCHITETTURA DELL'INFORMAZIONE E MAPPATURA DEI FILE

Il sito si articola su **6 pagine di contenuto**, servite da PHP, più **1 script server-side** per la persistenza dei dati e **1 schermata di servizio** riservata a chi gestisce il sito. Le parti comuni sono estratte in tre **include PHP**: barra e piè di pagina, riusati ovunque, e il modulo di contatto, presente in due pagine.

| File | Ruolo |
| :--- | :--- |
| `index.php` | **Home.** Cinque cartelle: Studio, Metodo, Foliarium, Savona, Chi siamo. |
| `chi-siamo.php` | **Profilo dello studio.** Studio e fondatore, i tre valori, l'approccio, gli strumenti tecnologici, le prospettive future. |
| `foliarium.php` | **Scheda prodotto e demo.** Funzioni di Foliarium, filmato e schermate, licenze e assistenza, requisiti di sistema, richiesta di demo con guida in quattro passi e modulo. |
| `caso-studio.php` | **Caso studio Archivio di Stato di Savona.** Risultati quantitativi (69 comuni, 12.000+ partite, 8.500+ possessori), confronto "prima e dopo", fasi del progetto. |
| `contatti.php` | **Contatti.** Recapiti e modulo generico, ragioni per sceglierci, domande frequenti. |
| `privacy.php` | **Informativa privacy.** Dati raccolti, finalità, base giuridica, conservazione, diritti dell'interessato, sezione sui cookie. |
| `nav.php` | Include: barra di navigazione, generata da un array PHP che marca automaticamente la voce attiva. |
| `footer.php` | Include: piè di pagina comune a tutte le pagine. |
| `modulo.php` | Include: modulo di contatto, usato da `foliarium.php` e `contatti.php`. |
| `invia-contatto.php` | **Backend.** Riceve il POST del modulo, valida, inserisce nel database con istruzione preparata, restituisce la pagina di esito. |
| `archivio.php` | **Area riservata.** Schermata di servizio protetta da password: elenco delle richieste, inserimento manuale, modifica ed eliminazione (§5.7). |
| `config-db.esempio.php` | Modello dei parametri di connessione. Il file vero, `config-db.php`, non sta in repository: va creato copiando questo (§5.5). |
| `config-admin.php` | Impronta della password dell'area riservata, isolata come i parametri del database. |
| `crea_db.sql` | Script DDL di creazione di database e tabella. |
| `style.css` | Foglio di stile unico dell'intero sito (443 righe, ~22 KB). |
| `main.js` | Comportamenti client-side (117 righe). |
| `fonts/` | I due caratteri tipografici in formato WOFF2 (2 file, 47 KB), con le rispettive licenze OFL. |
| `img/` | Schermate del prodotto e fotogramma poster del filmato, con le istruzioni in `LEGGIMI.md`. |
| `video/` | Il filmato dimostrativo nelle due codifiche (§3.5). |

### 2.1 Perché PHP anche sulle pagine di contenuto

Le sei pagine di contenuto non contengono logica applicativa, ma hanno estensione `.php` per poter usare `include`:

```php
<?php $active = 'home'; ?>
...
<?php include 'nav.php'; ?>
```

Barra di navigazione e piè di pagina esistono così in **un'unica copia**. La voce di menu corrispondente alla pagina corrente viene evidenziata confrontando la variabile `$active` con le chiavi dell'array che descrive il menu:

```php
$navItems = [
  'home'      => ['href' => 'index.php',    'label' => 'Studio'],
  'chi-siamo' => ['href' => 'chi-siamo.php', 'label' => 'Chi siamo'],
  /* ... */
];
foreach ($navItems as $key => $item) {
  /* aria-current="page" quando $active === $key */
}
```

Senza include, una modifica al menu andrebbe replicata a mano sugli otto file che lo mostrano — le sei pagine di contenuto, la pagina di esito e l'area riservata — con il rischio concreto di disallineamenti.

---

## 3. FRONTEND: HTML5 SEMANTICO, CSS3 E DESIGN SYSTEM

### 3.1 Scrittura nativa e struttura semantica

Il codice è scritto interamente a mano, senza editor WYSIWYG e senza framework CSS (Bootstrap, Tailwind). Ogni pagina usa i tag strutturali di HTML5: `<nav>` per la navigazione, `<main>` per il contenuto principale, `<section>` per ogni cartella, `<article>` per l'informativa privacy, `<footer>` per la chiusura.

L'intero contenuto di ogni pagina è racchiuso in `<main id="contenuto">`: questo definisce il *landmark* principale e permette il funzionamento del collegamento di salto descritto in §6.

### 3.2 Design system "Schedario"

Ogni pagina è uno **schedario**: una pila di cartelle colorate con la linguetta, di cui una sola aperta. La metafora viene dal dominio, l'archivio, ma i colori sono pieni e contemporanei; il tocco classico resta nei titoli con le grazie. Ha sostituito nel dicembre 2026 il precedente impianto a fasce su fondo pergamena ("Archivio Caldo"). Il progetto è in `no_zip/progetto/`.

* **Colori:** fondo quasi nero (`--nero: #17130f`) e cartelle, nell'ordine, arancio `#ff6a3d`, giallo `#ffcb3d`, azzurro `#9ccfff`, rosa `#ffb7d5`, menta `#a8e0b0`; l'ultima è sempre bianca. Il colore dipende dalla posizione (`:nth-child`), non dal contenuto: aggiungere una cartella non richiede classi nuove.
* **Tipografia:** *Young Serif* per titoli e linguette, *Figtree* (a peso variabile) per il testo.

Palette, caratteri e misure ricorrenti sono **variabili CSS** in `:root`.

I due caratteri hanno licenza OFL e sono **ospitati sul sito**, in `fonts/`, nel solo subset `latin`: 47 KB in tutto. Caricarli da un servizio esterno comunicherebbe l'indirizzo IP di ogni visitatore a un dominio terzo. `font-display: swap` mostra subito il testo con il carattere di ripiego. Il sito non effettua **nessuna richiesta a domini esterni**: è la premessa di quanto descritto in §6.6.

I componenti dentro le cartelle hanno nomi che dicono come sono composti e si riusano in tutte le pagine: `.due`, `.tre`, `.quattro` per le colonne, `.righe` per gli elenchi da registro, `.dati` per le coppie etichetta e valore, `.numeri`, `.passi`, `.galleria`.

### 3.3 La pila di cartelle

Una cartella è una `<section class="sk">` che contiene un `<h2>` con la linguetta e il corpo:

```html
<section class="sk">
  <h2 id="prezzi"><button type="button" aria-expanded="true"
      aria-controls="c-prezzi">Prezzi</button></h2>
  <div class="co" id="c-prezzi"> ... </div>
</section>
```

Tre scelte la fanno funzionare:

1. **`display: contents` sulla `<section>`.** Linguette e corpi diventano figli diretti della pila, e su schermo largo le linguette chiuse possono usare `position: sticky; bottom: ...`: restano impilate in fondo alla finestra come in un cassetto, e si distendono quando si scorre fino a loro. Se la `<section>` generasse un riquadro, ogni linguetta sarebbe prigioniera della propria sezione.
2. **`hidden="until-found"` sui corpi chiusi.** Il testo resta nell'HTML, leggibile dai motori di ricerca, e la funzione "Trova nella pagina" del browser lo raggiunge e apre la cartella giusta (evento `beforematch`). Dove l'attributo non è supportato si ricade su `hidden`.
3. **Tutto aperto senza JavaScript.** L'HTML nasce con tutte le cartelle aperte; le regole che le chiudono stanno dentro `@media (scripting: enabled)`.

### 3.4 Comportamento responsive: impostazione mobile-first

Il foglio di stile è scritto **mobile-first**: le regole di base descrivono lo schermo stretto, e `@media (min-width: 961px)` introduce le colonne multiple e il cassetto di linguette in fondo. Poche soglie minori riguardano solo la barra e il piè di pagina.

Il margine di pagina, l'altezza della barra e quella delle linguette sono tre variabili ridichiarate una sola volta per lo schermo largo: tutte le distanze che ne dipendono si ricalcolano da sole.

Non esiste uno strato correttivo `max-width` che annulli il layout desktop. Gli unici `!important` sono i due del blocco `prefers-reduced-motion`, dove servono proprio a scavalcare qualunque animazione dichiarata altrove.

### 3.5 Contenuti multimediali: il filmato dimostrativo

La scheda prodotto ospita un filmato di un minuto e diciotto che mostra Foliarium in funzione: la schermata iniziale, l'elenco dei comuni, la scheda di una partita, l'albero delle variazioni, la ricerca, l'esportazione in CSV, Excel e PDF, e infine reportistica e statistiche. È l'unico contenuto temporale del sito, e le scelte che lo riguardano seguono lo stesso criterio del resto del progetto.

**Ospitato in proprio, non incorporato.** Un `<iframe>` di YouTube o Vimeo avrebbe risolto il problema in una riga, al prezzo di reintrodurre in pagina un dominio terzo che riceve l'indirizzo IP di ogni visitatore e imposta cookie — esattamente ciò che §3.2 ha eliminato con i caratteri tipografici e su cui poggia §6.6. Il filmato sta quindi in `video/`, servito dallo stesso dominio del resto del sito, e nulla cambia nell'informativa privacy.

**Due codifiche, per una ragione misurata.** Il file è servito in H.264 (1,6 MB) e in VP9 (1,5 MB). La differenza di peso è trascurabile e da sola non giustificherebbe due file; la ragione è un'altra, emersa provando: il browser usato per le verifiche automatiche è una build di Chromium **senza codec proprietari**, e dell'H.264 non sa che farsene. È esattamente la situazione che il secondo formato esiste per coprire. L'ordine dei `<source>` mette il WebM per primo, perché il browser prende il primo che sa riprodurre.

**Il preload: `none`, non `metadata`.** La scelta di partenza era `preload="metadata"`, che in teoria fa scaricare la sola intestazione del file. Il registro degli accessi di Apache dice altro:

| Attributo | Richieste al filmato al caricamento | Byte inviati dal server |
| :--- | :--- | :--- |
| `preload="metadata"` | 1 | 1.518.502 (il file intero) |
| `preload="none"` | 0 | 0 |

Per leggere la durata il browser chiede `Range: bytes=0-`, e il server gli spedisce tutto. Un megabyte e mezzo scaricato da chi il filmato non lo guarda è un megabyte e mezzo sprecato, e su hosting condiviso è banda che si paga. Con `preload="none"` si carica il solo fotogramma poster (67 KB) e il file arriva al primo clic su *Riproduci*. Il prezzo è che la durata totale compare solo dopo l'avvio: per questo è scritta nella didascalia.

La scheda prodotto pesa così **236 KB** al caricamento, contro i 98 KB di una pagina senza immagini: il filmato non incide finché non lo si chiede.

**Accessibilità.** I controlli sono quelli nativi di `<video controls>`, per la stessa ragione per cui le linguette sono `<button>` e non `<div>` (§6.1): sono già nell'ordine di tabulazione, rispondono a `Barra spaziatrice` e alle frecce, e vengono annunciati correttamente senza una riga di JavaScript. Il filmato è muto, quindi il criterio sui sottotitoli (WCAG 1.2.2) non si applica; si applica però quello sull'alternativa al contenuto temporale (1.2.1), risolto con una descrizione passo per passo dentro un elemento `<details>` nella didascalia — apribile da tastiera e senza JavaScript, e utile anche a chi la pagina la legge soltanto. Non c'è autoplay né loop, `width` e `height` sono dichiarati contro lo slittamento del layout, e il poster evita il rettangolo nero.

**Il taglio.** La registrazione originale durava 84 secondi e nei suoi ultimi istanti passava dalla schermata delle statistiche a quella di gestione degli utenti, dove è leggibile un indirizzo email personale. Il filmato pubblicato si ferma a 78,2 secondi: chiude sui grafici, che è anche un finale migliore, e non pubblica un recapito privato su una pagina indicizzabile.

---

## 4. CLIENT-SIDE: JAVASCRIPT VANILLA

`main.js` contiene due comportamenti, scritti in JavaScript ES6+ senza librerie.

* **Menu di navigazione (mobile).** Il pulsante apre e chiude l'elenco dei collegamenti, aggiornando `aria-expanded`; il tasto `Esc` chiude il menu e riporta il focus sul pulsante.
* **Schedario.** Apre una cartella e chiude le altre, mettendo in pausa un eventuale filmato. Ogni cartella ha un proprio indirizzo (`foliarium.php#prezzi`), scritto con `history.pushState`: si può condividere, e il tasto Indietro torna alla cartella precedente. I vecchi collegamenti a `contatti.php#demo` vengono rimandati a `foliarium.php#demo`. In stampa si aprono tutte.

Le domande frequenti non richiedono JavaScript: sono elementi `<details>` nativi, e l'attributo `name` in comune fa sì che se ne apra una per volta.

---

## 5. SERVER-SIDE E PERSISTENZA DATI

### 5.1 Architettura

Un modulo che invii una email via `mailto:` o simuli l'invio in JavaScript non garantisce né persistenza né tracciabilità. Il progetto adotta quindi l'architettura a tre livelli **Client (HTML/CSS/JS) → Application server (PHP 8) → Database server (MySQL/MariaDB)**.

### 5.2 Base di dati (`algorast_db`)

```sql
CREATE DATABASE IF NOT EXISTS algorast_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE algorast_db;

CREATE TABLE IF NOT EXISTS contatti (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    nome             VARCHAR(100) NOT NULL,
    ente             VARCHAR(100),
    email            VARCHAR(100) NOT NULL,
    tipo             VARCHAR(50),
    messaggio        TEXT         NOT NULL,
    consenso_privacy TINYINT(1)   NOT NULL DEFAULT 0,
    data_consenso    DATETIME     DEFAULT NULL,
    data_invio       DATETIME     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
```

Le colonne `consenso_privacy` e `data_consenso` sono state aggiunte in un secondo momento, dopo la prima messa in produzione della tabella; su un'installazione preesistente `CREATE TABLE IF NOT EXISTS` non le aggiunge da solo, quindi `crea_db.sql` prevede anche l'`ALTER TABLE` corrispondente da eseguire una tantum.

La codifica `utf8mb4` copre l'intero repertorio Unicode, inclusi i caratteri accentati e i segni tipografici usati nei nomi di enti e località.

### 5.3 Flusso di elaborazione

1. **Verifica del metodo HTTP.** Una richiesta che non sia `POST` (tipicamente l'apertura diretta dell'URL) non ha dati da elaborare: lo script risponde con un redirect `303 See Other` verso `contatti.php`, invece di mostrare una pagina di errore priva di significato. Se invece l'invio non riesce, il campo nascosto `provenienza` permette di tornare al modulo da cui si è partiti: viene confrontato con un valore noto e non è mai usato come indirizzo.
2. **Validazione.** `trim()` sui campi, controllo dei campi obbligatori, `filter_var($email, FILTER_VALIDATE_EMAIL)` per la correttezza formale dell'indirizzo. Messaggi di errore distinti per campi mancanti e per email non valida.
3. **Inserimento con istruzione preparata.**

```php
$stmt = $conn->prepare(
    'INSERT INTO contatti (nome, ente, email, tipo, messaggio,
                           consenso_privacy, data_consenso)
     VALUES (?, ?, ?, ?, ?, 1, NOW())'
);
$stmt->bind_param('sssss', $nome, $ente, $email, $tipo, $messaggio);
$stmt->execute();
```

   I segnaposto `?` e il binding separato dei parametri tengono distinti comandi SQL e dati forniti dall'utente: il contenuto dei campi non può essere reinterpretato come istruzione. Un invio con `nome = "Rossi'); DROP TABLE contatti; --"` viene memorizzato come stringa letterale e la tabella resta intatta.
4. **Pagina di esito.** In base all'esito lo script produce una pagina di conferma personalizzata o una scheda di errore, entrambe con la navigazione, il piè di pagina e il foglio di stile del resto del sito.

### 5.4 Escaping: una sola volta, in uscita

I dati vengono salvati nel database **così come l'utente li ha scritti**, e `htmlspecialchars()` viene applicato soltanto al momento di stamparli nella pagina.

Applicare l'escaping anche in ingresso — errore frequente, perché sembra "più sicuro" — produce una doppia codifica: un cognome come `Sant'Angelo` verrebbe memorizzato come `Sant&#039;Angelo` e ristampato a video come `Sant&amp;#039;Angelo`. Il database si riempirebbe di entità HTML al posto dei caratteri reali, rendendo inutilizzabili i dati per qualsiasi uso diverso dalla pagina web (esportazioni, email, ricerche). La protezione dalle *SQL injection* è affidata all'istruzione preparata, non all'escaping HTML, che serve a un problema diverso (*Cross-Site Scripting*, in uscita).

### 5.5 Gestione degli errori e credenziali

I parametri di connessione stanno in `config-db.php`, separati dalla logica. L'ambiente locale è stato inoltre configurato con **lo stesso nome di database, lo stesso utente e la stessa password** dell'hosting: il file è quindi identico nei due ambienti, e la pubblicazione non richiede di modificarlo affatto.

È una precauzione contro l'errore più banale del passaggio in produzione, che non è sbagliare le credenziali ma dimenticarsene: si carica il sito, si lascia il file con i valori locali e il modulo di contatto smette di scrivere: oppure, più insidioso, si aggiorna il file sull'hosting e alla successiva sincronizzazione lo si sovrascrive con la copia locale. Se il file non deve cambiare, nessuna delle due cose può accadere. Il prezzo è dover tenere anche in locale credenziali non banali, invece dell'utente `root` senza password che gli ambienti di sviluppo propongono come impostazione predefinita — il che, per inciso, è comunque una buona abitudine.

Proprio per questo il file vero è **escluso dal versionamento**: ora è l'unico punto in cui compare in chiaro una password che vale anche in produzione, e unificare le credenziali ha reso la precauzione più stringente, non meno. In repository sta al suo posto `config-db.esempio.php`, con la stessa struttura e valori segnaposto; dopo un `git clone` si copia in `config-db.php` e si riempie.

È un fastidio di trenta secondi la prima volta, e in cambio la password non entra in nessun commit. Vale la pena raccontarlo per esperienza diretta, perché in questo progetto è andata storta prima di andare bene: le credenziali erano finite in un commit prima che il `.gitignore` esistesse, e da lì non se ne vanno più. Togliere il file dal versionamento protegge i commit futuri, non quelli passati: la stringa resta leggibile nella storia, in ogni copia del repository.

Il caso è però istruttivo anche per il verso opposto, e liquidarlo come "credenziale esposta, quindi compromessa" sarebbe un'analisi pigra. Che cosa può farne, chi la legge? Quella password apre un solo database, non è riutilizzata altrove e — come quasi sempre sull'hosting condiviso — il server MySQL accetta connessioni **soltanto da `localhost`**: per usarla bisogna già essere dentro la macchina, e chi è dentro la macchina può leggere `config-db.php` direttamente, senza bisogno di cercarla su GitHub. Ciò che resta davvero esposto sono il nome del database e quello dell'utente, cioè informazione di ricognizione.

La conclusione utile non è quindi un allarme ma una regola di lettura: il danno di una credenziale finita in un commit si misura su tre domande — se apre altro, se è raggiungibile dall'esterno, se il repository è pubblico. Qui le prime due rispondono di no, la terza di sì. Quando anche una sola delle prime due rispondesse di sì, l'unico rimedio effettivo non sarebbe togliere il file dai commit ma **cambiare la password**.

Poiché `config-db.php` può ora mancare, gli script che lo leggono lo verificano prima di richiederlo: senza il controllo, un `require` su un file assente fermerebbe l'esecuzione e all'utente resterebbe una pagina bianca, mentre così ricade nello stesso messaggio generico previsto per il database irraggiungibile.

A partire da PHP 8.1 l'estensione `mysqli` segnala gli errori **sollevando eccezioni** anziché valorizzando `connect_error`. Un controllo scritto nella forma tradizionale `if ($conn->connect_error)` non verrebbe quindi mai eseguito, e un database irraggiungibile produrrebbe una traccia di stack contenente host, utente e percorso del file. La connessione è perciò racchiusa in un `try/catch`: all'utente arriva un messaggio generico, il dettaglio tecnico finisce nel log del server tramite `error_log()`.

### 5.6 Consenso al trattamento

Il modulo raccoglie dati personali e li scrive in un database: la base giuridica su cui poggia il trattamento è il consenso dell'interessato. Prima del pulsante di invio è quindi presente una casella obbligatoria che rimanda all'informativa:

```html
<div class="form-consenso">
  <input type="checkbox" id="consenso" name="consenso" value="1" required>
  <label for="consenso">Ho letto l'<a href="privacy.php">informativa
    privacy</a> e acconsento al trattamento dei miei dati personali
    per ricevere una risposta a questa richiesta.</label>
</div>
```

L'attributo `required` fa segnalare l'omissione dal browser, ma il controllo che conta è quello lato server, perché la validazione client si aggira banalmente:

```php
$consenso = isset($_POST['consenso']) && $_POST['consenso'] === '1';
```

Senza consenso lo script non esegue alcun inserimento e restituisce un messaggio di errore specifico. Quando invece il consenso c'è, non viene registrato soltanto il fatto che la casella fosse spuntata: l'articolo 7 del Regolamento richiede di poter **dimostrare** che il consenso è stato prestato, quindi la tabella conserva anche il momento in cui è avvenuto, nelle colonne `consenso_privacy` e `data_consenso`.

### 5.7 Area riservata: le altre tre operazioni sull'archivio

Il flusso descritto fin qui esegue **una sola** delle quattro operazioni fondamentali su una tabella: l'inserimento. Lettura, modifica ed eliminazione restavano possibili soltanto da phpMyAdmin, cioè dal pannello di amministrazione del DBMS. È un limite pratico e insieme giuridico: la sezione 4 dell'informativa promette che le richieste vengono cancellate al termine del periodo di conservazione, e gli articoli 16 e 17 del Regolamento riconoscono all'interessato il diritto di ottenere rettifica e cancellazione dei propri dati. Una promessa che si può mantenere solo aprendo il pannello del database è una promessa fragile.

`archivio.php` completa il quadro con una schermata di servizio protetta da password, raggiungibile da un collegamento nel piè di pagina, accanto a quelli dell'informativa privacy e della sezione cookie.

Il collegamento è stato per un certo tempo anche una voce della barra di navigazione, ed è stato tolto. La ragione principale non è di sicurezza ma di architettura dell'informazione: il menu è rivolto a chi visita il sito, mentre l'area riservata ha un utente solo, che sa già dove si trova. Una voce di menu per una persona sola è rumore per tutte le altre, e sottrae spazio alle quattro voci che i visitatori cercano davvero.

Va detto con chiarezza che **non annunciarla non è una misura di sicurezza**: la protezione è la password confrontata con la sua impronta, il token anti-CSRF e la sessione descritti in questa sezione, e resterebbe identica se l'indirizzo comparisse in prima pagina. Confondere la discrezione con la protezione — la cosiddetta *sicurezza per segretezza* — è un errore concettuale, non una scelta di progetto.

Ridurre la visibilità ha però un effetto reale e misurabile su un archivio esposto in rete: meno indirizzi noti significano meno tentativi automatici da parte dei programmi che scandagliano i siti alla ricerca di pannelli di amministrazione. È la stessa considerazione che porta al `<meta name="robots" content="noindex, nofollow">` citato più avanti: le due decisioni sono la stessa decisione presa due volte, in due punti diversi. Le quattro operazioni si distribuiscono così:

| Operazione | Istruzione SQL | Come viene richiesta |
| :--- | :--- | :--- |
| Lettura (*Read*) | `SELECT` | `GET archivio.php` |
| Inserimento (*Create*) | `INSERT` | `POST` con `azione=crea` |
| Modifica (*Update*) | `UPDATE` | `POST` con `azione=aggiorna` |
| Eliminazione (*Delete*) | `DELETE` | `POST` con `azione=elimina` |

#### Un solo file, tre viste

Elenco, modifica e conferma di eliminazione sono rami della stessa pagina, non file distinti: la sequenza **richiesta → azione → risposta** resta leggibile dall'alto in basso, come in `invia-contatto.php`. In testa allo script stanno le azioni che scrivono, subito sotto le interrogazioni di lettura, e solo in fondo il markup. Nessuna riga di HTML viene prodotta prima che si sappia come è andata l'operazione: è la condizione perché il redirect del punto successivo possa funzionare, dato che le intestazioni HTTP vanno inviate prima del corpo della risposta.

#### Le scritture viaggiano solo in POST

Un collegamento in `GET` viene seguito dai crawler dei motori di ricerca e ripetuto dal tasto "aggiorna" del browser: affidare a un `GET` la cancellazione di una riga significa consegnare l'archivio al primo indicizzatore che passa. Nella schermata i collegamenti "Modifica" ed "Elimina" sono effettivamente `GET`, ma non toccano nulla: aprono soltanto la vista corrispondente. Tutto ciò che scrive è un `POST`.

#### Post/Redirect/Get

Dopo ogni scrittura lo script non produce direttamente una pagina, ma risponde con un redirect `303 See Other` verso sé stesso. Ricaricare la pagina di esito ripete quindi una lettura, non l'inserimento o l'eliminazione appena eseguiti — il classico problema del modulo inviato due volte per un `F5` di troppo. Il messaggio di esito e, in caso di errore di validazione, i valori digitati vengono trasportati **in sessione** e non nella *querystring*: un messaggio ripreso dall'URL sarebbe testo di provenienza esterna stampato in pagina, cioè esattamente ciò che si evita in §5.4.

#### Token anti-CSRF

Il cookie di sessione viene allegato dal browser a **qualsiasi** richiesta diretta al sito, anche a quella partita da una pagina ostile aperta in un'altra scheda. Senza contromisure, un modulo nascosto su un sito di terzi potrebbe inviare a `archivio.php` un `POST` di eliminazione, e il server lo eseguirebbe come se fosse legittimo. La contromisura è un valore casuale noto soltanto alla sessione, ricopiato in ogni modulo della pagina e verificato a ogni scrittura:

```php
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
/* ... a ogni operazione che scrive ... */
if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    /* richiesta respinta */
}
```

Una pagina di terzi non può leggere quel valore, quindi non può costruire una richiesta valida. Il confronto usa `hash_equals()` e non l'operatore `===` perché il primo non si ferma al primo carattere diverso: il tempo di risposta non lascia intuire quanto ci si è avvicinati al token.

#### Autenticazione

Il file `config-admin.php` non contiene la password ma la sua **impronta** calcolata con `password_hash()`, isolata dalla logica applicativa come i parametri del database:

```php
if (password_verify($_POST['password'] ?? '', $cfgAdmin['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['archivio_admin'] = true;
}
```

L'algoritmo bcrypt è lento per costruzione e applica un *sale* diverso a ogni chiamata: due impronte della stessa password sono diverse fra loro e non sono confrontabili con una tabella precalcolata. `session_regenerate_id(true)` sostituisce l'identificativo di sessione nel momento in cui cambiano i privilegi, così un identificativo eventualmente imposto prima dell'accesso non vale più nulla (*session fixation*). Il messaggio di errore è unico e generico: a un estraneo non si conferma mai quale metà della credenziale ha indovinato.

I limiti dell'impostazione sono dichiarati nel commento in testa al file: una password unica condivisa è sufficiente per un pannello dimostrativo su una singola postazione, mentre un archivio in produzione richiederebbe utenze nominali, HTTPS obbligatorio, limitazione dei tentativi di accesso e registro degli accessi.

#### La conferma di eliminazione è una pagina, non una finestra di dialogo

Un `confirm()` JavaScript sparirebbe con lo script disattivato, lasciando un pulsante che cancella al primo clic. La conferma è quindi una vista a sé, raggiunta in `GET`, che mostra per esteso il dato in procinto di sparire — nome, indirizzo, data e testo integrale del messaggio — e contiene il solo modulo `POST` che esegue davvero l'eliminazione. Funziona senza JavaScript e dà modo di accorgersi di aver scelto la riga sbagliata.

#### La data del consenso non si riscrive a ogni salvataggio

Se la modifica sovrascrivesse `data_consenso` con `NOW()` a ogni salvataggio, la prova richiesta dall'articolo 7 del Regolamento (§5.6) diventerebbe la data dell'ultima correzione di un refuso, non il momento in cui il consenso è stato prestato. La colonna viene perciò valorizzata solo alla prima spunta e azzerata in caso di revoca:

```sql
UPDATE contatti
   SET nome = ?, ente = ?, email = ?, tipo = ?, messaggio = ?,
       consenso_privacy = ?,
       data_consenso = IF(? = 1, COALESCE(data_consenso, NOW()), NULL)
 WHERE id = ?
```

#### Continuità con il resto del progetto

Ogni interrogazione passa da un'istruzione preparata e ogni dato stampato a video passa da `htmlspecialchars()`: le stesse due regole di §5.3 e §5.4, applicate qui a un numero molto maggiore di valori in uscita. La schermata riusa i componenti già definiti nel foglio di stile e, su schermo stretto, la tabella non si comprime ma scorre orizzontalmente dentro un contenitore dichiarato `role="region"` e focalizzabile da tastiera, che si può quindi scorrere anche senza mouse; il messaggio di esito è marcato `role="status"`, perché venga annunciato dai lettori di schermo senza sottrarre il focus. La pagina porta infine `<meta name="robots" content="noindex, nofollow">`: una schermata di servizio non ha ragione di comparire nei motori di ricerca.

---

## 6. USABILITÀ E ACCESSIBILITÀ

L'accessibilità è stata trattata come requisito di progetto e non come rifinitura finale. Le verifiche sono state condotte con il **W3C Nu Markup Validation Service** per la correttezza formale e con **axe-core** (motore di analisi automatica delle regole WCAG) per il comportamento, su tutte le pagine e su due larghezze di viewport (1440 px e 390 px).

### 6.1 Comandi interattivi azionabili da tastiera

Linguette e menu sono **`<button type="button">` nativi**: già nell'ordine di tabulazione, rispondono a `Invio` e `Barra spaziatrice` senza codice aggiuntivo e vengono annunciati correttamente. `aria-expanded` espone lo stato e `aria-controls` collega il comando al blocco che governa. Ogni linguetta è dentro un `<h2>`, così che la pila sia percorribile anche per intestazioni. Le domande frequenti usano `<details>` e `<summary>`, che hanno le stesse proprietà.

Il contenuto di una cartella chiusa non è raggiungibile con `Tab` né letto dagli screen reader, coerentemente con `aria-expanded="false"`.

### 6.2 Contrasto cromatico

Il testo è quasi nero su tutte le cartelle. Il criterio WCAG 2.1 AA richiede 4,5:1:

| Fondo | Rapporto con `#17130f` |
| :--- | :--- |
| Arancio `#ff6a3d` | 6,49:1 |
| Azzurro `#9ccfff` | 11,25:1 |
| Rosa `#ffb7d5` | 11,43:1 |
| Giallo `#ffcb3d` | 12,20:1 |
| Menta `#a8e0b0` | 12,28:1 |
| Bianco | 18,48:1 |

Su bianco, il rosso degli errori raggiunge 7,57:1 e il verde delle conferme 9,11:1.

### 6.3 Struttura, landmark e collegamento di salto

Il contenuto di ogni pagina è racchiuso in `<main id="contenuto">`; con `<nav>` e `<footer>` nessuna porzione di pagina resta fuori da un landmark. La prima tabulazione incontra un **collegamento di salto** al contenuto, visibile solo quando riceve il focus.

La gerarchia delle intestazioni non salta livelli: un `<h1>`, un `<h2>` per cartella, `<h3>` e `<h4>` all'interno. L'`<h1>` delle pagine a cartelle sta **fuori dalla pila** ed è nascosto alla vista: nella prima stesura era dentro la prima cartella, e aprendone un'altra la pagina restava senza titolo principale per chi usa uno screen reader. Lo ha segnalato axe-core, eseguito con ogni cartella aperta a turno.

### 6.4 Focus, movimento e modulo

* **Focus visibile.** Una regola `:focus-visible` unica applica un contorno scuro, giallo sui fondi neri. `scroll-padding` evita che la barra in alto o le linguette in fondo coprano l'elemento attivo.
* **Movimento.** Con `prefers-reduced-motion: reduce` animazioni e transizioni sono disattivate.
* **Modulo.** Le etichette sono associate ai campi tramite `for`/`id`, i campi facoltativi sono indicati a parole e `autocomplete` permette al browser di compilare quelli noti.

### 6.5 Validazione W3C

Tutte le pagine, compresi l'area riservata e l'esito dell'invio, e il foglio di stile sono stati controllati con il Nu Html Checker eseguito in locale, **senza errori**. I due distintivi nel piè di pagina rimandano ai validatori in linea; se una modifica futura non passasse più la validazione, vanno tolti.

### 6.6 Nessun cookie e nessun terzo

Le pagine pubbliche non impostano cookie — né propri né di terze parti — non usano strumenti di analisi statistica e, una volta ospitati localmente i caratteri tipografici (§3.2), non effettuano alcuna richiesta a domini esterni. Di conseguenza **non è necessario alcun banner di consenso ai cookie**: non c'è nulla da consentire.

L'unica eccezione è l'area riservata (§5.7): l'accesso apre una sessione PHP, e con essa il cookie tecnico `PHPSESSID`, senza il quale il pannello non avrebbe modo di riconoscere chi ha effettuato l'accesso da una richiesta alla successiva. È un cookie di sessione strettamente necessario a un servizio richiesto dall'utente, e come tale esente dal consenso ai sensi dell'articolo 122 del Codice privacy; per di più riguarda soltanto chi gestisce il sito, non chi lo visita. Va comunque dichiarato: un'eccezione taciuta vale quanto un banner mancante, ed è la ragione per cui questa relazione afferma "le pagine pubbliche" e non "il sito".

È una scelta che vale la pena rendere esplicita, perché il banner è oggi la principale fonte di attrito nella navigazione, e nella grande maggioranza dei siti serve a giustificare trattamenti che il sito potrebbe semplicemente non fare. Qui l'ordine è stato invertito: prima si è eliminato il trattamento, poi è venuto a mancare il motivo del banner.

L'informativa in `privacy.php` documenta comunque la situazione, perché l'assenza di cookie va dichiarata quanto la loro presenza, e descrive l'unico trattamento che l'utente non può evitare: la registrazione degli accessi nei file di log del server web.

---

## 7. INSTALLAZIONE E COLLAUDO IN LOCALE

1. Avviare i moduli **Apache** e **MySQL/MariaDB** del proprio ambiente locale (XAMPP, MAMP o WAMP).
2. Copiare la cartella del progetto nella directory servita dal server (per esempio `C:\xampp\htdocs\algora_site` oppure `C:\wamp64\www\algora_site`).
3. Aprire **phpMyAdmin** (`http://localhost/phpmyadmin`) ed eseguire lo script `crea_db.sql`, che crea il database `algorast_db` e la tabella `contatti`.
4. Copiare `config-db.esempio.php` in `config-db.php` e riempirlo: il file vero non sta in repository (§5.5). Il progetto usa un utente MySQL dedicato (`algorast_user`) con privilegi limitati al database `algorast_db`, invece dell'utente `root` predefinito di XAMPP/MAMP/WAMP: se l'utente non esiste ancora va creato e associato al database, altrimenti l'inserimento dei contatti fallisce con un errore di accesso. Le credenziali sono deliberatamente le stesse dell'hosting, per la ragione spiegata in §5.5: così il file non va toccato al momento della pubblicazione.
5. Aprire `http://localhost/algora_site/index.php`.
6. Per collaudare la parte server-side, aprire `http://localhost/algora_site/contatti.php`, compilare il modulo e inviarlo. Va verificato che compaia la pagina di conferma e che la riga sia presente nella tabella `contatti`.
7. Per collaudare l'area riservata (§5.7), aprire `http://localhost/algora_site/archivio.php` — o seguire il collegamento "Area riservata" nel piè di pagina — ed entrare con la password dimostrativa `algora2025`. Per sostituirla si rigenera l'impronta da riga di comando e si aggiorna `config-admin.php`:

```
php -r 'echo password_hash("nuova-password", PASSWORD_DEFAULT), "\n";'
```

### 7.1 Casi di prova eseguiti

| Caso | Esito atteso | Esito |
| :--- | :--- | :--- |
| Invio corretto, con consenso | Pagina di conferma, riga inserita | Superato |
| Invio senza consenso al trattamento | Errore specifico, **nessun inserimento** | Superato |
| Consenso falsificato (valore diverso da quello atteso) | Errore specifico, nessun inserimento | Superato |
| Nome con apostrofo e `&` (`Sant'Angelo & C.`) | Caratteri corretti a video **e** nel database | Superato |
| Email formalmente non valida | Messaggio di errore specifico, nessun inserimento | Superato |
| Campi obbligatori vuoti | Messaggio di errore specifico, nessun inserimento | Superato |
| Apertura diretta di `invia-contatto.php` via URL | Redirect `303` al modulo | Superato |
| Stringa di SQL injection nel campo nome | Memorizzata come testo, tabella intatta | Superato |
| Database irraggiungibile | Messaggio generico all'utente, dettaglio nel log, nessun dato tecnico esposto | Superato |
| Area riservata: password errata | Messaggio generico, nessun accesso | Superato |
| Area riservata: `POST` di eliminazione senza sessione valida | Richiesta respinta, riga intatta | Superato |
| Area riservata: `POST` privo di token anti-CSRF | Richiesta respinta, riga intatta | Superato |
| Modifica con email non valida | Errore specifico, valori digitati riproposti nel modulo, nessuna scrittura | Superato |
| Doppio salvataggio con consenso già presente | `data_consenso` invariata | Superato |
| Revoca del consenso in modifica | `consenso_privacy` a `0` e `data_consenso` azzerata | Superato |
| Eliminazione di un numero inesistente | Messaggio specifico, nessuna riga toccata | Superato |
| Nome contenente `<b>` e apostrofo, mostrato in elenco | Stampato come testo, non interpretato dal browser | Superato |
| Caricamento della scheda prodotto con `preload="none"` | Nessuna richiesta al filmato nel registro del server | Superato |
| Riproduzione dopo il clic | Il filmato parte, durata 78,2 s letta correttamente, nessun errore | Superato |
| Richiesta del filmato con intestazione `Range` | `206 Partial Content`, quindi barra di avanzamento funzionante | Superato |
| Browser privo di codec proprietari | Ricade sul WebM e riproduce | Superato |
| Tasti Indietro e Avanti fra le cartelle | Si riapre la cartella corrispondente | Superato |
| Collegamento al vecchio `contatti.php#demo` | Si apre il modulo in `foliarium.php#demo` | Superato |
| Pagine con JavaScript disattivato | Tutte le cartelle e il menu aperti | Superato |
| Invio non riuscito, dai due moduli | Ritorno al modulo di partenza; un valore estraneo viene ignorato | Superato |

### 7.2 Verifica del nuovo layout

Ogni cartella di ogni pagina è stata aperta e fotografata a `360`, `390`, `1024` e `1440` px: nessuno scorrimento orizzontale, nessun elemento oltre il bordo, nessun errore JavaScript, nessuna richiesta a domini esterni. L'assenza di scorrimento orizzontale è stata verificata da `320` a `1920` px. axe-core, eseguito con ciascuna cartella aperta a `390` e `1440` px, non rileva violazioni.

---

## 8. PUBBLICAZIONE ONLINE

Il sito è pensato per essere pubblicato sul dominio `www.algorastudio.it`. Su hosting condiviso la procedura è la seguente:

1. Caricare i file del progetto nella cartella pubblica del dominio (tipicamente `public_html` o `httpdocs`), `video/` compresa. Non serve invece caricare i marchi sorgente in `img/marchi/` che il `LEGGIMI` dichiara non usati dalle pagine: sono 5,7 MB che nessuna pagina richiede.
2. Creare il database dal pannello dell'hosting ed eseguirvi `crea_db.sql`.
3. Creare l'utente del database con le stesse credenziali usate in locale (§5.5), così che `config-db.php` non debba essere modificato, e assegnargli i soli privilegi che il codice usa davvero: `SELECT`, `INSERT`, `UPDATE` e `DELETE` sulla tabella `contatti`. Gli ultimi due servono all'area riservata (§5.7): con i soli `INSERT` e `SELECT` il modulo pubblico funzionerebbe e il pannello no.
4. Caricare a mano `config-db.php`, che non arriva dal repository perché ne è escluso (§5.5), e verificare che non sia raggiungibile dall'esterno.

---

## 9. LIMITI NOTI E SVILUPPI FUTURI

Per completezza si segnalano gli aspetti ancora aperti:

* **Lingua dei contenuti multimediali.** Le cinque schermate e il filmato dimostrativo (§3.5) mostrano l'interfaccia in italiano, e la descrizione passo per passo che accompagna il filmato è scritta in italiano. Se il sito avrà una versione inglese, quei contenuti andranno rigirati oppure accompagnati da una nota: un filmato è l'unica parte del sito che una traduzione del testo non raggiunge.
* **Dati del titolare nell'informativa.** L'informativa privacy è completa nella struttura, ma i riferimenti anagrafici del titolare (ragione sociale, partita IVA, sede), il periodo di conservazione e i fornitori nominati responsabili esterni sono segnaposto, resi graficamente evidenti nella pagina. Vanno compilati prima della pubblicazione: un'informativa pubblicata a metà è peggio di nessuna informativa. Lo stesso segnaposto della partita IVA compare nel piè di pagina.
* **Protezione del modulo pubblico.** Il token anti-CSRF descritto in §5.7 protegge l'area riservata, ma non è stato esteso al modulo di contatto, che resta privo anche di una misura anti-spam. Per un uso in produzione andrebbero aggiunti entrambi. Per la seconda è preferibile una tecnica passiva — campo esca più controllo sul tempo di compilazione — rispetto a un CAPTCHA: quelli visuali sono un ostacolo di accessibilità, e i servizi di terze parti reintrodurrebbero in pagina la dipendenza esterna eliminata in §3.2.
* **Credenziali già finite in un commit.** Il `.gitignore` e `config-db.esempio.php` descritti in §5.5 impediscono che accada di nuovo, ma non tolgono dalla storia di git ciò che vi è già entrato: la password del database resta leggibile nei commit precedenti, e il repository è pubblico. Il rischio effettivo è contenuto — la credenziale apre quel solo database, non è riutilizzata e il server MySQL non accetta connessioni dall'esterno — ma la via pulita per chiuderlo resta una sola, cambiare la password sull'hosting, e va fatta prima che una qualsiasi di quelle due condizioni cambi.
* **Autenticazione dell'area riservata.** L'accesso a `archivio.php` poggia su un'unica password condivisa: basta a proteggere un pannello dimostrativo, non un archivio in produzione, che richiederebbe utenze nominali, HTTPS obbligatorio, limitazione dei tentativi di accesso e registro delle operazioni eseguite. Manca inoltre una cancellazione programmata al termine del periodo di conservazione: oggi la cancellazione è un gesto manuale, per quanto ora possibile senza aprire phpMyAdmin.

---

# PROJECT TECHNICAL REPORT

*English version — [↑ Versione italiana](#relazione-tecnica-di-progetto)*

**Course:** Web and Multimedia Technologies (Master's Degree)
**Lecturer:** Prof. Marco Porta — University of Pavia
**Student:** Marco Santoro
**Project:** Algora Studio — corporate website and contact platform
**Academic Year:** 2025/2026

---

## 1. INTRODUCTION AND APPLICATION CONTEXT

This report describes the design and the technical decisions behind the website of **Algora Studio**, a software development studio specialising in vertical solutions for Italian cultural heritage and historical documentary records (State Archives, municipal historical archives, notarial offices, foundations).

The product the site's communication revolves around is **Foliarium**, a management application developed for the State Archive of Savona to digitise, relationally model and *fuzzy*-search historical land registry archives (from 1830 to the present day).

### Rationale

Most software-house websites rely on generic templates or on CMSs that fragment control over the code. Building a bespoke site serves the goal of demonstrating that native web programming (**HTML5, CSS3, Vanilla JavaScript, PHP and MySQL/MariaDB**) is enough to obtain:

1. a distinctive aesthetic ("Filing cabinet") consistent with the subject matter;
2. a light network payload, with a single stylesheet and a single JavaScript file;
3. compliance with W3C validation and with the basic usability and accessibility rules covered in the course.

---

## 2. INFORMATION ARCHITECTURE AND FILE MAP

The site is built on **6 content pages**, served by PHP, plus **1 server-side script** for data persistence and **1 service screen** reserved for whoever runs the site. The shared parts are extracted into three **PHP includes**: navigation bar and footer, reused everywhere, and the contact form, present on two pages.

| File | Role |
| :--- | :--- |
| `index.php` | **Home.** Five folders: Studio, Method, Foliarium, Savona, About us. |
| `chi-siamo.php` | **Studio profile.** Studio and founder, the three values, the approach, the technology stack, future prospects. |
| `foliarium.php` | **Product page and demo.** Foliarium's features, video and screenshots, licences and support, system requirements, demo request with a four-step guide and form. |
| `caso-studio.php` | **Case study: State Archive of Savona.** Quantitative results (69 municipalities, 12,000+ land registry entries, 8,500+ owners), "before and after" comparison, project phases. |
| `contatti.php` | **Contact.** Contact details and general form, reasons to choose the studio, frequently asked questions. |
| `privacy.php` | **Privacy notice.** Data collected, purposes, legal basis, retention, data subject rights, cookie section. |
| `nav.php` | Include: navigation bar, generated from a PHP array that automatically marks the current item. |
| `footer.php` | Include: footer shared by every page. |
| `modulo.php` | Include: contact form, used by `foliarium.php` and `contatti.php`. |
| `invia-contatto.php` | **Backend.** Receives the form POST, validates, inserts into the database with a prepared statement, returns the outcome page. |
| `archivio.php` | **Reserved area.** Password-protected service screen: list of requests, manual insertion, editing and deletion (§5.7). |
| `config-db.esempio.php` | Template for the connection parameters. The real file, `config-db.php`, is not in the repository: it is created by copying this one (§5.5). |
| `config-admin.php` | Hash of the reserved area password, isolated like the database parameters. |
| `crea_db.sql` | DDL script creating the database and the table. |
| `style.css` | Single stylesheet for the whole site (443 lines, ~22 KB). |
| `main.js` | Client-side behaviours (117 lines). |
| `fonts/` | The two typefaces in WOFF2 format (2 files, 47 KB), with their OFL licences. |
| `img/` | Product screenshots and the video poster frame, with instructions in `LEGGIMI.md`. |
| `video/` | The demo video in its two encodings (§3.5). |

### 2.1 Why PHP on the content pages too

The six content pages contain no application logic, but carry the `.php` extension so that they can use `include`:

```php
<?php $active = 'home'; ?>
...
<?php include 'nav.php'; ?>
```

Navigation bar and footer therefore exist in **a single copy**. The menu item matching the current page is highlighted by comparing the `$active` variable against the keys of the array that describes the menu:

```php
$navItems = [
  'home'      => ['href' => 'index.php',    'label' => 'Studio'],
  'chi-siamo' => ['href' => 'chi-siamo.php', 'label' => 'Chi siamo'],
  /* ... */
];
foreach ($navItems as $key => $item) {
  /* aria-current="page" when $active === $key */
}
```

Without includes, a change to the menu would have to be replicated by hand across the eight files that display it — the six content pages, the outcome page and the reserved area — with a real risk of them drifting apart.

---

## 3. FRONT END: SEMANTIC HTML5, CSS3 AND DESIGN SYSTEM

### 3.1 Hand-written code and semantic structure

The code is written entirely by hand, without WYSIWYG editors and without CSS frameworks (Bootstrap, Tailwind). Every page uses the structural tags of HTML5: `<nav>` for navigation, `<main>` for the main content, `<section>` for each folder, `<article>` for the privacy notice, `<footer>` for the closing.

The entire content of each page is wrapped in `<main id="contenuto">`: this defines the main *landmark* and makes the skip link described in §6 work.

### 3.2 The "Filing cabinet" design system

Every page is a **filing cabinet** (*Schedario*): a stack of coloured, tabbed folders, only one of which is open. The metaphor comes from the subject matter, the archive, but the colours are solid and contemporary; the classic touch survives in the serif headings. In December 2026 it replaced the previous arrangement of bands on parchment ("Warm Archive"). The design document is in `no_zip/progetto/`.

* **Colours:** near-black background (`--nero: #17130f`) and folders, in order, orange `#ff6a3d`, yellow `#ffcb3d`, light blue `#9ccfff`, pink `#ffb7d5`, mint `#a8e0b0`; the last one is always white. Colour depends on position (`:nth-child`), not on content: adding a folder needs no new classes.
* **Typography:** *Young Serif* for headings and tabs, *Figtree* (variable weight) for body text.

Palette, typefaces and recurring measurements are **CSS variables** in `:root`.

Both typefaces are OFL-licensed and **self-hosted**, under `fonts/`, in the `latin` subset only: 47 KB in total. Loading them from an external service would disclose every visitor's IP address to a third-party domain. `font-display: swap` shows the text immediately in the fallback face. The site makes **no request to any external domain**: that is the premise of §6.6.

The components inside the folders have names that say how they are composed and are reused on every page: `.due`, `.tre`, `.quattro` for columns, `.righe` for ledger-style lists, `.dati` for label and value pairs, `.numeri`, `.passi`, `.galleria`.

### 3.3 The stack of folders

A folder is a `<section class="sk">` containing an `<h2>` with the tab, and the body:

```html
<section class="sk">
  <h2 id="prezzi"><button type="button" aria-expanded="true"
      aria-controls="c-prezzi">Prezzi</button></h2>
  <div class="co" id="c-prezzi"> ... </div>
</section>
```

Three decisions make it work:

1. **`display: contents` on the `<section>`.** Tabs and bodies become direct children of the stack, and on wide screens the closed tabs can use `position: sticky; bottom: ...`: they stay stacked at the bottom of the window as in a drawer, and spread out when the page is scrolled down to them. If the `<section>` generated a box, each tab would be confined to its own section.
2. **`hidden="until-found"` on closed bodies.** The text stays in the HTML, readable by search engines, and the browser's "Find in page" reaches it and opens the right folder (`beforematch` event). Where the attribute is unsupported it falls back to `hidden`.
3. **Everything open without JavaScript.** The HTML starts with every folder open; the rules that close them live inside `@media (scripting: enabled)`.

### 3.4 Responsive behaviour: a mobile-first stylesheet

The stylesheet is written **mobile-first**: the base rules describe the narrow screen, and `@media (min-width: 961px)` introduces multiple columns and the drawer of tabs at the bottom. A few minor thresholds concern only the navigation bar and the footer.

The page margin, the height of the bar and that of the tabs are three variables, redeclared just once for wide screens: every distance that depends on them is recalculated by itself.

There is no corrective `max-width` layer undoing the desktop layout. The only `!important` declarations are the two in the `prefers-reduced-motion` block, where their whole purpose is to override any animation declared elsewhere.

### 3.5 Multimedia content: the demo video

The product page hosts a one-minute-eighteen video showing Foliarium at work: the opening screen, the list of municipalities, a land registry entry, the tree of its variations, the search, the export to CSV, Excel and PDF, and finally reporting and statistics. It is the site's only time-based content, and the decisions around it follow the same criterion as the rest of the project.

**Self-hosted, not embedded.** A YouTube or Vimeo `<iframe>` would have solved the problem in one line, at the price of putting back into the page a third-party domain that receives every visitor's IP address and sets cookies — exactly what §3.2 removed with the typefaces, and what §6.6 rests on. The video therefore lives in `video/`, served from the same domain as everything else, and the privacy notice needs no change.

**Two encodings, for a measured reason.** The file is served in H.264 (1.6 MB) and in VP9 (1.5 MB). The size difference is negligible and would not on its own justify two files; the real reason emerged while testing: the browser used for the automated checks is a Chromium build **without proprietary codecs**, and has no use for H.264. That is precisely the situation the second format exists to cover. The `<source>` order puts WebM first, because the browser takes the first one it can play.

**Preload: `none`, not `metadata`.** The starting choice was `preload="metadata"`, which in theory fetches only the file header. Apache's access log says otherwise:

| Attribute | Requests for the video on page load | Bytes sent by the server |
| :--- | :--- | :--- |
| `preload="metadata"` | 1 | 1,518,502 (the whole file) |
| `preload="none"` | 0 | 0 |

To read the duration the browser asks for `Range: bytes=0-`, and the server sends everything. A megabyte and a half downloaded by someone who never watches the video is a megabyte and a half wasted, and on shared hosting it is bandwidth that costs money. With `preload="none"` only the poster frame loads (67 KB) and the file arrives on the first click of *Play*. The price is that the total duration appears only after playback starts: hence it is stated in the caption.

The product page therefore weighs **236 KB** on load, against the 98 KB of a page with no images: the video costs nothing until it is asked for.

**Accessibility.** The controls are the native ones of `<video controls>`, for the same reason the tabs are `<button>` rather than `<div>` (§6.1): they are already in the tab order, they respond to `Space` and to the arrow keys, and they are announced correctly without a line of JavaScript. The video is silent, so the captions criterion (WCAG 1.2.2) does not apply; the one on an alternative for time-based media (1.2.1) does, and it is met with a step-by-step description inside a `<details>` element in the caption — operable from the keyboard and without JavaScript, and useful to anyone who merely reads the page. There is no autoplay and no loop, `width` and `height` are declared against layout shift, and the poster avoids a black rectangle.

**The trim.** The original recording ran 84 seconds and in its final moments moved from the statistics screen to user management, where a personal email address is legible. The published video stops at 78.2 seconds: it closes on the charts, which is also a better ending, and it does not publish a private contact detail on an indexable page.

---

## 4. CLIENT SIDE: VANILLA JAVASCRIPT

`main.js` contains two behaviours, written in ES6+ JavaScript without libraries.

* **Navigation menu (mobile).** The button opens and closes the list of links, updating `aria-expanded`; the `Esc` key closes the menu and returns focus to the button.
* **Filing cabinet.** Opens one folder and closes the others, pausing any video that is playing. Each folder has its own address (`foliarium.php#prezzi`), written with `history.pushState`: it can be shared, and the Back button returns to the previous folder. Old links to `contatti.php#demo` are forwarded to `foliarium.php#demo`. All folders open for printing.

The frequently asked questions need no JavaScript: they are native `<details>` elements, and their shared `name` attribute makes them open one at a time.

---

## 5. SERVER SIDE AND DATA PERSISTENCE

### 5.1 Architecture

A form that sends an email through `mailto:` or fakes the submission in JavaScript guarantees neither persistence nor traceability. The project therefore adopts the three-tier architecture **Client (HTML/CSS/JS) → Application server (PHP 8) → Database server (MySQL/MariaDB)**.

### 5.2 Database (`algorast_db`)

```sql
CREATE DATABASE IF NOT EXISTS algorast_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE algorast_db;

CREATE TABLE IF NOT EXISTS contatti (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    nome             VARCHAR(100) NOT NULL,
    ente             VARCHAR(100),
    email            VARCHAR(100) NOT NULL,
    tipo             VARCHAR(50),
    messaggio        TEXT         NOT NULL,
    consenso_privacy TINYINT(1)   NOT NULL DEFAULT 0,
    data_consenso    DATETIME     DEFAULT NULL,
    data_invio       DATETIME     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
```

The `utf8mb4` encoding covers the whole Unicode repertoire, including the accented characters and typographic marks that appear in the names of institutions and places.

The `consenso_privacy` and `data_consenso` columns were added later, after the table had first gone into production; on a pre-existing installation `CREATE TABLE IF NOT EXISTS` does not add them by itself, so `crea_db.sql` also carries the corresponding one-off `ALTER TABLE`.

### 5.3 Processing flow

1. **HTTP method check.** A request that is not a `POST` (typically someone opening the URL directly) has no data to process: the script answers with a `303 See Other` redirect to `contatti.php`, instead of showing a meaningless error page. If the submission itself fails, the hidden `provenienza` field makes it possible to return to the form it came from: it is compared with a known value and never used as an address.
2. **Validation.** `trim()` on the fields, check of the mandatory ones, `filter_var($email, FILTER_VALIDATE_EMAIL)` for the formal correctness of the address. Distinct error messages for missing fields and for an invalid email.
3. **Insertion with a prepared statement.**

```php
$stmt = $conn->prepare(
    'INSERT INTO contatti (nome, ente, email, tipo, messaggio,
                           consenso_privacy, data_consenso)
     VALUES (?, ?, ?, ?, ?, 1, NOW())'
);
$stmt->bind_param('sssss', $nome, $ente, $email, $tipo, $messaggio);
$stmt->execute();
```

   The `?` placeholders and the separate binding of parameters keep SQL commands and user-supplied data apart: the content of the fields cannot be reinterpreted as an instruction. A submission with `nome = "Rossi'); DROP TABLE contatti; --"` is stored as a literal string and the table is left intact.
4. **Outcome page.** Depending on the result the script produces either a personalised confirmation page or an error panel, both carrying the navigation, footer and stylesheet of the rest of the site.

### 5.4 Escaping: once only, on the way out

Data is stored in the database **exactly as the user typed it**, and `htmlspecialchars()` is applied only at the moment of printing it into the page.

Escaping on the way in as well — a frequent mistake, because it feels "safer" — produces double encoding: a surname such as `Sant'Angelo` would be stored as `Sant&#039;Angelo` and printed back on screen as `Sant&amp;#039;Angelo`. The database would fill up with HTML entities instead of real characters, making the data unusable for anything other than the web page (exports, emails, searches). Protection against *SQL injection* rests on the prepared statement, not on HTML escaping, which addresses a different problem (*Cross-Site Scripting*, on output).

### 5.5 Error handling and credentials

The connection parameters live in `config-db.php`, separate from the logic. The local environment has moreover been set up with **the same database name, the same user and the same password** as the hosting: the file is therefore identical in both environments, and publishing requires no edit to it at all.

It is a precaution against the most banal mistake of going into production, which is not getting the credentials wrong but forgetting about them: you upload the site, leave the file with the local values, and the contact form quietly stops writing — or, more insidiously, you update the file on the host and then overwrite it with the local copy on the next sync. If the file never has to change, neither can happen. The price is having to keep non-trivial credentials locally too, instead of the passwordless `root` user that development environments offer by default — which, incidentally, is a good habit anyway.

For exactly that reason the real file is **excluded from version control**: it is now the single place where a password that also works in production appears in clear text, and unifying the credentials made the precaution more pressing, not less. In its place the repository carries `config-db.esempio.php`, with the same structure and placeholder values; after a `git clone` you copy it to `config-db.php` and fill it in.

It is thirty seconds of nuisance the first time, and in exchange the password enters no commit. It is worth telling from direct experience, because in this project it went wrong before it went right: the credentials did end up in a commit before the `.gitignore` existed, and from there they never leave. Removing the file from version control protects future commits, not past ones: the string stays readable in the history, in every copy of the repository.

The case is instructive the other way round too, and writing it off as "credential exposed, therefore compromised" would be lazy analysis. What can a reader actually do with it? That password opens a single database, is not reused anywhere else and — as is almost always the case on shared hosting — the MySQL server accepts connections **from `localhost` only**: to use it you must already be inside the machine, and anyone inside the machine can read `config-db.php` directly, without going looking for it on GitHub. What is genuinely exposed are the database and user names, that is, reconnaissance information.

The useful conclusion is therefore not an alarm but a rule for reading such cases: the damage of a credential that reached a commit is measured by three questions — whether it opens anything else, whether it is reachable from outside, and whether the repository is public. Here the first two answer no and the third yes. Were even one of the first two to answer yes, the only effective remedy would not be removing the file from the commits but **changing the password**.

Since `config-db.php` may now be absent, the scripts that read it check for it before requiring it: without that check a `require` on a missing file would halt execution and leave the user a blank page, whereas this way it falls back to the same generic message provided for an unreachable database.

From PHP 8.1 onwards the `mysqli` extension reports errors by **throwing exceptions** rather than setting `connect_error`. A check written in the traditional `if ($conn->connect_error)` form would therefore never run, and an unreachable database would produce a stack trace containing host, user and file path. The connection is consequently wrapped in a `try/catch`: the user receives a generic message, while the technical detail goes to the server log through `error_log()`.

### 5.6 Consent to data processing

The form collects personal data and writes it to a database: the legal basis for the processing is the data subject's consent. Before the submit button there is therefore a mandatory checkbox pointing to the privacy notice:

```html
<div class="form-consenso">
  <input type="checkbox" id="consenso" name="consenso" value="1" required>
  <label for="consenso">Ho letto l'<a href="privacy.php">informativa
    privacy</a> e acconsento al trattamento dei miei dati personali
    per ricevere una risposta a questa richiesta.</label>
</div>
```

The `required` attribute makes the browser flag the omission, but the check that counts is the server-side one, because client validation is trivially bypassed:

```php
$consenso = isset($_POST['consenso']) && $_POST['consenso'] === '1';
```

Without consent the script performs no insertion and returns a specific error message. When consent is given, what gets recorded is not merely the fact that the box was ticked: Article 7 of the Regulation requires being able to **demonstrate** that consent was given, so the table also preserves the moment at which it happened, in the `consenso_privacy` and `data_consenso` columns.

### 5.7 Reserved area: the other three operations on the archive

The flow described so far performs **one only** of the four fundamental operations on a table: insertion. Reading, editing and deletion remained possible only through phpMyAdmin, that is, through the DBMS administration panel. This is a limitation at once practical and legal: section 4 of the privacy notice promises that requests are erased at the end of the retention period, and Articles 16 and 17 of the Regulation grant the data subject the right to obtain rectification and erasure of their data. A promise that can be kept only by opening the database panel is a fragile promise.

`archivio.php` completes the picture with a password-protected service screen, reachable from a link in the footer, next to those for the privacy notice and the cookie section.

For a while the link was also an item in the navigation bar, and it was removed. The main reason is not security but information architecture: the menu addresses the people who visit the site, whereas the reserved area has a single user, who already knows where it is. A menu item for one person is noise for everybody else, and it takes space away from the four items visitors actually look for.

It must be said plainly that **not advertising it is not a security measure**: the protection is the password checked against its hash, the anti-CSRF token and the session described in this section, and it would be exactly the same if the address appeared on the home page. Confusing discretion with protection — so-called *security through obscurity* — is a conceptual mistake, not a design decision.

Reducing visibility does however have a real and measurable effect on an archive exposed to the internet: fewer known addresses mean fewer automated attempts by the programs that trawl sites looking for administration panels. It is the same consideration that leads to the `<meta name="robots" content="noindex, nofollow">` mentioned further down: the two decisions are the same decision taken twice, in two different places. The four operations are distributed as follows:

| Operation | SQL statement | How it is requested |
| :--- | :--- | :--- |
| Read | `SELECT` | `GET archivio.php` |
| Create | `INSERT` | `POST` with `azione=crea` |
| Update | `UPDATE` | `POST` with `azione=aggiorna` |
| Delete | `DELETE` | `POST` with `azione=elimina` |

#### One file, three views

List, edit and delete confirmation are branches of the same page, not separate files: the **request → action → response** sequence stays readable from top to bottom, as in `invia-contatto.php`. The actions that write sit at the head of the script, the read queries just below, and only at the bottom the markup. No line of HTML is produced before the outcome of the operation is known: that is the precondition for the redirect described next, since HTTP headers must be sent before the response body.

#### Writes travel by POST only

A `GET` link is followed by search-engine crawlers and repeated by the browser's reload button: entrusting the deletion of a row to a `GET` means handing the archive to the first indexer that comes along. In the screen the "Modifica" and "Elimina" links are indeed `GET`, but they touch nothing: they merely open the corresponding view. Everything that writes is a `POST`.

#### Post/Redirect/Get

After every write the script does not produce a page directly but answers with a `303 See Other` redirect to itself. Reloading the outcome page therefore repeats a read, not the insertion or the deletion just performed — the classic problem of the form submitted twice because of one `F5` too many. The outcome message and, in case of a validation error, the values typed by the user travel **in the session** rather than in the query string: a message taken from the URL would be externally supplied text printed into the page, precisely what §5.4 avoids.

#### Anti-CSRF token

The session cookie is attached by the browser to **any** request directed at the site, including one originating from a hostile page open in another tab. Without countermeasures, a hidden form on a third-party site could send `archivio.php` a deletion `POST`, and the server would carry it out as though it were legitimate. The countermeasure is a random value known only to the session, copied into every form on the page and verified on every write:

```php
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
/* ... on every operation that writes ... */
if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    /* request rejected */
}
```

A third-party page cannot read that value, and therefore cannot build a valid request. The comparison uses `hash_equals()` rather than the `===` operator because the former does not stop at the first differing character: the response time gives away nothing about how close an attacker got to the token.

#### Authentication

The file `config-admin.php` does not hold the password but its **hash**, computed with `password_hash()` and isolated from the application logic just like the database parameters:

```php
if (password_verify($_POST['password'] ?? '', $cfgAdmin['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['archivio_admin'] = true;
}
```

The bcrypt algorithm is slow by design and applies a different *salt* on every call: two hashes of the same password differ from each other and cannot be looked up in a precomputed table. `session_regenerate_id(true)` replaces the session identifier at the moment privileges change, so that an identifier possibly imposed before login is worth nothing afterwards (*session fixation*). The error message is single and generic: a stranger is never told which half of the credentials they guessed right.

The limits of the arrangement are stated in the comment at the head of the file: one shared password is enough for a demonstration panel on a single workstation, whereas an archive in production would call for named accounts, mandatory HTTPS, rate limiting on login attempts and an access log.

#### The delete confirmation is a page, not a dialog box

A JavaScript `confirm()` would vanish with scripting disabled, leaving a button that deletes on the first click. The confirmation is therefore a view of its own, reached by `GET`, showing in full the record about to disappear — name, address, date and the complete text of the message — and containing the only `POST` form that actually performs the deletion. It works without JavaScript and gives you a chance to notice you picked the wrong row.

#### The consent date is not rewritten on every save

If editing overwrote `data_consenso` with `NOW()` on every save, the evidence required by Article 7 of the Regulation (§5.6) would become the date of the last typo correction rather than the moment consent was given. The column is therefore set only on the first tick and cleared if consent is withdrawn:

```sql
UPDATE contatti
   SET nome = ?, ente = ?, email = ?, tipo = ?, messaggio = ?,
       consenso_privacy = ?,
       data_consenso = IF(? = 1, COALESCE(data_consenso, NOW()), NULL)
 WHERE id = ?
```

#### Continuity with the rest of the project

Every query goes through a prepared statement and every value printed on screen goes through `htmlspecialchars()`: the same two rules as §5.3 and §5.4, applied here to a far larger number of output values. The screen reuses the components already defined in the stylesheet and, on narrow screens, the table does not compress but scrolls horizontally inside a container declared `role="region"` and focusable from the keyboard, so it can be scrolled without a mouse; the outcome message is marked `role="status"`, so that screen readers announce it without stealing focus. Finally the page carries `<meta name="robots" content="noindex, nofollow">`: a service screen has no reason to appear in search engines.

---

## 6. USABILITY AND ACCESSIBILITY

Accessibility was treated as a project requirement rather than as a finishing touch. Checks were carried out with the **W3C Nu Markup Validation Service** for formal correctness and with **axe-core** (an automated WCAG rule engine) for behaviour, across every page and at two viewport widths (1440 px and 390 px).

### 6.1 Interactive controls operable from the keyboard

Tabs and menu are native **`<button type="button">`** elements: already in the tab order, they respond to `Enter` and `Space` with no extra code and are announced correctly. `aria-expanded` exposes the state and `aria-controls` ties the control to the block it governs. Each tab sits inside an `<h2>`, so that the stack can also be traversed by headings. The frequently asked questions use `<details>` and `<summary>`, which have the same properties.

The content of a closed folder cannot be reached with `Tab` and is not read by screen readers, consistently with `aria-expanded="false"`.

### 6.2 Colour contrast

Text is near-black on every folder. WCAG 2.1 AA requires 4.5:1:

| Background | Ratio against `#17130f` |
| :--- | :--- |
| Orange `#ff6a3d` | 6.49:1 |
| Light blue `#9ccfff` | 11.25:1 |
| Pink `#ffb7d5` | 11.43:1 |
| Yellow `#ffcb3d` | 12.20:1 |
| Mint `#a8e0b0` | 12.28:1 |
| White | 18.48:1 |

On white, the red used for errors reaches 7.57:1 and the green used for confirmations 9.11:1.

### 6.3 Structure, landmarks and skip link

The content of each page is wrapped in `<main id="contenuto">`; together with `<nav>` and `<footer>` no portion of the page falls outside a landmark. The first tab stop is a **skip link** to the content, visible only when it receives focus.

The heading hierarchy skips no levels: one `<h1>`, one `<h2>` per folder, `<h3>` and `<h4>` inside. On the folder pages the `<h1>` sits **outside the stack** and is visually hidden: in the first draft it was inside the first folder, and opening another one left the page without a main heading for screen reader users. axe-core reported it, when run with each folder open in turn.

### 6.4 Focus, motion and the form

* **Visible focus.** A single `:focus-visible` rule applies a dark outline, yellow on black backgrounds. `scroll-padding` keeps the bar at the top and the tabs at the bottom from covering the active element.
* **Motion.** With `prefers-reduced-motion: reduce`, animations and transitions are switched off.
* **Form.** Labels are tied to fields through `for`/`id`, optional fields are marked in words, and `autocomplete` lets the browser fill in the known ones.

### 6.5 W3C validation

All pages, including the reserved area and the submission outcome, and the stylesheet were checked with the Nu Html Checker run locally, **without errors**. The two badges in the footer link to the online validators; if a future change no longer passes validation, they must be removed.

### 6.6 No cookies and no third parties

The public pages set no cookies — neither their own nor third-party ones — use no analytics, and, once the typefaces were self-hosted (§3.2), make no request to external domains. Consequently **no cookie consent banner is required**: there is nothing to consent to.

The one exception is the reserved area (§5.7): logging in opens a PHP session, and with it the technical `PHPSESSID` cookie, without which the panel would have no way of recognising who logged in from one request to the next. It is a session cookie strictly necessary to a service the user requested, and as such exempt from consent under Article 122 of the Italian privacy code; moreover it concerns only whoever runs the site, not whoever visits it. It must be declared all the same: an unstated exception is worth as much as a missing banner, and it is why this report says "the public pages" and not "the site".

It is a choice worth stating explicitly, because the banner is today the main source of friction in browsing, and on the vast majority of sites it exists to justify processing that the site could simply not carry out. Here the order was reversed: the processing was removed first, and the reason for the banner then disappeared on its own.

The notice in `privacy.php` documents the situation anyway, because the absence of cookies deserves to be declared as much as their presence, and it describes the one processing operation the user cannot avoid: the recording of accesses in the web server's log files.

---

## 7. LOCAL INSTALLATION AND TESTING

1. Start the **Apache** and **MySQL/MariaDB** modules of your local environment (XAMPP, MAMP or WAMP).
2. Copy the project folder into the directory served by the server (for example `C:\xampp\htdocs\algora_site` or `C:\wamp64\www\algora_site`).
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and run the `crea_db.sql` script, which creates the `algorast_db` database and the `contatti` table.
4. Copy `config-db.esempio.php` to `config-db.php` and fill it in: the real file is not in the repository (§5.5). The project uses a dedicated MySQL user (`algorast_user`) with privileges limited to the `algorast_db` database, rather than the `root` user that XAMPP/MAMP/WAMP provide by default: if that user does not exist yet it must be created and associated with the database, otherwise inserting a contact fails with an access error. The credentials are deliberately the same as the hosting's, for the reason explained in §5.5: this way the file needs no editing at publication time.
5. Open `http://localhost/algora_site/index.php`.
6. To test the server-side part, open `http://localhost/algora_site/contatti.php`, fill in the form and submit it. Check that the confirmation page appears and that the row is present in the `contatti` table.
7. To test the reserved area (§5.7), open `http://localhost/algora_site/archivio.php` — or follow the "Area riservata" link in the footer — and log in with the demonstration password `algora2025`. To replace it, regenerate the hash from the command line and update `config-admin.php`:

```
php -r 'echo password_hash("nuova-password", PASSWORD_DEFAULT), "\n";'
```

### 7.1 Test cases executed

| Case | Expected outcome | Result |
| :--- | :--- | :--- |
| Correct submission, with consent | Confirmation page, row inserted | Passed |
| Submission without consent to processing | Specific error, **no insertion** | Passed |
| Forged consent (value other than the expected one) | Specific error, no insertion | Passed |
| Name with an apostrophe and `&` (`Sant'Angelo & C.`) | Correct characters on screen **and** in the database | Passed |
| Formally invalid email | Specific error message, no insertion | Passed |
| Empty mandatory fields | Specific error message, no insertion | Passed |
| Opening `invia-contatto.php` directly via URL | `303` redirect to the form | Passed |
| SQL injection string in the name field | Stored as text, table intact | Passed |
| Unreachable database | Generic message to the user, detail in the log, no technical data exposed | Passed |
| Reserved area: wrong password | Generic message, no access | Passed |
| Reserved area: deletion `POST` without a valid session | Request rejected, row intact | Passed |
| Reserved area: `POST` with no anti-CSRF token | Request rejected, row intact | Passed |
| Editing with an invalid email | Specific error, typed values returned to the form, no write | Passed |
| Saving twice with consent already given | `data_consenso` unchanged | Passed |
| Withdrawing consent while editing | `consenso_privacy` set to `0` and `data_consenso` cleared | Passed |
| Deleting a non-existent number | Specific message, no row touched | Passed |
| Name containing `<b>` and an apostrophe, shown in the list | Printed as text, not interpreted by the browser | Passed |
| Loading the product page with `preload="none"` | No request for the video in the server log | Passed |
| Playback after the click | The video starts, duration 78.2 s read correctly, no errors | Passed |
| Video request with a `Range` header | `206 Partial Content`, so the progress bar works | Passed |
| Browser without proprietary codecs | Falls back to WebM and plays | Passed |
| Back and Forward buttons between folders | The matching folder reopens | Passed |
| Link to the old `contatti.php#demo` | The form in `foliarium.php#demo` opens | Passed |
| Pages with JavaScript disabled | All folders and the menu are open | Passed |
| Failed submission, from both forms | Return to the originating form; an unknown value is ignored | Passed |

### 7.2 Verifying the new layout

Every folder of every page was opened and captured at `360`, `390`, `1024` and `1440` px: no horizontal scrolling, no element past the edge, no JavaScript errors, no requests to external domains. The absence of horizontal scrolling was verified from `320` to `1920` px. axe-core, run with each folder open at `390` and `1440` px, reports no violations.

---

## 8. PUBLISHING ONLINE

The site is meant to be published on the domain `www.algorastudio.it`. On shared hosting the procedure is as follows:

1. Upload the project files into the domain's public folder (typically `public_html` or `httpdocs`), `video/` included. There is no need to upload the source logos in `img/marchi/` that the `LEGGIMI` file marks as unused by the pages: they are 5.7 MB no page ever requests.
2. Create the database from the hosting control panel and run `crea_db.sql` on it.
3. Create the database user with the same credentials used locally (§5.5), so that `config-db.php` needs no editing, and grant it only the privileges the code actually uses: `SELECT`, `INSERT`, `UPDATE` and `DELETE` on the `contatti` table. The last two are for the reserved area (§5.7): with `INSERT` and `SELECT` alone the public form would work and the panel would not.
4. Upload `config-db.php` by hand — it does not come from the repository, being excluded from it (§5.5) — and check that it is not reachable from outside.

---

## 9. KNOWN LIMITATIONS AND FUTURE WORK

For completeness, the points still open:

* **Language of the multimedia content.** The five screenshots and the demo video (§3.5) show the interface in Italian, and the step-by-step description accompanying the video is written in Italian. Should the site gain an English version, that material will have to be re-recorded or accompanied by a note: a video is the one part of a site that translating the text does not reach.
* **Controller details in the privacy notice.** The privacy notice is structurally complete, but the controller's identifying details (company name, VAT number, registered office), the retention period and the suppliers appointed as processors are placeholders, made graphically obvious on the page. They must be filled in before publication: a half-published notice is worse than no notice at all. The same VAT number placeholder appears in the footer.
* **Protection of the public form.** The anti-CSRF token described in §5.7 protects the reserved area, but it has not been extended to the contact form, which also lacks an anti-spam measure. Both should be added for production use. For the latter a passive technique is preferable — a honeypot field plus a check on how long the form took to fill in — over a CAPTCHA: visual CAPTCHAs are an accessibility obstacle, and third-party services would reintroduce into the page the external dependency removed in §3.2.
* **Credentials that already reached a commit.** The `.gitignore` and `config-db.esempio.php` described in §5.5 stop it happening again, but they do not remove from git's history what already entered it: the database password stays readable in earlier commits, and the repository is public. The actual risk is contained — the credential opens that one database, is not reused, and the MySQL server accepts no connections from outside — but there is still only one clean way to close it, changing the password on the hosting, and it should be done before either of those two conditions changes.
* **Authentication of the reserved area.** Access to `archivio.php` rests on a single shared password: enough to protect a demonstration panel, not an archive in production, which would require named accounts, mandatory HTTPS, rate limiting on login attempts and a log of the operations performed. There is also no scheduled erasure at the end of the retention period: today erasure is a manual act, however much it is now possible without opening phpMyAdmin.
