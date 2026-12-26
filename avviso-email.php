<?php
/*
 * Avviso email di una nuova richiesta di contatto.
 *
 * Si chiama dopo il salvataggio nel database, che resta l'archivio di
 * riferimento: se l'invio fallisce la richiesta non si perde, il visitatore
 * vede comunque la conferma e il motivo finisce nel log del server.
 */

use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/lib/phpmailer/Exception.php';
require_once __DIR__ . '/lib/phpmailer/PHPMailer.php';
require_once __DIR__ . '/lib/phpmailer/SMTP.php';

/** Manda l'avviso. Restituisce false, senza eccezioni, se non e' partito. */
function avvisaRichiesta(int $id, string $nome, string $ente, string $email, string $tipo, string $messaggio): bool
{
    if (!is_file(__DIR__ . '/config-email.php')) {
        error_log('[algora] avvisi email non attivi: copiare config-email.esempio.php in config-email.php');
        return false;
    }

    try {
        // static: require_once restituisce i parametri solo la prima volta.
        static $cfg = null;
        $cfg ??= require_once __DIR__ . '/config-email.php';

        $posta = new PHPMailer(true);
        $posta->isSMTP();
        $posta->CharSet    = PHPMailer::CHARSET_UTF8;
        $posta->Host       = $cfg['host'];
        $posta->Port       = $cfg['porta'];
        $posta->SMTPSecure = $cfg['cifratura'] === 'tls'
            ? PHPMailer::ENCRYPTION_STARTTLS
            : PHPMailer::ENCRYPTION_SMTPS;
        $posta->SMTPAuth   = true;
        $posta->Username   = $cfg['utente'];
        $posta->Password   = $cfg['password'];

        // Il visitatore aspetta la pagina di conferma: un server di posta
        // che non risponde non deve trattenerlo per minuti.
        $posta->Timeout = 8;
        $posta->getSMTPInstance()->Timelimit = 8;

        // Il mittente e' la casella del sito: spedire a nome del visitatore
        // farebbe fallire i controlli antispam del suo dominio. Il suo
        // indirizzo va in Reply-To, cosi' "Rispondi" scrive a lui.
        $posta->setFrom($cfg['utente'], 'Sito Algora Studio');
        $posta->addAddress($cfg['destinatario']);
        $posta->addReplyTo($email, $nome);

        // Testo semplice: cio' che scrive il visitatore non viene mai
        // interpretato come HTML dal programma di posta.
        $posta->Subject = 'Nuova richiesta dal sito: ' . $nome;
        $posta->Body =
            "Nome: $nome\n"
            . 'Ente: ' . ($ente !== '' ? $ente : 'non indicato') . "\n"
            . "Email: $email\n"
            . 'Categoria: ' . ($tipo !== '' ? $tipo : 'non indicata') . "\n\n"
            . $messaggio . "\n\n"
            . "--\n"
            . "Richiesta n. $id. Rispondendo a questa email scrivi a chi l'ha inviata.\n"
            . "Archivio: https://www.algorastudio.it/archivio.php\n";

        return $posta->send();
    } catch (Throwable $e) {
        error_log('[algora] avviso email per la richiesta n. ' . $id . ' non partito: ' . $e->getMessage());
        return false;
    }
}
