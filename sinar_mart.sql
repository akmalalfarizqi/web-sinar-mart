-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Des 2026 pada 03.45
-- Versi server: 10.4.32-MariaDB-log
-- Versi PHP: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sinar_mart`
--

DELIMITER $$
--
-- Prosedur
--
CREATE PROCEDURE `sp_simpan_transaksi` (IN `p_kunci` VARCHAR(100), IN `p_shift_id` INT, IN `p_kode_barang` VARCHAR(20), IN `p_jumlah` INT, IN `p_nominal_bayar` DECIMAL(12,2), IN `p_waktu` DATETIME)   BEGIN
  DECLARE v_existing_id INT DEFAULT NULL;
  DECLARE v_shift_ok INT DEFAULT 0;
  DECLARE v_harga_jual DECIMAL(12,2);
  DECLARE v_harga_beli DECIMAL(12,2);
  DECLARE v_subtotal DECIMAL(12,2);
  DECLARE v_diskon DECIMAL(12,2);
  DECLARE v_total DECIMAL(12,2);
  DECLARE v_kembalian DECIMAL(12,2);
  DECLARE v_tgl_str VARCHAR(8);
  DECLARE v_urutan INT;
  DECLARE v_no_trx VARCHAR(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  DECLARE v_trx_id INT;

  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;

  IF p_kunci IS NOT NULL THEN
    SELECT id INTO v_existing_id
      FROM transaksi
     WHERE kunci_idempoten COLLATE utf8mb4_unicode_ci = p_kunci COLLATE utf8mb4_unicode_ci
     LIMIT 1;
  END IF;

  IF v_existing_id IS NULL THEN
    START TRANSACTION;

    SELECT COUNT(*) INTO v_shift_ok
      FROM shift
     WHERE id = p_shift_id
       AND waktu_tutup IS NULL
       AND terkunci = 0;

    IF v_shift_ok = 0 THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Shift tidak ditemukan atau sudah ditutup';
    END IF;

    SELECT harga_jual, harga_beli INTO v_harga_jual, v_harga_beli
      FROM barang
     WHERE kode COLLATE utf8mb4_unicode_ci = p_kode_barang COLLATE utf8mb4_unicode_ci
       AND aktif = 1;

    IF v_harga_jual IS NULL THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Barang tidak ditemukan atau tidak aktif';
    END IF;

    IF p_jumlah <= 0 THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Jumlah barang harus lebih dari 0';
    END IF;

    SET v_subtotal = v_harga_jual * p_jumlah;
    SET v_diskon = fn_hitung_diskon(v_subtotal);
    SET v_total = v_subtotal - v_diskon;

    IF p_nominal_bayar < v_total THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Pembayaran tunai kurang dari total belanja';
    END IF;

    SET v_kembalian = p_nominal_bayar - v_total;
    SET v_tgl_str = DATE_FORMAT(DATE(p_waktu), '%Y%m%d');

    SELECT COALESCE(MAX(CAST(RIGHT(no_transaksi, 4) AS UNSIGNED)), 0) + 1
      INTO v_urutan
      FROM transaksi
     WHERE DATE(waktu) = DATE(p_waktu);

    SET v_no_trx = CONCAT(
      _utf8mb4'TRX-' COLLATE utf8mb4_unicode_ci,
      v_tgl_str,
      _utf8mb4'-' COLLATE utf8mb4_unicode_ci,
      LPAD(v_urutan, 4, _utf8mb4'0' COLLATE utf8mb4_unicode_ci)
    );

    INSERT INTO transaksi (
      no_transaksi, kunci_idempoten, shift_id, waktu,
      subtotal, diskon, total, metode_bayar,
      nominal_bayar, kembalian, status
    ) VALUES (
      v_no_trx, p_kunci, p_shift_id, p_waktu,
      v_subtotal, v_diskon, v_total, _utf8mb4'tunai' COLLATE utf8mb4_unicode_ci,
      p_nominal_bayar, v_kembalian, _utf8mb4'lunas' COLLATE utf8mb4_unicode_ci
    );

    SET v_trx_id = LAST_INSERT_ID();

    INSERT INTO detail_transaksi (
      transaksi_id, kode_barang, jumlah, harga_satuan, harga_beli
    ) VALUES (
      v_trx_id, p_kode_barang, p_jumlah, v_harga_jual, v_harga_beli
    );

    COMMIT;

    SELECT * FROM transaksi WHERE id = v_trx_id;
  ELSE
    SELECT * FROM transaksi WHERE id = v_existing_id;
  END IF;
END$$

CREATE PROCEDURE `sp_tutup_shift` (IN `p_shift_id` INT, IN `p_uang_fisik` DECIMAL(12,2), IN `p_waktu_tutup` DATETIME)   BEGIN
  DECLARE v_modal, v_tunai, v_seharusnya, v_selisih DECIMAL(12,2);
  DECLARE v_buka INT;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;

  SET v_buka = (SELECT COUNT(*) FROM shift WHERE id = p_shift_id AND waktu_tutup IS NULL AND terkunci = 0);
  IF v_buka = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Shift tidak ditemukan atau sudah ditutup';
  END IF;
  START TRANSACTION;
  SET v_modal = (SELECT modal_awal FROM shift WHERE id = p_shift_id);
  SET v_tunai = (SELECT COALESCE(SUM(total), 0) FROM transaksi
                  WHERE shift_id = p_shift_id AND metode_bayar = 'tunai' AND status = 'lunas');
  SET v_seharusnya = v_modal + v_tunai;
  SET v_selisih = p_uang_fisik - v_seharusnya;
  UPDATE shift SET waktu_tutup = p_waktu_tutup, uang_fisik = p_uang_fisik, selisih = v_selisih, terkunci = 1
   WHERE id = p_shift_id;
  COMMIT;
  SELECT p_shift_id AS shift_id, v_modal AS modal_awal, v_tunai AS penjualan_tunai,
         v_seharusnya AS uang_seharusnya, p_uang_fisik AS uang_fisik, v_selisih AS selisih;
END$$

CREATE PROCEDURE `sp_verifikasi_penerimaan` (IN `p_penerimaan_id` INT, IN `p_pengguna_id` INT, IN `p_setuju` TINYINT(1))   BEGIN
  DECLARE v_peran VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  DECLARE v_status VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  DECLARE v_kode VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  DECLARE v_baik INT;
  DECLARE v_stok_lama INT;
  DECLARE v_stok_baru INT;

  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;

  SELECT peran INTO v_peran
    FROM pengguna
   WHERE id = p_pengguna_id
     AND aktif = 1;

  IF v_peran IS NULL OR v_peran COLLATE utf8mb4_unicode_ci <> _utf8mb4'pemilik' COLLATE utf8mb4_unicode_ci THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Hanya pengguna berperan pemilik yang boleh memverifikasi penerimaan';
  END IF;

  SELECT status_verifikasi INTO v_status
    FROM penerimaan
   WHERE id = p_penerimaan_id;

  IF v_status IS NULL OR v_status COLLATE utf8mb4_unicode_ci <> _utf8mb4'menunggu' COLLATE utf8mb4_unicode_ci THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Penerimaan hanya dapat diverifikasi saat berstatus menunggu';
  END IF;

  START TRANSACTION;

  IF p_setuju = 1 THEN
    SELECT kode_barang COLLATE utf8mb4_unicode_ci, jumlah_baik
      INTO v_kode, v_baik
      FROM detail_penerimaan
     WHERE penerimaan_id = p_penerimaan_id
     LIMIT 1;

    SELECT stok
      INTO v_stok_lama
      FROM barang
     WHERE kode COLLATE utf8mb4_unicode_ci = v_kode COLLATE utf8mb4_unicode_ci;

    SET v_stok_baru = v_stok_lama + v_baik;

    UPDATE barang
       SET stok = v_stok_baru
     WHERE kode COLLATE utf8mb4_unicode_ci = v_kode COLLATE utf8mb4_unicode_ci;

    UPDATE penerimaan
       SET status_verifikasi = _utf8mb4'disetujui' COLLATE utf8mb4_unicode_ci,
           diverifikasi_oleh = p_pengguna_id
     WHERE id = p_penerimaan_id;

    INSERT INTO jejak_perubahan (
      pengguna_id, tabel, aksi, nilai_lama, nilai_baru, alasan
    ) VALUES (
      p_pengguna_id,
      _utf8mb4'barang' COLLATE utf8mb4_unicode_ci,
      _utf8mb4'VERIFIKASI_PENERIMAAN' COLLATE utf8mb4_unicode_ci,
      CONCAT(_utf8mb4'stok ' COLLATE utf8mb4_unicode_ci, v_kode, _utf8mb4'=' COLLATE utf8mb4_unicode_ci, v_stok_lama),
      CONCAT(_utf8mb4'stok ' COLLATE utf8mb4_unicode_ci, v_kode, _utf8mb4'=' COLLATE utf8mb4_unicode_ci, v_stok_baru),
      CONCAT(_utf8mb4'Persetujuan penerimaan ID ' COLLATE utf8mb4_unicode_ci, p_penerimaan_id, _utf8mb4' (jumlah baik: ' COLLATE utf8mb4_unicode_ci, v_baik, _utf8mb4')' COLLATE utf8mb4_unicode_ci)
    );
  ELSE
    UPDATE penerimaan
       SET status_verifikasi = _utf8mb4'ditolak' COLLATE utf8mb4_unicode_ci,
           diverifikasi_oleh = p_pengguna_id
     WHERE id = p_penerimaan_id;
  END IF;

  COMMIT;
END$$

--
-- Fungsi
--
CREATE FUNCTION `fn_hitung_diskon` (`p_subtotal` DECIMAL(12,2)) RETURNS DECIMAL(12,2) DETERMINISTIC BEGIN
  IF p_subtotal > 100000 THEN
    RETURN ROUND(p_subtotal * 0.05, 2);
  END IF;
  RETURN 0.00;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_minimum` int(11) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1
) ;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`kode`, `nama`, `kategori`, `satuan`, `harga_beli`, `harga_jual`, `stok`, `stok_minimum`, `aktif`) VALUES
('B001', 'Beras 5 kg', 'Sembako', 'kantong', 62000.00, 68000.00, 38, 10, 1),
('B002', 'Minyak 1 L', 'Sembako', 'botol', 16000.00, 18000.00, 60, 15, 1),
('B003', 'Teh Botol', 'Minuman', 'botol', 3800.00, 5000.00, 119, 24, 1),
('B004', 'Air Mineral 600 ml', 'Minuman', 'botol', 2000.00, 3000.00, 32, 24, 1),
('B005', 'Gula 1 kg', 'Sembako', 'kantong', 14000.00, 16000.00, 8, 12, 1);

