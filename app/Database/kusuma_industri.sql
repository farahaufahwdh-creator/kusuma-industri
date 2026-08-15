-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping data for table kusuma_industri.awards: ~1 rows (approximately)
INSERT INTO `awards` (`id`, `judul`, `gambar`, `teks`, `created_at`, `updated_at`) VALUES
	(1, 'Penghargaan Upakarti 2006', 'Upload/awards/upakarti.jpg', 'PT. Mannasatria Kusumajaya Perkasa menerima penghargaan Upakarti untuk kategori Industri Kecil Menengah (IKM) Modern, diserahkan langsung oleh Presiden RI Susilo Bambang Yudhoyono di Istana Negara pada 21 Desember 2006.', NULL, NULL);

-- Dumping data for table kusuma_industri.cabang: ~6 rows (approximately)
INSERT INTO `cabang` (`id`, `nama`, `alamat`, `telepon`, `pic`, `created_at`, `updated_at`) VALUES
	(1, 'PT. MKP - Batu (Pusat)', 'Jl. Abdul Gani Atas PO.BOX 36, Kota Batu', '081334564628', 'Bpk. Juneadi', NULL, NULL),
	(2, 'PT. MKP - Jember', 'Jl. Cendrawasih No.01 Gebang Poreng, Kec. Patrang, Kab. Jember', '033133997', 'Octo Vindiarta', NULL, NULL),
	(3, 'PT. MKP - Banyuwangi', 'Jl. Argopuro No.34, Lingk. Sukowidi, Kel. Klatak, Kec. Kalipuro, Banyuwangi', '082142704511', 'Bpk. Sukma', NULL, NULL),
	(4, 'PT. MKP - Mojokerto', 'Jl. KH. Ahmad Dahlan, Ds. Pacing, Kec. Bangsal, Kab. Mojokerto', '08885154424', 'Bapak Edy', NULL, NULL),
	(5, 'PT. MKP - Bojonegoro', 'Ds. Bangilan (Depan Stadion Futsal EZ), Kec. Kapas, Kab. Bojonegoro', '081359992212', 'Bpk. Agung', NULL, NULL),
	(6, 'PT. MKP - Madiun', 'Jl. Maesowulung No. 26 Jogobayan, Tiron, Madiun', '085606609807', 'Bpk. Sony Ma\'ruf', NULL, NULL);

-- Dumping data for table kusuma_industri.galeri: ~9 rows (approximately)
INSERT INTO `galeri` (`id`, `judul`, `kategori`, `gambar`, `urutan`, `created_at`, `updated_at`) VALUES
	(1, 'Kebun apel Kusuma Agrowisata', 'Kebun', 'Upload/galeri/1785307948_997a22b603fb2b7d7730.jpg', 1, NULL, '2026-07-29 06:52:28'),
	(2, 'Panen buah pilihan', 'Kebun', 'Upload/galeri/1785818507_4eef4e3efeb17c6f94de.jpg', 2, NULL, '2026-08-04 04:41:47'),
	(3, 'Proses produksi sari buah', 'Produksi', 'Upload/galeri/1785818527_48ac3a3b2a4a0f495197.jpg', 3, NULL, '2026-08-04 04:42:07'),
	(4, 'Quality control produk', 'Produksi', 'Upload/galeri/1785818555_bbebf358d38d9b103cc4.jpg', 4, NULL, '2026-08-04 04:42:35'),
	(5, 'Proses pengemasan produk', 'Kemasan', 'Upload/galeri/1785818570_9b51fa742adcff3ac030.jpg', 5, NULL, '2026-08-04 04:42:50'),
	(6, 'Gudang penyimpanan produk', 'Kemasan', 'Upload/galeri/1785818584_828c2081495fe1baed66.jpg', 6, NULL, '2026-08-04 04:43:04'),
	(7, 'Armada distribusi', 'Distribusi', 'Upload/galeri/1785818597_8eaccc99eeed6a167574.jpg', 7, NULL, '2026-08-04 04:43:17'),
	(8, 'Pengiriman ke distributor', 'Distribusi', 'Upload/galeri/1785818611_04b15d031aa9669c6e53.jpg', 8, NULL, '2026-08-04 04:43:31'),
	(9, 'tes', 'tes', 'Upload/galeri/1785307964_f3d1bd327a49eae122c3.jpg', 3, '2026-07-29 06:52:44', '2026-07-29 06:52:44');

