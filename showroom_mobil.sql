SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS showroom_mobil;
USE showroom_mobil;

CREATE TABLE `cars` (
  `id_car` int(11) NOT NULL,
  `nama_mobil` varchar(100) NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `promo` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `cars` (`id_car`, `nama_mobil`, `harga`, `gambar`, `deskripsi`, `promo`) VALUES
(1, 'GT-R R35', 4000000000.00, 'assets/car1.png\r\n', 'Sedan mewah dari nissan jepang dengan fitur canggih,elegan, dan cocok untuk flexing.', 0),
(2, 'corvette C7', 2500000000.00, 'assets/car2.jpg', 'Mobil sporty dengan desain aerodinamis, sangar, dan dengan mesin supercharger yg sangat boros bahan bakar sangat tidak cocok untuk kaum mendang mending.', 1),
(3, 'MClaren P1', 5500000000.00, 'assets/car3.jpg', 'Mobil hypercar berpeforma tinggi dari inggris yang sangat  terkenal di ajang balap.', 0),
(4, 'VW GOLF GTI', 900000000.00, 'assets/car4.png\r\n', 'VW Golf GTI adalah versi hot hatchback legendaris dari Volkswagen Golf yang terkenal karena perpaduan performa sporty, desain khas (seperti gril merah dan motif kotak-kotak pada jok), teknologi canggih (ADAS, digital cockpit), dan kepraktisan harian, ditenagai mesin turbo bertenaga dan transmisi cepat,', 0),
(5, 'HONDA CIVIC Estilo', 1500000000.00, 'assets/car5.png', 'Civic Estilo (EG) adalah mobil hatchback 3 pintu ikonik era 90-an (produksi 1992-1995) yang sangat populer di kalangan penggemar otomotif Indonesia karena desain sporty dan ringan, ditenagai mesin 1.6L D16A SOHC PGM-FI, serta terkenal sebagai mobil koleksi yang harganya bisa fantastis karena kelangkaan dan potensinya untuk modifikasi performa', 10),
(6, 'Nissan GT-R R33', 3000000000.00, 'assets/car6.png', 'Nissan GT-R R33 adalah generasi kesembilan dari Skyline GT-R, diluncurkan tahun 1995, terkenal dengan mesin RB26DETT twin-turbo legendaris, sistem AWD ATTESA-ETS, dan kemudi semua roda Super HICAS, menjadikannya ikon JDM yang tangguh dan mudah dimodifikasi, meskipun lebih berat dari pendahulunya namun menjadi yang pertama menembus 8 menit di Nürburgring. Mobil ini menawarkan performa tinggi dengan tenaga sekitar 280 hp, sering disebut \"Godzilla\", dan memiliki versi langka seperti NISMO 400R serta versi LM yang sangat terbatas', 2);


CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id_user`, `username`, `password`, `role`) VALUES
(1, 'admin', 'password123', 'admin'),
(2, 'user1', 'password123', 'user');

ALTER TABLE `cars`
  ADD PRIMARY KEY (`id_car`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `cars`
  MODIFY `id_car` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;
