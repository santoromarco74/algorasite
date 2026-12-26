<?php
// Testata HTML comune a tutte le pagine. La pagina imposta prima dell'include:
//   $titolo       titolo per Open Graph; il tag <title> lo scrive la pagina
//   $descrizione  meta description e Open Graph (assente = pagina di servizio,
//                 che non va indicizzata)
//   $percorso     indirizzo canonico relativo alla radice, '' per la home
//   $script       true se la pagina usa main.js
$sito = 'https://algorastudio.it/';
$e = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if (isset($descrizione)): ?>
<meta name="description" content="<?= $e($descrizione) ?>">
<link rel="canonical" href="<?= $sito . $percorso ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Algora Studio">
<meta property="og:locale" content="it_IT">
<meta property="og:title" content="<?= $e($titolo) ?>">
<meta property="og:description" content="<?= $e($descrizione) ?>">
<meta property="og:url" content="<?= $sito . $percorso ?>">
<meta property="og:image" content="<?= $sito ?>img/anteprima-social.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<?php else: ?>
<meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="icon" href="img/marchi/favicon-32.png" type="image/png" sizes="32x32">
<link rel="apple-touch-icon" href="img/marchi/apple-touch-icon.png">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#f9f6ef">
<link rel="preload" href="fonts/bodoni-moda.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="fonts/hanken-grotesk.woff2" as="font" type="font/woff2" crossorigin>
<?php /* La data di modifica nell'indirizzo fa scaricare il file nuovo dopo ogni
         aggiornamento: l'hosting lo fa tenere in memoria ai browser per 7 giorni. */ ?>
<link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
<?php if (!empty($script)): ?>
<script src="main.js?v=<?= filemtime(__DIR__ . '/main.js') ?>" defer></script>
<?php endif; ?>
