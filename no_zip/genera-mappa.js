// Genera img/mappa-catastale.svg, il disegno di fondo degli inviti finali.
// Uso, dalla radice del progetto: node no_zip/genera-mappa.js > img/mappa-catastale.svg
//
// La mappa e' illustrativa: non riproduce un foglio catastale vero. Un'area
// viene divisa piu' volte in quadrilateri; le prime divisioni lasciano lo
// spazio delle strade. Il seme e' fisso, quindi il risultato e' sempre uguale.
// Le particelle sono a solo contorno e numerate, come su un foglio di mappa;
// poche hanno la tinta rosa con cui il catasto d'epoca segnava i fabbricati.

let seme = 20;
const caso = () => {
  seme = (seme * 16807) % 2147483647;
  return seme / 2147483647;
};
const tra = (a, b, t) => [a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t];
const dist = (a, b) => Math.hypot(a[0] - b[0], a[1] - b[1]);
const centro = (q) => [0, 1].map((i) => q.reduce((s, p) => s + p[i], 0) / 4);

// Restringe un isolato verso il proprio centro, per far posto alla strada.
const stringi = (q, g) => {
  const c = centro(q);
  return q.map((p) => {
    const v = [c[0] - p[0], c[1] - p[1]], l = Math.hypot(...v);
    return [p[0] + v[0] / l * g, p[1] + v[1] / l * g];
  });
};

const particelle = [];
function dividi(q, livello) {
  const w = dist(q[0], q[1]) + dist(q[3], q[2]);
  const h = dist(q[1], q[2]) + dist(q[0], q[3]);
  if (livello <= 0 || (livello < 3 && caso() < .16) || Math.max(w, h) < 190) {
    particelle.push(q);
    return;
  }
  const t1 = .36 + caso() * .28, t2 = t1 + (caso() - .5) * .14;
  let a, b;
  if (w > h) {
    const m = tra(q[0], q[1], t1), n = tra(q[3], q[2], t2);
    a = [q[0], m, n, q[3]]; b = [m, q[1], q[2], n];
  } else {
    const m = tra(q[0], q[3], t1), n = tra(q[1], q[2], t2);
    a = [q[0], q[1], n, m]; b = [m, n, q[2], q[3]];
  }
  let strada = 0;
  if (livello >= 8) strada = 13;
  else if (livello >= 6) strada = 8;
  if (strada) { a = stringi(a, strada); b = stringi(b, strada); }
  dividi(a, livello - 1);
  dividi(b, livello - 1);
}
dividi([[-700, -500], [2500, -600], [2600, 2900], [-650, 2800]], 10);

// Riquadro visibile del foglio.
const L = 1600, A = 760;
const visibili = particelle.filter((q) => {
  const c = centro(q);
  return c[0] > -80 && c[0] < L + 80 && c[1] > -80 && c[1] < A + 80;
});

const contorni = visibili.map((q) => `M${q.map((p) => p.map(Math.round).join(' ')).join('L')}Z`);
// Una particella su undici, solo nella meta' destra: a sinistra sta il testo.
const tinte = contorni.filter((_, i) => i % 11 === 4 && centro(visibili[i])[0] > L * .55);
const numeri = visibili.map((q, i) => {
  const [x, y] = centro(q).map(Math.round);
  return `<text x="${x}" y="${y + 5}">${i + 101}</text>`;
});

console.log(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${L} ${A}" preserveAspectRatio="xMaxYMid slice">
<path fill="#f3b3ab" d="${tinte.join('')}"/>
<path fill="none" stroke="#4d7a69" stroke-width="1.5" stroke-linejoin="round" d="${contorni.join('')}"/>
<g fill="#6f9a89" font-family="Arial, sans-serif" font-size="13" text-anchor="middle">${numeri.join('')}</g>
</svg>`);
