-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 09, 2026 at 02:39 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_online`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama`) VALUES
(3, 'Assault Rifle'),
(4, 'Sniper Rifle'),
(5, 'Shotgun'),
(6, 'Pistol'),
(7, 'SMG '),
(10, 'Machine Gun'),
(11, 'Melee Weapon');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `harga` double NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `ketersediaan_stok` enum('habis','tersedia') DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `kategori_id`, `nama`, `harga`, `foto`, `detail`, `ketersediaan_stok`) VALUES
(2, 5, ' Winchester Model 1897', 64000000, 'RLZalVom47F0KrbufBoI.jpg', 'The Winchester Model 1897, also known as the Model 97, M97, Riot Gun, or Trench Gun, is a pump-action shotgun with an external hammer and tube magazine manufactured by the Winchester Repeating Arms Company.', 'tersedia'),
(3, 11, 'Fairbairn–Sykes fighting knife', 48000000, 'v33RJAZKT3cz3kAHgAge.jpg', 'Fairbairn–Sykes fighting knife adalah pisau tempur legendaris asal United Kingdom yang terkenal digunakan oleh pasukan komando Inggris pada World War II.', 'tersedia'),
(4, 4, 'Steyr SSG 69', 80000000, 'PJH3g0ljYaryE3RK79t9.jpg', 'The SSG 69 (Scharfschützengewehr 69, literally Sharpshooter Rifle 69) is a bolt-action sniper rifle produced by Steyr Mannlicher that is the standard sniper rifle for the Austrian Army.[5]', 'tersedia'),
(5, 5, ' Browning Auto-5', 35000000, 'zTU9LiUfV4bgXSmbBEQt.jpg', 'The Browning Automatic 5, more commonly referred to as the Auto-5 or simply A-5, is a recoil-operated semi-automatic shotgun designed by John Browning and manufactured by Fabrique Nationale de Herstal.', 'tersedia'),
(6, 6, 'M1911 pistol', 50000000, 'tY852W7JU9BGJ5zC1hUv.jpg', 'M1911 adalah pistol semi otomatis legendaris desain John Browning yang menggunakan kaliber .45 ACP dan sangat terkenal dipakai militer United States selama puluhan tahun.', 'tersedia'),
(7, 6, 'Revolver', 40000000, 'vhU020AZpxZmJhYRQwZb.jpg', 'Revolver adalah jenis pistol yang memakai silinder berputar untuk menyimpan peluru.', 'tersedia'),
(8, 7, ' Uzi', 80000000, 'H71CorPzs0Kc0pJcXzio.jpg', 'Uzi adalah submachine gun terkenal asal Israel yang dirancang oleh Uziel Gal. Senjata ini terkenal karena ukurannya ringkas dan sering muncul di film maupun game.', 'tersedia'),
(9, 5, ' Lupara', 24000000, 'k1U4fC7I9UVnnE86hCTt.jpg', 'Lupara (Italian pronunciation: [luˈpaːra]) is an Italian word used to refer to a sawn-off shotgun of the break-action type. It is traditionally associated with the Sicilian Mafia for their use of it in vendettas, defense, and hunting.', 'tersedia'),
(10, 10, 'IWI Negev', 160000000, 'eiV3IjDVYrFdSXq0NbCS.jpg', 'IWI Negev adalah light machine gun (LMG) buatan IWI\r\n dari Israel. Senjata ini terkenal ringan, rate of fire tinggi, dan dipakai oleh beberapa militer termasuk IDF.', 'tersedia'),
(11, 3, 'Beretta ARX160', 7500000, '087VDitn6XRf7GHNETjP.jpg', 'The Beretta ARX160 is an Italian modular assault rifle manufactured by Beretta.              ', 'tersedia'),
(12, 4, ' L42A1', 272000000, 'JryFuVQBzmI5En9zimca.png', 'The L42A1 is a bolt-action sniper rifle chambered for the 7.62×51mm NATO cartridge.[1][2] Used in the past by the British Army, Royal Marines and Royal Air Force RAF Regiment, the L42A1 entered service in 1970.[3] It was replaced by the Accuracy International AW (as the L96A1) in 1985.[4]', 'tersedia'),
(13, 10, 'FN MAG', 240000000, 'KifyqXSxVYdL1DXzT6T1.jpg', 'FN MAG adalah general-purpose machine gun (GPMG) buatan FN Herstal\r\n dari Belgium. Senjata ini memakai kaliber 7.62×51mm NATO dan digunakan oleh banyak militer di dunia.', 'tersedia'),
(14, 3, 'AK-47', 56000000, 'CULgs8iQ9jGA9i09zKaD.png', '                                                The AK-47, officially known as the Avtomat Kalashnikova (Russian: Автомат Калашникова, lit. &#039;Kalashnikov automatic rifle&#039;; also known as the Kalashnikov or just AK),                                        ', 'tersedia'),
(15, 10, 'UK vz. 59', 144000000, 'zRIgxxQd0NqmV7tKM1no.jpg', 'UK vz. 59 adalah senapan mesin serbaguna (GPMG) asal Czech Republic / bekas Czechoslovakia yang mulai digunakan sejak akhir 1950-an. Senjata ini terkenal kuat dan menggunakan amunisi 7.62×54mmR.', 'tersedia'),
(16, 10, 'M2 Browning', 240000000, 'iAvPlPN0fv129K4yp5Ux.jpg', 'M2 Browning adalah heavy machine gun kaliber .50 BMG rancangan John Browning yang sudah digunakan sejak era Perang Dunia dan masih dipakai banyak militer hingga sekarang.', 'tersedia'),
(17, 10, 'DShK M1938', 320000000, 'vSu9dQthuabVm0FathUI.jpg', 'DShK M1938 adalah heavy machine gun Soviet kaliber 12.7×108mm yang dikembangkan sebelum World War II. Senjata ini terkenal sangat kuat dan banyak dipakai di kendaraan militer, anti-aircraft, serta posisi pertahanan.', 'tersedia'),
(18, 10, 'Lewis gun', 160000000, 'OOctKTvo5iY9yMBDameM.jpg', 'Lewis Gun adalah light machine gun klasik yang terkenal digunakan pada era World War I dan awal World War II. Senjata ini mudah dikenali dari magasin bulat besar di bagian atas dan pendingin laras silinder panjang.', 'tersedia'),
(19, 10, ' Vickers machine gun', 160000000, 'R7iSlC8gRXWCRoSvZrUw.jpg', 'Vickers machine gun adalah senapan mesin berat klasik asal United Kingdom yang sangat terkenal digunakan pada World War I dan World War II.', 'tersedia'),
(20, 5, 'Browning Citori', 40000000, 'EdO4o6UKVMFuN0A9FXqf.jpg', 'The Browning Citori is an over-under double-barreled shotgun. It is marketed and distributed by the Browning Arms Company in Morgan, Utah, and manufactured for Browning by the Miroku Corporation in Nankoku, Japan.', 'tersedia'),
(21, 11, ' Ōdachi', 80000000, 'zHdSXbbW3YKsfLZ5KO6v.png', 'Ōdachi adalah pedang Jepang berukuran sangat panjang yang digunakan pada masa feodal Japan. Nama lain yang sering dipakai adalah “Nodachi”.', 'tersedia'),
(24, 3, 'AR-15–style rifle', 45000000, 'Qq5PaLVKOUfV1085zXhr.jpg', ' An AR-15–style rifle is a lightweight semi-automatic rifle based on or similar to the Colt AR-15 design. The Colt model removed the selective fire feature of its predecessor, the original ArmaLite AR-15, which is a scaled-down derivative of the AR-10 design (by Eugene Stoner). It is closely related to the military M16 rifle.                  ', 'tersedia'),
(25, 3, ' Steyr AUG', 170000000, 'Xchgb2Ie5uLAy8xP7HeA.jpg', 'The Steyr AUG (German: Armee-Universal-Gewehr, lit. &#039;army universal rifle&#039;) is an Austrian bullpup assault rifle chambered for the 5.56×45mm NATO intermediate cartridge, designed in the 1960s by Steyr-Daimler-Puch, and now manufactured by Steyr Arms GmbH &amp; Co KG                  ', 'tersedia'),
(26, 3, 'Heckler Koch G36', 60000000, 'i2wazmgEWsEM4zzuhM4J.png', '                                                                        The Heckler &amp; Koch G36 (German: Gewehr 36) is an assault rifle designed in the early 1990s by German weapons manufacturer Heckler &amp; Koch. It is chambered in 5.56×45mm NATO, and replaced the heavier G3 battle rifle chambered in 7.62×51mm                                                                      ', 'tersedia'),
(27, 3, 'Sturmgewehr 44', 600000000, 'gtcO4UyVNMzWtn8xUK3M.jpg', 'The StG 44 (abbreviation of Sturmgewehr 44, &quot;assault rifle 44&quot;)[a] is a German assault rifle developed during World War II by Hugo Schmeisser. It is also known by its early designations as the MP 43 and MP 44 (Maschinenpistole 43 and 44). The StG 44 was an improvement of an earlier design, the Maschinenkarabiner 42(H).', 'tersedia'),
(28, 3, ' M16 rifle', 27000000, 'GQ2DwjeRcb79yCLlIFci.jpg', 'The M16 rifle (officially designated Rifle, Caliber 5.56mm, M16) is a family of assault rifles adapted from the ArmaLite AR-15 rifle for the United States military. ', 'tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2a$12$XjLdRII9hrsH6H/HpoZZ2.V2c8NSEMXt1xug1yEssT9EvuI.aKmNe');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nama` (`nama`),
  ADD KEY `kategori_produk` (`kategori_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `kategori_produk` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
