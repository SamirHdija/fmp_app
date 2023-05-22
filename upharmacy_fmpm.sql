-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 22, 2023 at 08:59 AM
-- Server version: 5.7.24
-- PHP Version: 8.1.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `upharmacy_fmpm`
--

-- --------------------------------------------------------

--
-- Table structure for table `demandes`
--

CREATE TABLE `demandes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `intituleD` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dateDemande` datetime NOT NULL,
  `dateValidation` datetime DEFAULT NULL,
  `dateLivraison` datetime DEFAULT NULL,
  `d_eta` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `d_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `codeEtd` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `historiques`
--

CREATE TABLE `historiques` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date_tache` datetime NOT NULL,
  `info_user` int(11) NOT NULL,
  `description_tache` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2023_04_21_170435_create_students_table', 1),
(7, '2023_04_21_182049_create_modules_table', 1),
(8, '2023_04_21_182643_create_demands_table', 1),
(13, '2023_04_21_183311_create_historiques_table', 2),
(17, '2023_04_24_031013_add_role_to_users_table', 3),
(18, '2023_05_05_035145_create_demandes_table', 3),
(19, '2023_05_06_233528_create_notifications_table', 4),
(21, '2023_05_17_112019_add_social_login_field', 5);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codeM` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `intituleM` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `noteM` decimal(8,2) NOT NULL,
  `mentionM` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resultat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codeEtd` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `codeM`, `intituleM`, `noteM`, `mentionM`, `resultat`, `codeEtd`, `created_at`, `updated_at`) VALUES
(1, 'S01M01', 'Chimie', '15.00', 'Bien', 'Valide', 'G003420009', NULL, NULL),
(2, 'S01M02', 'Math', '14.00', 'Bien', 'Valide', 'G15420009', NULL, NULL),
(4, 'S01M02', 'info', '15.00', 'Bien', 'Valide', 'G003420009', NULL, NULL),
(5, 'S01M03', 'English', '18.00', 'Bien', 'Valide', 'G003420009', NULL, NULL),
(6, 'S01M05', 'Frensh', '14.00', 'Bien', 'Valide', 'G15420009', NULL, NULL),
(7, 'S01M08', 'Frensh', '14.00', 'Bien', 'Valide', 'G003420011', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cne_std` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descriptionN` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dateNotification` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `apogee` int(11) NOT NULL,
  `cne` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `niveau` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `genre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `datenaissance` date NOT NULL,
  `email_perso` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_academic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` int(11) NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_debut` datetime NOT NULL,
  `date_fin` datetime NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `apogee`, `cne`, `niveau`, `prenom`, `nom`, `genre`, `datenaissance`, `email_perso`, `email_academic`, `address`, `telephone`, `password`, `date_debut`, `date_fin`, `description`, `created_at`, `updated_at`) VALUES
