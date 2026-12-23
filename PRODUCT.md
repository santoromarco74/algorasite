# Product

<!-- impeccable:product-schema 1 -->

> Legenda. **Confermato**: detto da Marco il 23/12/2026. **Dal sito**: già
> pubblicato nelle pagine, non confermato voce per voce. **Da verificare**:
> non usarlo in testi nuovi finché Marco non lo conferma.

## Platform

web

## Users

**Confermato:** il sito ha ora uno scopo professionale, di lavoro. L'uso per il
corso universitario è finito: il docente non è più un destinatario.

**Dal sito**, i destinatari sono enti e studi che possono chiedere una demo:

- Archivi di Stato e archivi storici comunali
- studi notarili
- genealogisti professionisti
- fondazioni culturali, università e centri di ricerca

La situazione tipica descritta dal sito: chi gestisce o consulta registri
catastali storici su carta e deve capire se Foliarium fa al caso suo, quanto
costa e come acquistarlo. Quale di questi gruppi venga per primo è
**da verificare**.

## Product Purpose

Il sito presenta Algora Studio e il suo primo prodotto, Foliarium, software
desktop per gestire e consultare gli archivi catastali storici italiani.
L'azione a cui portano le pagine è la richiesta di una demo gratuita di 45
minuti, in videochiamata e su appuntamento, seguita da un preventivo.

Obiettivi misurabili (numero di richieste, tipo di ente): **da verificare**.

## Positioning

**Dal sito:** Foliarium non è un gestionale generico adattato. È progettato
sulla struttura del catasto storico italiano e nasce su commissione
dell'Archivio di Stato di Savona. Le conseguenze concrete sono la ricerca che
tollera le varianti grafiche dei cognomi e la ricostruzione dei passaggi di
proprietà collegati agli atti notarili.

Algora Studio si presenta come studio piccolo e specializzato, in cui il
cliente parla direttamente con chi ha sviluppato il software.

## Operating Context

- Percorso di contatto dal sito: modulo o email, scelta dell'orario, demo,
  preventivo entro 48 ore. Risposta promessa entro 24 ore lavorative.
- La demo usa un archivio dimostrativo ridotto (69 comuni, 330 partite, 120
  possessori, 660 immobili), diverso da quello in produzione. Va sempre detto,
  altrimenti le cifre sembrano contraddire il caso studio.
- Una parte dei destinatari è Pubblica Amministrazione: affidamento, soglie e
  split payment entrano nella decisione d'acquisto.
- Le richieste arrivano in un database MySQL/MariaDB e si gestiscono da
  `archivio.php`, area riservata a chi amministra il sito.

## Capabilities and Constraints

**Foliarium, dal sito:** ricerca fuzzy con soglia regolabile; albero delle
proprietà; partite, possessori, immobili, variazioni e contratti; report PDF ed
Excel; import da CSV; tre ruoli utente e audit trail; backup e ripristino.
Windows, Linux e macOS; Python 3.11+, PostgreSQL 15+, PyQt6.

**Vincoli tecnici del sito**

- **Confermato:** tutte le tecniche sono ammesse e benvenute. Il codice scritto
  a mano, senza framework né build, descrive il sito attuale e non è più un
  vincolo.
- Situazione attuale: PHP con include, un solo CSS, un solo JavaScript,
  MySQL/MariaDB, hosting condiviso VHosting (indicato in `privacy.php`). La
  compatibilità di nuovi strumenti con quell'hosting è **da verificare**.
- Risorse esterne e tracciamento: oggi non ce ne sono. Se resti un vincolo è
  **da verificare**. `privacy.php` lo dichiara ai visitatori: chi introduce
  servizi esterni, cookie o statistiche deve aggiornare l'informativa e valutare
  il consenso nello stesso intervento.

**Terminologia del dominio:** partita, possessore, impianto, variazione,
voltura, immobile, comune, consultazione.

## Brand Commitments

In uso oggi. Marco non ha detto se siano fissi: **da verificare** prima di
cambiarli, da conservare nel frattempo.

- Nomi: Algora Studio, Foliarium
- Motto di Foliarium: "dove il tempo incontra i dati"
- Marchi: `img/marchi/algora-marchio.svg`, `img/marchi/foliarium-logo.png`
- Lingua: italiano

## Evidence on Hand

**Confermato:** i dati presenti sul sito sono pubblicabili. La conferma è
generale; le voci che richiedono altro sono nell'elenco successivo.

- Caso studio Archivio di Stato di Savona (`caso-studio.php`): 69 comuni,
  12.000+ partite, 8.500+ possessori, documentazione dal 1830
- Citazione attribuita all'Archivio: "In pochi secondi troviamo qualsiasi
  partita catastale. Quello che prima richiedeva ore di ricerca manuale oggi è
  immediato."
- Cinque schermate (`img/foliarium-*.png`) e un filmato muto di 78 secondi
  (`video/`), tutti dall'archivio dimostrativo
- Licenze una tantum, + IVA: 1.200 € (una postazione), 1.800 € (fino a 5),
  3.600 € (sito)
- Assistenza annua, + IVA: 1.200 € (Base), 2.400 € (Standard), 3.600 € (Premium)

**Da verificare**

| Punto | Perché |
| :--- | :--- |
| Licenza Sito + Assistenza Standard | Il sito scrive 4.800 €, ma 3.600 + 2.400 fa 6.000 €. Compare in `foliarium.php` e `contatti.php`. |
| "Tutti i pacchetti sotto la soglia di 4.999 €" | Dipende dal prezzo sopra: a 6.000 € è falso. Anche la soglia citata va controllata sulla normativa vigente. |
| Entrata in produzione | `contatti.php` dice "dall'inizio del 2025"; `caso-studio.php` colloca lo sviluppo tra aprile e giugno 2025. |
| Autorizzazione alla citazione | Non è confermato in modo specifico che l'Archivio abbia approvato testo e attribuzione. |
| Uso quotidiano e referenza diretta | `contatti.php` li promette; serve l'assenso dell'Archivio a essere contattato. |
| "Più scelto" sul pacchetto Standard | Il sito cita un solo cliente. |
| "Catasto post-unitario del 1830" | L'Unità d'Italia è del 1861: data o aggettivo sono sbagliati, e il pubblico di archivisti lo nota. |
| Titolare in `privacy.php` | Ragione sociale, indirizzo e partita IVA sono ancora segnaposto. |

**Assente, da non inventare:** altri clienti, altre testimonianze, rassegna
stampa, certificazioni, misure di tempo risparmiato oltre a quanto già scritto.

## Product Principles

1. Il visitatore professionale viene prima: ogni pagina lo aiuta a capire se
   Foliarium fa per lui e a chiedere una demo.
2. Solo prove verificabili. Un dato non confermato non entra in testi nuovi.
3. Il linguaggio è quello di chi lavora in archivio, usato con esattezza.
4. La tecnica si sceglie per il risultato: nessuno strumento è escluso in
   partenza e nessuno è obbligatorio.
5. Prezzi, soglie e condizioni dicono la stessa cosa in tutte le pagine.

## Accessibility & Inclusion

Il sito attuale dichiara contrasto WCAG 2.1 AA, uso da tastiera, rispetto di
`prefers-reduced-motion` e validità W3C, con i relativi distintivi nel piè di
pagina (fonte: relazione, §6; non riverificato qui). Che AA e validità W3C siano
requisiti fissi è **da verificare**; nel frattempo non vanno peggiorati. I
distintivi vanno tolti se le pagine smettono di superare la validazione.
