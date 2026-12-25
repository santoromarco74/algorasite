/* Algora Studio — comportamenti client-side, caricati solo dalla home.
   Menu e domande frequenti usano elementi nativi e non passano di qui. */

/* ── Prova di ricerca per somiglianza ────────────
   Stesso calcolo di somiglianza() in index.php: distanza di Levenshtein
   rapportata alla lunghezza. Tutto avviene nel browser, non parte nulla. */
const modulo = document.querySelector('.prova-comandi');

if (modulo) {
  const cognome = modulo.querySelector('#cognome');
  const soglia  = modulo.querySelector('#soglia');
  const valore  = modulo.querySelector('#valore-soglia');
  const esito   = modulo.querySelector('#esito');
  const celle   = [...document.querySelectorAll('#foglio li')];

  // Minuscole e senza accenti.
  const piano = (s) => s.trim().toLowerCase().normalize('NFD').replace(/\p{M}/gu, '');

  const distanza = (a, b) => {
    let riga = Array.from({ length: b.length + 1 }, (_, i) => i);
    for (let i = 1; i <= a.length; i++) {
      const nuova = [i];
      for (let j = 1; j <= b.length; j++) {
        nuova[j] = Math.min(riga[j] + 1, nuova[j - 1] + 1, riga[j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
      }
      riga = nuova;
    }
    return riga[b.length];
  };

  const aggiorna = () => {
    const cercato = piano(cognome.value);
    const minimo  = Number(soglia.value);
    let trovati = 0;
    celle.forEach((cella) => {
      const nome  = piano(cella.firstElementChild.textContent);
      const punti = cercato === '' ? 0
        : Math.round(100 * (1 - distanza(cercato, nome) / Math.max(cercato.length, nome.length)));
      const trovato = punti >= minimo;
      cella.classList.toggle('trovato', trovato);
      cella.lastElementChild.textContent = trovato ? `${punti}%` : '';
      if (trovato) trovati++;
    });
    valore.textContent = `${minimo}%`;
    esito.textContent  = `${trovati} nomi su ${celle.length}`;
  };

  modulo.addEventListener('input', aggiorna);
  modulo.addEventListener('submit', (evento) => evento.preventDefault());

  // Un cognome gia' visibile si puo' cercare con un clic.
  document.querySelector('#foglio').addEventListener('click', (evento) => {
    const cella = evento.target.closest('li');
    if (!cella) return;
    cognome.value = cella.firstElementChild.textContent;
    aggiorna();
  });

  aggiorna();   // il browser puo' aver ripristinato i valori dei campi
}

/* ── Giro del prodotto ───────────────────────────
   Un passo e' sempre aperto: accanto c'e' la sua schermata, e senza
   resterebbe un vuoto. */
document.querySelectorAll('#giro summary').forEach((voce) => {
  voce.addEventListener('click', (evento) => {
    if (voce.parentElement.open) evento.preventDefault();
  });
});
