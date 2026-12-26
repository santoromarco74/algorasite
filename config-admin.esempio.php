<?php
/*
 * MODELLO della credenziale dell'area riservata (archivio.php).
 *
 * Per attivare l'accesso, sul server:
 *
 *   1. calcolare l'impronta della password scelta, da riga di comando:
 *
 *      php -r "echo password_hash('LA-TUA-PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
 *
 *      (solo lettere non accentate, numeri e trattini: gli altri caratteri
 *      possono essere alterati dal terminale, che conserva il comando
 *      nella cronologia)
 *
 *   2. copiare questo file in config-admin.php
 *   3. incollare l'impronta al posto della stringa vuota qui sotto
 *
 * config-admin.php e' escluso dal versionamento (.gitignore) come
 * config-db.php. Finche' manca, o l'impronta e' vuota, nessuno puo' entrare.
 *
 * Si conserva l'impronta e non la password: l'algoritmo e' lento per
 * costruzione e usa un "sale" diverso a ogni chiamata, quindi dall'impronta
 * non si risale alla password con una tabella precalcolata.
 */

return [
    'password_hash' => '',
];
