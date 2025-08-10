-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 23, 2025 at 01:01 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `level` varchar(20) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `status` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama`, `level`, `username`, `password`, `foto`, `status`) VALUES
(1, 'Syamsuddin', 'Admin', 'admin', 'admin', 'pic4.jpg', 'Aktif'),
(7, 'Hasanah Sanah', 'Pimpinan', 'sanah123', 'sanah123', 'user.png', 'Aktif'),
(9, 'udin', 'Admin', 'udin', 'udin', 'img-avatar-1.jpg', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `anggota_guru`
--

CREATE TABLE `anggota_guru` (
  `id_anggota_guru` int(11) NOT NULL,
  `nik_guru` varchar(20) NOT NULL,
  `nama_guru` varchar(100) NOT NULL,
  `tgl_guru` date NOT NULL,
  `telp_guru` varchar(15) NOT NULL,
  `username_guru` varchar(100) NOT NULL,
  `password_guru` varchar(100) NOT NULL,
  `foto_guru` varchar(255) NOT NULL,
  `status_guru` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `anggota_guru`
--

INSERT INTO `anggota_guru` (`id_anggota_guru`, `nik_guru`, `nama_guru`, `tgl_guru`, `telp_guru`, `username_guru`, `password_guru`, `foto_guru`, `status_guru`) VALUES
(1, '7707752957652109', 'Ayu', '2025-07-04', '0895329695138', 'ayu', 'ayu', '1751564165_profile.jpg', 'Aktif'),
(2, '2220365848048922', 'Citra ', '2025-07-04', '08123792416', 'citra', 'citra', '1751564194_user-2.jpg', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `anggota_siswa`
--

CREATE TABLE `anggota_siswa` (
  `id_anggota_siswa` int(11) NOT NULL,
  `nisn_siswa` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `tgl_siswa` date NOT NULL,
  `telp_siswa` varchar(15) NOT NULL,
  `password_siswa` varchar(100) NOT NULL,
  `foto_siswa` varchar(255) NOT NULL,
  `status_siswa` varchar(20) NOT NULL,
  `kelas` enum('Kelas X A','Kelas X B','Kelas X C','Kelas XI A','Kelas XI B','Kelas XI C','Kelas XII A','Kelas XII B','Kelas XII C') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `anggota_siswa`
--

INSERT INTO `anggota_siswa` (`id_anggota_siswa`, `nisn_siswa`, `nama_siswa`, `tgl_siswa`, `telp_siswa`, `password_siswa`, `foto_siswa`, `status_siswa`, `kelas`) VALUES
(1, '19810221 ', 'Deny', '2025-07-04', '0895329695138', 'deny', '1751564229_user.jpg', 'Aktif', 'Kelas X C'),
(3, '3654213', 'Fathoni', '2025-07-23', '0895329695138', '123456', '1753224449_user_3_1751199990.jpg', 'Aktif', 'Kelas X A');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `kode_buku` varchar(15) NOT NULL,
  `nama_buku` varchar(255) NOT NULL,
  `id_rak` int(11) NOT NULL,
  `id_kategori_buku` int(11) NOT NULL,
  `pengarang_buku` varchar(100) NOT NULL,
  `penerbit_buku` varchar(100) NOT NULL,
  `tahun_buku` varchar(4) NOT NULL,
  `halaman_buku` int(5) NOT NULL,
  `stok_buku` int(11) NOT NULL,
  `foto_buku` varchar(255) NOT NULL,
  `link_buku` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `kode_buku`, `nama_buku`, `id_rak`, `id_kategori_buku`, `pengarang_buku`, `penerbit_buku`, `tahun_buku`, `halaman_buku`, `stok_buku`, `foto_buku`, `link_buku`) VALUES
(1, '250700001', 'A Tale of Two Cities', 2, 2, 'Aan Mulyana, S.S.', 'A&A Press Banjarmasin', '2019', 219, 4, '250700001.png', '250700001.pdf'),
(2, '250700002', 'A Tale of Two Cities', 2, 2, 'Charles Dickens', 'PT Mizan Pustaka', '2016', 508, 10, '1751563960_2.png', '1751563960_A Tale Of Two Cities by Charles Dickens.pdf'),
(3, '250700002', 'Abu Nawas', 9, 9, 'Nur Sutan Iskandar', 'PT. Temprima', '2011', 130, 9, '1751563980_3.png', '1751563980_Abu Nawas by Nur Sutan Iskandar.pdf'),
(4, '250700003', '100 Menu Kopi by ', 8, 8, 'Tim Penyusun', 'Tim Penyusun', '2019', 71, 4, '250700003.png', '250700003.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `donatur`
--

CREATE TABLE `donatur` (
  `id_donatur` int(11) NOT NULL,
  `nama_donatur` varchar(100) NOT NULL,
  `telp_donatur` varchar(15) NOT NULL,
  `alamat_donatur` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_buku`