(1, 100000, 'G003420009', '2 Anner', 'Ahmad', 'Aala', 'Male', '2013-05-08', 'Ahmadi@gmail.ma', 'aala@uca.ac.ma', 'marrakech guliz bejgena', 2126259874, 'azerty', '2023-05-01 17:55:38', '2023-05-01 17:55:38', 'Etudian', NULL, NULL),
(2, 30005, 'G15420009', '1 Anner', 'Mohamed', 'Aalami', 'Male', '2003-05-09', 'Mohamed@gmail.ma', 'Mohamed@uca.ac.ma', 'marrakech guliz bejgena', 2127859874, 'azerty', '2023-05-01 17:55:38', '2022-05-09 17:55:38', 'Etudian', NULL, '2023-05-12 07:37:02'),
(8, 7500, 'G122655', '3 Anner', 'Amal', 'Aainaya', 'F', '1970-01-01', 'Amal@gmail.ma', 'Amal@uca.ac.ma', 'marrakech guliz bejgena', 21262255, 'azerty', '1970-01-01 00:00:00', '1970-01-01 00:00:00', 'Stagaire', '2023-05-03 20:34:56', '2023-05-03 20:34:56'),
(9, 100008, 'G003420011', '2 Anner', 'f', 'bbel', 'Male', '2013-05-08', 'f@gmail.ma', 'f@uca.ac.ma', 'marrakech guliz bejgena', 2126259874, 'azerty', '2023-05-01 17:55:38', '2023-05-01 17:55:38', 'Etudian', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `cocial_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cocial_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `cocial_id`, `cocial_type`, `social_id`, `social_type`) VALUES
(1, 'samir', 'samirhdija@gmail.com', NULL, '$2y$10$pHumelNXUYtgEe7RVbbo4.a0JptBBD9uEXvyJJOgcmxwhy7x3JH4u', '8n1A3Ose8TIBpH6YUysI8SZr0vD3f5chyQaBGx8qTyeSGjmV1upwFlwLRumP', '2023-05-01 22:48:49', '2023-05-01 22:48:49', 'admin', NULL, NULL, NULL, NULL),
(2, 'Aalaoui', 'aalaoui@gmail.com', NULL, '$2y$10$ruwu1hynIrMRQDcHZg4eFO2gt7Y.G0xBCKoLulQytwZ9eYFXqAEyy', NULL, '2023-05-03 20:43:35', '2023-05-03 20:43:35', 'user', NULL, NULL, NULL, NULL),
(3, 'Ahmadi', 'Ahmadi@uca.ac.ma', NULL, '$2y$10$GbchB83sn6qvh5qGVKPmpeUQ8TfHZda4uFUbb2gWGOaavG0tqm/I2', 'wZQ7naHmw8YkK7iaycIIsX2gpTw5Vryy88jb6TgS4j0syxl4tG5fIC5RVvda', '2023-05-04 02:28:58', '2023-05-04 02:28:58', 'user', NULL, NULL, NULL, NULL),
(4, 'Aala', 'aala@uca.ac.ma', NULL, '$2y$10$ilesdU6jWZsrCr27fbvL7e.ojy7dtcvkdWKK4DVZO8Jrevhug1cW.', 'tqPZUkIfq7rPOXsLfzMVAS39hcBucfZFMXy5HOyB7orlIL8nCuUQASUyZd9B', '2023-05-04 03:30:35', '2023-05-04 03:30:35', 'user', NULL, NULL, NULL, NULL),
(5, 'Mohamed', 'Mohamed@uca.ac.ma', NULL, '$2y$10$/vlfljqDu6DwFjFsxnnnqevl1zCZNlKwHSj8WPZSW1w1YlcVRAFtC', NULL, '2023-05-08 01:54:33', '2023-05-08 01:54:33', 'user', NULL, NULL, NULL, NULL),
(6, 'samir H', '1234hsamir5678@gmail.com', NULL, '$2y$10$V9r3ZQ0wVnTnOL1yKMdMOu465SMb94zdM/mSujH4ctx13OPkltJVe', NULL, '2023-05-22 07:42:57', '2023-05-22 07:42:57', 'user', NULL, NULL, '103555990109967587985', 'google'),
(7, 'Samir Hdija', '9876samir9876@gmail.com', NULL, '$2y$10$GL4x2C5SepCx1MJ0s7zhveKrnbHWh802zNdfqineMahwbs.jjASJG', NULL, '2023-05-22 07:50:53', '2023-05-22 07:50:53', 'user', NULL, NULL, NULL, NULL),
(8, 'Samir', 'f@uca.ac.ma', NULL, '$2y$10$Cs.i/3QqLDE0Md7/z/HBwuRd66BBaIrrTFKRiQXIidw3mdZK2ZqOS', NULL, '2023-05-22 07:54:30', '2023-05-22 07:54:30', 'user', NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `demandes`
--
ALTER TABLE `demandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_demandes_students` (`codeEtd`);

--
-- Indexes for table `historiques`
--
ALTER TABLE `historiques`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `frk_codeEtd_modules` (`codeEtd`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notifications_students` (`cne_std`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_academic` (`email_academic`),
  ADD UNIQUE KEY `cne` (`cne`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `demandes`
--
ALTER TABLE `demandes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `historiques`
--
ALTER TABLE `historiques`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `demandes`
--
ALTER TABLE `demandes`
  ADD CONSTRAINT `fk_demandes_students` FOREIGN KEY (`codeEtd`) REFERENCES `students` (`cne`);

--
-- Constraints for table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `frk_codeEtd_modules` FOREIGN KEY (`codeEtd`) REFERENCES `students` (`cne`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_students` FOREIGN KEY (`cne_std`) REFERENCES `students` (`cne`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
