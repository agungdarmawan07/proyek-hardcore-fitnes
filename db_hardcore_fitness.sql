
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `tanggal_booking` date NOT NULL,
  `jam_booking` time NOT NULL,
  `status` enum('pending','confirmed','completed','canceled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bookings`
--

INSERT INTO `bookings` (`id`, `member_id`, `instructor_id`, `tanggal_booking`, `jam_booking`, `status`, `created_at`) VALUES
(1, 44, 6, '2025-05-09', '10:00:00', 'confirmed', '2025-07-20 23:54:35'),
(2, 54, 5, '2025-07-12', '10:00:00', 'confirmed', '2025-07-20 23:54:35'),
(3, 36, 5, '2024-09-26', '10:00:00', 'confirmed', '2025-07-20 23:54:35'),
(4, 53, 7, '2025-07-08', '10:00:00', 'confirmed', '2025-07-20 23:54:35'),
(5, 41, 7, '2025-02-22', '10:00:00', 'confirmed', '2025-07-20 23:54:35'),
(6, 40, 5, '2025-01-17', '10:00:00', 'confirmed', '2025-07-20 23:54:35'),
(7, 42, 5, '2025-03-27', '10:00:00', 'confirmed', '2025-07-20 23:54:35'),
(8, 52, 6, '2025-07-02', '10:00:00', 'confirmed', '2025-07-20 23:54:35'),
(9, 39, 5, '2024-12-14', '10:00:00', 'confirmed', '2025-07-20 23:54:35'),
(10, 51, 7, '2025-06-27', '10:00:00', 'confirmed', '2025-07-20 23:54:35'),
(16, 62, 6, '2025-07-12', '14:00:00', 'pending', '2025-07-20 23:59:42'),
(17, 80, 6, '2025-07-28', '14:00:00', 'pending', '2025-07-20 23:59:42'),
(18, 78, 6, '2025-07-27', '14:00:00', 'pending', '2025-07-20 23:59:42'),
(19, 76, 5, '2025-07-26', '14:00:00', 'pending', '2025-07-20 23:59:42'),
(20, 82, 6, '2025-07-29', '14:00:00', 'pending', '2025-07-20 23:59:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `instructors`
--

CREATE TABLE `instructors` (
  `user_id` int(11) NOT NULL,
  `spesialisasi` varchar(50) DEFAULT NULL,
  `harga_per_sesi` decimal(10,2) NOT NULL DEFAULT 0.00,
  `ketersediaan_info` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `instructors`
--

INSERT INTO `instructors` (`user_id`, `spesialisasi`, `harga_per_sesi`, `ketersediaan_info`) VALUES
(5, 'Weightlifting', 175000.00, 'Senin, Rabu, Jumat'),
(6, 'Yoga & Pilates', 140000.00, 'Selasa & Kamis'),
(7, 'Cardio & HIIT', 160000.00, 'Setiap Sore');

-- --------------------------------------------------------

--
-- Struktur dari tabel `members`
--

CREATE TABLE `members` (
  `user_id` int(11) NOT NULL,
  `kategori` enum('Umum','Mahasiswa <= 22','Mahasiswa > 22') NOT NULL DEFAULT 'Umum',
  `masa_aktif_hingga` date DEFAULT NULL,
  `kartu_mahasiswa_path` varchar(100) DEFAULT NULL,
  `status_verifikasi` enum('belum_upload','pending','approved','rejected') NOT NULL DEFAULT 'belum_upload'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `members`
--

INSERT INTO `members` (`user_id`, `kategori`, `masa_aktif_hingga`, `kartu_mahasiswa_path`, `status_verifikasi`) VALUES
(8, 'Umum', '2022-04-20', NULL, 'approved'),
(9, 'Mahasiswa <= 22', '2022-03-15', NULL, 'approved'),
(10, 'Mahasiswa > 22', '2022-06-18', NULL, 'approved'),
(11, 'Mahasiswa <= 22', '2022-05-25', NULL, 'approved'),
(12, 'Umum', '2022-07-30', NULL, 'approved'),
(13, 'Mahasiswa <= 22', '2022-08-11', NULL, 'approved'),
(14, 'Mahasiswa > 22', '2022-10-22', NULL, 'approved'),
(15, 'Umum', '2022-11-14', NULL, 'approved'),
(16, 'Mahasiswa <= 22', '2022-10-05', NULL, 'approved'),
(17, 'Umum', '2022-12-19', NULL, 'approved'),
(18, 'Mahasiswa > 22', '2023-03-15', NULL, 'approved'),
(19, 'Umum', '2023-05-11', NULL, 'approved'),
(20, 'Mahasiswa <= 22', '2023-06-22', NULL, 'approved'),
(21, 'Umum', '2023-06-02', NULL, 'approved'),
(22, 'Mahasiswa <= 22', '2023-08-18', NULL, 'approved'),
(23, 'Mahasiswa > 22', '2023-08-25', NULL, 'approved'),
(24, 'Umum', '2023-09-30', NULL, 'approved'),
(25, 'Umum', '2023-09-19', NULL, 'approved'),
(26, 'Mahasiswa <= 22', '2023-12-28', NULL, 'approved'),
(27, 'Umum', '2023-11-14', NULL, 'approved'),
(28, 'Mahasiswa <= 22', '2024-04-10', NULL, 'approved'),
(29, 'Umum', '2024-03-20', NULL, 'approved'),
(30, 'Mahasiswa > 22', '2024-05-15', NULL, 'approved'),
(31, 'Umum', '2024-06-12', NULL, 'approved'),
(32, 'Mahasiswa <= 22', '2024-06-22', NULL, 'approved'),
(33, 'Umum', '2024-08-18', NULL, 'approved'),
(34, 'Mahasiswa <= 22', '2024-09-28', NULL, 'approved'),
(35, 'Mahasiswa > 22', '2024-11-30', NULL, 'approved'),
(36, 'Umum', '2024-11-19', NULL, 'approved'),
(37, 'Mahasiswa <= 22', '2025-01-25', NULL, 'approved'),
(38, 'Mahasiswa > 22', '2024-12-11', NULL, 'approved'),
(39, 'Umum', '2025-01-07', NULL, 'approved'),
(40, 'Mahasiswa <= 22', '2025-02-10', NULL, 'approved'),
(41, 'Mahasiswa <= 22', '2025-04-15', NULL, 'approved'),
(42, 'Umum', '2025-04-20', NULL, 'approved'),
(43, 'Mahasiswa > 22', '2025-05-18', NULL, 'approved'),
(44, 'Mahasiswa <= 22', '2025-08-02', NULL, 'approved'),
(45, 'Umum', '2025-06-10', NULL, 'approved'),
(46, 'Mahasiswa <= 22', '2025-07-15', NULL, 'approved'),
(47, 'Umum', '2025-08-01', NULL, 'approved'),
(48, 'Umum', '2025-07-05', NULL, 'approved'),
(49, 'Mahasiswa <= 22', '2025-09-10', NULL, 'approved'),
(50, 'Mahasiswa > 22', '2025-09-15', NULL, 'approved'),
(51, 'Umum', '2025-07-20', NULL, 'approved'),
(52, 'Umum', '2025-08-25', NULL, 'approved'),
(53, 'Mahasiswa <= 22', '2025-08-01', NULL, 'approved'),
(54, 'Umum', '2025-08-05', NULL, 'approved'),
(55, 'Umum', '2025-10-10', NULL, 'approved'),
(56, 'Mahasiswa <= 22', '2025-09-01', 'uploads/student_cards/sample.jpg', 'approved'),
(57, 'Mahasiswa <= 22', '2025-08-02', 'uploads/student_cards/sample.jpg', 'approved'),
(58, 'Mahasiswa <= 22', '2025-08-03', 'uploads/student_cards/sample.jpg', 'approved'),
(59, 'Mahasiswa <= 22', '2025-08-04', 'uploads/student_cards/sample.jpg', 'approved'),
(60, 'Mahasiswa <= 22', '2025-08-05', 'uploads/student_cards/sample.jpg', 'approved'),
(61, 'Mahasiswa <= 22', '2025-09-06', 'uploads/student_cards/sample.jpg', 'approved'),
(62, 'Mahasiswa <= 22', '2025-09-07', 'uploads/student_cards/sample.jpg', 'approved'),
(63, 'Mahasiswa <= 22', '2025-09-08', 'uploads/student_cards/sample.jpg', 'approved'),
(64, 'Mahasiswa <= 22', '2025-09-09', 'uploads/student_cards/sample.jpg', 'approved'),
(65, 'Mahasiswa <= 22', '2025-09-10', 'uploads/student_cards/sample.jpg', 'approved'),
(66, 'Mahasiswa <= 22', '2025-09-11', 'uploads/student_cards/sample.jpg', 'approved'),
(67, 'Mahasiswa <= 22', '2025-08-12', 'uploads/student_cards/sample.jpg', 'approved'),
(68, 'Mahasiswa <= 22', '2025-08-13', 'uploads/student_cards/sample.jpg', 'approved'),
(69, 'Mahasiswa <= 22', '2025-09-14', 'uploads/student_cards/sample.jpg', 'approved'),
(70, 'Mahasiswa <= 22', '2025-08-15', 'uploads/student_cards/sample.jpg', 'approved'),
(71, 'Mahasiswa > 22', '2025-08-16', 'uploads/student_cards/sample.jpg', 'approved'),
(72, 'Mahasiswa <= 22', '2025-09-17', 'uploads/student_cards/sample.jpg', 'approved'),
(73, 'Mahasiswa <= 22', '2025-09-18', 'uploads/student_cards/sample.jpg', 'approved'),
(74, 'Mahasiswa <= 22', '2025-09-19', 'uploads/student_cards/sample.jpg', 'approved'),
(75, 'Mahasiswa <= 22', '2025-09-20', 'uploads/student_cards/sample.jpg', 'approved'),
(76, 'Mahasiswa <= 22', '2025-09-21', 'uploads/student_cards/sample.jpg', 'approved'),
(77, 'Mahasiswa <= 22', '2025-09-21', 'uploads/student_cards/sample.jpg', 'approved'),
(78, 'Mahasiswa > 22', '2025-08-22', 'uploads/student_cards/sample.jpg', 'approved'),
(79, 'Mahasiswa <= 22', '2025-08-22', 'uploads/student_cards/sample.jpg', 'approved'),
(80, 'Mahasiswa <= 22', '2025-09-23', 'uploads/student_cards/sample.jpg', 'approved'),
(81, 'Mahasiswa <= 22', '2025-09-23', 'uploads/student_cards/sample.jpg', 'approved'),
(82, 'Mahasiswa <= 22', '2025-08-24', 'uploads/student_cards/sample.jpg', 'approved'),
(83, 'Mahasiswa <= 22', '2025-08-24', 'uploads/student_cards/sample.jpg', 'approved'),
(84, 'Mahasiswa <= 22', '2025-09-25', 'uploads/student_cards/sample.jpg', 'approved'),
(85, 'Mahasiswa > 22', '2025-08-25', 'uploads/student_cards/sample.jpg', 'approved');

-- --------------------------------------------------------

--
-- Struktur dari tabel `packages`
--

CREATE TABLE `packages` (
  `id` int(11) NOT NULL,
  `nama_paket` varchar(50) NOT NULL,
  `kategori_member` enum('Umum','Mahasiswa <= 22','Mahasiswa > 22') NOT NULL,
  `durasi_bulan` int(11) NOT NULL,
  `harga` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `packages`
--

INSERT INTO `packages` (`id`, `nama_paket`, `kategori_member`, `durasi_bulan`, `harga`) VALUES
(1, 'Mahasiswa <= 22 - 1 Bulan', 'Mahasiswa <= 22', 1, 150000.00),
(2, 'Mahasiswa <= 22 - 2 Bulan', 'Mahasiswa <= 22', 2, 270000.00),
(3, 'Mahasiswa <= 22 - 3 Bulan', 'Mahasiswa <= 22', 3, 330000.00),
(4, 'Mahasiswa > 22 - 1 Bulan', 'Mahasiswa > 22', 1, 200000.00),
(5, 'Mahasiswa > 22 - 2 Bulan', 'Mahasiswa > 22', 2, 370000.00),
(6, 'Mahasiswa > 22 - 3 Bulan', 'Mahasiswa > 22', 3, 450000.00),
(7, 'Umum - 1 Bulan', 'Umum', 1, 250000.00),
(8, 'Umum - 2 Bulan', 'Umum', 2, 470000.00),
(9, 'Umum - 3 Bulan', 'Umum', 3, 600000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `jenis_pembayaran` enum('membership','instructor') NOT NULL,
  `item_id` int(11) NOT NULL,
  `deskripsi` varchar(50) NOT NULL,
  `jumlah_bayar` decimal(10,2) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `dicatat_oleh_admin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payments`
--

INSERT INTO `payments` (`id`, `member_id`, `jenis_pembayaran`, `item_id`, `deskripsi`, `jumlah_bayar`, `tanggal_bayar`, `dicatat_oleh_admin_id`) VALUES
(1, 8, 'membership', 9, 'Umum - 3 Bulan', 600000.00, '2022-01-20', 1),
(2, 9, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2022-02-15', 1),
(3, 10, 'membership', 6, 'Mahasiswa > 22 - 3 Bulan', 450000.00, '2022-03-18', 1),
(4, 11, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2022-04-25', 1),
(5, 12, 'membership', 8, 'Umum - 2 Bulan', 470000.00, '2022-05-30', 1),
(6, 13, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2022-06-11', 1),
(7, 14, 'membership', 6, 'Mahasiswa > 22 - 3 Bulan', 450000.00, '2022-07-22', 1),
(8, 15, 'membership', 9, 'Umum - 3 Bulan', 600000.00, '2022-08-14', 1),
(9, 16, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2022-09-05', 1),
(10, 17, 'membership', 8, 'Umum - 2 Bulan', 470000.00, '2022-10-19', 1),
(11, 18, 'membership', 5, 'Mahasiswa > 22 - 2 Bulan', 370000.00, '2023-01-15', 1),
(12, 19, 'membership', 9, 'Umum - 3 Bulan', 600000.00, '2023-02-11', 1),
(13, 20, 'membership', 3, 'Mahasiswa <= 22 - 3 Bulan', 330000.00, '2023-03-22', 1),
(14, 21, 'membership', 8, 'Umum - 2 Bulan', 470000.00, '2023-04-02', 1),
(15, 22, 'membership', 3, 'Mahasiswa <= 22 - 3 Bulan', 330000.00, '2023-05-18', 1),
(16, 23, 'membership', 5, 'Mahasiswa > 22 - 2 Bulan', 370000.00, '2023-06-25', 1),
(17, 24, 'membership', 8, 'Umum - 2 Bulan', 470000.00, '2023-07-30', 1),
(18, 25, 'membership', 7, 'Umum - 1 Bulan', 250000.00, '2023-08-19', 1),
(19, 26, 'membership', 3, 'Mahasiswa <= 22 - 3 Bulan', 330000.00, '2023-09-28', 1),
(20, 27, 'membership', 7, 'Umum - 1 Bulan', 250000.00, '2023-10-14', 1),
(21, 28, 'membership', 3, 'Mahasiswa <= 22 - 3 Bulan', 330000.00, '2024-01-10', 1),
(22, 29, 'membership', 7, 'Umum - 1 Bulan', 250000.00, '2024-02-20', 1),
(23, 30, 'membership', 5, 'Mahasiswa > 22 - 2 Bulan', 370000.00, '2024-03-15', 1),
(24, 31, 'membership', 8, 'Umum - 2 Bulan', 470000.00, '2024-04-12', 1),
(25, 32, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2024-05-22', 1),
(26, 33, 'membership', 8, 'Umum - 2 Bulan', 470000.00, '2024-06-18', 1),
(27, 34, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2024-07-28', 1),
(28, 35, 'membership', 6, 'Mahasiswa > 22 - 3 Bulan', 450000.00, '2024-08-30', 1),
(29, 36, 'membership', 8, 'Umum - 2 Bulan', 470000.00, '2024-09-19', 1),
(30, 37, 'membership', 3, 'Mahasiswa <= 22 - 3 Bulan', 330000.00, '2024-10-25', 1),
(31, 38, 'membership', 4, 'Mahasiswa > 22 - 1 Bulan', 200000.00, '2024-11-11', 1),
(32, 39, 'membership', 7, 'Umum - 1 Bulan', 250000.00, '2024-12-07', 1),
(33, 40, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-01-10', 1),
(34, 41, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-02-15', 1),
(35, 42, 'membership', 7, 'Umum - 1 Bulan', 250000.00, '2025-03-20', 1),
(36, 43, 'membership', 4, 'Mahasiswa > 22 - 1 Bulan', 200000.00, '2025-04-18', 1),
(37, 44, 'membership', 3, 'Mahasiswa <= 22 - 3 Bulan', 330000.00, '2025-05-02', 1),
(38, 45, 'membership', 7, 'Umum - 1 Bulan', 250000.00, '2025-05-10', 1),
(39, 46, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-05-15', 1),
(40, 47, 'membership', 8, 'Umum - 2 Bulan', 470000.00, '2025-06-01', 1),
(41, 48, 'membership', 7, 'Umum - 1 Bulan', 250000.00, '2025-06-05', 1),
(42, 49, 'membership', 3, 'Mahasiswa <= 22 - 3 Bulan', 330000.00, '2025-06-10', 1),
(43, 50, 'membership', 6, 'Mahasiswa > 22 - 3 Bulan', 450000.00, '2025-06-15', 1),
(44, 51, 'membership', 7, 'Umum - 1 Bulan', 250000.00, '2025-06-20', 1),
(45, 52, 'membership', 8, 'Umum - 2 Bulan', 470000.00, '2025-06-25', 1),
(46, 53, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-01', 1),
(47, 54, 'membership', 7, 'Umum - 1 Bulan', 250000.00, '2025-07-05', 1),
(48, 55, 'membership', 9, 'Umum - 3 Bulan', 600000.00, '2025-07-10', 1),
(49, 56, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-01', 1),
(50, 57, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-02', 1),
(51, 58, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-03', 1),
(52, 59, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-04', 1),
(53, 60, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-05', 1),
(54, 61, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-06', 1),
(55, 62, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-07', 1),
(56, 63, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-08', 1),
(57, 64, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-09', 1),
(58, 65, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-10', 1),
(59, 66, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-11', 1),
(60, 67, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-12', 1),
(61, 68, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-13', 1),
(62, 69, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-14', 1),
(63, 70, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-15', 1),
(64, 71, 'membership', 4, 'Mahasiswa > 22 - 1 Bulan', 200000.00, '2025-07-16', 1),
(65, 72, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-17', 1),
(66, 73, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-18', 1),
(67, 74, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-19', 1),
(68, 75, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-20', 1),
(69, 76, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-21', 1),
(70, 77, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-21', 1),
(71, 78, 'membership', 4, 'Mahasiswa > 22 - 1 Bulan', 200000.00, '2025-07-22', 1),
(72, 79, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-22', 1),
(73, 80, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-23', 1),
(74, 81, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-23', 1),
(75, 82, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-24', 1),
(76, 83, 'membership', 1, 'Mahasiswa <= 22 - 1 Bulan', 150000.00, '2025-07-24', 1),
(77, 84, 'membership', 2, 'Mahasiswa <= 22 - 2 Bulan', 270000.00, '2025-07-25', 1),
(78, 85, 'membership', 4, 'Mahasiswa > 22 - 1 Bulan', 200000.00, '2025-07-25', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment_confirmations`
--

CREATE TABLE `payment_confirmations` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `jumlah_bayar` decimal(10,2) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `bukti_pembayaran_path` varchar(50) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `catatan_admin` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `processed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payment_confirmations`
--

INSERT INTO `payment_confirmations` (`id`, `member_id`, `package_id`, `jumlah_bayar`, `tanggal_bayar`, `bukti_pembayaran_path`, `status`, `catatan_admin`, `created_at`, `processed_at`) VALUES
(1, 9, 3, 330000.00, '2025-08-13', 'uploads/payment_proofs/proof_9_1755059968.jpeg', 'pending', NULL, '2025-08-13 04:39:28', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `user_type` enum('admin','member','instructor') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `email`, `password`, `tanggal_lahir`, `user_type`, `created_at`) VALUES
(1, 'Riski Fernandes', 'admin@hf.com', 'admin123', '1990-01-01', 'admin', '2021-12-31 18:01:01'),
(5, 'Andi Wijaya', 'andi.instruktur@hf.com', 'instruktur123', '1991-03-25', 'instructor', '2022-01-01 02:00:00'),
(6, 'Bella Hartono', 'bella.instruktur@hf.com', 'instruktur123', '1995-08-12', 'instructor', '2022-01-01 02:00:00'),
(7, 'Kevin Sanjaya', 'kevin.instruktur@hf.com', 'instruktur123', '1993-01-30', 'instructor', '2022-01-01 02:00:00'),
(8, 'Budi Hartono', 'budi.hartono@email.com', 'member123', '1998-05-15', 'member', '2022-01-20 03:00:00'),
(9, 'Siti Aminah', 'siti.aminah@email.com', 'member123', '2004-08-10', 'member', '2022-02-15 04:30:00'),
(10, 'Agus Santoso', 'agus.santoso@email.com', 'member123', '2000-11-22', 'member', '2022-03-18 07:00:00'),
(11, 'Dewi Lestari', 'dewi.lestari@email.com', 'member123', '2005-02-01', 'member', '2022-04-25 02:00:00'),
(12, 'Eko Prasetyo', 'eko.prasetyo@email.com', 'member123', '1995-07-30', 'member', '2022-05-30 09:45:00'),
(13, 'Fitriani', 'fitriani.s@email.com', 'member123', '2003-09-12', 'member', '2022-06-11 11:00:00'),
(14, 'Gilang Ramadhan', 'gilang.ramadhan@email.com', 'member123', '2002-12-05', 'member', '2022-07-22 01:30:00'),
(15, 'Hasanuddin', 'hasanuddin.h@email.com', 'member123', '1997-04-18', 'member', '2022-08-14 03:15:00'),
(16, 'Indah Permatasari', 'indah.permatasari@email.com', 'member123', '2006-01-28', 'member', '2022-09-05 05:00:00'),
(17, 'Joko Susanto', 'joko.susanto@email.com', 'member123', '1999-03-03', 'member', '2022-10-19 07:30:00'),
(18, 'Kartika Putri', 'kartika.putri@email.com', 'member123', '2001-06-17', 'member', '2023-01-15 02:10:00'),
(19, 'Lukman Hakim', 'lukman.hakim@email.com', 'member123', '1996-09-21', 'member', '2023-02-11 03:45:00'),
(20, 'Maya Sari', 'maya.s@email.com', 'member123', '2005-05-05', 'member', '2023-03-22 05:30:00'),
(21, 'Nanda Putra', 'nanda.putra@email.com', 'member123', '1994-08-20', 'member', '2023-04-02 07:00:00'),
(22, 'Olivia Wijaya', 'olivia.wijaya@email.com', 'member123', '2003-11-14', 'member', '2023-05-18 09:15:00'),
(23, 'Putra Pratama', 'putra.pratama@email.com', 'member123', '2002-01-01', 'member', '2023-06-25 11:00:00'),
(24, 'Rina Amelia', 'rina.amelia@email.com', 'member123', '1999-12-10', 'member', '2023-07-30 01:45:00'),
(25, 'Slamet Riyadi', 'slamet.riyadi@email.com', 'member123', '1997-02-28', 'member', '2023-08-19 03:30:00'),
(26, 'Tika Hartati', 'tika.hartati@email.com', 'member123', '2004-07-07', 'member', '2023-09-28 04:00:00'),
(27, 'Ujang Mulyadi', 'ujang.mulyadi@email.com', 'member123', '1998-10-15', 'member', '2023-10-14 06:10:00'),
(28, 'Vina Yuliana', 'vina.yuliana@email.com', 'member123', '2006-04-09', 'member', '2024-01-10 02:00:00'),
(29, 'Wahyudi Wibowo', 'wahyudi.w@email.com', 'member123', '1993-06-23', 'member', '2024-02-20 04:00:00'),
(30, 'Yulia Astuti', 'yulia.astuti@email.com', 'member123', '2001-09-11', 'member', '2024-03-15 07:30:00'),
(31, 'Zainal Abidin', 'zainal.abidin@email.com', 'member123', '1999-01-05', 'member', '2024-04-12 09:00:00'),
(32, 'Annisa Fitri', 'annisa.fitri@email.com', 'member123', '2004-03-12', 'member', '2024-05-22 11:15:00'),
(33, 'Bayu Segara', 'bayu.segara@email.com', 'member123', '1996-07-18', 'member', '2024-06-18 01:30:00'),
(34, 'Citra Kirana', 'citra.kirana@email.com', 'member123', '2005-10-01', 'member', '2024-07-28 03:00:00'),
(35, 'Dian Nugroho', 'dian.nugroho@email.com', 'member123', '2002-12-25', 'member', '2024-08-30 05:45:00'),
(36, 'Eka Wijayanti', 'eka.wijayanti@email.com', 'member123', '1997-05-30', 'member', '2024-09-19 07:00:00'),
(37, 'Fajar Sidik', 'fajar.sidik@email.com', 'member123', '2003-08-17', 'member', '2024-10-25 09:30:00'),
(38, 'Gita Gutawa', 'gita.gutawa@email.com', 'member123', '2000-11-09', 'member', '2024-11-11 10:00:00'),
(39, 'Hendra Setiawan', 'hendra.setiawan@email.com', 'member123', '1995-02-14', 'member', '2024-12-07 12:00:00'),
(40, 'Irfan Bachdim', 'irfan.bachdim@email.com', 'member123', '2004-06-03', 'member', '2025-01-10 03:00:00'),
(41, 'Jihan Audy', 'jihan.audy@email.com', 'member123', '2006-09-22', 'member', '2025-02-15 04:30:00'),
(42, 'Krisdayanti', 'krisdayanti.k@email.com', 'member123', '1998-03-24', 'member', '2025-03-20 07:00:00'),
(43, 'Lesti Kejora', 'lesti.kejora@email.com', 'member123', '2001-08-05', 'member', '2025-04-18 02:30:00'),
(44, 'Muhammad Al Fatih', 'alfatih.m@email.com', 'member123', '2005-01-19', 'member', '2025-05-02 05:00:00'),
(45, 'Nurul Hidayah', 'nurul.hidayah@email.com', 'member123', '1999-04-22', 'member', '2025-05-10 08:00:00'),
(46, 'Pandu Wiguna', 'pandu.wiguna@email.com', 'member123', '2003-07-01', 'member', '2025-05-15 10:30:00'),
(47, 'Rizky Billar', 'rizky.billar@email.com', 'member123', '1995-07-12', 'member', '2025-06-01 03:00:00'),
(48, 'Syahrini', 'syahrini.s@email.com', 'member123', '1998-08-01', 'member', '2025-06-05 04:00:00'),
(49, 'Tantri Syalindri', 'tantri.syalindri@email.com', 'member123', '2004-08-09', 'member', '2025-06-10 07:00:00'),
(50, 'Vidi Aldiano', 'vidi.aldiano@email.com', 'member123', '2002-03-29', 'member', '2025-06-15 09:00:00'),
(51, 'Wulan Guritno', 'wulan.guritno@email.com', 'member123', '1997-04-14', 'member', '2025-06-20 11:00:00'),
(52, 'Yuni Shara', 'yuni.shara@email.com', 'member123', '1996-06-03', 'member', '2025-06-25 02:00:00'),
(53, 'Zaskia Gotik', 'zaskia.gotik@email.com', 'member123', '2005-04-27', 'member', '2025-07-01 04:00:00'),
(54, 'Ariel Noah', 'ariel.noah@email.com', 'member123', '1999-09-16', 'member', '2025-07-05 07:00:00'),
(55, 'Bunga Citra Lestari', 'bcl.official@email.com', 'member123', '1998-03-22', 'member', '2025-07-10 09:00:00'),
(56, 'Adinda Sari Julia', 'adinda.sari.juli@example.com', 'member123', '2004-07-01', 'member', '2025-07-01 02:00:00'),
(57, 'Baskara Putra ', 'baskara.putra.juli@example.com', 'member123', '2004-07-02', 'member', '2025-07-02 03:00:00'),
(58, 'Cindy Gulla ', 'cindy.gulla.juli@example.com', 'member123', '2005-07-03', 'member', '2025-07-03 04:00:00'),
(59, 'Dimas Anggara ', 'dimas.anggara.juli@example.com', 'member123', '2003-07-04', 'member', '2025-07-04 05:00:00'),
(60, 'Ello ', 'ello.juli@example.com', 'member123', '2003-07-05', 'member', '2025-07-05 06:00:00'),
(61, 'Fuji Utami ', 'fuji.utami.juli@example.com', 'member123', '2003-07-06', 'member', '2025-07-06 07:00:00'),
(62, 'Giorgino Abraham ', 'giorgino.a.juli@example.com', 'member123', '2004-07-07', 'member', '2025-07-07 08:00:00'),
(63, 'Haico VDV ', 'haico.v.juli@example.com', 'member123', '2004-07-08', 'member', '2025-07-08 09:00:00'),
(64, 'Iqbaal R ', 'iqbaal.r.juli@example.com', 'member123', '2003-07-09', 'member', '2025-07-09 10:00:00'),
(65, 'Jessica M ', 'jessica.m.juli@example.com', 'member123', '2004-07-10', 'member', '2025-07-10 11:00:00'),
(66, 'Kunto Aji ', 'kunto.aji.juli@example.com', 'member123', '2005-07-11', 'member', '2025-07-11 02:00:00'),
(67, 'Laudya C.B. ', 'laudya.b.juli@example.com', 'member123', '2003-07-12', 'member', '2025-07-12 03:00:00'),
(68, 'Marcell S. ', 'marcell.s.juli@example.com', 'member123', '2004-07-13', 'member', '2025-07-13 04:00:00'),
(69, 'Nadin Amizah ', 'nadin.a.juli@example.com', 'member123', '2005-07-14', 'member', '2025-07-14 05:00:00'),
(70, 'Omar E. ', 'omar.e.juli@example.com', 'member123', '2003-07-15', 'member', '2025-07-15 06:00:00'),
(71, 'Pamungkas ', 'pamungkas.p.juli@example.com', 'member123', '2002-07-16', 'member', '2025-07-16 07:00:00'),
(72, 'Raisa Andriana ', 'raisa.a.juli@example.com', 'member123', '2004-07-17', 'member', '2025-07-17 08:00:00'),
(73, 'Reza Artamevia ', 'reza.a.juli@example.com', 'member123', '2003-07-18', 'member', '2025-07-18 09:00:00'),
(74, 'Sal Priadi ', 'sal.p.juli@example.com', 'member123', '2004-07-19', 'member', '2025-07-19 10:00:00'),
(75, 'Tulus ', 'tulus.t.juli@example.com', 'member123', '2003-07-20', 'member', '2025-07-20 11:00:00'),
(76, 'Rizky Febian ', 'rizky.f.juli@example.com', 'member123', '2004-02-25', 'member', '2025-07-21 03:00:00'),
(77, 'Marion Jola ', 'marion.j.juli@example.com', 'member123', '2003-06-12', 'member', '2025-07-21 04:00:00'),
(78, 'Ardhito Pramono ', 'ardhito.p.juli@example.com', 'member123', '2002-05-22', 'member', '2025-07-22 05:00:00'),
(79, 'Tiara Andini ', 'tiara.a.juli@example.com', 'member123', '2005-09-23', 'member', '2025-07-22 06:00:00'),
(80, 'Lyodra Ginting ', 'lyodra.g.juli@example.com', 'member123', '2004-06-21', 'member', '2025-07-23 07:00:00'),
(81, 'Mahalini Raharja ', 'mahalini.r.juli@example.com', 'member123', '2003-03-04', 'member', '2025-07-23 08:00:00'),
(82, 'Ziva Magnolya ', 'ziva.m.juli@example.com', 'member123', '2005-03-14', 'member', '2025-07-24 09:00:00'),
(83, 'Keisya Levronka ', 'keisya.lev.juli@example.com', 'member123', '2004-02-02', 'member', '2025-07-24 10:00:00'),
(84, 'Anneth Delliecia ', 'anneth.d.juli@example.com', 'member123', '2006-10-18', 'member', '2025-07-25 11:00:00'),
(85, 'Andmesh Kamaleng ', 'andmesh.k.juli@example.com', 'member123', '1997-04-15', 'member', '2025-07-25 02:00:00');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`user_id`);

--
-- Indeks untuk tabel `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`user_id`);

--
-- Indeks untuk tabel `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `payment_confirmations`
--
ALTER TABLE `payment_confirmations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT untuk tabel `payment_confirmations`
--
ALTER TABLE `payment_confirmations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `instructors`
--
ALTER TABLE `instructors`
  ADD CONSTRAINT `instructors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