--

CREATE TABLE `kategori_buku` (
  `id_kategori_buku` int(11) NOT NULL,
  `kategori_buku` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kategori_buku`
--

INSERT INTO `kategori_buku` (`id_kategori_buku`, `kategori_buku`) VALUES
(1, 'Sains & Matematika'),
(2, 'Sejarah & Ilmu Sosial'),
(3, 'Bahasa & Sastra'),
(4, 'Fiksi'),
(5, 'Non-Fiksi'),
(6, 'Komputer & Teknologi'),
(7, 'Seni & Budaya'),
(8, 'Referensi'),
(9, 'Biografi'),
(10, 'Agama & Filsafat');

-- --------------------------------------------------------

--
-- Table structure for table `kembali`
--

CREATE TABLE `kembali` (
  `id_kembali` int(11) NOT NULL,
  `id_pinjam` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tgl_pengembalian` date NOT NULL,
  `denda` int(11) NOT NULL,
  `total_denda` int(11) NOT NULL,
  `uang_siswa` int(11) NOT NULL,
  `kembali` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `telat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kembali`
--

INSERT INTO `kembali` (`id_kembali`, `id_pinjam`, `id_buku`, `tgl_pengembalian`, `denda`, `total_denda`, `uang_siswa`, `kembali`, `jumlah`, `telat`) VALUES
(1, 6, 1, '2025-07-11', 2000, 6000, 10000, 4000, 1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `kembali_siswa`
--

CREATE TABLE `kembali_siswa` (
  `id_kembali_siswa` int(11) NOT NULL,
  `id_pinjam_siswa` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tgl_pengembalian` date NOT NULL,
  `denda` int(11) NOT NULL,
  `total_denda` int(11) NOT NULL,
  `uang_siswa` int(11) NOT NULL,
  `kembali` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `telat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kembali_siswa`
--

INSERT INTO `kembali_siswa` (`id_kembali_siswa`, `id_pinjam_siswa`, `id_buku`, `tgl_pengembalian`, `denda`, `total_denda`, `uang_siswa`, `kembali`, `jumlah`, `telat`) VALUES
(2, 1, 4, '2025-07-11', 2000, 8000, 10000, 2000, 1, 4);

-- --------------------------------------------------------

--
-- Table structure for table `masuk`
--

CREATE TABLE `masuk` (
  `id_masuk` int(11) NOT NULL,
  `id_donatur` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `qty_masuk` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `meta`
--

CREATE TABLE `meta` (
  `id_meta` int(11) NOT NULL,
  `instansi` varchar(255) DEFAULT NULL,
  `telp` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `pimpinan` varchar(255) DEFAULT NULL,
  `singkat` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `meta`
--

INSERT INTO `meta` (`id_meta`, `instansi`, `telp`, `email`, `alamat`, `logo`, `pimpinan`, `singkat`) VALUES
(1, 'SMA Negeri 2 Barabai', '(0511) 47820131', 'smadaba_barabai@gmail.com', 'Pantai Hambawang Timur, Kec. Labuan Amas Selatan, Kalimantan Selatan 71361', 'logo_smadaba.png', 'Sahrida Melati, S.Pd', 'SMADABA BARABAI');

-- --------------------------------------------------------

--
-- Table structure for table `pinjam`
--

CREATE TABLE `pinjam` (
  `id_pinjam` int(11) NOT NULL,
  `id_anggota_guru` int(11) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_sampai` date NOT NULL,
  `selama` int(11) NOT NULL,
  `status_pinjam` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pinjam`
--

INSERT INTO `pinjam` (`id_pinjam`, `id_anggota_guru`, `tgl_pinjam`, `tgl_sampai`, `selama`, `status_pinjam`) VALUES
(6, 1, '2025-07-04', '2025-07-08', 4, 'Dikembalikan'),
(7, 1, '2025-07-03', '2025-07-08', 5, 'Dipinjam');

-- --------------------------------------------------------

--
-- Table structure for table `pinjam_detail`
--

CREATE TABLE `pinjam_detail` (
  `id_pinjam_detail` int(11) NOT NULL,
  `id_pinjam` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `nm_book` varchar(255) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pinjam_detail`
--

INSERT INTO `pinjam_detail` (`id_pinjam_detail`, `id_pinjam`, `id_buku`, `nm_book`, `qty`) VALUES
(1, 6, 1, 'A Tale of Two Cities', 1),
(2, 7, 4, '100 Menu Kopi by ', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pinjam_detail_siswa`
--

CREATE TABLE `pinjam_detail_siswa` (
  `id_pinjam_detail_siswa` int(11) NOT NULL,
  `id_pinjam_siswa` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `nm_book` varchar(255) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pinjam_detail_siswa`
--

INSERT INTO `pinjam_detail_siswa` (`id_pinjam_detail_siswa`, `id_pinjam_siswa`, `id_buku`, `nm_book`, `qty`) VALUES
(1, 1, 4, '100 Menu Kopi by ', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pinjam_siswa`
--

CREATE TABLE `pinjam_siswa` (
  `id_pinjam_siswa` int(11) NOT NULL,
  `id_anggota_siswa` int(11) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_sampai` date NOT NULL,
  `selama` int(11) NOT NULL,
  `status_pinjam` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pinjam_siswa`
--

INSERT INTO `pinjam_siswa` (`id_pinjam_siswa`, `id_anggota_siswa`, `tgl_pinjam`, `tgl_sampai`, `selama`, `status_pinjam`) VALUES
(1, 1, '2025-07-02', '2025-07-07', 5, 'Dikembalikan');

-- --------------------------------------------------------

--
-- Table structure for table `rak`
--

CREATE TABLE `rak` (
  `id_rak` int(11) NOT NULL,
  `rak` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rak`
--

INSERT INTO `rak` (`id_rak`, `rak`) VALUES
(1, 'RAK-01A : Sains & Matematika'),
(2, 'RAK-01B : Sejarah & Ilmu Sosial'),
(3, 'RAK-02A : Bahasa & Sastra'),
(4, 'RAK-02B : Fiksi'),
(5, 'RAK-03A : Non-Fiksi'),
(6, 'RAK-03B : Komputer & Teknologi'),
(7, 'RAK-04A : Seni & Budaya'),
(8, 'RAK-04B : Referensi'),
(9, 'RAK-05A : Biografi'),
(10, 'RAK-05B : Agama & Filsafat');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `anggota_guru`
--
ALTER TABLE `anggota_guru`
  ADD PRIMARY KEY (`id_anggota_guru`);

--
-- Indexes for table `anggota_siswa`
--
ALTER TABLE `anggota_siswa`
  ADD PRIMARY KEY (`id_anggota_siswa`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `id_rak` (`id_rak`),
  ADD KEY `id_kategori_buku` (`id_kategori_buku`);

--
-- Indexes for table `donatur`
--
ALTER TABLE `donatur`
  ADD PRIMARY KEY (`id_donatur`);

--
-- Indexes for table `kategori_buku`
--
ALTER TABLE `kategori_buku`
  ADD PRIMARY KEY (`id_kategori_buku`);

--
-- Indexes for table `kembali`
--
ALTER TABLE `kembali`
  ADD PRIMARY KEY (`id_kembali`),
  ADD KEY `id_pinjam` (`id_pinjam`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `kembali_siswa`
--
ALTER TABLE `kembali_siswa`
  ADD PRIMARY KEY (`id_kembali_siswa`),
  ADD KEY `id_pinjam_siswa` (`id_pinjam_siswa`),
  ADD KEY `id_buku_kembali_siswa` (`id_buku`);

--
-- Indexes for table `masuk`
--
ALTER TABLE `masuk`
  ADD PRIMARY KEY (`id_masuk`),
  ADD KEY `id_donatur` (`id_donatur`),
  ADD KEY `id_buku_masuk` (`id_buku`);

--
-- Indexes for table `meta`
--
ALTER TABLE `meta`
  ADD PRIMARY KEY (`id_meta`);

--
-- Indexes for table `pinjam`
--
ALTER TABLE `pinjam`
  ADD PRIMARY KEY (`id_pinjam`),
  ADD KEY `id_anggota_guru` (`id_anggota_guru`);

--
-- Indexes for table `pinjam_detail`
--
ALTER TABLE `pinjam_detail`
  ADD PRIMARY KEY (`id_pinjam_detail`),
  ADD KEY `id_pinjam_detail_key` (`id_pinjam`),
  ADD KEY `id_buku_detail_key` (`id_buku`);

--
-- Indexes for table `pinjam_detail_siswa`
--
ALTER TABLE `pinjam_detail_siswa`
  ADD PRIMARY KEY (`id_pinjam_detail_siswa`),
  ADD KEY `id_pinjam_detail_siswa_key` (`id_pinjam_siswa`),
  ADD KEY `id_buku_detail_siswa_key` (`id_buku`);

--
-- Indexes for table `pinjam_siswa`
--
ALTER TABLE `pinjam_siswa`
  ADD PRIMARY KEY (`id_pinjam_siswa`),
  ADD KEY `id_anggota_siswa` (`id_anggota_siswa`);

--
-- Indexes for table `rak`
--
ALTER TABLE `rak`
  ADD PRIMARY KEY (`id_rak`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota_guru`
--
ALTER TABLE `anggota_guru`
  MODIFY `id_anggota_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `anggota_siswa`
--
ALTER TABLE `anggota_siswa`
  MODIFY `id_anggota_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `donatur`
--
ALTER TABLE `donatur`
  MODIFY `id_donatur` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori_buku`
--
ALTER TABLE `kategori_buku`
  MODIFY `id_kategori_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `kembali`
--
ALTER TABLE `kembali`
  MODIFY `id_kembali` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kembali_siswa`
--
ALTER TABLE `kembali_siswa`
  MODIFY `id_kembali_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `masuk`
--
ALTER TABLE `masuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meta`
--
ALTER TABLE `meta`
  MODIFY `id_meta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pinjam`
--
ALTER TABLE `pinjam`
  MODIFY `id_pinjam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pinjam_detail`
--
ALTER TABLE `pinjam_detail`
  MODIFY `id_pinjam_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pinjam_detail_siswa`
--
ALTER TABLE `pinjam_detail_siswa`
  MODIFY `id_pinjam_detail_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pinjam_siswa`
--
ALTER TABLE `pinjam_siswa`
  MODIFY `id_pinjam_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rak`
--
ALTER TABLE `rak`
  MODIFY `id_rak` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
