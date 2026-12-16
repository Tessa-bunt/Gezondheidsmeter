-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 15 dec 2026 om 12:28
-- Serverversie: 8.0.41
-- PHP-versie: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gezondheidsmeter`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `gm_users`
--

CREATE TABLE `gm_users` (
  `user_id` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','team_admin','app_user') NOT NULL DEFAULT 'app_user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Gegevens worden geëxporteerd voor tabel `gm_users`
--

INSERT INTO `gm_users` (`user_id`, `username`, `password`, `role`) VALUES
(1, 'leonie', '$2y$12$J6RXe6D742N9gQ.aPMeDv.wzyXRY.UTu4qE1v0YNMwWlDSDGrBUam', 'team_admin');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `access_token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `refresh_token` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Gegevens worden geëxporteerd voor tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `access_token`, `expires_at`, `refresh_token`) VALUES
(1, 0, '81ab028c51881418f5529a48c8aceaac893ef3ed760a2753150893e5e8fe416a', '2026-11-25 13:45:10', 'e8b5a5c9a60d8eb3fa6bc4776a3b0bf53851e09a6975669a7d14b1089574ddbb'),
(2, 0, 'b9812989757c9e4933c49643dcf83e2694bc0e1effb6e2b89b64fc64f43406d3', '2026-11-25 13:46:08', '421d40c4fd7208f43784234f522be3ef2195975d516eff060494f2cde1927c8d'),
(3, 0, 'fba84ad8245e30dbb185dc64ff96a0ed3651370c263d044be754e2bc0df2de09', '2026-11-27 10:38:02', '8b5da4e4aca480e5bde5f7b40a834df3d9801f842ae9b9b9acd498eb4514ba32'),
(4, 0, '1ffdec42d959b697deab374d7b791909ca775668b458c68e6990a385460b4d0b', '2026-12-01 11:06:44', 'e8a6c6e49bf623dcea895b6bfddb9d8bc4abd05043f77d626aeb5a452bb99367'),
(5, 1, '40fe8a52920e01f3233cb332a165bd05c963442898e09cd655079d5d33ff3e41', '2026-12-01 11:09:29', '6fb7770007a54566367020f0a1c1b16f313ae30886f8fea0751f0c72ddd85d02'),
(6, 1, '03ef3c33477adabf1fb01610c69c8e1815b04c9b440aa558146817aa3dd20383', '2026-12-01 11:12:40', '0d1c1d26b3e1e366d8ac60e03e618d77e0741a90e42c11b4b46da0cec8d6c64f'),
(7, 1, '5ab708bd76b6472fa473f78e658a8e1ff3489ab8c5f1e7e04afe9b48be80c322', '2026-12-01 12:44:54', '113a39a011e5d81e34b2f7376a69c7680bebcc50b36f2e724956e2749fe4da62'),
(8, 1, 'e0aa6dc9adcaab600666aec51e9415ad5cf2230fca1eb20f83654b547359eac7', '2026-12-15 12:38:17', '1f35ac8afec0724427c9bfc813d7a818c8c201ce90cdcd3240587e42332d95a0'),
(9, 1, 'e8217f88e27a4a0b0744c8569751b317c1c3a0203afc440d26646377290fb8ae', '2026-12-15 12:43:56', '683efcb6112e149ab074d306ee45de38da297d056af45f41db13768bc5def7d7');

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `gm_users`
--
ALTER TABLE `gm_users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexen voor tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `access_token` (`access_token`),
  ADD KEY `refresh_token` (`refresh_token`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `gm_users`
--
ALTER TABLE `gm_users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT voor een tabel `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
