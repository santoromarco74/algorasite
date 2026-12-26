/* Algora Studio — la lente d'ingrandimento.
   Serve alla ricerca della home, alle schermate e alla fascia degli anni.
   Menu e domande frequenti usano elementi nativi e non passano di qui.
   Le lenti sono create da qui: senza JavaScript restano testo e immagini. */

const fermo = matchMedia('(prefers-reduced-motion: reduce)').matches;

// Porta la lente verso un punto con un moto morbido, e si ferma all'arrivo.
function inseguitore(metti) {
  let x, y, metaX, metaY, giro = 0;
  const passo = () => {
    x += (metaX - x) * .16;
    y += (metaY - y) * .16;
    const arrivata = Math.abs(metaX - x) + Math.abs(metaY - y) < .4;
    if (arrivata) { x = metaX; y = metaY; }
    metti(x, y);
    giro = arrivata ? 0 : requestAnimationFrame(passo);
  };
  return (versoX, versoY, subito = false) => {
    metaX = versoX; metaY = versoY;
    if (x === undefined || subito || fermo) { x = metaX; y = metaY; metti(x, y); }
    else if (!giro) giro = requestAnimationFrame(passo);
  };
}

// La lente segue puntatore e dito; quando escono torna al suo posto.
function segui(elemento, vai, torna) {
  const sposta = (evento) => {
    const r = elemento.getBoundingClientRect();
    vai(evento.clientX - r.left, evento.clientY - r.top);
  };
  elemento.addEventListener('pointermove', sposta);
  elemento.addEventListener('pointerdown', sposta);
  elemento.addEventListener('pointerleave', () => torna());
}

/* ── Registro: parole sfocate, nitide sotto la lente ─────────────────
   Due elenchi identici sovrapposti: quello sotto e' sfocato, quello sopra
   e' ritagliato a cerchio. Restituisce i comandi per spostare la lente. */
function creaRegistro(registro) {
  const sotto = registro.querySelector('ul');
  const sopra = sotto.cloneNode(true);
  const anello = document.createElement('span');
  anello.className = 'anello';
  sopra.className = 'nitido';
  registro.append(sopra, anello);
  registro.classList.add('viva');

  const voci = [...sotto.children];
  let corrente = Math.max(0, voci.findIndex((v) => v.classList.contains('si')));
  const vai = inseguitore((x, y) => {
    registro.style.setProperty('--x', `${x}px`);
    registro.style.setProperty('--y', `${y}px`);
  });
  const mostra = (indice = corrente, subito = false) => {
    corrente = indice;
    const v = voci[indice];
    vai(v.offsetLeft + v.offsetWidth / 2, v.offsetTop + v.offsetHeight / 2, subito);
  };

  segui(registro, vai, mostra);
  new ResizeObserver(() => mostra(corrente, true)).observe(registro);
  document.fonts.addEventListener('loadingdone', () => mostra(corrente, true));
  return { voci, nitide: [...sopra.children], mostra };
}

const registro = document.querySelector('.registro');
const comandi = registro && creaRegistro(registro);

/* ── Prova di ricerca per somiglianza (home) ─────────────────────────
   Stesso calcolo di somiglianza() in index.php: distanza di Levenshtein
   rapportata alla lunghezza. Tutto avviene nel browser, non parte nulla. */
const modulo = document.querySelector('.prova');

if (modulo && comandi) {
  const cognome = modulo.querySelector('#cognome');
  const grafie  = modulo.querySelector('#grafie');
  const soglia  = Number(modulo.dataset.soglia);
  const nomi    = comandi.voci.map((v) => v.textContent);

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

  const pulsante = ({ nome, indice, punti }) => {
    const b = document.createElement('button');
    b.type = 'button';
    b.textContent = `${nome} ${punti}%`;
    b.addEventListener('click', () => comandi.mostra(indice));
    return b;
  };

  const aggiorna = () => {
    const cercato = piano(cognome.value);
    const elenco = nomi.map((nome, indice) => {
      const n = piano(nome);
      const punti = cercato === '' ? 0
        : Math.round(100 * (1 - distanza(cercato, n) / Math.max(cercato.length, n.length)));
      return { nome, indice, punti };
    }).sort((a, b) => b.punti - a.punti);
    const trovati = elenco.filter((v) => v.punti >= soglia);

    comandi.nitide.forEach((v, i) => v.classList.toggle('si', trovati.some((t) => t.indice === i)));
    if (trovati.length) grafie.replaceChildren(...trovati.map(pulsante));
    else grafie.textContent = cercato === ''
      ? 'Per esempio Parodi, Gaggero o Astengo.'
      : 'Nessuna grafia simile: prova Parodi o Gaggero.';
    // Verso il nome piu' vicino, anche se ancora incompleto.
    if (elenco[0].punti >= 40) comandi.mostra(elenco[0].indice);
  };

  cognome.addEventListener('input', aggiorna);
  modulo.addEventListener('submit', (evento) => evento.preventDefault());
  aggiorna();   // il browser puo' aver ripristinato il valore del campo
}

/* ── Schermate sotto la lente ────────────────────────────────────────
   data-x e data-y dicono dove sta la lente a riposo, da 0 a 1. */
function mettiLente(riquadro) {
  const foto = riquadro.querySelector('img');
  const lente = document.createElement('span');
  lente.className = 'lente';
  lente.style.backgroundImage = `url("${foto.currentSrc || foto.src}")`;
  riquadro.append(lente);
  riquadro.classList.add('viva');

  const vai = inseguitore((x, y) => {
    const raggio = lente.clientWidth / 2;
    // Non oltre il dettaglio che il file contiene davvero.
    const forza = Math.min(2.2, Math.max(1.4, foto.naturalWidth / foto.offsetWidth * 1.3));
    lente.style.setProperty('--x', `${x}px`);
    lente.style.setProperty('--y', `${y}px`);
    lente.style.backgroundSize = `${foto.offsetWidth * forza}px auto`;
    lente.style.backgroundPosition = `${raggio - x * forza}px ${raggio - y * forza}px`;
  });
  const riposo = (subito = false) =>
    vai(riquadro.offsetWidth * riquadro.dataset.x, riquadro.offsetHeight * riquadro.dataset.y, subito);

  segui(riquadro, vai, riposo);
  new ResizeObserver(() => riposo(true)).observe(riquadro);
}

// Le immagini arrivano solo quando servono: la lente aspetta la sua.
document.querySelectorAll('.zoom').forEach((riquadro) => {
  const foto = riquadro.querySelector('img');
  if (foto.complete && foto.naturalWidth) mettiLente(riquadro);
  else foto.addEventListener('load', () => mettiLente(riquadro), { once: true });
});
