<?php
/*
 * MODELLO dei parametri per l'avviso email delle nuove richieste.
 *
 * Per attivare gli avvisi, sul server:
 *
 *   1. copiare questo file in config-email.php
 *   2. sostituire i valori qui sotto con quelli veri: server, porta e
 *      utente li indica il pannello dell'hosting, alla voce della casella
 *
 * config-email.php contiene la password della casella, quindi e' escluso
 * dal versionamento (.gitignore) come config-db.php. Finche' manca, il
 * modulo di contatto funziona lo stesso ma nessun avviso parte.
 */

return [
    'host'         => 'mail.esempio.it',
    'porta'        => 465,
    'cifratura'    => 'ssl',                 // 'ssl' con la porta 465, 'tls' con la 587
    'utente'       => 'casella@esempio.it',  // e' anche il mittente dell'avviso
    'password'     => 'password_della_casella',
    'destinatario' => 'info@algorastudio.it',
];
