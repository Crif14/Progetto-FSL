

-- -----------------------------------------------------------
-- Tabella: ente
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS ente (
    id          INT(11)      NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(150) NOT NULL,
    descrizione TEXT         NOT NULL,
    sito_web    VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Tabella: fsl
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS fsl (
    id           INT(11)      NOT NULL AUTO_INCREMENT,
    titolo       VARCHAR(200) NOT NULL,
    descrizione  TEXT         NOT NULL,
    data_inizio  DATE         NOT NULL,
    data_fine    DATE         NOT NULL,
    id_ente      INT(11)      NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_fsl_ente FOREIGN KEY (id_ente) REFERENCES ente(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Dati di esempio
-- -----------------------------------------------------------
INSERT INTO ente (nome, descrizione, sito_web) VALUES
('Accenture',
 'Accenture è una società globale di servizi professionali specializzata in IT, consulenza e operazioni digitali.',
 'https://www.accenture.com'),
('Deloitte',
 'Deloitte offre servizi di audit, consulenza, tax e advisory a livello mondiale.',
 'https://www.deloitte.com'),
('Comune di Bari',
 'Ente locale che gestisce i servizi pubblici della città di Bari, impegnato nella digitalizzazione della PA.',
 'https://www.comune.bari.it');

INSERT INTO fsl (titolo, descrizione, data_inizio, data_fine, id_ente) VALUES
('Sviluppo Dashboard Interna',
 'Progettazione e implementazione di una dashboard web per la visualizzazione di KPI aziendali, con grafici interattivi e integrazione API REST. Stack utilizzato: PHP, MySQL, Chart.js.',
 '2023-09-01', '2023-12-20', 1),
('Analisi Dati & Reportistica',
 'Raccolta, pulizia e analisi di dataset aziendali tramite Python e Excel avanzato. Creazione di report automatizzati e presentazione dei risultati al team dirigenziale.',
 '2024-01-15', '2024-04-30', 2),
('Portale Digitale Cittadini',
 'Contributo allo sviluppo del portale online per la prenotazione di servizi comunali. Implementazione del sistema di autenticazione e del modulo richieste.',
 '2024-05-06', '2024-07-31', 3);
