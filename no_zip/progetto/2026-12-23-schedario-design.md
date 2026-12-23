# Nuovo layout "Schedario" — progetto

Stato: approvato da Marco e realizzato il 23/12/2026.
Bozza di riferimento: concept "Schedario" (Home e Foliarium), scelto da Marco il 23/12/2026.

## Perché

Il corso è superato: il sito ora è quello vero dello studio. Il layout attuale
va stravolto, non ritoccato: più moderno, con un tocco classico. Il sito resta
centrato su Algora Studio, con una pagina dedicata a Foliarium e alla demo.

**Riuscito se:** a colpo d'occhio non somiglia al sito di prima; dalla Home si
arriva alla richiesta di demo con un clic; tutto funziona da telefono e tastiera.

**Fallito se:** resta la struttura a fasce con etichetta, titolo e riquadri; un
contenuto si perde perché chiuso in una scheda; l'archivio contatti smette di
funzionare.

## Approcci considerati

| Approccio | Esito |
|---|---|
| Registro, Rivista, Attuale ripulito | Scartati: troppo vicini al sito esistente |
| Mappa catastale navigabile | Non scelta |
| Cronologia orizzontale | Non scelta: scorrimento laterale insolito |
| Mosaico filtrato per domanda | Non scelto: struttura già molto vista |
| **Schedario** | **Scelto** |

Rischio noto dello Schedario: tono giocoso per un ente pubblico. Lo compensano
testi sobri e la grafia classica dei titoli.

## Come funziona

Ogni pagina è una pila di cartelle colorate con linguetta. Una sola è aperta; le
altre restano visibili sopra e sotto. Clic sulla linguetta: la scheda si apre.

- Ogni scheda ha un indirizzo proprio (`foliarium.php#prezzi`): si può linkare,
  e il tasto Indietro torna alla scheda precedente.
- Il testo delle schede chiuse resta nell'HTML ed è trovabile con la ricerca del
  browser, che apre la scheda giusta (`hidden="until-found"`). Dove non è
  supportato, le schede si aprono comunque a mano.
- Senza JavaScript tutte le schede sono aperte, una sotto l'altra.
- Linguette = `<button aria-expanded>` dentro un `<h2>`, azionabili da tastiera.
- Animazione breve, assente con `prefers-reduced-motion`.
- Telefono: stesse cartelle in verticale; aprendo una scheda la vista si porta
  sulla sua linguetta. Menu completo dietro un pulsante "Menu".
- "Richiedi una demo" è sempre nella barra e apre `foliarium.php#demo`.

## Pagine e schede

| Pagina | Schede |
|---|---|
| Home | Studio · Metodo · Foliarium · Savona · Chi siamo |
| Foliarium | Foliarium · Funzioni · In funzione (filmato e schermate) · Prezzi · Requisiti · Demo |
| Chi siamo | Studio · Valori · Approccio · Strumenti · Futuro |
| Caso studio | Savona · Problema · Soluzione · Sei fasi · Risultati |
| Contatti | Scrivici · Perché noi · Domande frequenti |
| Privacy, esito del modulo, area riservata | Una sola scheda bianca, sempre aperta |

- I contenuti attuali restano tutti; i testi si accorciano dove ripetono.
- Prezzi contiene licenze, assistenza e nota per la Pubblica Amministrazione.
- Il modulo demo passa da Contatti a Foliarium. Contatti tiene un modulo generico.
- Gli indirizzi esistenti restano validi: `#prezzi`, `#valori`, `#approccio`,
  `#cookie`; `contatti.php#demo` porta a `foliarium.php#demo`.

## Aspetto

- **Colori:** fondo quasi nero `#17130f`; schede arancio `#ff6a3d`, giallo
  `#ffcb3d`, azzurro `#9ccfff`, rosa `#ffb7d5`, menta `#a8e0b0` (sesta scheda),
  bianco (sempre l'ultima). Testo scuro su tutte le schede, contrasto almeno
  4,5:1. Pergamena, inchiostro e oro escono dal sito.
- **Caratteri:** Young Serif per titoli e linguette, Figtree per il testo.
  Licenza libera (OFL), ospitati in `fonts/`: nessuna richiesta a terzi. I
  vecchi caratteri si rimuovono.
- **Marchio:** resta la "A" attuale, in bianco sulla barra.

## Vincoli

- PHP, CSS e JavaScript scritti a mano, senza framework né compilazione.
- Nomi dei campi e tabella `contatti` invariati. Validazione, consenso, token
  anti-CSRF e accesso all'area riservata non si toccano.
- In caso di errore, l'esito rimanda al modulo di provenienza (demo o contatti).
- Canonical, Open Graph e JSON-LD si conservano; `theme-color` si aggiorna.
- HTML e CSS validi, nessuna violazione axe, nessuno scorrimento orizzontale a 360px.
- La relazione va aggiornata in italiano e in inglese; il modulo `.docx` va riletto.

## Fuori da questo lavoro

- Avviso email per le nuove richieste: lavoro separato, subito dopo.
- Pubblicazione online: si fa solo su richiesta di Marco.

## Da decidere (Marco)

1. **Prezzo Sito con assistenza Standard.** Oggi € 4.800, ma € 3.600 + € 2.400
   fa € 6.000. La nota per la PA usa € 4.800 per dichiarare che tutti i pacchetti
   stanno sotto € 4.999. Fino a una risposta: si tolgono i totali "Con assistenza
   Standard" e la frase sulla soglia, si tengono i prezzi singoli.
2. **Catasto del 1830 "post-unitario".** L'Unità è del 1861. Fino a una risposta
   si toglie l'aggettivo e resta la data.

## Lasciato a chi realizza

Suddivisione dei file CSS, dettagli dell'animazione, disposizione interna di ogni
scheda purché coerente con la bozza, ritaglio delle schermate.