--
-- Trigger `barang`
--
DELIMITER $$
CREATE TRIGGER `tg_barang_au` AFTER UPDATE ON `barang` FOR EACH ROW BEGIN
  IF NOT (OLD.harga_beli <=> NEW.harga_beli AND OLD.harga_jual <=> NEW.harga_jual) THEN
    INSERT INTO jejak_perubahan (pengguna_id, tabel, aksi, nilai_lama, nilai_baru, alasan)
    VALUES (@pengguna_id, 'barang', 'UBAH_HARGA',
            CONCAT('beli=', OLD.harga_beli, ';jual=', OLD.harga_jual),
            CONCAT('beli=', NEW.harga_beli, ';jual=', NEW.harga_jual),
            @alasan_ubah);
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penerimaan`
--

CREATE TABLE `detail_penerimaan` (
  `id` int(11) NOT NULL,
  `penerimaan_id` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah_faktur` int(11) NOT NULL,
  `jumlah_baik` int(11) NOT NULL DEFAULT 0,
  `jumlah_rusak` int(11) NOT NULL DEFAULT 0,
  `catatan` varchar(255) DEFAULT NULL
) ;

--
-- Dumping data untuk tabel `detail_penerimaan`
--

INSERT INTO `detail_penerimaan` (`id`, `penerimaan_id`, `kode_barang`, `jumlah_faktur`, `jumlah_baik`, `jumlah_rusak`, `catatan`) VALUES
(1, 1, 'B004', 24, 22, 2, '2 botol penyok');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL
) ;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `kode_barang`, `jumlah`, `harga_satuan`, `harga_beli`) VALUES
(1, 1, 'B001', 1, 68000.00, 62000.00),
(2, 1, 'B002', 2, 18000.00, 16000.00),
(3, 1, 'B003', 3, 5000.00, 3800.00),
(4, 2, 'B001', 1, 68000.00, 62000.00),
(5, 2, 'B002', 2, 18000.00, 16000.00),
(6, 2, 'B003', 3, 5000.00, 3800.00),
(7, 3, 'B001', 2, 68000.00, 62000.00);

