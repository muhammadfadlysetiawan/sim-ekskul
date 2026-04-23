-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Jul 2025 pada 03.22
-- Versi server: 10.4.20-MariaDB
-- Versi PHP: 8.0.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ekskul_smp`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota_ekskul`
--

CREATE TABLE `anggota_ekskul` (
  `id_anggota` int(11) NOT NULL,
  `id_siswa` int(11) DEFAULT NULL,
  `id_ekskul` int(11) DEFAULT NULL,
  `tahun_ajaran` varchar(20) DEFAULT NULL,
  `semester` enum('Ganjil','Genap') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `anggota_ekskul`
--

INSERT INTO `anggota_ekskul` (`id_anggota`, `id_siswa`, `id_ekskul`, `tahun_ajaran`, `semester`) VALUES
(1, 1, 1, '2024/2025', 'Ganjil'),
(2, 2, 2, '2024/2025', 'Ganjil'),
(3, 3, 3, '2024/2025', 'Genap'),
(4, 4, 4, '2024/2025', 'Ganjil'),
(8, 70, 13, '2024/2025', 'Genap');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ekskul`
--

CREATE TABLE `ekskul` (
  `id_ekskul` int(11) NOT NULL,
  `nama_ekskul` varchar(100) NOT NULL,
  `pembina` varchar(100) NOT NULL,
  `jadwal_hari` varchar(20) NOT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ekskul`
--

INSERT INTO `ekskul` (`id_ekskul`, `nama_ekskul`, `pembina`, `jadwal_hari`, `jam_mulai`, `jam_selesai`) VALUES
(1, 'PMR', 'Qorry Aini Royyan.', 'Jumat', '14:00:00', '15:00:00'),
(2, 'Panahan', 'Coach Nurdin', 'Rabu', '16:00:00', '17:00:00'),
(3, 'KIR', 'Difa Fathona, S.Tp & Dyah Ratih Amiarti, S.Pt.', 'Jumat', '16:00:00', '17:00:00'),
(4, 'English Club', 'Endang Sri Lestari, S.E., M.Pd.', 'Rabu', '16:00:00', '17:00:00'),
(5, 'Badminton', 'Coach Sigit', 'Rabu', '16:00:00', '17:00:00'),
(13, 'Multimedia', 'Ira Lufaeni, S.Pd.', 'Rabu', '16:00:00', '17:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nisn` varchar(10) DEFAULT NULL,
  `nis` varchar(10) DEFAULT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nama`, `nisn`, `nis`, `kelas`, `jenis_kelamin`) VALUES
(1, 'Adila Widyaningtyas', '3114989229', '23240602', '8A', 'P'),
(2, 'Aiesyah Sarah Leandri', '0105230378', '23240604', '8C', 'P'),
(3, 'Annisa Nasywa Sholihah', '0115951777', '23240605', '8B', 'P'),
(4, 'Daris Azzam Habiburrahman', '0091121064', '22230507', '8B', 'L'),
(5, 'Haidar Azka Ibni Ginanjar', '0092413472', '22230513', '8C', 'L'),
(6, 'Haruka Kiyoshi Gatianie', '3113458172', '23240611', '8B', 'P'),
(7, 'Muhammad Kadzim Aisla', '0128228281', '24250713', '8A', 'L'),
(8, 'Naura Ralyzqia', '0118172759', '23240630', '8A', 'P'),
(9, 'Nayla Safiyyah Khoirunnisa', '0117495318', '23240631', '8C', 'P'),
(10, 'Qonitha Adzani Putri', '0101621845', '23240633', '8A', 'P'),
(70, 'Diamonda Syifa Malika', '0117031526', '23240608', '8A', 'P'),
(71, 'Revan Fauzan', '0118825514', '24250719', '8B', 'L');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `anggota_ekskul`
--
ALTER TABLE `anggota_ekskul`
  ADD PRIMARY KEY (`id_anggota`),
  ADD KEY `id_siswa` (`id_siswa`),
  ADD KEY `id_ekskul` (`id_ekskul`);

--
-- Indeks untuk tabel `ekskul`
--
ALTER TABLE `ekskul`
  ADD PRIMARY KEY (`id_ekskul`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `anggota_ekskul`
--
ALTER TABLE `anggota_ekskul`
  MODIFY `id_anggota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `ekskul`
--
ALTER TABLE `ekskul`
  MODIFY `id_ekskul` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `anggota_ekskul`
--
ALTER TABLE `anggota_ekskul`
  ADD CONSTRAINT `anggota_ekskul_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`),
  ADD CONSTRAINT `anggota_ekskul_ibfk_2` FOREIGN KEY (`id_ekskul`) REFERENCES `ekskul` (`id_ekskul`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
