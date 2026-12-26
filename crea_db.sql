-- Creazione e selezione del database
CREATE DATABASE IF NOT EXISTS algorast_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE algorast_db;

-- Tabella delle richieste di contatto inviate dal modulo web.
--
-- La colonna consenso_privacy non registra soltanto che la casella era
-- spuntata: l'articolo 7 del GDPR richiede di poter dimostrare che il
-- consenso e' stato prestato, quindi si conserva anche il momento in cui
-- e' avvenuto. Coincide con data_invio, ma tenerlo separato mantiene il
-- dato leggibile se in futuro il consenso venisse raccolto altrove.
CREATE TABLE IF NOT EXISTS contatti (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    nome             VARCHAR(100) NOT NULL,
    ente             VARCHAR(100),
    email            VARCHAR(100) NOT NULL,
    tipo             VARCHAR(50),
    messaggio        TEXT         NOT NULL,
    consenso_privacy TINYINT(1)   NOT NULL DEFAULT 0,
    data_consenso    DATETIME     DEFAULT NULL,
    data_invio       DATETIME     DEFAULT CURRENT_TIMESTAMP,
    data_lettura     DATETIME     DEFAULT NULL   -- vuota: richiesta ancora nuova
) ENGINE=InnoDB;

-- Tentativi di accesso all'area riservata: servono a fermare chi prova
-- password a ripetizione e a mostrare gli ultimi accessi. Le righe piu'
-- vecchie di 90 giorni le cancella archivio.php.
CREATE TABLE IF NOT EXISTS accessi (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    momento  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ip       VARCHAR(45) NOT NULL,
    riuscito TINYINT(1)  NOT NULL DEFAULT 0,
    INDEX (ip, momento)
) ENGINE=InnoDB;

-- Aggiornamento di una tabella gia' esistente: aggiunge il segno di
-- lettura usato dall'area riservata. Su una tabella appena creata da questo
-- script la colonna c'e' gia': l'errore "Duplicate column" va ignorato.
ALTER TABLE contatti
    ADD COLUMN data_lettura DATETIME DEFAULT NULL;

-- Se la tabella esiste gia' da una versione precedente senza queste due
-- colonne, CREATE TABLE IF NOT EXISTS non le aggiunge: serve eseguire
-- anche questo ALTER (fallisce se sono gia' presenti, in tal caso va
-- ignorato):
ALTER TABLE contatti
    ADD COLUMN consenso_privacy TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN data_consenso    DATETIME   DEFAULT NULL;
