# Design

Sistema visivo del sito, "Mappa e percorso". I valori vivono in `:root` di
`style.css`: se questo file e il foglio di stile divergono, vale il foglio.

## Idea

Foliarium segue una proprietà attraverso il catasto; il sito fa lo stesso. La
home è una mappa catastale a tutto schermo e lo scorrimento percorre una linea
in quattro tappe. Tono sobrio: niente gioco, niente decorazioni che non portino
informazione.

## Colore

| Ruolo | Valore |
| :--- | :--- |
| Demo, menu, inviti | melanzana `#3a0f33`, passaggio del mouse `#54204b` |
| Foliarium | zafferano `#f7ac12` |
| Savona | cielo `#a7d4ea` |
| Studio | corallo `#f4806f` |
| Pagine di servizio e pause | tinta `#f7f1f5` |
| Testo | `#2b0a26`; bianco o `#f3e2ef` su melanzana |

Il testo non è mai grigio e supera 4,5:1 su ogni fondo.

## Caratteri

Gloock 400 per `h1`, `h2`, cifre e prezzi. Figtree per tutto il resto, 18px su
desktop e 17px su telefono; `h3` in Figtree 750.

## Struttura

- Contenitore di 1240px, margine laterale di 20px, fasce a fondo pieno.
- Punto di rottura principale a 861px, ripetuto in `main.js`.
- Menu in basso, uguale ovunque; logo in alto a sinistra su targa bianca.
- Raggi: 8px campi, 10px pulsanti, 18px schede.

## Regole

- Nessuna etichetta sopra i titoli e nessuna numerazione decorativa.
- `.tragitto` (linea con nodi) solo per passi che hanno davvero un ordine.
- Prezzi e dati in righe con filetto, non in griglie di schede uguali.
- Un solo momento animato: la mappa. Con movimento ridotto salta di tappa in
  tappa.
- Nessuna risorsa da domini esterni.