-- Dumping data for table kusuma_industri.hero_slides: ~3 rows (approximately)
INSERT INTO `hero_slides` (`id`, `gambar`, `urutan`, `created_at`, `updated_at`) VALUES
	(1, 'Upload/hero/1785307682_3e30d229491d3fdf7562.png', 1, NULL, '2026-07-29 06:48:02'),
	(2, 'Upload/hero/1785307721_02b4096b41a0363d54bd.png', 2, NULL, '2026-07-29 06:48:41'),
	(3, 'Upload/hero/1785307731_3c6d3b945c9300be2e43.png', 3, NULL, '2026-07-29 06:48:51');

-- Dumping data for table kusuma_industri.keunggulan: ~9 rows (approximately)
INSERT INTO `keunggulan` (`id`, `grup`, `judul`, `icon`, `teks`, `urutan`, `created_at`, `updated_at`) VALUES
	(1, 'tentang', 'Natural', 'leaf', 'Produk kami dibuat dari bahan-bahan alami langsung dari kebun apel, tanpa pengawet apapun.', 1, NULL, NULL),
	(2, 'tentang', 'Recycling', 'recycle', 'Kami pastikan proses pengolahan kami menghasilkan limbah yang didaur ulang kembali demi kelestarian lingkungan.', 2, NULL, NULL),
	(3, 'tentang', 'Fresh', 'droplet', 'Produk kami akan tetap segar hingga tetes terakhir selama disimpan di tempat sejuk.', 3, NULL, NULL),
	(4, 'tentang', 'Hi-tech', 'cpu', 'Produk kami dibuat dengan menggunakan teknologi mutakhir untuk menjamin kualitasnya hingga ke tangan Anda.', 4, NULL, NULL),
	(5, 'kenapa', 'Pengiriman Cepat', 'truck', 'Produk dikirim langsung dari gudang ke seluruh cabang & distributor tepat waktu.', 1, NULL, NULL),
	(9, 'tentang', 'tes', 'headset', 'tes', 1, '2026-07-29 07:31:02', '2026-07-29 07:31:02'),
	(15, 'kenapa', 'Layanan Responsif', 'headset', 'Tim kami siap bantu kapan saja lewat WhatsApp maupun call center bebas pulsa.', 2, NULL, NULL),
	(24, 'kenapa', 'Garansi Kualitas', 'shield', 'Setiap batch produk melewati quality control sebelum dikirim ke pasar.', 3, NULL, NULL),
	(25, 'kenapa', '100% Bahan Alami', 'leaf', 'Dibuat dari buah pilihan kebun sendiri, tanpa bahan pengawet apapun.', 4, NULL, NULL);

-- Dumping data for table kusuma_industri.marketplace: ~4 rows (approximately)
INSERT INTO `marketplace` (`id`, `nama`, `icon`, `url`, `urutan`, `created_at`, `updated_at`) VALUES
	(2, 'Tokopedia', 'tokopedia', 'https://www.tokopedia.com/ud-kusuma-agro', 2, NULL, NULL),
	(5, 'Shopee', 'shopee', 'https://shopee.co.id/kusumaagrowisatastore', 1, NULL, NULL),
	(7, 'TikTok Shop', 'tiktok', 'https://www.tiktok.com/@kusumaagro', 3, NULL, NULL),
	(12, 'Instagram', 'instagram', 'https://www.instagram.com/kusumaagro/', 4, NULL, NULL);

