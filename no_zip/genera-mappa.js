// Genera img/mappa-percorso.svg, la mappa della home.
// Uso, dalla radice del progetto: node no_zip/genera-mappa.js > img/mappa-percorso.svg
//
// La mappa e' illustrativa: non riproduce un foglio catastale vero. Un'area
// viene divisa piu' volte in quadrilateri; le prime divisioni lasciano lo
// spazio delle strade. Il seme e' fisso, quindi il risultato e' sempre uguale.
// Il disegno porta con se' i dati che servono a main.js:
//   data-tappe  centro di ogni tappa e quota del percorso a cui si trova (0-1)
//   data-t      quota a cui il percorso entra nella particella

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

const dentro = (p, q) => {
  let r = false;
  for (let i = 0, j = 3; i < 4; j = i++) {
    if ((q[i][1] > p[1]) !== (q[j][1] > p[1]) &&
        p[0] < (q[j][0] - q[i][0]) * (p[1] - q[i][1]) / (q[j][1] - q[i][1]) + q[i][0]) r = !r;
  }
  return r;
};
const vicina = (p) => particelle.reduce((b, q) => dist(centro(q), p) < dist(centro(b), p) ? q : b, particelle[0]);

const tappe = [[900, 330], [1370, 470], [1330, 900], [1040, 1030]]
  .map((p) => centro(vicina(p)).map(Math.round));
const linea = [[620, 560], ...tappe, [640, 1240]];

const lunghezze = linea.slice(1).map((p, i) => dist(p, linea[i]));
const totale = lunghezze.reduce((a, b) => a + b, 0);
const quota = new Map(), quoteTappe = [];
let fatto = 0;
linea.slice(1).forEach((p, i) => {
  for (let k = 0; k <= 80; k++) {
    const q = particelle.find((z) => dentro(tra(linea[i], p, k / 80), z));
    if (q && !quota.has(q)) quota.set(q, (fatto + lunghezze[i] * k / 80) / totale);
  }
  fatto += lunghezze[i];
  quoteTappe.push(fatto / totale);
});

const accesi = ['z', 'r', 'k', 'g'];
let n = 0;
const tracciati = particelle.map((q) => {
  const t = quota.get(q), base = `p${Math.floor(caso() * 4)}`;
  const d = `M${q.map((p) => p.map(Math.round).join(' ')).join('L')}Z`;
  return t === undefined
    ? `<path class="${base}" d="${d}"/>`
    : `<path class="${base} ${accesi[n++ % 4]}" data-t="${t.toFixed(3)}" d="${d}"/>`;
}).join('\n');

const dati = tappe.map((p, i) => [...p, +quoteTappe[i].toFixed(4)]);
// La trasformazione iniziale vale solo se JavaScript non parte: inquadra il
// percorso intero. Con JavaScript la calcola main.js.
console.log(`<svg xmlns="http://www.w3.org/2000/svg" focusable="false" data-tappe="${JSON.stringify(dati)}">
<g class="piano" transform="translate(1051 404) scale(.72) translate(-1115 -680)">
${tracciati}
<path class="via" d="M${linea.map((p) => p.join(' ')).join('L')}"/>
${tappe.map((p) => `<circle cx="${p[0]}" cy="${p[1]}" r="12"/>`).join('\n')}
</g>
</svg>`);
