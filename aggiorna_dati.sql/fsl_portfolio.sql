-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db
-- Creato il: Mag 27, 2026 alle 19:08
-- Versione del server: 8.0.46
-- Versione PHP: 8.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fsl_portfolio`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `certificazione`
--

CREATE TABLE `certificazione` (
  `id` int NOT NULL,
  `tipologia` varchar(100) NOT NULL,
  `ente_cert` varchar(150) NOT NULL,
  `anno` year NOT NULL,
  `livello` varchar(50) DEFAULT NULL,
  `categoria` enum('linguistica','informatica','altro') NOT NULL DEFAULT 'altro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `certificazione`
--

INSERT INTO `certificazione` (`id`, `tipologia`, `ente_cert`, `anno`, `livello`, `categoria`) VALUES
(1, 'Cambridge English B2 (First)', 'Cambridge Assessment English', '2025', 'B2', 'linguistica'),
(2, 'Certificazione Accenture', 'Accenture S.p.A.', '2026', NULL, 'informatica'),
(3, 'CISCO Networking', 'Cisco Network Academy', '2026', NULL, 'informatica'),
(4, 'ECDL Specialised', 'AICA', '2023', 'Specialised', 'informatica');

-- --------------------------------------------------------

--
-- Struttura della tabella `ente`
--

CREATE TABLE `ente` (
  `id` int NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descrizione` text NOT NULL,
  `sito_web` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `ente`
--

INSERT INTO `ente` (`id`, `nome`, `descrizione`, `sito_web`) VALUES
(1, 'Accenture S.p.A.', 'Società globale di servizi professionali specializzata in IT, consulenza e trasformazione digitale.', 'https://www.accenture.com'),
(2, 'IBM Italia Spa', 'Multinazionale tecnologica leader in cloud, AI e infrastrutture IT.', 'https://www.ibm.com/it-it'),
(3, 'APULIA MAKERS 3D', 'Società pugliese specializzata nella prototipazione rapida e stampa 3D.', NULL),
(4, 'SPRINT SRL', 'Azienda specializzata in formazione e consulenza aziendale.', NULL),
(5, 'ANGELSTAR SRL', 'Azienda operante nel settore dei servizi digitali e comunicazione.', NULL),
(6, 'CivicaMente Srl', 'Impresa formativa simulata (IFS) attiva nel settore della cittadinanza digitale e dell\'innovazione civica.', NULL),
(7, 'NEXT LEVEL ETS', 'Ente del terzo settore focalizzato su percorsi educativi e orientamento per giovani.', NULL),
(8, 'ANFOS SERVIZI S.R.L.', 'Ente di formazione specializzato in sicurezza sul lavoro e corsi online.', NULL),
(9, 'ORIENTA PUGLIA', 'Agenzia per l\'orientamento professionale e l\'inserimento lavorativo in Puglia.', NULL),
(10, 'TIM SPA', 'Telecom Italia, principale operatore di telecomunicazioni italiano.', 'https://www.tim.it'),
(11, 'POLITECNICO DI BARI', 'Ateneo tecnico-scientifico barese, punto di riferimento per ingegneria e informatica nel Sud Italia.', 'https://www.poliba.it'),
(12, 'SSML Bari BONA SFORZA', 'Scuola Superiore per Mediatori Linguistici di Bari.', NULL),
(13, 'Campus Editori srl', 'Casa editrice specializzata in contenuti formativi e scolastici.', NULL),
(14, 'AURIGA S.P.A.', 'Azienda italiana specializzata in soluzioni software per il settore bancario e finanziario.', 'https://www.aurigaspa.com'),
(15, 'Fondazione Megamark Onlus', 'Fondazione legata al gruppo Megamark, attiva nel sociale e nella formazione in Puglia.', NULL),
(16, 'FIDELIS SRLS', 'Società di servizi operante nel settore della consulenza e formazione.', NULL),
(17, 'Università eCampus', 'Università telematica riconosciuta dal MIUR, con sede legale a Novedrate (CO).', 'https://www.uniecampus.it');

-- --------------------------------------------------------

--
-- Struttura della tabella `fsl`
--

