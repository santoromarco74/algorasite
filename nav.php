<?php
// Richiede $active impostata dalla pagina chiamante prima dell'include
// (valori: le chiavi di $navItems; stringa vuota o altro per le pagine che
//  nel menu non compaiono, come la privacy e l'area riservata).
$navItems = [
  'foliarium'   => ['href' => 'foliarium.php',   'label' => 'Foliarium'],
  'caso-studio' => ['href' => 'caso-studio.php', 'label' => 'Caso Savona'],
  'chi-siamo'   => ['href' => 'chi-siamo.php',   'label' => 'Lo studio'],
  'contatti'    => ['href' => 'contatti.php',    'label' => 'Contatti'],
];
?>
<header class="barra">
  <div class="w">
    <a href="index.php" class="logo"<?= $active === 'home' ? ' aria-current="page"' : '' ?>>
      <?php /* Il marchio e' incorporato e non richiamato con <img>: solo cosi'
               il suo fill="currentColor" eredita il colore del testo. */ ?>
      <?php readfile(__DIR__ . '/img/marchi/algora-marchio.svg'); ?>
      <span>Algora Studio</span>
    </a>
    <?php /* Su schermo stretto il menu e' un popover nativo: apertura, Esc,
             clic fuori e stato annunciato li gestisce il browser. */ ?>
    <button type="button" class="apri-menu" popovertarget="menu">Menu</button>
    <nav id="menu" popover aria-label="Principale">
      <ul>
        <?php foreach ($navItems as $chiave => $voce): ?>
        <li><a href="<?= $voce['href'] ?>"<?= $active === $chiave ? ' aria-current="page"' : '' ?>><?= $voce['label'] ?></a></li>
        <?php endforeach; ?>
        <li><a class="btn" href="contatti.php#demo">Richiedi una demo</a></li>
      </ul>
    </nav>
  </div>
</header>