-- Dumping data for table kusuma_industri.pengaturan: ~3 rows (approximately)
INSERT INTO `pengaturan` (`id`, `nama_pt`, `brand`, `tagline`, `deskripsi`, `alamat`, `telepon_free`, `whatsapp`, `ig1_handle`, `ig1_url`, `ig2_handle`, `ig2_url`, `maps_query`, `store_nama`, `store_alamat`, `store_jam`, `store_telepon`, `updated_at`, `kenapa_gambar`, `sejarah_gambar`, `store_maps_url`, `store_foto`) VALUES
	(1, 'PT. Mannasatria Kusumajaya Perkasa', 'Kusuma Agro Industri', 'tes 123', 'Kusuma Agro Industri memproduksi aneka olahan minuman dan makanan berbahan dasar buah pilihan dari kebun sendiri di Kota Batu, tanpa bahan pengawet, dan telah dipasarkan ke seluruh Indonesia di bawah brand SIIPLAH.', 'Jl. Abdul Gani Atas No.36, Ngaglik, Kec. Batu, Kota Batu, Jawa Timur 65311', '0800 1 593 333', '6288803300699', '@kusumaagro', 'https://www.instagram.com/kusumaagro/', '@siiplah', 'https://www.instagram.com/siiplah/', 'Kusuma Agro Industri, Jl. Abdul Gani Atas No.36, Batu, Jawa Timur', 'KusuMart', 'Jl. Abdul Gani Atas, Sisir, Kec. Batu, Kota Batu, Jawa Timur 65311', 'Setiap hari, 08.00 – 17.00 WIB', '0800 1 593 333', NULL, 'Upload/tentang/1785310582_069ba8dec89ab3c2623b.png', 'Upload/sejarah/1785821680_278d5687a0a35336ea56.jpg', NULL, 'Upload/toko/1786417133_6fc8e819ac1456267e37.png'),
	(2, 'PT. Mannasatria Kusumajaya Perkasa', 'Kusuma Agro Industri', 'Sehat, Segar, Alami — olahan buah asli dari kebun Kusuma Agrowisata', 'Kusuma Agro Industri memproduksi aneka olahan minuman dan makanan berbahan dasar buah pilihan dari kebun sendiri di Kota Batu, tanpa bahan pengawet, dan telah dipasarkan ke seluruh Indonesia di bawah brand SIIPLAH.', 'Jl. Abdul Gani Atas No.36, Ngaglik, Kec. Batu, Kota Batu, Jawa Timur 65311', '0800 1 593 333', '6288803300699', '@kusumaagro', 'https://www.instagram.com/kusumaagro/', '@siiplah', 'https://www.instagram.com/siiplah/', 'Kusuma Agro Industri, Jl. Abdul Gani Atas No.36, Batu, Jawa Timur', 'Kusuma Mart', 'Jl. Abdul Gani Atas No.36, Ngaglik, Kec. Batu, Kota Batu, Jawa Timur 65311', 'Setiap hari, 08.00 – 17.00 WIB', '0800 1 593 333', NULL, 'Upload/tentang/produk-tengah.jpg', 'Upload/galeri/produksi.jpg', NULL, NULL),
	(3, 'PT. Mannasatria Kusumajaya Perkasa', 'Kusuma Agro Industri', 'Sehat, Segar, Alami — olahan buah asli dari kebun Kusuma Agrowisata', 'Kusuma Agro Industri memproduksi aneka olahan minuman dan makanan berbahan dasar buah pilihan dari kebun sendiri di Kota Batu, tanpa bahan pengawet, dan telah dipasarkan ke seluruh Indonesia di bawah brand SIIPLAH.', 'Jl. Abdul Gani Atas No.36, Ngaglik, Kec. Batu, Kota Batu, Jawa Timur 65311', '0800 1 593 333', '6288803300699', '@kusumaagro', 'https://www.instagram.com/kusumaagro/', '@siiplah', 'https://www.instagram.com/siiplah/', 'Kusuma Agro Industri, Jl. Abdul Gani Atas No.36, Batu, Jawa Timur', 'Kusuma Mart', 'Jl. Abdul Gani Atas No.36, Ngaglik, Kec. Batu, Kota Batu, Jawa Timur 65311', 'Setiap hari, 08.00 – 17.00 WIB', '0800 1 593 333', NULL, 'Upload/tentang/produk-tengah.jpg', 'Upload/galeri/produksi.jpg', NULL, NULL);

