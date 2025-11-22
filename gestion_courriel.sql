-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 12 fév. 2025 à 14:57
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_courriel`
--

-- --------------------------------------------------------

--
-- Structure de la table `corbeille`
--

CREATE TABLE `corbeille` (
  `ID` int(20) NOT NULL,
  `Table_Source` varchar(100) DEFAULT NULL,
  `Données` text DEFAULT NULL,
  `Date_Suppression` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `corbeille`
--

INSERT INTO `corbeille` (`ID`, `Table_Source`, `Données`, `Date_Suppression`) VALUES
(6, 'courriers', '{\"id_courriers\":\"24\",\"reference\":\"FN3G3RH05T\",\"expediteur_id\":\"2\",\"sous_expediteur_id\":\"2\",\"service_id\":\"1\",\"date_reception\":\"2025-02-10\",\"status\":\"rejeté\",\"notes\":\"toto\",\"photo\":\"WhatsApp Image 2025-02-05 at 10.15.54.jpeg\",\"created_at\":\"2025-02-10 09:37:23\"}', '0000-00-00 00:00:00'),
(7, 'courriers', '{\"id_courriers\":\"18\",\"reference\":\"254NW4CZYE\",\"expediteur_id\":\"2\",\"sous_expediteur_id\":\"2\",\"service_id\":\"1\",\"date_reception\":\"2025-02-07\",\"status\":\"rejeté\",\"notes\":\"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\",\"photo\":\"\",\"created_at\":\"2025-02-06 14:20:45\"}', '0000-00-00 00:00:00'),
(8, 'courriers', '{\"id_courriers\":\"20\",\"reference\":\"0ZPTLCH55H\",\"expediteur_id\":\"2\",\"sous_expediteur_id\":\"2\",\"service_id\":\"1\",\"date_reception\":\"2025-02-06\",\"status\":\"rejeté\",\"notes\":\"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\",\"photo\":\"\",\"created_at\":\"2025-02-06 14:39:12\"}', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `courriers`
--

CREATE TABLE `courriers` (
  `id_courriers` int(11) NOT NULL,
  `reference` varchar(50) NOT NULL,
  `expediteur_id` int(11) DEFAULT NULL,
  `sous_expediteur_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `date_reception` date DEFAULT NULL,
  `status` enum('accepté','rejeté') DEFAULT 'rejeté',
  `notes` text DEFAULT NULL,
  `photo` text NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `courriers`
--