--
-- Trigger `detail_transaksi`
--
DELIMITER $$
CREATE TRIGGER `tg_detail_transaksi_ai` AFTER INSERT ON `detail_transaksi` FOR EACH ROW BEGIN
  UPDATE barang
     SET stok = stok - NEW.jumlah
   WHERE kode COLLATE utf8mb4_unicode_ci = NEW.kode_barang COLLATE utf8mb4_unicode_ci;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tg_detail_transaksi_bi` BEFORE INSERT ON `detail_transaksi` FOR EACH ROW BEGIN
  DECLARE v_stok INT;
  SELECT stok INTO v_stok
    FROM barang
   WHERE kode COLLATE utf8mb4_unicode_ci = NEW.kode_barang COLLATE utf8mb4_unicode_ci;
  IF v_stok IS NULL OR v_stok < NEW.jumlah THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Stok barang tidak mencukupi untuk transaksi';
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jejak_perubahan`
--

CREATE TABLE `jejak_perubahan` (
  `id` int(11) NOT NULL,
  `waktu` datetime NOT NULL DEFAULT current_timestamp(),
  `pengguna_id` int(11) DEFAULT NULL,
  `tabel` varchar(50) NOT NULL,
  `aksi` varchar(50) NOT NULL,
  `nilai_lama` text DEFAULT NULL,
  `nilai_baru` text DEFAULT NULL,
  `alasan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jejak_perubahan`
--

INSERT INTO `jejak_perubahan` (`id`, `waktu`, `pengguna_id`, `tabel`, `aksi`, `nilai_lama`, `nilai_baru`, `alasan`) VALUES
(1, '2026-12-02 20:01:32', 1, 'transaksi', 'TANDAI_DUPLIKAT', 'status=lunas', 'status=diduga_duplikat', 'Transaksi ganda terdeteksi pada Q4'),
(2, '2026-12-02 20:56:04', 1, 'barang', 'VERIFIKASI_PENERIMAAN', 'stok B004=10', 'stok B004=32', 'Persetujuan penerimaan ID 1 (jumlah baik: 22)');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemasok`
--

CREATE TABLE `pemasok` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kontak` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemasok`
--

INSERT INTO `pemasok` (`id`, `nama`, `kontak`) VALUES
(1, 'CV Tirta Makmur', '0812-0000-0001'),
(2, 'PT Sumber Segar', '0813-1111-2222');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penerimaan`
--

CREATE TABLE `penerimaan` (
  `id` int(11) NOT NULL,
  `no_faktur` varchar(50) NOT NULL,
  `pemasok_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status_verifikasi` enum('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  `status_bayar` enum('tunai','utang') NOT NULL DEFAULT 'tunai',
  `jatuh_tempo` date DEFAULT NULL,
  `dibuat_oleh` int(11) NOT NULL,
  `diverifikasi_oleh` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penerimaan`
--

INSERT INTO `penerimaan` (`id`, `no_faktur`, `pemasok_id`, `tanggal`, `status_verifikasi`, `status_bayar`, `jatuh_tempo`, `dibuat_oleh`, `diverifikasi_oleh`) VALUES
(1, 'FKT-20261205-001', 1, '2026-12-05', 'disetujui', 'utang', '2026-12-19', 3, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `peran` enum('pemilik','kasir','admin_gudang','pemasok') NOT NULL,
  `pemasok_id` int(11) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama`, `username`, `password_hash`, `peran`, `pemasok_id`, `aktif`) VALUES
(1, 'Pemilik Sinar Mart', 'owner', '43a0d17178a9d26c9e0fe9a74b0b45e38d32f27aed887a008a54bf6e033bf7b9', 'pemilik', NULL, 1),
(2, 'Kasir 1', 'kasir1', 'f02b7c1e519e4fa436147f7e1399974f9510aa9c8e0cb8be29151eb540f9d214', 'kasir', NULL, 1),
(3, 'Admin Gudang 1', 'gudang1', '1a62eac618f519df0f710271f67285afe8bab689f9c7d902157c50a9c90f4f9e', 'admin_gudang', NULL, 1),
(4, 'CV Tirta Makmur', 'pemasok1', '67b9d068b7aef0248cbbf89fc7e3994a6a2c21bfe8e1fb1170b04d78cbceea21', 'pemasok', 1, 1),
(5, 'PT Sumber Segar', 'pemasok2', '107658191ecef2bf2e16c1b20226b7ac74c7770d4490fd2906eaad7542c0b677', 'pemasok', 2, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan_restok`
--

CREATE TABLE `pesanan_restok` (
  `id` int(11) NOT NULL,
  `no_po` varchar(40) NOT NULL,
  `pemasok_id` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah_pesanan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('menunggu_penerimaan','diterima','dibatalkan') NOT NULL DEFAULT 'menunggu_penerimaan',
  `dibuat_oleh` int(11) NOT NULL,
  `catatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan_restok`
--

INSERT INTO `pesanan_restok` (`id`, `no_po`, `pemasok_id`, `kode_barang`, `jumlah_pesanan`, `tanggal`, `status`, `dibuat_oleh`, `catatan`) VALUES
(1, 'PO-20261205-001', 1, 'B004', 24, '2026-12-05', 'menunggu_penerimaan', 3, 'Pengisian stok air mineral menipis');

-- --------------------------------------------------------

--
-- Struktur dari tabel `retur`
--

CREATE TABLE `retur` (
  `id` int(11) NOT NULL,
  `no_retur` varchar(30) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `alasan` varchar(255) NOT NULL,
  `tindakan` enum('uang_kembali','tukar_barang') NOT NULL,
  `layak_jual` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  `disetujui_oleh` int(11) DEFAULT NULL
) ;

--
-- Dumping data untuk tabel `retur`
--

INSERT INTO `retur` (`id`, `no_retur`, `transaksi_id`, `kode_barang`, `jumlah`, `alasan`, `tindakan`, `layak_jual`, `status`, `disetujui_oleh`) VALUES
(1, 'RTR-20261206-0001', 1, 'B003', 1, 'Botol bocor', 'uang_kembali', 0, 'menunggu', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `shift`
--

CREATE TABLE `shift` (
  `id` int(11) NOT NULL,
  `kasir_id` int(11) NOT NULL,
  `waktu_buka` datetime NOT NULL,
  `waktu_tutup` datetime DEFAULT NULL,
  `modal_awal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `uang_fisik` decimal(12,2) DEFAULT NULL,
  `selisih` decimal(12,2) DEFAULT NULL,
  `terkunci` tinyint(1) NOT NULL DEFAULT 0,
  `catatan_klarifikasi` text DEFAULT NULL
) ;

--
-- Dumping data untuk tabel `shift`
--

INSERT INTO `shift` (`id`, `kasir_id`, `waktu_buka`, `waktu_tutup`, `modal_awal`, `uang_fisik`, `selisih`, `terkunci`, `catatan_klarifikasi`) VALUES
(1, 2, '2026-12-05 07:00:00', '2026-12-05 14:00:00', 200000.00, 308050.00, -5000.00, 1, 'Catatan laci: \"ambil Rp5.000\" tanpa waktu, tujuan, dan persetujuan pemilik'),
(2, 2, '2026-12-06 07:00:00', '2026-12-06 14:00:00', 150000.00, 284200.00, 0.00, 1, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `no_transaksi` varchar(30) NOT NULL,
  `kunci_idempoten` varchar(100) DEFAULT NULL,
  `shift_id` int(11) NOT NULL,
  `waktu` datetime NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `diskon` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `metode_bayar` enum('tunai','qris','transfer') NOT NULL DEFAULT 'tunai',
  `nominal_bayar` decimal(12,2) NOT NULL DEFAULT 0.00,
  `kembalian` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('lunas','diduga_duplikat') NOT NULL DEFAULT 'lunas'
) ;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `no_transaksi`, `kunci_idempoten`, `shift_id`, `waktu`, `subtotal`, `diskon`, `total`, `metode_bayar`, `nominal_bayar`, `kembalian`, `status`) VALUES
(1, 'TRX-20261205-0007', 'KUNCI-RINA-0007', 1, '2026-12-05 09:41:00', 119000.00, 5950.00, 113050.00, 'tunai', 120000.00, 6950.00, 'lunas'),
(2, 'TRX-20261205-0008', NULL, 1, '2026-12-05 09:42:00', 119000.00, 5950.00, 113050.00, 'tunai', 120000.00, 6950.00, 'diduga_duplikat'),
(3, 'TRX-20261206-0001', 'KUNCI-UJI-001', 2, '2026-12-06 08:15:00', 136000.00, 6800.00, 129200.00, 'tunai', 130000.00, 800.00, 'lunas'),
(5, 'TRX-20261206-0002', 'KUNCI-UJI-002', 2, '2026-12-02 22:40:22', 5000.00, 0.00, 5000.00, 'tunai', 5000.00, 0.00, 'lunas');

--
-- Trigger `transaksi`
--
DELIMITER $$
CREATE TRIGGER `tg_transaksi_bd` BEFORE DELETE ON `transaksi` FOR EACH ROW BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transaksi tidak boleh dihapus';
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tg_transaksi_bu` BEFORE UPDATE ON `transaksi` FOR EACH ROW BEGIN
  IF NOT (OLD.status = 'lunas' AND NEW.status = 'diduga_duplikat'
          AND NEW.no_transaksi <=> OLD.no_transaksi
          AND NEW.kunci_idempoten <=> OLD.kunci_idempoten
          AND NEW.shift_id <=> OLD.shift_id
          AND NEW.waktu <=> OLD.waktu
          AND NEW.subtotal <=> OLD.subtotal
          AND NEW.diskon <=> OLD.diskon
          AND NEW.total <=> OLD.total
          AND NEW.metode_bayar <=> OLD.metode_bayar
          AND NEW.nominal_bayar <=> OLD.nominal_bayar
          AND NEW.kembalian <=> OLD.kembalian) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transaksi lunas tidak boleh diubah; koreksi melalui retur';
  END IF;
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`kode`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indeks untuk tabel `detail_penerimaan`
--
ALTER TABLE `detail_penerimaan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_dp_penerimaan` (`penerimaan_id`),
  ADD KEY `fk_dp_barang` (`kode_barang`);

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_dt_transaksi` (`transaksi_id`),
  ADD KEY `fk_dt_barang` (`kode_barang`);

--
-- Indeks untuk tabel `jejak_perubahan`
--
ALTER TABLE `jejak_perubahan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_jejak_pengguna` (`pengguna_id`);

--
-- Indeks untuk tabel `pemasok`
--
ALTER TABLE `pemasok`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `penerimaan`
--
ALTER TABLE `penerimaan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_faktur` (`no_faktur`),
  ADD KEY `fk_penerimaan_pemasok` (`pemasok_id`),
  ADD KEY `fk_penerimaan_dibuat` (`dibuat_oleh`),
  ADD KEY `fk_penerimaan_verifikasi` (`diverifikasi_oleh`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_pengguna_pemasok` (`pemasok_id`);

--
-- Indeks untuk tabel `pesanan_restok`
--
ALTER TABLE `pesanan_restok`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_po` (`no_po`),
  ADD KEY `fk_po_pemasok` (`pemasok_id`),
  ADD KEY `fk_po_barang` (`kode_barang`),
  ADD KEY `fk_po_user` (`dibuat_oleh`);

--
-- Indeks untuk tabel `retur`
--
ALTER TABLE `retur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_retur` (`no_retur`),
  ADD KEY `fk_retur_transaksi` (`transaksi_id`),
  ADD KEY `fk_retur_barang` (`kode_barang`),
  ADD KEY `fk_retur_penyetuju` (`disetujui_oleh`);

--
-- Indeks untuk tabel `shift`
--
ALTER TABLE `shift`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_shift_kasir` (`kasir_id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_transaksi` (`no_transaksi`),
  ADD UNIQUE KEY `kunci_idempoten` (`kunci_idempoten`),
  ADD KEY `fk_transaksi_shift` (`shift_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_penerimaan`
--
ALTER TABLE `detail_penerimaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jejak_perubahan`
--
ALTER TABLE `jejak_perubahan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pemasok`
--
ALTER TABLE `pemasok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `penerimaan`
--
ALTER TABLE `penerimaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pesanan_restok`
--
ALTER TABLE `pesanan_restok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `retur`
--
ALTER TABLE `retur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `shift`
--
ALTER TABLE `shift`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_penerimaan`
--
ALTER TABLE `detail_penerimaan`
  ADD CONSTRAINT `fk_dp_barang` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode`),
  ADD CONSTRAINT `fk_dp_penerimaan` FOREIGN KEY (`penerimaan_id`) REFERENCES `penerimaan` (`id`);

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `fk_dt_barang` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode`),
  ADD CONSTRAINT `fk_dt_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`);

--
-- Ketidakleluasaan untuk tabel `jejak_perubahan`
--
ALTER TABLE `jejak_perubahan`
  ADD CONSTRAINT `fk_jejak_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`);

--
-- Ketidakleluasaan untuk tabel `penerimaan`
--
ALTER TABLE `penerimaan`
  ADD CONSTRAINT `fk_penerimaan_dibuat` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id`),
  ADD CONSTRAINT `fk_penerimaan_pemasok` FOREIGN KEY (`pemasok_id`) REFERENCES `pemasok` (`id`),
  ADD CONSTRAINT `fk_penerimaan_verifikasi` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `pengguna` (`id`);

