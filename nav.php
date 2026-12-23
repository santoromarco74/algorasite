<?php
// Richiede $active impostata dalla pagina chiamante prima dell'include
// (valori: le chiavi di $navItems; stringa vuota o altro per le pagine che
//  nel menu non compaiono, come la privacy e l'area riservata).
$navItems = [
  'home'        => ['href' => 'index.php',       'label' => 'Home'],
  'foliarium'   => ['href' => 'foliarium.php',   'label' => 'Foliarium'],
  'caso-studio' => ['href' => 'caso-studio.php', 'label' => 'Savona'],
  'chi-siamo'   => ['href' => 'chi-siamo.php',   'label' => 'Studio'],
  'contatti'    => ['href' => 'contatti.php',    'label' => 'Demo', 'classe' => 'demo'],
];
?>
<nav aria-label="Principale">
  <a href="index.php" class="logo targa">
    <?php /* Il marchio e' incorporato e non richiamato con <img>: solo cosi'
             il suo fill="currentColor" eredita il colore del testo. */ ?>
    <?php readfile(__DIR__ . '/img/marchi/algora-marchio.svg'); ?>
    <span>Algora Studio</span>
  </a>
  <div class="dock">
    <ul>
      <?php foreach ($navItems as $chiave => $voce): ?>
      <li><a href="<?= $voce['href'] ?>"<?= isset($voce['classe']) ? ' class="' . $voce['classe'] . '"' : '' ?><?= $active === $chiave ? ' aria-current="page"' : '' ?>><?= $voce['label'] ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</nav>
