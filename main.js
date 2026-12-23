/* Algora Studio — comportamenti client-side
   Tutti i comandi sono <button> nativi: clic, Invio e Barra spaziatrice
   funzionano senza gestori di tastiera, e lo stato arriva alle tecnologie
   assistive tramite aria-expanded. */

// ── Menu (schermo stretto) ────────────────────────────────────────────
const apriMenu = document.getElementById('apriMenu');
const menu     = document.getElementById('menu');

if (apriMenu && menu) {
  const mostraMenu = (aperto) => {
    menu.classList.toggle('aperto', aperto);
    apriMenu.setAttribute('aria-expanded', String(aperto));
  };
  apriMenu.addEventListener('click', () => mostraMenu(!menu.classList.contains('aperto')));
  menu.addEventListener('click', (e) => { if (e.target.closest('a')) mostraMenu(false); });

  // Esc chiude il menu e riporta il focus sul pulsante che lo ha aperto.
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menu.classList.contains('aperto')) {
      mostraMenu(false);
      apriMenu.focus();
    }
  });
}

// ── Schedario: una cartella aperta per volta ──────────────────────────
const pila = document.querySelector('.pila');

if (pila) {
  const cartelle = [...pila.querySelectorAll(':scope > .sk')];
  const linguetta = (sk) => sk.querySelector(':scope > h2 button');
  const idDi      = (sk) => sk.querySelector(':scope > h2').id;

  // hidden="until-found" nasconde la cartella ma lascia che "Trova nella
  // pagina" ne legga il testo. Dove non esiste, hidden semplice.
  const nascosto = 'onbeforematch' in document.body ? 'until-found' : '';

  const apri = (scelta) => {
    cartelle.forEach((sk) => {
      const aperta = sk === scelta;
      const corpo  = sk.querySelector(':scope > .co');
      sk.classList.toggle('ap', aperta);
      linguetta(sk).setAttribute('aria-expanded', String(aperta));
      if (aperta) {
        corpo.removeAttribute('hidden');
      } else {
        corpo.setAttribute('hidden', nascosto);
        corpo.querySelectorAll('video').forEach((v) => v.pause());
      }
    });
  };

  // Lo spazio da lasciare sopra la linguetta e' in style.css (scroll-margin-top).
  const inquadra = (sk) => sk.querySelector(':scope > h2').scrollIntoView({ block: 'start' });

  // Apre la cartella indicata dall'indirizzo: puo' essere la cartella
  // stessa (#prezzi) o un elemento al suo interno.
  const seguiIndirizzo = () => {
    const id = decodeURIComponent(window.location.hash.slice(1));
    if (!id) { apri(cartelle[0]); return; }

    const meta = document.getElementById(id);
    // Vecchi indirizzi spostati altrove: il segnaposto e' un collegamento
    // e dice da solo dove andare.
    if (meta && meta.matches('a[data-spostato]')) {
      window.location.replace(meta.href);
      return;
    }

    const sk = meta && meta.closest('.sk');
    if (!sk) return;
    apri(sk);
    if (idDi(sk) === id) inquadra(sk); else meta.scrollIntoView();
  };

  cartelle.forEach((sk) => {
    linguetta(sk).addEventListener('click', () => {
      if (window.location.hash !== '#' + idDi(sk)) {
        window.history.pushState(null, '', '#' + idDi(sk));
      }
      apri(sk);
      inquadra(sk);
    });
    // Il browser ha trovato il testo cercato in una cartella chiusa.
    sk.addEventListener('beforematch', () => {
      window.history.replaceState(null, '', '#' + idDi(sk));
      apri(sk);
    });
  });

  // Un collegamento alla cartella dell'indirizzo gia' attuale non genera
  // hashchange: va gestito a parte, o il clic non farebbe nulla.
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href*="#"]');
    if (a && a.href === window.location.href) seguiIndirizzo();
  });

  // Avanti e Indietro generano entrambi gli eventi solo in parte:
  // popstate copre le voci create con pushState, hashchange i collegamenti.
  window.addEventListener('popstate', seguiIndirizzo);
  window.addEventListener('hashchange', seguiIndirizzo);

  // In stampa si apre tutto, poi si torna alla cartella di prima.
  let primaDellaStampa;
  window.addEventListener('beforeprint', () => {
    primaDellaStampa = cartelle.find((sk) => sk.classList.contains('ap'));
    cartelle.forEach((sk) => {
      sk.classList.add('ap');
      sk.querySelector(':scope > .co').removeAttribute('hidden');
    });
  });
  window.addEventListener('afterprint', () => apri(primaDellaStampa));

  apri(cartelle[0]);
  seguiIndirizzo();
}