--
-- Ketidakleluasaan untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD CONSTRAINT `fk_pengguna_pemasok` FOREIGN KEY (`pemasok_id`) REFERENCES `pemasok` (`id`);

--
-- Ketidakleluasaan untuk tabel `pesanan_restok`
--
ALTER TABLE `pesanan_restok`
  ADD CONSTRAINT `fk_po_barang` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode`),
  ADD CONSTRAINT `fk_po_pemasok` FOREIGN KEY (`pemasok_id`) REFERENCES `pemasok` (`id`),
  ADD CONSTRAINT `fk_po_user` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id`);

--
-- Ketidakleluasaan untuk tabel `retur`
--
ALTER TABLE `retur`
  ADD CONSTRAINT `fk_retur_barang` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode`),
  ADD CONSTRAINT `fk_retur_penyetuju` FOREIGN KEY (`disetujui_oleh`) REFERENCES `pengguna` (`id`),
  ADD CONSTRAINT `fk_retur_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`);

--
-- Ketidakleluasaan untuk tabel `shift`
--
ALTER TABLE `shift`
  ADD CONSTRAINT `fk_shift_kasir` FOREIGN KEY (`kasir_id`) REFERENCES `pengguna` (`id`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_shift` FOREIGN KEY (`shift_id`) REFERENCES `shift` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;