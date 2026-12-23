/* Algora Studio — comportamenti client-side.
   L'unico e' il percorso sulla mappa della home. Il menu e le domande
   frequenti usano elementi nativi e non hanno bisogno di JavaScript. */

const scena = document.querySelector('.scena');

if (scena) {
  const mappa     = scena.querySelector('svg');
  const piano     = mappa.querySelector('.piano');
  const linea     = mappa.querySelector('.via');
  const cerchi    = [...mappa.querySelectorAll('circle')];
  const toccate   = [...mappa.querySelectorAll('[data-t]')];
  const etichette = [...scena.querySelectorAll('.etichetta')];
  const sezioni   = [...document.querySelectorAll('.tappa')];
  // [x, y, quota del percorso] di ogni tappa, scritti da no_zip/genera-mappa.js
  const tappe     = JSON.parse(mappa.dataset.tappe);
  const lunghezza = linea.getTotalLength();
  const ridotto   = matchMedia('(prefers-reduced-motion: reduce)');

  const limita = (v, min, max) => Math.max(min, Math.min(max, v));
  const mescola = (a, b, t) => a + (b - a) * t;
  const dolce = (t) => (t < .5 ? 4 * t ** 3 : 1 - (-2 * t + 2) ** 3 / 2);

  // Posizione lungo il viaggio: 0 e' l'apertura, da 1 a 4 le tappe.
  // Una tappa e' raggiunta quando la sua sezione sta al centro dello schermo.
  function posizione(altezza) {
    let p = 0;
    sezioni.forEach((sezione, i) => {
      const r = sezione.getBoundingClientRect();
      const distanza = r.top + r.height / 2 - altezza / 2;
      const passo = i ? r.height : (r.height + altezza) / 2;
      p = Math.max(p, Math.min(i + 1, i + 1 - distanza / passo));
    });
    return limita(p, 0, tappe.length);
  }

  function disegna() {
    const largo = scena.clientWidth, alto = scena.clientHeight;
    const stretto = largo <= 860;
    const base = Math.max(largo / 1440, alto / 860);
    // Punto dello schermo su cui si centra la tappa: a destra della scheda
    // su schermo largo, sopra la scheda su telefono.
    const centroX = largo * (stretto ? .5 : .73);
    const centroY = alto * (stretto ? .2 : .47);

    const viste = [
      { x: 1115, y: stretto ? 1010 : 680, k: base * (stretto ? .45 : .72), q: 1 },
      ...tappe.map(([x, y, q]) => ({ x, y, k: base * (stretto ? 1 : 1.45), q })),
    ];

    const p = posizione(alto);
    let i = Math.min(viste.length - 2, Math.floor(p));
    let t = dolce(limita((p - i - .18) / .64, 0, 1));
    if (ridotto.matches) {
      // Movimento ridotto: si salta da una tappa all'altra, senza scorrere.
      i = p < .5 ? 0 : Math.min(viste.length - 2, Math.round(p) - 1);
      t = p < .5 ? 0 : 1;
    }

    const x = mescola(viste[i].x, viste[i + 1].x, t);
    const y = mescola(viste[i].y, viste[i + 1].y, t);
    const k = mescola(viste[i].k, viste[i + 1].k, t);
    const q = mescola(viste[i].q, viste[i + 1].q, t);

    piano.setAttribute('transform',
      `translate(${centroX.toFixed(1)} ${centroY.toFixed(1)}) scale(${k.toFixed(4)}) translate(${(-x).toFixed(1)} ${(-y).toFixed(1)})`);

    // Linea e cerchi tengono lo stesso spessore a ogni ingrandimento.
    const spessore = (stretto ? 4 : 5) / k;
    linea.style.strokeWidth = spessore;
    linea.style.strokeDasharray = lunghezza;
    linea.style.strokeDashoffset = lunghezza * (1 - q);
    cerchi.forEach((c) => {
      c.setAttribute('r', 9 / k);
      c.style.strokeWidth = spessore;
    });
    toccate.forEach((c) => c.classList.toggle('on', Number(c.dataset.t) <= q + .001));

    // Vista d'insieme: tutte le etichette. In viaggio: solo quella raggiunta.
    scena.classList.toggle('insieme', !stretto && i === 0 && t < .3);
    etichette.forEach((e, n) => {
      const ex = centroX + (tappe[n][0] - x) * k;
      const ey = centroY + (tappe[n][1] - y) * k;
      e.style.transform = `translate(${ex.toFixed(1)}px, ${ey.toFixed(1)}px) translate(-50%, -150%)`;
      e.classList.toggle('on', Math.abs(q - tappe[n][2]) < .02);
    });
  }

  let inAttesa = false;
  const aggiorna = () => {
    if (inAttesa) return;
    inAttesa = true;
    requestAnimationFrame(() => { inAttesa = false; disegna(); });
  };
  addEventListener('scroll', aggiorna, { passive: true });
  addEventListener('resize', aggiorna);
  ridotto.addEventListener('change', aggiorna);
  disegna();
}
