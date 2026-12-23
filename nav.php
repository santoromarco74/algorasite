<?php
// Richiede $active impostata dalla pagina chiamante prima dell'include
// (valori: 'home', 'chi-siamo', 'foliarium', 'caso-studio', 'contatti';
//  un altro valore per le pagine che nel menu non compaiono, come l'area
//  riservata e la privacy)
$navItems = [
  'home'        => ['href' => 'index.php',       'label' => 'Studio'],
  'foliarium'   => ['href' => 'foliarium.php',   'label' => 'Foliarium'],
  'caso-studio' => ['href' => 'caso-studio.php', 'label' => 'Caso studio'],
  'chi-siamo'   => ['href' => 'chi-siamo.php',   'label' => 'Chi siamo'],
  'contatti'    => ['href' => 'contatti.php',    'label' => 'Contatti'],
];
?>
<nav class="barra" aria-label="Principale">
  <a href="index.php" class="logo">
    <?php /* Il marchio e' incorporato nella pagina invece che richiamato con
             <img>: solo cosi' il suo fill="currentColor" puo' ereditare il
             colore del testo circostante. Il file resta unico e condiviso. */ ?>
    <?php readfile(__DIR__ . '/img/marchi/algora-marchio.svg'); ?>
    <span>Algora Studio</span>
  </a>
  <ul class="menu" id="menu">
    <?php foreach ($navItems as $key => $item): ?>
    <li><a href="<?= $item['href'] ?>"<?= $active === $key ? ' aria-current="page"' : '' ?>><?= $item['label'] ?></a></li>
    <?php endforeach; ?>
  </ul>
  <a href="foliarium.php#demo" class="btn btn-chiaro"><span class="lungo">Richiedi una demo</span><span class="corto">Demo</span></a>
  <button type="button" class="apri-menu" id="apriMenu" aria-controls="menu" aria-expanded="false">Menu</button>
</nav>
