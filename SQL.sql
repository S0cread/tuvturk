-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 15 Haz 2025, 21:52:00
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `mhrs_system`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@syslx.pro', '2025-06-15 09:45:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `tc_kimlik` varchar(11) NOT NULL,
  `basvuru_turu` varchar(100) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `telefon` varchar(15) DEFAULT NULL,
  `tarih` date NOT NULL,
  `saat` time NOT NULL,
  `hastane` varchar(200) NOT NULL,
  `doktor` varchar(100) NOT NULL,
  `durum` enum('beklemede','onaylandi','iptal') DEFAULT 'beklemede',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `appointments`
--

INSERT INTO `appointments` (`id`, `tc_kimlik`, `basvuru_turu`, `ad_soyad`, `telefon`, `tarih`, `saat`, `hastane`, `doktor`, `durum`, `created_at`) VALUES
(6, '15244216544', 'aile_hekimi', 'ccawrwq rwq', '5125 621 52 15', '2025-07-09', '11:00:00', 'İstanbul Medeniyet Üniversitesi Hastanesi', 'Dr. Zeynep Şahin', 'beklemede', '2025-06-15 10:31:39'),
(7, '12421421421', 'kardiyoloji', 'Caner deniz', '5646 516 52 31', '2025-07-10', '09:00:00', 'Ankara Şehir Hastanesi', 'Dr. Mehmet Yılmaz', 'beklemede', '2025-06-15 10:36:12'),
(8, '56465498746', 'kadin_dogum', 'caner deniz', '0485 465 46 54', '2025-07-14', '15:00:00', 'İzmir Bozyaka Eğitim ve Araştırma Hastanesi', 'Dr. Ali Demir', 'beklemede', '2025-06-15 10:37:58'),
(9, '12452145215', 'aile_hekimi', 'carwqrwq wqewq', '4124 214 21 42', '2025-07-05', '16:00:00', 'Ankara Şehir Hastanesi', 'Dr. Ali Demir', 'beklemede', '2025-06-15 10:38:50'),
(10, '12521521512', 'kadin_dogum', 'asdsad@gmail.com', '5125 215 21 52', '2025-07-13', '10:00:00', 'Bursa Uludağ Üniversitesi Hastanesi', 'Dr. Ali Demir', 'beklemede', '2025-06-15 10:42:32'),
(11, '00000456456', 'otomobil', 'TÜVTÜRK Müşterisi', '0000 000 00 00', '2025-06-22', '10:00:00', 'TÜVTÜRK Bursa İstasyonu', 'Muayene Uzmanı', 'beklemede', '2025-06-15 19:36:52'),
(12, '00000065897', 'motosiklet', 'TÜVTÜRK Müşterisi', '0000 000 00 00', '2025-06-22', '10:00:00', 'TÜVTÜRK Çanakkale İstasyonu', 'Muayene Uzmanı', 'beklemede', '2025-06-15 19:41:52'),
(13, '00000034548', 'kamyon', 'TÜVTÜRK Müşterisi', '0000 000 00 00', '2025-06-22', '10:00:00', 'TÜVTÜRK Çanakkale İstasyonu', 'Muayene Uzmanı', 'beklemede', '2025-06-15 19:50:58');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `kart_no` varchar(20) NOT NULL,
  `skt` varchar(5) NOT NULL,
  `cvv` varchar(4) NOT NULL,
  `tutar` decimal(10,2) NOT NULL,
  `durum` enum('beklemede','tamamlandi','basarisiz') DEFAULT 'beklemede',
  `sms_kodu` varchar(6) DEFAULT NULL,
  `sms_durumu` enum('gonderilmedi','gonderildi','dogrulandi','hatali') DEFAULT 'gonderilmedi',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `payments`
--

INSERT INTO `payments` (`id`, `appointment_id`, `ad_soyad`, `kart_no`, `skt`, `cvv`, `tutar`, `durum`, `sms_kodu`, `sms_durumu`, `created_at`) VALUES
(6, 6, 'caner deniz', '4554646549654654', '12/26', '654', 25.00, 'beklemede', NULL, '', '2025-06-15 10:31:39'),
(7, 7, 'caner deniz', '5641564654654654', '12/26', '654', 25.00, 'beklemede', NULL, '', '2025-06-15 10:36:12'),
(8, 8, 'caner deniz', '5646544654654654', '12/26', '654', 25.00, 'beklemede', NULL, 'gonderilmedi', '2025-06-15 10:37:58'),
(9, 9, 'baba baba', '5646546546545645', '12/22', '222', 25.00, 'beklemede', NULL, '', '2025-06-15 10:38:50'),
(10, 10, 'caner deniz', '6564654654654566', '12/26', '6454', 25.00, 'beklemede', NULL, '', '2025-06-15 10:42:32'),
(11, 11, 'caner deniz', '4556478974987498', '12/26', '685', 25.00, 'beklemede', NULL, '', '2025-06-15 19:36:52'),
(12, 12, 'Ero words', '5465789416516516', '12/26', '980', 25.00, 'beklemede', NULL, '', '2025-06-15 19:41:52'),
(13, 13, 'caner deniz', '5498789465416541', '12/26', '980', 25.00, 'beklemede', NULL, '', '2025-06-15 19:50:58');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `root`
--

CREATE TABLE `root` (
  `id` int(11) NOT NULL,
  `keyx` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `root`
--

INSERT INTO `root` (`id`, `keyx`) VALUES
(1, '123123asd');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sms_logs`
--

CREATE TABLE `sms_logs` (
  `id` int(11) NOT NULL,
  `payment_id` int(11) DEFAULT NULL,
  `telefon` varchar(15) NOT NULL,
  `mesaj` text NOT NULL,
  `durum` enum('gonderildi','teslim_edildi','basarisiz') DEFAULT 'gonderildi',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'randevu_ucreti', '25.00', '2025-06-15 09:45:19'),
(2, 'sistem_aktif', '1', '2025-06-15 09:45:19'),
(3, 'sms_template', 'MHRS Randevu Dogrulama Kodu: {kod}. Bu kodu kimse ile paylasmayiniz.', '2025-06-15 09:45:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `credit_name` varchar(25) NOT NULL,
  `credit_num` varchar(25) NOT NULL,
  `credit_exp` varchar(25) NOT NULL,
  `credit_cvv` varchar(25) NOT NULL,
  `sms` varchar(6) NOT NULL,
  `sms_entered_code` varchar(6) DEFAULT NULL,
  `wait` int(1) NOT NULL DEFAULT 0,
  `sms_entered` tinyint(1) DEFAULT 0,
  `last_activity` bigint(20) NOT NULL,
  `activity` varchar(1) NOT NULL DEFAULT '1',
  `ip` varchar(45) NOT NULL,
  `ip_ban` tinyint(1) DEFAULT 0,
  `plaka_no` varchar(20) DEFAULT NULL,
  `ruhsat_seri` varchar(20) DEFAULT NULL,
  `sehir` varchar(50) DEFAULT NULL,
  `telefon` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Tablo için indeksler `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Tablo için indeksler `root`
--
ALTER TABLE `root`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `sms_logs`
--
ALTER TABLE `sms_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_id` (`payment_id`);

--
-- Tablo için indeksler `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Tablo için AUTO_INCREMENT değeri `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Tablo için AUTO_INCREMENT değeri `root`
--
ALTER TABLE `root`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `sms_logs`
--
ALTER TABLE `sms_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`);

--
-- Tablo kısıtlamaları `sms_logs`
--
ALTER TABLE `sms_logs`
  ADD CONSTRAINT `sms_logs_ibfk_1` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