-- Dumping data for table kusuma_industri.produk: ~5 rows (approximately)
INSERT INTO `produk` (`id`, `nama`, `kategori`, `kemasan`, `harga`, `harga_coret`, `varian`, `urutan`, `created_at`, `updated_at`) VALUES
	(1, 'Siiplah 120ml', 'Sari Buah', 'Karton isi 32 pcs', 'Rp32.500 / karton', 'Rp37.000', '[{"nama":"Apel","ukuran":"120 ml","gambar":"Upload\\/produk\\/1785307869_98e6dc520b8486ab527b.jpg"},{"nama":"Leci","ukuran":"120 ml","gambar":"Upload\\/produk\\/1785307869_b7760006e0ed0e2030a4.jpg"},{"nama":"Jambu","ukuran":"120 ml","gambar":"Upload\\/produk\\/1785307869_1b7154835ad28be22d21.jpg"},{"nama":"Nanas","ukuran":"120 ml","gambar":"Upload\\/produk\\/1785307869_4a2105ab12fac659284b.jpg"}]', 1, NULL, '2026-07-29 06:51:09'),
	(2, 'Siiplah 170ml', 'Sari Buah', 'Karton isi 24 pcs', 'Rp23.000 / karton', NULL, '[{"nama":"Apel","ukuran":"170 ml","gambar":"Upload\\/produk\\/1785819686_eda58296e3fb8c3a0a00.jpg"},{"nama":"Apel-Leci","ukuran":"170 ml","gambar":"Upload\\/produk\\/1785819686_353b15eb2c4af94f6986.jpg"},{"nama":"Jambu","ukuran":"170 ml","gambar":"Upload\\/produk\\/1785819686_7f3384ee20b831e0d286.jpg"}]', 2, NULL, '2026-08-04 05:01:26'),
	(3, 'Air Mineral Siiplah', 'Air Mineral', 'Tersedia 220 ml & 600 ml', '20.000', NULL, '[{"nama":"Botol 220 ml","ukuran":"220 ml","gambar":"Upload\\/produk\\/1785819717_9fdf9698e010118752c7.jpg"},{"nama":"Botol 600 ml","ukuran":"600 ml","gambar":"Upload\\/produk\\/1785819717_10ff4386c146551774e5.jpg"}]', 3, NULL, '2026-08-04 05:03:05'),
	(19, 'tes', 'tesk', 'tes', '00', NULL, '[{"nama":"tes1","ukuran":"tes2","gambar":"Upload\\/produk\\/1785899394_8ab8c91a7e3a225c9fa9.jpg"}]', 0, '2026-08-05 03:09:54', '2026-08-05 03:09:54');

-- Dumping data for table kusuma_industri.section_heading: ~7 rows (approximately)
INSERT INTO `section_heading` (`id`, `slug`, `eyebrow`, `judul`, `subjudul`) VALUES
	(1, 'tentang', 'Tentang Kami', 'Selamat Datang di Website Resmi Kusuma Agro Industri', 'Perusahaan kami memproduksi produk yang memiliki banyak kelebihan dibanding produk lain.'),
	(2, 'kenapa', 'Kenapa Belanja di Kusuma', 'Kenapa Pilih Kusuma?', ''),
	(3, 'produk', 'Produk Kami', 'Aneka Olahan Buah Siiplah', 'Foto varian bergerak otomatis — nama, ukuran, dan harga ikut berganti mengikuti fotonya.'),
	(4, 'cabang', 'Jaringan Kami', 'Cabang & Distributor', 'Hubungi cabang terdekat untuk informasi produk dan pemesanan.'),
	(5, 'toko', 'Belanja Onlineo', 'Outlet & Toko Resmi Kami', 'Beli produk Kusuma lewat marketplace favoritmu, atau langsung datang ke outlet kami.'),
	(6, 'awards', 'Penghargaan', 'Awards', ''),
	(7, 'kontak', 'Kontak', 'Hubungi Kami', '');

-- Dumping data for table kusuma_industri.sejarah: ~3 rows (approximately)
INSERT INTO `sejarah` (`id`, `tahun`, `teks`, `urutan`, `created_at`, `updated_at`) VALUES
	(7, '2000', 'Berawal sebagai Home Industri di bawah naungan Kusuma Agrowisata, memproduksi minuman sari apel, jenang apel, wingko apel, cider apel & cuka apel.', 1, NULL, NULL),
	(8, '2006', 'Memisahkan diri menjadi Divisi Industri tersendiri, produk mulai dipasarkan ke Jawa Timur, Jawa Tengah, Jakarta & Bali. Meraih Penghargaan Upakarti dari Presiden RI.', 2, NULL, NULL),
	(9, '2011', 'Produk mulai dipasarkan ke seluruh Indonesia dengan jaringan distributor nasional, melahirkan brand SIIPLAH yang terus berinovasi hingga sekarang.', 3, NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