INSERT INTO `courriers` (`id_courriers`, `reference`, `expediteur_id`, `sous_expediteur_id`, `service_id`, `date_reception`, `status`, `notes`, `photo`, `user_id`, `created_at`) VALUES
(21, 'L31IXW482P', 2, 2, 1, '2025-02-08', 'rejeté', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', '2 (1).png', 0, '2025-02-07 11:28:04'),
(22, 'P19AYVP58K', 2, 2, 1, '2025-02-08', 'rejeté', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'WhatsApp Image 2025-02-05 at 10.15.54.jpeg', 0, '2025-02-07 11:28:19'),
(25, '4BM4444BHP', 4, 3, 3, '2025-02-28', 'accepté', 'cc', '20230424_130921-scaled.jpg', 0, '2025-02-10 09:29:44'),
(26, 'QTVL9Q2WZ5', 2, 2, 1, '2025-02-10', 'rejeté', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'screenshot-2.PNG', 0, '2025-02-10 09:40:57'),
(27, '3TLW2GQF66', 3, 4, 4, '2025-02-10', 'rejeté', 'je veux que le mot de  ', 'IMG-20241105-WA0149.jpg', 0, '2025-02-10 12:53:39'),
(28, 'JQ9JF28FRF', 3, 2, 1, '2025-02-28', 'rejeté', 'liste', 'liste.docx', 5, '2025-02-12 11:50:27'),
(29, 'R6MLL1TOAP', 2, 2, 4, '2025-02-13', 'rejeté', 'txt', 'liste.docx', 5, '2025-02-12 13:19:00');

-- --------------------------------------------------------

--
-- Structure de la table `expediteurs`
--

CREATE TABLE `expediteurs` (
  `id_expediteurs` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `service_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `expediteurs`
--

INSERT INTO `expediteurs` (`id_expediteurs`, `nom`, `contact`, `service_id`, `created_at`) VALUES
(2, 'Roland', '07750', 0, '2025-02-05 10:10:19'),
(3, 'toto', '077 50000', 1, '2025-02-05 14:58:42'),
(4, 'MANitou', '077 42004', 0, '2025-02-06 10:25:24'),
(5, 'momo', '0000', 0, '2025-02-10 12:50:45'),
(7, 'vovo', '077 0000', 3, '2025-02-12 09:19:56');

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id_services` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id_services`, `nom`, `description`, `created_at`) VALUES
(1, 'RH', 'service resource Humain', '2025-02-05 10:46:37'),
(3, 'comptabilité', 'service compta', '2025-02-05 14:57:58'),
(4, 'Doc', 'Documentation', '2025-02-10 12:52:07');

-- --------------------------------------------------------

--
-- Structure de la table `sous_expediteurs`
--

CREATE TABLE `sous_expediteurs` (
  `id_sous_expediteurs` int(11) NOT NULL,
  `expediteur_id` int(11) DEFAULT NULL,
  `nom` varchar(100) NOT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `sous_expediteurs`
--

INSERT INTO `sous_expediteurs` (`id_sous_expediteurs`, `expediteur_id`, `nom`, `contact`, `created_at`) VALUES
(2, NULL, 'roland', '07750', '2025-02-05 10:26:13'),
(3, NULL, 'MANitou', '077 42004', '2025-02-05 14:59:09'),
(4, NULL, 'Ana', '01111', '2025-02-10 12:45:46');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `confirm_password` varchar(255) NOT NULL,
  `role` enum('Admin','Utilisateur') DEFAULT 'Utilisateur',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('connecté','déconnecté') DEFAULT 'déconnecté'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `nom`, `email`, `password`, `confirm_password`, `role`, `created_at`, `status`) VALUES
(4, 'dodo', 'dodo@agmail.com', '$2y$10$Et4lZfeV/u6/K19YJcNiJOjlsc9sXZ9R3di.fXZYbhI32Js7tokhi', '$2y$10$jPDUUrEYPVTMVSZXfh700.troYRN4CFdlHT2bsLN1DJzD9lY6Qt82', 'Admin', '2025-02-04 13:19:43', 'connecté'),
(5, 'mo', 'u@u.com', '$2y$10$glIxAU3lCxXvHJb5DNdBoOakV0sLTSM1HLLTXg/X1a9oGQymWmQ7O', '$2y$10$jNGqz92//cdbRi1qdJbWC.soDh4uO5lHuLrsjQjDpopQ1XCnI3lGW', 'Utilisateur', '2025-02-06 11:47:30', 'connecté');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `corbeille`
--
ALTER TABLE `corbeille`
  ADD PRIMARY KEY (`ID`);

--
-- Index pour la table `courriers`
--
ALTER TABLE `courriers`
  ADD PRIMARY KEY (`id_courriers`),
  ADD KEY `expéditeur_id` (`expediteur_id`),
  ADD KEY `sous_expéditeur_id` (`sous_expediteur_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Index pour la table `expediteurs`
--
ALTER TABLE `expediteurs`
  ADD PRIMARY KEY (`id_expediteurs`),
  ADD KEY `Service_id` (`service_id`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id_services`);

--
-- Index pour la table `sous_expediteurs`
--
ALTER TABLE `sous_expediteurs`
  ADD PRIMARY KEY (`id_sous_expediteurs`),
  ADD KEY `expéditeur_id` (`expediteur_id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `corbeille`
--
ALTER TABLE `corbeille`
  MODIFY `ID` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `courriers`
--
ALTER TABLE `courriers`
  MODIFY `id_courriers` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT pour la table `expediteurs`
--
ALTER TABLE `expediteurs`
  MODIFY `id_expediteurs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id_services` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `sous_expediteurs`
--
ALTER TABLE `sous_expediteurs`
  MODIFY `id_sous_expediteurs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `courriers`
--
ALTER TABLE `courriers`
  ADD CONSTRAINT `courriers_ibfk_1` FOREIGN KEY (`expediteur_id`) REFERENCES `expediteurs` (`id_expediteurs`),
  ADD CONSTRAINT `courriers_ibfk_2` FOREIGN KEY (`sous_expediteur_id`) REFERENCES `sous_expediteurs` (`id_sous_expediteurs`),
  ADD CONSTRAINT `courriers_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `services` (`id_services`);

--
-- Contraintes pour la table `sous_expediteurs`
--
ALTER TABLE `sous_expediteurs`
  ADD CONSTRAINT `sous_expediteurs_ibfk_1` FOREIGN KEY (`expediteur_id`) REFERENCES `expediteurs` (`id_expediteurs`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
