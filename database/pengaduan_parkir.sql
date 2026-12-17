-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Des 2026 pada 18.51
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan_parkir`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `waktu_kejadian` datetime NOT NULL,
  `keterangan` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Proses',
  `waktu_laporan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaduan`
--

INSERT INTO `pengaduan` (`id`, `gambar`, `lokasi`, `waktu_kejadian`, `keterangan`, `status`, `waktu_laporan`) VALUES
(15, '', 'jdcnjcd', '2026-12-16 23:07:00', 'jdc nd cdc', 'Sudah Dipindahkan', '2026-12-16 16:07:50'),
(16, '', 'jdc jd cdc', '2026-12-16 23:08:00', 'jddc d ccd', 'Proses', '2026-12-16 16:08:06'),
(17, '', 'hbhbh', '2026-12-16 23:10:00', 'hbhb', 'Proses', '2026-12-16 16:10:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('admin','petugas','mahasiswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `user`, `pass`, `role`) VALUES
(1, 'ptg', 'ae106cfcdefd35fc7bbd885722e4212c', 'petugas'),
(2, 'mhs1', '9f96845258c38826381084bc84457257', 'mahasiswa'),
(3, 'admin', 'e00cf25ad42683b3df678c61f42c6bda', 'admin'),
(4, '254110601093', '7184fabfafc561a22e4503c62039dfd8', 'mahasiswa'),
(5, '254110601094', '91f36d50fc6a9cd24173008c32fcd0bc', 'mahasiswa'),
(6, '254110601095', '905516aa084578ceafa8b7c2f0516e98', 'mahasiswa'),
(7, '254110601096', '76717fea9a061f3216bb9d86fef35242', 'mahasiswa'),
(8, '254110601097', '44f18371c950fa8bfbe824a132c7859b', 'mahasiswa'),
(9, '254110601098', '1b7a6cfa76503a8cae6a9160f7ba1eba', 'mahasiswa'),
(10, '254110601099', 'e443a93f8f3f9c9dabd2f65e6f31f56c', 'mahasiswa'),
(11, '254110601100', '27285b1aabf0c823545051a184d6bef2', 'mahasiswa'),
(12, '254110601101', 'dc95eb712aeb7c0b262beff1186c76a7', 'mahasiswa'),
(13, '254110601102', 'acb0893139a5f536790f189d69dbf6d4', 'mahasiswa'),
(14, '254110601103', '757c13654a93e77316b613d80ea78287', 'mahasiswa'),
(15, '254110601104', '8e22e9c8e48a01f6bbd7cb6fa8d1396a', 'mahasiswa'),
(16, '254110601105', 'e7f041b895b3b6377c6064fbc2785426', 'mahasiswa'),
(17, '254110601106', '877ef832a4c1a402bd87b82253dc86a5', 'mahasiswa'),
(18, '254110601107', 'f3f032c17868046318bdb65b99c0e4e8', 'mahasiswa'),
(19, '254110601108', 'd3b8e05bb1f1023222b80407c40bc124', 'mahasiswa'),
(20, '254110601109', '2a3f942c4bc458e426178fa30984f0f5', 'mahasiswa'),
(21, '254110601110', '767b6cab872d141c7a2a2610ee29856c', 'mahasiswa'),
(22, '254110601111', '43cbd43668f2ad393f1202704f737517', 'mahasiswa'),
(23, '254110601112', 'c51937cc3f6132c2b35fd268c826b471', 'mahasiswa'),
(24, '254110601113', 'bc83f4e425a67276b8245a28797d0f92', 'mahasiswa'),
(25, '254110601114', '36c0b95fca74e0185b52f6bb2970472b', 'mahasiswa'),
(26, '254110601115', '5f35183c707d6777e808e0407f27fea7', 'mahasiswa'),
(27, '254110601116', '1343653b5541c420759b75bf5c3c11eb', 'mahasiswa'),
(28, '254110601117', '53fe2a7b3bc953843250382a050a3c22', 'mahasiswa'),
(29, '254110601118', '589fb323977eb2459cda92e35908af0a', 'mahasiswa'),
(30, '254110601119', '673ff78cf6e04ce46e99ec486367c2db', 'mahasiswa'),
(31, '254110601120', 'bafb1e356b041be1e11b23db8ccb0e45', 'mahasiswa'),
(32, '254110601121', '0bfd5d89efa69819fd3fe2e6876217de', 'mahasiswa'),
(33, '254110601122', 'a29140bf08e8e22450fc1bcc91a12f3e', 'mahasiswa'),
(34, '254110601123', 'aed00c203343c0a0997fcc3c7a722eeb', 'mahasiswa'),
(35, '254110601124', '7e82d8bbae6894b43d5301c42d071b81', 'mahasiswa'),
(36, '254110601125', 'b12ce9d89c2d7f493179bf215be29d55', 'mahasiswa'),
(37, '254110601126', 'c6054b06d7085dfec1ffca5f79f37fa7', 'mahasiswa'),
(38, '254110601127', '93de8d9593c73a341a5d5db15a0ffa3f', 'mahasiswa'),
(39, '254110601128', '6a25192e484419d22f3468e79e0d1b3f', 'mahasiswa'),
(40, '254110601129', '79106a2c2e0132b8d84ef9e410cd609d', 'mahasiswa'),
(41, '254110601130', '39762f8d6db72d43cddcbb08fd4d3404', 'mahasiswa'),
(42, '254110601131', 'f47c758cacf3972c17b0813d68bbd7ec', 'mahasiswa'),
(43, '254110601132', 'a8589f7e6cb32cbe2f8ec4acc0bddcb1', 'mahasiswa'),
(44, '254110601133', 'bdd598e90cbcbaf246a7e0e95481c4cc', 'mahasiswa'),
(45, '254110601134', 'dad5b7a09e7a49d60f62a586e509f845', 'mahasiswa'),
(46, '254110601137', '6287aa2c8212863ae78d34d801633df8', 'mahasiswa');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
