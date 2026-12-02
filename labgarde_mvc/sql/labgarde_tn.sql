-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 30 avr. 2026 à 01:06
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
-- Base de données : `labgarde_tn`
--

-- --------------------------------------------------------

--
-- Structure de la table `demandes_conges`
--

CREATE TABLE `demandes_conges` (
  `id` int(11) NOT NULL,
  `utilisateur_cin` int(8) NOT NULL,
  `type_conge` varchar(50) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `motif` text DEFAULT NULL,
  `statut` varchar(20) DEFAULT 'En attente',
  `date_demande` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_reponse` date DEFAULT NULL,
  `reponse_commentaire` text DEFAULT NULL,
  `approuve_par` int(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `demandes_conges`
--

INSERT INTO `demandes_conges` (`id`, `utilisateur_cin`, `type_conge`, `date_debut`, `date_fin`, `motif`, `statut`, `date_demande`, `date_reponse`, `reponse_commentaire`, `approuve_par`) VALUES
(1, 12345678, 'Congé annuel', '2026-05-20', '2026-05-25', 'Vacances', 'Approuvé', '2026-04-19 23:00:00', '2026-04-22', NULL, 12345686),
(2, 12345681, 'Congé maladie', '2026-05-15', '2026-05-17', 'Grippe', 'Approuvé', '2026-04-17 23:00:00', '2026-04-20', NULL, 12345686),
(3, 12345679, 'Congé sans solde', '2026-05-10', '2026-05-15', 'Raisons personnelles', 'En attente', '2026-04-26 23:00:00', NULL, NULL, NULL),
(4, 12345682, 'Congé annuel', '2026-05-30', '2026-06-04', 'Voyage', 'En attente', '2026-04-28 23:00:00', NULL, NULL, NULL),
(5, 12345683, 'Congé exceptionnel', '2026-05-05', '2026-05-06', 'Mariage', 'En attente', '2026-04-29 23:00:00', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `gardes`
--

CREATE TABLE `gardes` (
  `id` int(11) NOT NULL,
  `utilisateur_cin` int(8) NOT NULL,
  `type_garde` varchar(50) NOT NULL,
  `date_garde` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `points` int(11) DEFAULT 0,
  `statut` varchar(20) DEFAULT 'planifié'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `gardes`
--

INSERT INTO `gardes` (`id`, `utilisateur_cin`, `type_garde`, `date_garde`, `heure_debut`, `heure_fin`, `points`, `statut`) VALUES
(1, 12345678, 'Garde de nuit', '2026-04-15', '20:00:00', '08:00:00', 50, 'effectué'),
(2, 12345678, 'Week-end', '2026-04-20', '08:00:00', '20:00:00', 30, 'effectué'),
(3, 12345679, 'Journée', '2026-04-22', '09:00:00', '17:00:00', 20, 'effectué'),
(4, 12345681, 'Garde de nuit', '2026-04-24', '20:00:00', '08:00:00', 50, 'effectué'),
(5, 12345682, 'Week-end', '2026-04-25', '08:00:00', '20:00:00', 30, 'effectué'),
(6, 12345683, 'Jour férié', '2026-04-27', '08:00:00', '20:00:00', 80, 'effectué'),
(7, 12345678, 'Garde de nuit', '2026-03-16', '20:00:00', '08:00:00', 50, 'effectué'),
(8, 12345679, 'Journée', '2026-03-21', '09:00:00', '17:00:00', 20, 'effectué'),
(9, 12345681, 'Week-end', '2026-03-26', '08:00:00', '20:00:00', 30, 'effectué'),
(10, 12345682, 'Garde de nuit', '2026-03-31', '20:00:00', '08:00:00', 50, 'effectué'),
(11, 12345683, 'Jour férié', '2026-04-05', '08:00:00', '20:00:00', 80, 'effectué'),
(12, 12345678, 'Garde de nuit', '2026-05-01', '20:00:00', '08:00:00', 50, 'planifié'),
(13, 12345678, 'Week-end', '2026-05-04', '08:00:00', '20:00:00', 30, 'planifié'),
(14, 12345679, 'Journée', '2026-05-02', '09:00:00', '17:00:00', 20, 'planifié'),
(15, 12345681, 'Jour férié', '2026-05-07', '08:00:00', '20:00:00', 80, 'planifié'),
(16, 12345682, 'Garde de nuit', '2026-05-05', '20:00:00', '08:00:00', 50, 'planifié'),
(17, 12345683, 'Week-end', '2026-05-03', '08:00:00', '20:00:00', 30, 'planifié');

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `utilisateur_cin` int(8) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `est_lu` tinyint(1) DEFAULT 0,
  `date_notification` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `utilisateur_cin`, `titre`, `message`, `est_lu`, `date_notification`) VALUES
(1, 12345678, 'Congé approuvé', 'Votre demande de congé a été approuvée.', 0, '2026-04-21 23:06:08'),
(2, 12345678, 'Points bonus', '+50 points pour garde de nuit', 1, '2026-04-17 23:06:08'),
(3, 12345679, 'Nouvelle garde', 'Garde de journée ajoutée le 2026-05-02', 0, '2026-04-28 23:06:08'),
(4, 12345686, 'Demande en attente', 'Karim Mansouri demande un congé sans solde', 0, '2026-04-27 23:06:08'),
(5, 12345686, 'Demande en attente', 'Riadh Haddad demande un congé annuel', 0, '2026-04-28 23:06:08'),
(6, 12345686, 'Remplacement demandé', 'Amira Ben Ali demande un remplacement pour une garde', 0, '2026-04-29 18:06:08');

-- --------------------------------------------------------

--
-- Structure de la table `preferences`
--

CREATE TABLE `preferences` (
  `id` int(11) NOT NULL,
  `utilisateur_cin` int(8) NOT NULL,
  `notification_email` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `preferences`
--

INSERT INTO `preferences` (`id`, `utilisateur_cin`, `notification_email`) VALUES
(1, 99999999, 1),
(2, 12345678, 1),
(3, 12345679, 1),
(4, 12345683, 1),
(5, 12345682, 1),
(6, 12345681, 1),
(7, 12345686, 1);

-- --------------------------------------------------------

--
-- Structure de la table `remplacements`
--

CREATE TABLE `remplacements` (
  `id` int(11) NOT NULL,
  `garde_id` int(11) NOT NULL,
  `demandeur_cin` int(8) NOT NULL,
  `remplacant_cin` int(8) DEFAULT NULL,
  `statut` varchar(20) DEFAULT 'En attente',
  `message` text DEFAULT NULL,
  `date_demande` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_reponse` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `remplacements`
--

INSERT INTO `remplacements` (`id`, `garde_id`, `demandeur_cin`, `remplacant_cin`, `statut`, `message`, `date_demande`, `date_reponse`) VALUES
(1, 12, 12345678, NULL, 'En attente', 'Urgence familiale', '2026-04-28 23:06:08', NULL),
(2, 14, 12345679, 12345678, 'Approuvé', 'Conflit de planning', '2026-04-26 23:06:08', '2026-04-28');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `cin` int(8) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mdp` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `specialite` varchar(100) DEFAULT NULL,
  `date_embauche` date DEFAULT NULL,
  `points_total` int(11) DEFAULT 0,
  `photo` varchar(255) DEFAULT NULL,
  `actif` tinyint(1) DEFAULT 1,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`cin`, `nom`, `prenom`, `email`, `mdp`, `role`, `telephone`, `specialite`, `date_embauche`, `points_total`, `photo`, `actif`, `date_creation`) VALUES
(12345678, 'Ben Ali', 'Amira', 'amira.benali@labgarde.tn', 'amira1234', 'technicien', '55 123 456', 'Biologie médicale', '2023-01-15', 130, NULL, 1, '2026-04-29 23:06:07'),
(12345679, 'Mansouri', 'Karim', 'karim.mansouri@labgarde.tn', 'karim1234', 'technicien', '55 234 567', 'Hématologie', '2023-03-20', 40, NULL, 1, '2026-04-29 23:06:07'),
(12345681, 'Feki', 'Sonia', 'sonia.feki@labgarde.tn', 'sonia1234', 'biologiste', '55 789 012', 'Virologie', '2022-09-15', 80, NULL, 1, '2026-04-29 23:06:07'),
(12345682, 'Haddad', 'Riadh', 'riadh.haddad@labgarde.tn', 'riadh1234', 'biologiste', '55 890 123', 'Parasitologie', '2021-12-10', 80, NULL, 1, '2026-04-29 23:06:07'),
(12345683, 'Gharbi', 'Mohamed', 'mohamed.gharbi@labgarde.tn', 'mohamed1234', 'biologiste', '55 678 901', 'Microbiologie', '2022-06-01', 160, NULL, 1, '2026-04-29 23:06:07'),
(12345686, 'Karray', 'Syrine', 'syrine.karray@labgarde.tn', 'syrine1234', 'chef', '55 901 234', 'Biologie clinique', '2020-03-10', 0, NULL, 1, '2026-04-29 23:06:07'),
(99999999, 'Admin', 'System', 'admin@labgarde.tn', 'admin1234', 'admin', NULL, NULL, '2025-01-01', 0, NULL, 1, '2026-04-29 23:06:07');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `demandes_conges`
--
ALTER TABLE `demandes_conges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_cin` (`utilisateur_cin`),
  ADD KEY `approuve_par` (`approuve_par`),
  ADD KEY `idx_statut` (`statut`);

--
-- Index pour la table `gardes`
--
ALTER TABLE `gardes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_cin` (`utilisateur_cin`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_date` (`date_garde`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_lu` (`utilisateur_cin`,`est_lu`);

--
-- Index pour la table `preferences`
--
ALTER TABLE `preferences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_cin` (`utilisateur_cin`);

--
-- Index pour la table `remplacements`
--
ALTER TABLE `remplacements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `garde_id` (`garde_id`),
  ADD KEY `demandeur_cin` (`demandeur_cin`),
  ADD KEY `remplacant_cin` (`remplacant_cin`),
  ADD KEY `idx_statut` (`statut`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`cin`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `demandes_conges`
--
ALTER TABLE `demandes_conges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `gardes`
--
ALTER TABLE `gardes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `preferences`
--
ALTER TABLE `preferences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `remplacements`
--
ALTER TABLE `remplacements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `demandes_conges`
--
ALTER TABLE `demandes_conges`
  ADD CONSTRAINT `demandes_conges_ibfk_1` FOREIGN KEY (`utilisateur_cin`) REFERENCES `utilisateur` (`cin`) ON DELETE CASCADE,
  ADD CONSTRAINT `demandes_conges_ibfk_2` FOREIGN KEY (`approuve_par`) REFERENCES `utilisateur` (`cin`) ON DELETE SET NULL;

--
-- Contraintes pour la table `gardes`
--
ALTER TABLE `gardes`
  ADD CONSTRAINT `gardes_ibfk_1` FOREIGN KEY (`utilisateur_cin`) REFERENCES `utilisateur` (`cin`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`utilisateur_cin`) REFERENCES `utilisateur` (`cin`) ON DELETE CASCADE;

--
-- Contraintes pour la table `preferences`
--
ALTER TABLE `preferences`
  ADD CONSTRAINT `preferences_ibfk_1` FOREIGN KEY (`utilisateur_cin`) REFERENCES `utilisateur` (`cin`) ON DELETE CASCADE;

--
-- Contraintes pour la table `remplacements`
--
ALTER TABLE `remplacements`
  ADD CONSTRAINT `remplacements_ibfk_1` FOREIGN KEY (`garde_id`) REFERENCES `gardes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `remplacements_ibfk_2` FOREIGN KEY (`demandeur_cin`) REFERENCES `utilisateur` (`cin`),
  ADD CONSTRAINT `remplacements_ibfk_3` FOREIGN KEY (`remplacant_cin`) REFERENCES `utilisateur` (`cin`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