CREATE TABLE `fsl` (
  `id` int NOT NULL,
  `titolo` varchar(200) NOT NULL,
  `descrizione` text NOT NULL,
  `id_ente` int NOT NULL,
  `anno_scolastico` varchar(7) NOT NULL DEFAULT '2023/24'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `fsl`
--

INSERT INTO `fsl` (`id`, `titolo`, `descrizione`, `id_ente`, `anno_scolastico`) VALUES
(1, 'Sicurezza sul Lavoro Online', 'Formazione obbligatoria sulla sicurezza nei luoghi di lavoro, erogata in modalità e-learning. Approfondimento delle normative D.Lgs. 81/2008 e delle procedure di prevenzione rischi.', 8, '2023/24'),
(2, 'IFS - Accenture (2023/24)', 'Percorso di Impresa Formativa Simulata in collaborazione con Accenture S.p.A. Simulazione di processi aziendali reali: organizzazione del lavoro, comunicazione professionale e utilizzo di strumenti digitali in contesto d\'impresa.', 1, '2023/24'),
(3, 'Sviluppo Software con IBM (2023/24)', 'Attività formativa con IBM Italia incentrata sullo sviluppo software, architetture cloud e introduzione ai servizi Watson AI. Laboratori pratici su ambienti IBM Cloud.', 2, '2023/24'),
(4, 'Formazione Aziendale SPRINT (2023/24)', 'Percorso formativo con SPRINT SRL su competenze trasversali, teamwork e processi organizzativi aziendali. Attività in aula con simulazioni pratiche.', 4, '2023/24'),
(5, 'Accenture - Formazione Digitale (2024/25)', 'Secondo anno di collaborazione con Accenture S.p.A. Approfondimento su trasformazione digitale, metodologie Agile, introduzione al cloud computing e strumenti di project management.', 1, '2024/25'),
(6, 'Sviluppo Software con IBM (2024/25)', 'Continuazione del percorso IBM con focus su intelligenza artificiale applicata, analisi dei dati e sviluppo di applicazioni enterprise. Workshop pratici su piattaforme IBM.', 2, '2024/25'),
(7, 'Stampa 3D e Prototipazione - Apulia Makers', 'Percorso pratico sulla modellazione 3D e prototipazione rapida. Utilizzo di software CAD, gestione delle stampanti 3D e realizzazione di prototipi funzionali.', 3, '2024/25'),
(8, 'Competenze Digitali - Angelstar (2024/25)', 'Attività formativa su comunicazione digitale, gestione dei social media aziendali e strumenti di marketing online.', 5, '2024/25'),
(9, 'Orientamento Professionale - Next Level', 'Percorso di orientamento al lavoro con attività svolte direttamente presso la struttura. Focus su soft skills, preparazione al colloquio e analisi del mercato del lavoro giovanile.', 7, '2024/25'),
(10, 'Università eCampus - Orientamento', 'Incontro di orientamento universitario con l\'Università telematica eCampus. Presentazione dei percorsi di laurea in ambito informatico e ingegneria.', 17, '2025/26'),
(11, 'Orienta Puglia', 'Partecipazione all\'evento Orienta Puglia per l\'orientamento scolastico e professionale. Incontri con aziende del territorio e sessioni di career guidance.', 9, '2025/26'),
(12, 'TIM SPA - Telecomunicazioni', 'Formazione in aula con TIM S.p.A. su reti di telecomunicazione, infrastrutture 5G e servizi digitali per imprese. Approfondimento su tecnologie di rete e cybersecurity.', 10, '2025/26'),
(13, 'Accenture - AI & Innovation (2025/26)', 'Terzo anno con Accenture. Percorso avanzato su Intelligenza Artificiale generativa, prompt engineering e applicazioni enterprise dell\'AI. Certificazione rilasciata al termine.', 1, '2025/26'),
(14, 'Politecnico di Bari - Laboratori', 'Attività presso il Politecnico di Bari con focus su laboratori di informatica applicata e presentazione dei percorsi di laurea magistrale in ingegneria informatica.', 11, '2025/26'),
(15, 'IFS - CivicaMente Srl', 'Impresa Formativa Simulata con CivicaMente Srl. Simulazione completa di un\'azienda digitale: dalla pianificazione strategica alla gestione operativa, con ruoli e responsabilità reali.', 6, '2025/26'),
(16, 'FIDELIS SRLS - Formazione', 'Attività formativa in aula con FIDELIS SRLS su tematiche di consulenza e gestione aziendale.', 16, '2025/26'),
(17, 'SSML Bari - Mediazione Linguistica', 'Incontro formativo presso la Scuola Superiore per Mediatori Linguistici Bona Sforza di Bari. Approfondimento sul ruolo della comunicazione interculturale in ambito professionale.', 12, '2025/26'),
(18, 'Campus Editori - Editoria Digitale', 'Esperienza pratica presso Campus Editori srl sui processi di produzione editoriale digitale, gestione dei contenuti e strumenti di publishing online.', 13, '2025/26'),
(19, 'AURIGA S.P.A. - Software Bancario', 'Visita e attività formativa presso AURIGA S.P.A., azienda leader in soluzioni software per il settore bancario. Introduzione ai sistemi self-service e alle tecnologie fintech.', 14, '2025/26'),
(20, 'Fondazione Megamark - Terzo Settore', 'Percorso formativo con Fondazione Megamark Onlus su responsabilità sociale d\'impresa, sostenibilità e iniziative di welfare aziendale nel contesto pugliese.', 15, '2025/26'),
(21, 'Competenze Digitali - Angelstar (2025/26)', 'Secondo anno con Angelstar SRL. Attività su strumenti di collaborazione digitale e gestione di progetti in team distribuiti.', 5, '2025/26');

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `certificazione`
--
ALTER TABLE `certificazione`
  ADD PRIMARY KEY (`id`);

--
-- Indici per le tabelle `ente`
--
ALTER TABLE `ente`
  ADD PRIMARY KEY (`id`);

--
-- Indici per le tabelle `fsl`
--
ALTER TABLE `fsl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fsl_ente` (`id_ente`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `certificazione`
--
ALTER TABLE `certificazione`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT per la tabella `ente`
--
ALTER TABLE `ente`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT per la tabella `fsl`
--
ALTER TABLE `fsl`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `fsl`
--
ALTER TABLE `fsl`
  ADD CONSTRAINT `fk_fsl_ente` FOREIGN KEY (`id_ente`) REFERENCES `ente` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
