-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 05 mai 2026 à 23:13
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
-- Base de données : `donation`
--

-- --------------------------------------------------------

--
-- Structure de la table `cause`
--

CREATE TABLE `cause` (
  `code_cause` varchar(20) NOT NULL,
  `nom_cause` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `objectif` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `cause`
--

INSERT INTO `cause` (`code_cause`, `nom_cause`, `description`, `image_url`, `objectif`) VALUES
('EAU01', 'Accès à l\'eau potable', 'Installation de puits et réseaux d\'eau potable dans les régions de Kairouan et Sidi Bouzid', 'uploads/causes/cause_eau01_1778015429.jpg', 5000.00),
('EDU01', 'Éducation des enfants', 'Soutien scolaire et fournitures pour les enfants défavorisés dans les régions de Kasserine et Gafsa', 'uploads/causes/cause_edu01_1778015334.jpg', 10000.00),
('ENV01', 'Protection de l\'environnement', 'Campagnes de reboisement et protection des forêts dans les régions de Bizerte et Ain Draham', NULL, 6000.00),
('SAN01', 'Santé et médecine', 'Accès aux soins médicaux gratuits dans les régions de Tataouine et Médenine', 'uploads/causes/cause_san01_1778015564.jpg', 8000.00);

-- --------------------------------------------------------

--
-- Structure de la table `don`
--

CREATE TABLE `don` (
  `id_don` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `date_don` date NOT NULL,
  `statut` enum('en_attente','accepte','rejete') NOT NULL DEFAULT 'en_attente',
  `id_user` int(11) NOT NULL,
  `code_cause` varchar(20) NOT NULL,
  `anonyme` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `don`
--

INSERT INTO `don` (`id_don`, `montant`, `date_don`, `statut`, `id_user`, `code_cause`, `anonyme`) VALUES
(1, 50.00, '2025-01-10', 'accepte', 3, 'EDU01', 0),
(2, 25.00, '2025-02-03', 'accepte', 3, 'SAN01', 0),
(3, 100.00, '2025-03-15', 'accepte', 3, 'EAU01', 1),
(4, 30.00, '2025-04-20', 'rejete', 3, 'ENV01', 0),
(5, 75.00, '2025-05-08', 'accepte', 3, 'EDU01', 0),
(6, 20.00, '2025-06-01', 'accepte', 3, 'SAN01', 0),
(7, 60.00, '2025-07-14', 'accepte', 3, 'EAU01', 0),
(8, 15.00, '2025-08-22', 'en_attente', 3, 'ENV01', 1),
(9, 200.00, '2025-01-18', 'accepte', 4, 'EAU01', 0),
(10, 80.00, '2025-02-25', 'accepte', 4, 'EDU01', 0),
(11, 45.00, '2025-03-07', 'rejete', 4, 'SAN01', 0),
(12, 120.00, '2025-04-11', 'accepte', 4, 'ENV01', 1),
(13, 35.00, '2025-05-19', 'accepte', 4, 'EDU01', 0),
(14, 90.00, '2025-06-28', 'en_attente', 4, 'EAU01', 0),
(15, 55.00, '2025-07-03', 'accepte', 4, 'SAN01', 0),
(16, 10.00, '2025-08-15', 'accepte', 4, 'ENV01', 0),
(17, 150.00, '2025-09-01', 'en_attente', 4, 'EDU01', 0),
(18, 40.00, '2025-01-25', 'accepte', 5, 'SAN01', 0),
(19, 65.00, '2025-02-14', 'accepte', 5, 'EDU01', 1),
(20, 18.00, '2025-03-30', 'rejete', 5, 'EAU01', 0),
(21, 85.00, '2025-04-05', 'accepte', 5, 'ENV01', 0),
(22, 22.00, '2025-05-12', 'accepte', 5, 'SAN01', 0),
(23, 110.00, '2025-06-17', 'en_attente', 5, 'EDU01', 0),
(24, 33.00, '2025-07-29', 'accepte', 5, 'EAU01', 1),
(25, 70.00, '2025-08-08', 'accepte', 5, 'ENV01', 0),
(26, 48.00, '2025-09-10', 'en_attente', 5, 'SAN01', 0),
(27, 50.00, '2026-05-05', 'en_attente', 4, 'ENV01', 1);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_user` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('donateur','agent','admin') NOT NULL DEFAULT 'donateur'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_user`, `nom`, `email`, `mot_de_passe`, `role`) VALUES
(1, 'Administrateur', 'admin@amanah.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'Agent', 'agent@amanah.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent'),
(3, 'Amira ben Salem', 'amira@amanah.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donateur'),
(4, 'Youssef Mansouri', 'youssef@amanah.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donateur'),
(5, 'Fatma Tounsi', 'fatma@amanah.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donateur'),
(6, 'Oussema Boulila', 'OussemaBoulila@amanah.tn', '$2y$10$bMhVo.R8gLK8vw0OJBPOpO13oeIDNoAjMXqIUVfy4xmZKKQ1hsnKK', 'admin');

-- --------------------------------------------------------

--
-- Structure de la table `verification`
--

CREATE TABLE `verification` (
  `id_verif` int(11) NOT NULL,
  `date_verif` date NOT NULL,
  `resultat` enum('accepte','rejete') NOT NULL,
  `raison_rejet` text DEFAULT NULL,
  `id_don` int(11) NOT NULL,
  `id_agent` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `verification`
--

INSERT INTO `verification` (`id_verif`, `date_verif`, `resultat`, `raison_rejet`, `id_don`, `id_agent`) VALUES
(1, '2025-01-11', 'accepte', NULL, 1, 2),
(2, '2025-02-04', 'accepte', NULL, 2, 2),
(3, '2025-03-16', 'accepte', NULL, 3, 2),
(4, '2025-04-21', 'rejete', 'Donation Suspecte', 4, 2),
(5, '2025-05-09', 'accepte', NULL, 5, 2),
(6, '2025-07-15', 'accepte', NULL, 7, 2),
(7, '2025-01-19', 'accepte', NULL, 9, 2),
(8, '2025-02-26', 'accepte', NULL, 10, 2),
(9, '2025-03-08', 'rejete', 'Donation Suspecte', 11, 2),
(10, '2025-04-12', 'accepte', NULL, 12, 2),
(11, '2025-05-20', 'accepte', NULL, 13, 2),
(12, '2025-07-04', 'accepte', NULL, 15, 2),
(13, '2025-08-16', 'accepte', NULL, 16, 2),
(14, '2025-01-26', 'accepte', NULL, 18, 2),
(15, '2025-02-15', 'accepte', NULL, 19, 2),
(16, '2025-03-31', 'rejete', 'Donation Suspecte', 20, 2),
(17, '2025-04-06', 'accepte', NULL, 21, 2),
(18, '2025-05-13', 'accepte', NULL, 22, 2),
(19, '2025-07-30', 'accepte', NULL, 24, 2),
(20, '2025-08-09', 'accepte', NULL, 25, 2),
(32, '2026-05-05', 'accepte', NULL, 6, 2);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cause`
--
ALTER TABLE `cause`
  ADD PRIMARY KEY (`code_cause`);

--
-- Index pour la table `don`
--
ALTER TABLE `don`
  ADD PRIMARY KEY (`id_don`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `code_cause` (`code_cause`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `verification`
--
ALTER TABLE `verification`
  ADD PRIMARY KEY (`id_verif`),
  ADD KEY `id_don` (`id_don`),
  ADD KEY `id_agent` (`id_agent`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `don`
--
ALTER TABLE `don`
  MODIFY `id_don` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `verification`
--
ALTER TABLE `verification`
  MODIFY `id_verif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `don`
--
ALTER TABLE `don`
  ADD CONSTRAINT `don_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `utilisateur` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `don_ibfk_2` FOREIGN KEY (`code_cause`) REFERENCES `cause` (`code_cause`) ON DELETE CASCADE;

--
-- Contraintes pour la table `verification`
--
ALTER TABLE `verification`
  ADD CONSTRAINT `verification_ibfk_1` FOREIGN KEY (`id_don`) REFERENCES `don` (`id_don`) ON DELETE CASCADE,
  ADD CONSTRAINT `verification_ibfk_2` FOREIGN KEY (`id_agent`) REFERENCES `utilisateur` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
