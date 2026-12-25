# Design

Sistema visivo del sito, "Foglio di mappa". I valori vivono in `:root` di
`style.css`: se questo file e il foglio di stile divergono, vale il foglio.

## Idea

Un foglio di mappa catastale: superfici piane divise da filetti, dove una
particella si tinge quando conta qualcosa. La home non descrive la ricerca di
Foliarium, la fa provare. Tono da azienda: diretto, preciso, senza ornamenti.

## Colore

| Ruolo | Valore |
| :--- | :--- |
| Marchio: menu, aperture, inviti, pulsanti su chiaro | verde `#0f3328`, passaggio del mouse `#1d4c3d` |
| Trovato, attivo, da premere (sul verde) | rosa `#f3b3ab`, tenue `#f8cec8` |
| Fasce alternate | chiaro `#e9efeb` |
| Testo | `#10241d`, secondario `#435a51` |
| Testo su verde | bianco nei titoli, `#c9dcd3` nel corrente |
| Errore, conferma | `#a3202e`, `#1a5a38` |

Il verde viene dal marchio Foliarium, il rosa dalla tinta dei fabbricati sulle
mappe d'epoca. Il testo supera 4,5:1 su ogni fondo.

## Carattere

Archivo variabile, un solo file, assi di peso e larghezza. Titoli 620, testo
400, 18px su desktop e 17px su telefono. La larghezza ha un significato:
stretto è in attesa, largo è trovato o aperto. Non si usa come decorazione.

## Struttura

- Contenitore di 1320px, margine laterale di 20px, fasce a fondo pieno.
- Punto di rottura principale a 861px.
- Menu in alto, fisso; su telefono pannello `popover` nativo.
- Particelle, listino e tabelle ad angolo vivo. Raggi: 4px campi, 6px pulsanti,
  8px immagini e riquadri dei moduli.

## Regole

- Nessuna etichetta sopra i titoli e nessuna numerazione decorativa.
- `.tragitto` e `.fasi` solo per passi che hanno davvero un ordine.
- Filetti e tabelle al posto di griglie di schede con ombra.
- Il movimento sta nella larghezza del carattere e nella tinta delle celle.
- Il disegno catastale compare solo negli inviti finali, mai sotto il testo.
- I dati dimostrativi si dichiarano sempre come tali.
- Nessuna risorsa da domini esterni.
