-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 01, 2026 at 10:35 PM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bdd_epert_travail`
--

-- --------------------------------------------------------

--
-- Table structure for table `article`
--

DROP TABLE IF EXISTS `article`;
CREATE TABLE IF NOT EXISTS `article` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article`
--

INSERT INTO `article` (`id`, `titre`, `contenu`, `code`, `created_at`) VALUES
(1, 'Article 2 alinéa 1', 'Le travail est pour chacun un droit et devoir.il constitue une obligation morale pour tous ceux qui n’en sont pas empêchés par  l’âge ou l’inaptitude au travail constatée par un médecin.', '7923088f94f9c46b4d573e67879cd9c6', '2026-06-01 18:55:10'),
(2, 'Article 2 Alinéa 2', 'Le travail forcé ou obligation est interdit.&#13;&#10;Tombe également sous le coup de l’interdiction, tout travail ou service exige d’un individu sous menace d’une peine quelconque et pour ledit individu ne s’est pas offert de plein gré.&#13;&#10;', '633f18f79dbebe6c5e3995ca5463533f', '2026-06-01 18:57:05'),
(3, 'Article 3 Alinéa 1', 'Toutes les pires formes de travail des enfants sont abolies.', '57c8c12c7acfb1770fdc99669f7b646d', '2026-06-01 18:57:43'),
(4, 'Article 6 Alinéa 1', 'Une personne âgée de 15ans ne peut être engagée ou maintenue en service, même comme apprentie, Que moyennant dérogation expresse du président du tribunal de paix, après avis psycho-médical d’un expert du travail.', 'ccaa83a8741f1b816c65071d0fbc6414', '2026-06-01 18:58:33'),
(5, 'Article 6 alinéa 2', 'Une personne âgée de 16ans à moins de 18ans ne peut être engagée ou maintenue en service que pour l’exécution des travaux légers et salubres prévus par un arrêté du ministre ayant le travail et la prévoyance sociale dans ses attributions.', '15138b01fe78d92e50c9cd15d52b0db4', '2026-06-01 18:59:08'),
(6, 'Article 6 Alinéa 3', 'A défaut d’acte de naissance, le contrôle de l’âge du travailleur visé aux points 1 et3 ci-dessus est exercé selon les modalités fixées par la loi n87-010 du 1er aout 1987 portant code de la famille.&#13;&#10;Toute forme de recrutement en violation des point 1et 3 du présent article est interdit sur tout le territoire national.', '2bf6987fc33082ecd170e90d963769a0', '2026-06-01 18:59:41');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

DROP TABLE IF EXISTS `login_attempts`;
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `attempt_key` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `identifier` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `scope` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `attempt_count` int NOT NULL DEFAULT '0',
  `first_attempt_at` datetime DEFAULT NULL,
  `last_attempt_at` datetime DEFAULT NULL,
  `locked_until` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attempt_key` (`attempt_key`),
  KEY `idx_login_attempt_identifier` (`identifier`),
  KEY `idx_login_attempt_scope` (`scope`),
  KEY `idx_login_attempt_locked_until` (`locked_until`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permission`
--

DROP TABLE IF EXISTS `permission`;
CREATE TABLE IF NOT EXISTS `permission` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `peut_connecter` int NOT NULL,
  `peut_gerer` int NOT NULL,
  `code_user` varchar(255) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `permission`
--

INSERT INTO `permission` (`id`, `type`, `peut_connecter`, `peut_gerer`, `code_user`, `create_at`) VALUES
(1, 'admin', 1, 1, '194b4b9dc8ebd800dbad8c64f0c32860', '2026-06-01 21:55:30'),
(2, 'user', 1, 1, '765b4b9dc8ebd800dbad8ce4f0c32867', '2026-06-01 22:16:35');

-- --------------------------------------------------------

--
-- Table structure for table `precaution`
--

