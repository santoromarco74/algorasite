# Design

Sistema visivo del sito, "La lente". I valori vivono in `:root` di
`style.css`: se questo file e il foglio di stile divergono, vale il foglio.

## Idea

Una lente d'ingrandimento su un registro: ciò che è sfocato diventa leggibile
nel punto in cui si guarda. È lo strumento di chi lavora in archivio e insieme
quello che fa Foliarium. La home non descrive la ricerca, la fa provare. Tono
da azienda: diretto, preciso, senza ornamenti.

## Colore

| Ruolo | Valore |
| :--- | :--- |
| Fondo | bianco, fasce alternate `#f1f2f4` |
| Testo | `#111`, secondario `#50535a` |
| Trovato, da premere, fondo degli inviti | blu `#1636d8` |
| Errore, conferma | `#b3141f`, `#17663a` |

Un solo colore forte. Sul blu il testo è bianco. Il testo supera 4,5:1 su ogni
fondo.

## Carattere

- Bodoni Moda 500 per titoli, nomi, cifre e motto, con corpo ottico fissato a
  18: a corpi grandi le aste sottili sparirebbero su schermo.
- Hanken Grotesk per tutto il resto, 19px su desktop e 18px su telefono.

## Struttura

- Contenitore fino a 1600px, margine laterale fra 20 e 64px, fasce a fondo pieno.
- Punto di rottura principale a 861px.
- Menu in alto, fisso; su telefono pannello `popover` nativo.
- Angoli vivi ovunque; il cerchio è riservato alla lente e a ciò che richiama.

## Regole

- La lente serve a leggere: registro dei cognomi, schermate, anni del caso
  studio. Non si usa come decorazione altrove.
- A riposo la lente sta su un punto significativo, mai su uno spazio vuoto.
- Nessuna informazione sta solo sotto la lente: la fascia sfocata è nascosta ai
  lettori di schermo e gli stessi dati si leggono nel testo accanto.
- Senza JavaScript i nomi sono nitidi e le schermate restano semplici immagini.
- Nessuna etichetta sopra i titoli e nessuna numerazione decorativa.
- `.tragitto` e `.fasi` solo per passi che hanno davvero un ordine.
- I dati dimostrativi si dichiarano sempre come tali.
- Nessuna risorsa da domini esterni.
