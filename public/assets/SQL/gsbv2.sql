-- Adminer 4.8.4 MySQL 9.1.0 dump

create database gsbv2;

use database gsbv2;

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `etat`;
CREATE TABLE `etat` (
  `id` char(2) NOT NULL,
  `libelle` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `etat` (`id`, `libelle`) VALUES
('CL',	'Saisie clôturée'),
('CR',	'Fiche créée, saisie en cours'),
('RB',	'Remboursée'),
('VA',	'Validée et mise en paiement');

DROP TABLE IF EXISTS `fichefrais`;
CREATE TABLE `fichefrais` (
  `idVisiteur` char(4) NOT NULL,
  `mois` char(6) NOT NULL,
  `nbjustificatifs` int DEFAULT NULL,
  `montantValide` decimal(10,2) DEFAULT NULL,
  `dateModif` date DEFAULT NULL,
  `idetat` char(2) DEFAULT 'CR',
  PRIMARY KEY (`idVisiteur`,`mois`),
  KEY `idetat` (`idetat`),
  CONSTRAINT `fichefrais_ibfk_1` FOREIGN KEY (`idVisiteur`) REFERENCES `visiteur` (`id`),
  CONSTRAINT `fichefrais_ibfk_2` FOREIGN KEY (`idetat`) REFERENCES `etat` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `fichefrais` (`idVisiteur`, `mois`, `nbjustificatifs`, `montantValide`, `dateModif`, `idetat`) VALUES
('f21',	'202503',	0,	0.00,	'2025-03-27',	'CR'),
('f21',	'202509',	0,	0.00,	'2025-09-04',	'CR'),
('f21',	'202510',	0,	0.00,	'2025-10-01',	'CR');

DROP TABLE IF EXISTS `fraisforfait`;
CREATE TABLE `fraisforfait` (
  `id` char(3) NOT NULL,
  `libelle` char(20) DEFAULT NULL,
  `montant` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `fraisforfait` (`id`, `libelle`, `montant`) VALUES
('ETP',	'Forfait Etape',	110.00),
('KM',	'Frais Kilométrique',	0.62),
('NUI',	'Nuitée Hôtel',	80.00),
('REP',	'Repas Restaurant',	25.00);

DROP TABLE IF EXISTS `lignefraisforfait`;
CREATE TABLE `lignefraisforfait` (
  `idvisiteur` char(4) NOT NULL,
  `mois` char(6) NOT NULL,
  `idfraisforfait` char(3) NOT NULL,
  `quantite` int DEFAULT NULL,
  PRIMARY KEY (`idvisiteur`,`mois`,`idfraisforfait`),
  KEY `idfraisforfait` (`idfraisforfait`),
  CONSTRAINT `lignefraisforfait_ibfk_1` FOREIGN KEY (`idvisiteur`) REFERENCES `visiteur` (`id`),
  CONSTRAINT `lignefraisforfait_ibfk_2` FOREIGN KEY (`idfraisforfait`) REFERENCES `fraisforfait` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `lignefraisforfait` (`idvisiteur`, `mois`, `idfraisforfait`, `quantite`) VALUES
('f21',	'202503',	'KM',	11),
('f21',	'202503',	'NUI',	23),
('f21',	'202503',	'REP',	3),
('f21',	'202510',	'ETP',	0),
('f21',	'202510',	'KM',	0),
('f21',	'202510',	'NUI',	10000),
('f21',	'202510',	'REP',	0);

DROP TABLE IF EXISTS `lignefraishorsforfait`;
CREATE TABLE `lignefraishorsforfait` (
  `id` int NOT NULL AUTO_INCREMENT,
  `idVisiteur` char(4) NOT NULL,
  `mois` char(6) NOT NULL,
  `libelle` varchar(100) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `montant` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idVisiteur` (`idVisiteur`),
  CONSTRAINT `lignefraishorsforfait_ibfk_1` FOREIGN KEY (`idVisiteur`) REFERENCES `visiteur` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `lignefraishorsforfait` (`id`, `idVisiteur`, `mois`, `libelle`, `date`, `montant`) VALUES
(199,	'b59',	'ABCDEF',	'LabelRandom',	'2025-03-13',	10.00),
(2003,	'f21',	'202503',	'Test',	'2025-03-27',	100.00),
(2004,	'f21',	'202503',	'Test',	'2025-03-27',	100.00),
(2005,	'f21',	'202503',	'Test2',	'2025-03-28',	50.00),
(2006,	'f21',	'202503',	'Test2',	'2025-03-28',	50.00),
(2007,	'f21',	'202503',	'Test2',	'2025-03-28',	50.00),
(2008,	'f21',	'202503',	'Test2',	'2025-03-28',	50.00),
(2009,	'f21',	'202503',	'Test2',	'2025-03-28',	50.00),
(2010,	'f21',	'202509',	'EQ',	'2024-05-17',	1000.00);

DROP TABLE IF EXISTS `notefrais`;
CREATE TABLE `notefrais` (
  `id` int NOT NULL AUTO_INCREMENT,
  `idVisiteur` char(4) NOT NULL,
  `mois` char(6) NOT NULL,
  `montantTotal` decimal(10,2) NOT NULL,
  `dateCreation` date NOT NULL,
  `dateModif` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `idEtat` char(2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idVisiteur` (`idVisiteur`),
  KEY `idEtat` (`idEtat`),
  CONSTRAINT `notefrais_ibfk_1` FOREIGN KEY (`idVisiteur`) REFERENCES `visiteur` (`id`),
  CONSTRAINT `notefrais_ibfk_2` FOREIGN KEY (`idEtat`) REFERENCES `etat` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `notefrais` (`id`, `idVisiteur`, `mois`, `montantTotal`, `dateCreation`, `dateModif`, `idEtat`) VALUES
(1,	'a131',	'202301',	125.50,	'2023-01-15',	'2025-03-13 13:12:11',	'CR'),
(2,	'a131',	'202302',	210.75,	'2023-02-10',	'2025-03-13 13:12:11',	'VA'),
(3,	'a131',	'202303',	185.30,	'2023-03-12',	'2025-03-13 13:12:11',	'RB'),
(4,	'a17',	'202301',	95.20,	'2023-01-20',	'2025-03-13 13:12:11',	'VA'),
(5,	'a17',	'202302',	145.60,	'2023-02-18',	'2025-03-13 13:12:11',	'RB'),
(6,	'a17',	'202303',	180.30,	'2023-03-22',	'2025-03-13 13:12:11',	'CR'),
(7,	'a55',	'202301',	175.80,	'2023-01-08',	'2025-03-13 13:12:11',	'RB'),
(8,	'a55',	'202302',	130.25,	'2023-02-15',	'2025-03-13 13:12:11',	'VA'),
(9,	'a55',	'202303',	200.50,	'2023-03-10',	'2025-03-13 13:12:11',	'CR'),
(10,	'a93',	'202301',	85.30,	'2023-01-22',	'2025-03-13 13:12:11',	'VA'),
(11,	'a93',	'202302',	165.75,	'2023-02-18',	'2025-03-13 13:12:11',	'CR'),
(12,	'a93',	'202303',	140.40,	'2023-03-25',	'2025-03-13 13:12:11',	'RB'),
(13,	'b13',	'202301',	110.20,	'2023-01-25',	'2025-03-13 13:12:11',	'RB'),
(14,	'b13',	'202302',	195.60,	'2023-02-20',	'2025-03-13 13:12:11',	'VA'),
(15,	'b13',	'202303',	170.30,	'2023-03-15',	'2025-03-13 13:12:11',	'CR'),
(16,	'b16',	'202301',	135.40,	'2023-01-12',	'2025-03-13 13:12:11',	'VA'),
(17,	'b16',	'202302',	225.80,	'2023-02-08',	'2025-03-13 13:12:11',	'RB'),
(18,	'b16',	'202303',	190.25,	'2023-03-18',	'2025-03-13 13:12:11',	'CR'),
(19,	'b19',	'202301',	90.60,	'2023-01-18',	'2025-03-13 13:12:11',	'CR'),
(20,	'b19',	'202302',	170.30,	'2023-02-22',	'2025-03-13 13:12:11',	'VA'),
(21,	'b19',	'202303',	215.75,	'2023-03-12',	'2025-03-13 13:12:11',	'RB'),
(22,	'b25',	'202301',	120.40,	'2023-01-15',	'2025-03-13 13:12:11',	'RB'),
(23,	'b25',	'202302',	185.20,	'2023-02-20',	'2025-03-13 13:12:11',	'VA'),
(24,	'b25',	'202303',	150.60,	'2023-03-25',	'2025-03-13 13:12:11',	'CR'),
(25,	'b28',	'202301',	155.30,	'2023-01-10',	'2025-03-13 13:12:11',	'VA'),
(26,	'b28',	'202302',	230.75,	'2023-02-18',	'2025-03-13 13:12:11',	'RB'),
(27,	'b28',	'202303',	175.40,	'2023-03-22',	'2025-03-13 13:12:11',	'CR'),
(28,	'b34',	'202301',	105.60,	'2023-01-25',	'2025-03-13 13:12:11',	'CR'),
(29,	'b34',	'202302',	160.30,	'2023-02-15',	'2025-03-13 13:12:11',	'VA'),
(30,	'b34',	'202303',	200.75,	'2023-03-20',	'2025-03-13 13:12:11',	'RB'),
(31,	'b4',	'202301',	130.40,	'2023-01-22',	'2025-03-13 13:12:11',	'RB'),
(32,	'b4',	'202302',	190.20,	'2023-02-10',	'2025-03-13 13:12:11',	'CR'),
(33,	'b4',	'202303',	145.60,	'2023-03-18',	'2025-03-13 13:12:11',	'VA'),
(34,	'b50',	'202301',	115.30,	'2023-01-08',	'2025-03-13 13:12:11',	'VA'),
(35,	'b50',	'202302',	175.75,	'2023-02-22',	'2025-03-13 13:12:11',	'RB'),
(36,	'b50',	'202303',	220.40,	'2023-03-15',	'2025-03-13 13:12:11',	'CR'),
(37,	'b59',	'202301',	95.60,	'2023-01-12',	'2025-03-13 13:12:11',	'CR'),
(38,	'b59',	'202302',	150.30,	'2023-02-25',	'2025-03-13 13:12:11',	'VA'),
(39,	'b59',	'202303',	195.75,	'2023-03-20',	'2025-03-13 13:12:11',	'RB'),
(40,	'c14',	'202301',	125.40,	'2023-01-18',	'2025-03-13 13:12:11',	'RB'),
(41,	'c14',	'202302',	180.20,	'2023-02-12',	'2025-03-13 13:12:11',	'CR'),
(42,	'c14',	'202303',	135.60,	'2023-03-25',	'2025-03-13 13:12:11',	'VA'),
(43,	'c3',	'202301',	165.30,	'2023-01-15',	'2025-03-13 13:12:11',	'VA'),
(44,	'c3',	'202302',	210.75,	'2023-02-08',	'2025-03-13 13:12:11',	'RB'),
(45,	'c3',	'202303',	155.40,	'2023-03-25',	'2025-03-13 13:12:11',	'CR'),
(46,	'c54',	'202301',	100.60,	'2023-01-20',	'2025-03-13 13:12:11',	'CR'),
(47,	'c54',	'202302',	155.30,	'2023-02-25',	'2025-03-13 13:12:11',	'VA'),
(48,	'c54',	'202303',	205.75,	'2023-03-18',	'2025-03-13 13:12:11',	'RB'),
(49,	'd13',	'202301',	140.40,	'2023-01-28',	'2025-03-13 13:12:11',	'RB'),
(50,	'd13',	'202302',	185.20,	'2023-02-15',	'2025-03-13 13:12:11',	'CR'),
(51,	'd13',	'202303',	130.60,	'2023-03-28',	'2025-03-13 13:12:11',	'VA'),
(52,	'd51',	'202301',	110.30,	'2023-01-10',	'2025-03-13 13:12:11',	'VA'),
(53,	'd51',	'202302',	170.75,	'2023-02-28',	'2025-03-13 13:12:11',	'RB'),
(54,	'd51',	'202303',	215.40,	'2023-03-22',	'2025-03-13 13:12:11',	'CR'),
(55,	'e22',	'202301',	90.60,	'2023-01-05',	'2025-03-13 13:12:11',	'CR'),
(56,	'e22',	'202302',	145.30,	'2023-02-28',	'2025-03-13 13:12:11',	'VA'),
(57,	'e22',	'202303',	190.75,	'2023-03-05',	'2025-03-13 13:12:11',	'RB'),
(58,	'e24',	'202301',	120.40,	'2023-01-28',	'2025-03-13 13:12:11',	'RB'),
(59,	'e24',	'202302',	175.20,	'2023-02-05',	'2025-03-13 13:12:11',	'CR'),
(60,	'e24',	'202303',	130.60,	'2023-03-28',	'2025-03-13 13:12:11',	'VA'),
(61,	'e39',	'202301',	160.30,	'2023-01-08',	'2025-03-13 13:12:11',	'VA'),
(62,	'e39',	'202302',	205.75,	'2023-02-05',	'2025-03-13 13:12:11',	'RB'),
(63,	'e39',	'202303',	150.40,	'2023-03-08',	'2025-03-13 13:12:11',	'CR'),
(64,	'e49',	'202301',	95.60,	'2023-01-05',	'2025-03-13 13:12:11',	'CR'),
(65,	'e49',	'202302',	150.30,	'2023-02-08',	'2025-03-13 13:12:11',	'VA'),
(66,	'e49',	'202303',	195.75,	'2023-03-05',	'2025-03-13 13:12:11',	'RB'),
(67,	'e5',	'202301',	135.40,	'2023-01-18',	'2025-03-13 13:12:11',	'RB'),
(68,	'e5',	'202302',	180.20,	'2023-02-05',	'2025-03-13 13:12:11',	'CR'),
(69,	'e5',	'202303',	125.60,	'2023-03-18',	'2025-03-13 13:12:11',	'VA'),
(70,	'e52',	'202301',	105.30,	'2023-01-15',	'2025-03-13 13:12:11',	'VA'),
(71,	'e52',	'202302',	165.75,	'2023-02-18',	'2025-03-13 13:12:11',	'RB'),
(72,	'e52',	'202303',	210.40,	'2023-03-15',	'2025-03-13 13:12:11',	'CR'),
(73,	'f21',	'202301',	85.60,	'2023-01-25',	'2025-03-13 13:12:11',	'CR'),
(74,	'f21',	'202302',	140.30,	'2023-02-15',	'2025-03-13 13:12:11',	'VA'),
(75,	'f21',	'202303',	185.75,	'2023-03-25',	'2025-03-13 13:12:11',	'RB'),
(76,	'f39',	'202301',	115.40,	'2023-01-25',	'2025-03-13 13:12:11',	'RB'),
(77,	'f39',	'202302',	170.20,	'2023-02-25',	'2025-03-13 13:12:11',	'CR'),
(78,	'f39',	'202303',	125.60,	'2023-03-25',	'2025-03-13 13:12:11',	'VA'),
(79,	'f4',	'202301',	155.30,	'2023-01-28',	'2025-03-13 13:12:11',	'VA'),
(80,	'f4',	'202302',	200.75,	'2023-02-25',	'2025-03-13 13:12:11',	'RB'),
(81,	'f4',	'202303',	145.40,	'2023-03-28',	'2025-03-13 13:12:11',	'CR');

DROP TABLE IF EXISTS `visiteur`;
CREATE TABLE `visiteur` (
  `id` char(4) NOT NULL,
  `nom` char(30) DEFAULT NULL,
  `prenom` char(30) DEFAULT NULL,
  `login` char(20) DEFAULT NULL,
  `mdp` char(255) NOT NULL,
  `adresse` char(30) DEFAULT NULL,
  `cp` char(5) DEFAULT NULL,
  `ville` char(30) DEFAULT NULL,
  `dateEmbauche` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `visiteur` (`id`, `nom`, `prenom`, `login`, `mdp`, `adresse`, `cp`, `ville`, `dateEmbauche`) VALUES
('a131',	'Villechalane',	'Louis',	'lvillachane',	'jux7g',	'8 rue des Charmes',	'46000',	'Cahors',	'2005-12-21'),
('a17',	'Andre',	'David',	'dandre',	'oppg5',	'1 rue Petit',	'46200',	'Lalbenque',	'1998-11-23'),
('a55',	'Bedos',	'Christian',	'cbedos',	'gmhxd',	'1 rue Peranud',	'46250',	'Montcuq',	'1995-01-12'),
('a93',	'Tusseau',	'Louis',	'ltusseau',	'ktp3s',	'22 rue des Ternes',	'46123',	'Gramat',	'2000-05-01'),
('b13',	'Bentot',	'Pascal',	'pbentot',	'doyw1',	'11 allée des Cerises',	'46512',	'Bessines',	'1992-07-09'),
('b16',	'Bioret',	'Luc',	'lbioret',	'hrjfs',	'1 Avenue gambetta',	'46000',	'Cahors',	'1998-05-11'),
('b19',	'Bunisset',	'Francis',	'fbunisset',	'4vbnd',	'10 rue des Perles',	'93100',	'Montreuil',	'1987-10-21'),
('b25',	'Bunisset',	'Denise',	'dbunisset',	's1y1r',	'23 rue Manin',	'75019',	'paris',	'2010-12-05'),
('b28',	'Cacheux',	'Bernard',	'bcacheux',	'uf7r3',	'114 rue Blanche',	'75017',	'Paris',	'2009-11-12'),
('b34',	'Cadic',	'Eric',	'ecadic',	'6u8dc',	'123 avenue de la République',	'75011',	'Paris',	'2008-09-23'),
('b4',	'Charoze',	'Catherine',	'ccharoze',	'u817o',	'100 rue Petit',	'75019',	'Paris',	'2005-11-12'),
('b50',	'Clepkens',	'Christophe',	'cclepkens',	'bw1us',	'12 allée des Anges',	'93230',	'Romainville',	'2003-08-11'),
('b59',	'Cottin',	'Vincenne',	'vcottin',	'2hoh9',	'36 rue Des Roches',	'93100',	'Monteuil',	'2001-11-18'),
('c14',	'Daburon',	'François',	'fdaburon',	'7oqpv',	'13 rue de Chanzy',	'94000',	'Créteil',	'2002-02-11'),
('c3',	'De',	'Philippe',	'pde',	'gk9kx',	'13 rue Barthes',	'94000',	'Créteil',	'2010-12-14'),
('c54',	'Debelle',	'Michel',	'mdebelle',	'od5rt',	'181 avenue Barbusse',	'93210',	'Rosny',	'2006-11-23'),
('d13',	'Debelle',	'Jeanne',	'jdebelle',	'nvwqq',	'134 allée des Joncs',	'44000',	'Nantes',	'2000-05-11'),
('d51',	'Debroise',	'Michel',	'mdebroise',	'sghkb',	'2 Bld Jourdain',	'44000',	'Nantes',	'2001-04-17'),
('e22',	'Desmarquest',	'Nathalie',	'ndesmarquest',	'f1fob',	'14 Place d Arc',	'45000',	'Orléans',	'2005-11-12'),
('e24',	'Desnost',	'Pierre',	'pdesnost',	'4k2o5',	'16 avenue des Cèdres',	'23200',	'Guéret',	'2001-02-05'),
('e39',	'Dudouit',	'Frédéric',	'fdudouit',	'44im8',	'18 rue de l église',	'23120',	'GrandBourg',	'2000-08-01'),
('e49',	'Duncombe',	'Claude',	'cduncombe',	'qf77j',	'19 rue de la tour',	'23100',	'La souteraine',	'1987-10-10'),
('e5',	'Enault-Pascreau',	'Céline',	'cenault',	'y2qdu',	'25 place de la gare',	'23200',	'Gueret',	'1995-09-01'),
('e52',	'Eynde',	'Valérie',	'veynde',	'i7sn3',	'3 Grand Place',	'13015',	'Marseille',	'1999-11-01'),
('f21',	'Finck',	'Jacques',	'jfinck',	'mpb3t',	'10 avenue du Prado',	'13002',	'Marseille',	'2001-11-10'),
('f39',	'Frémont',	'Fernande',	'ffremont',	'xs5tq',	'4 route de la mer',	'13012',	'Allauh',	'1998-10-01'),
('f4',	'Gest',	'Alain',	'agest',	'dywvt',	'30 avenue de la mer',	'13025',	'Berre',	'1985-11-01');

-- 2025-10-08 11:54:52