DROP TABLE IF EXISTS `precaution`;
CREATE TABLE IF NOT EXISTS `precaution` (
  `id` int NOT NULL AUTO_INCREMENT,
  `precaution` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_article` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `precaution`
--

INSERT INTO `precaution` (`id`, `precaution`, `code_article`, `code`, `created_at`) VALUES
(1, 'Vérifier que toute relation de travail respecte la dignité humaine, les capacités physiques du travailleur et les règles relatives à l’aptitude médicale au travail. Éviter toute discrimination fondée sur l’âge ou l’état de santé. Conserver les preuves d’aptitude médicale lorsque cela est requis.', '7923088f94f9c46b4d573e67879cd9c6', 'c827c4bb8fc785861884fbffcf484b87', '2026-06-01 19:08:31'),
(2, 'S’abstenir de toute forme de travail forcé, pression, menace, rétention de documents ou contrainte empêchant le travailleur de quitter librement son emploi. S’assurer que le consentement du travailleur est libre et volontaire. Toute relation de travail doit être appuyée par un contrat clair et accepté sans contrainte.', '633f18f79dbebe6c5e3995ca5463533f', 'df68fe10585dfd97d0cd6bce59673568', '2026-06-01 19:09:56'),
(3, 'Interdire strictement l’exploitation des enfants et signaler toute situation suspecte aux autorités compétentes. Vérifier systématiquement l’âge des travailleurs avant recrutement. Éviter toute activité dangereuse, insalubre ou portant atteinte à la santé, à la sécurité ou à la moralité des enfants.', '57c8c12c7acfb1770fdc99669f7b646d', '1b39a1bdb9abf22eb894cba576b23146', '2026-06-01 19:10:45'),
(4, 'Ne jamais engager un mineur de moins de 15 ans sans autorisation expresse du Président du Tribunal de Paix et avis psycho-médical préalable. Conserver les documents justificatifs dans le dossier du travailleur. Ne jamais engager un mineur de moins de 15 ans sans autorisation expresse du Président du Tribunal de Paix et avis psycho-médical préalable. Conserver les documents justificatifs dans le dossier du travailleur.', 'ccaa83a8741f1b816c65071d0fbc6414', 'bc1a68e0c3b9a1a3c1ed4b8a80bf881d', '2026-06-01 19:11:01'),
(5, 'Limiter les travailleurs âgés de 16 à moins de 18 ans uniquement aux travaux légers et salubres autorisés par la réglementation. Éviter leur affectation à des tâches dangereuses, pénibles ou nocturnes.', '15138b01fe78d92e50c9cd15d52b0db4', '7bd42b963f7310f8f518907ddd829ae9', '2026-06-01 19:11:31'),
(6, 'Vérifier l’âge réel du travailleur au moyen des documents légaux reconnus. En l’absence d’acte de naissance, appliquer les procédures prévues par le Code de la famille. Tout recrutement irrégulier de mineur doit être évité sous peine de sanctions.', '2bf6987fc33082ecd170e90d963769a0', '764f8b3b0cb410e51bd7bcb7970eb826', '2026-06-01 19:13:50');

-- --------------------------------------------------------

--
-- Table structure for table `probleme`
--

DROP TABLE IF EXISTS `probleme`;
CREATE TABLE IF NOT EXISTS `probleme` (
  `id` int NOT NULL AUTO_INCREMENT,
  `categorie` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `probleme`
--

INSERT INTO `probleme` (`id`, `categorie`, `titre`, `description`, `code`, `created_at`) VALUES
(1, 'Droit au travail', 'Discrimination liée à l&#39;âge ou à l&#39;aptitude', 'Un travailleur a été écarté, refusé ou maintenu à l&#39;écart d&#39;un emploi en raison de son âge ou de son état de santé sans justification légale ni évaluation médicale appropriée.', '97ac0e25d3c0b50333d327734775e2ed', '2026-06-01 19:37:13'),
(2, 'Travail forcé', 'Travail effectué sous contrainte', 'Des travailleurs sont soumis à des menaces, pressions ou restrictions de liberté les empêchant de quitter volontairement leur emploi.', '76818e2c7c233d886ea8d3cc0a005f39', '2026-06-01 19:38:42'),
(3, 'Travail forcé', 'Absence de consentement libre du travailleur', 'La relation de travail a été établie sans consentement libre et éclairé du travailleur ou sans contrat clairement accepté.', '9dffa617e5b57f3e687bae3c6cc3580b', '2026-06-01 19:39:07'),
(4, 'Protection des enfants', 'Présence de travail des enfants', 'Des enfants sont employés ou participent à des activités professionnelles interdites ou incompatibles avec leur âge.', '76a88e5e61408065d072b77282155ced', '2026-06-01 19:39:39'),
(5, 'Protection des enfants', 'Affectation d&#39;enfants à des travaux dangereux', 'Des mineurs sont exposés à des tâches dangereuses, insalubres ou susceptibles de nuire à leur santé, leur sécurité ou leur moralité.', '2691cfcb9333fdc35b30f257a1bf6214', '2026-06-01 19:40:02'),
(6, 'Emploi des mineurs', 'Absence de justificatifs pour l&#39;emploi d&#39;un mineur', 'Les documents légaux autorisant l&#39;emploi d&#39;un mineur ne sont pas disponibles ou ne sont pas conservés dans son dossier.', 'f5801c4dc534d9fe72c018a72a18ea58', '2026-06-01 19:40:25'),
(7, 'Emploi des mineurs', 'Affectation d&#39;un mineur à des travaux non autorisés', 'Un travailleur âgé de 16 à moins de 18 ans exécute des tâches dangereuses, pénibles ou interdites par la réglementation.', '3a004beeeb807b78fb822168a5b057f7', '2026-06-01 19:40:44'),
(8, 'Vérification de l&#39;âge', 'Recrutement irrégulier de mineur', 'Un mineur a été recruté sans respect des procédures prévues par la loi et les documents justificatifs requis.', '9bc229dd3eb2fff507c59ed9705d6553', '2026-06-01 19:41:06');

-- --------------------------------------------------------

--
-- Table structure for table `regle`
--

DROP TABLE IF EXISTS `regle`;
CREATE TABLE IF NOT EXISTS `regle` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code_probleme` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_article` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_precaution` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `regle`
--

INSERT INTO `regle` (`id`, `code_probleme`, `code_article`, `code_precaution`, `code`, `created_at`) VALUES
(1, '97ac0e25d3c0b50333d327734775e2ed', '7923088f94f9c46b4d573e67879cd9c6', '', '66f8a0eb368c157534956db42acac890', '2026-06-01 19:41:47'),
(2, '76818e2c7c233d886ea8d3cc0a005f39', '633f18f79dbebe6c5e3995ca5463533f', '', 'fcb9a68e9001908de1bb79bfb3f33cde', '2026-06-01 19:42:26'),
(3, '9dffa617e5b57f3e687bae3c6cc3580b', '57c8c12c7acfb1770fdc99669f7b646d', '', 'c826e4de949ee93b0194be81db4954f9', '2026-06-01 19:42:38'),
(4, '76a88e5e61408065d072b77282155ced', 'ccaa83a8741f1b816c65071d0fbc6414', '', 'a8d4ed1affdf6c6624c0795dd884c832', '2026-06-01 19:42:43'),
(5, '2691cfcb9333fdc35b30f257a1bf6214', '15138b01fe78d92e50c9cd15d52b0db4', '', '4e746cce168139ba29670109e2c1de6c', '2026-06-01 19:42:48'),
(6, 'f5801c4dc534d9fe72c018a72a18ea58', '2bf6987fc33082ecd170e90d963769a0', '', 'e60c825369dd80691bb4b682771a7b76', '2026-06-01 19:42:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mdp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nom`, `email`, `mdp`, `role`, `prenom`, `code`, `created_at`) VALUES
(1, 'Phanzu', 'josephphanzu@gmail.com', '$2y$10$hx8H6fgWBNBi5AkP0B/JjOTyguL4Tn4oUNYhjWU05GyUwZ2WfyLF.', 'admin', 'Joseph', '194b4b9dc8ebd800dbad8c64f0c32860', '2026-06-01 21:36:47'),
(2, 'Malonda', 'miradiemalonda@gmail.com', '$2y$10$IVqKEy0C9YLs8CkigFgW0O9nCu8wGeQBJYgBodtgVYNgwt4y0pq0e', 'user', 'Miradi', '765b4b9dc8ebd800dbad8ce4f0c32867', '2026-06-01 22:15:57');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
