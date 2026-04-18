-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Okt 2025 pada 04.37
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `joism`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `artikel`
--

CREATE TABLE `artikel` (
  `id_artikel` int(11) NOT NULL,
  `judul_artikel` varchar(255) NOT NULL,
  `abstraksi_artikel` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `artikel`
--

INSERT INTO `artikel` (`id_artikel`, `judul_artikel`, `abstraksi_artikel`) VALUES
(1, 'PREDIKSI JUMLAH PENDAFTAR PROGRAM STUDI DI PERGURUAN TINGGI DENGAN METODE ARIMA: STUDI KASUS JALUR SBMPTN DAN MANDIRI', 'Perguruan tinggi memiliki peran strategis dalam menghasilkan sumber daya manusia yang kompeten. Namun, ketidakstabilan jumlah pendaftar di berbagai program studi menjadi tantangan, seperti yang terjadi pada Program Studi Teknik Listrik Politeknik Negeri Malang. Penurunan minat pendaftar dipengaruhi oleh dinamika tren industri dan efektivitas promosi. Penelitian ini bertujuan untuk memprediksi jumlah pendaftar guna mendukung perencanaan akademik menggunakan metode Autoregressive Integrated Moving Average (ARIMA) dengan data historis pendaftar Program Studi Teknik Listrik Politeknik Negeri Malang selama 21 tahun (2003–2023) yang berjumlah 3.973 data. Hasil penelitian menunjukkan bahwa model ARIMA (1,1,2) terbukti optimal untuk prediksi jalur SBMPTN, dengan nilai MAPE sebesar 6,51% dan akurasi 93,49%. Sedangkan untuk jalur mandiri, model ARIMA (2,1,0) adalah yang paling sesuai dengan nilai MAPE sebesar 15,66% dan akurasi 84,34%. Prediksi menunjukkan bahwa jumlah pendaftar jalur SBMPTN cenderung stabil di angka 174 hingga 176 per tahun pada 2024 hingga 2028, sedangkan jalur mandiri meningkat dari 63 (tahun 2024) menjadi 65 (tahun 2025) dan tetap stabil hingga tahun 2028. Hasil ini dapat menjadi acuan dalam strategi promosi dan perencanaan daya tampung.'),
(2, 'DETEKSI PELANGGARAN PENGGUNAAN HELM DENGAN METODE  SSD DAN ARSITEKTUR MOBILENETV2 ', 'Peningkatan jumlah kendaraan terus didominasi oleh pengendara sepeda motor. Terkait hal ini, pengawasan keselamatan lalu lintas oleh pihak berwenang perlu ditingkatkan. Namun, dengan kemajuan teknologi yang pesat, terutama di bidang visi komputer, solusi baru telah dimungkinkan. Salah satu pengembangan tersebut adalah penggunaan perangkat Raspberry Pi yang murah, yang dapat melakukan tugas-tugas yang mirip dengan komputer desktop. Tujuan dari penelitian ini adalah untuk mengembangkan sistem pendeteksi helm untuk pengendara sepeda motor menggunakan arsitektur MobileNetV2 dan SSD (Single Shot Multibox Detector). Sebanyak 1.363 gambar digunakan, dengan 953 untuk pelatihan, 273 untuk validasi, dan 137 untuk pengujian. Tahap prapemrosesan gambar melibatkan pengubahan ukuran gambar menjadi 240 x 240 piksel sebelum dimasukkan ke dalam model. Hasil pelatihan menunjukkan akurasi maksimum sebesar 100%, sementara evaluasi model pada set pengujian mencapai akurasi deteksi 95% untuk pengendara yang mengenakan helm dan 98% untuk mereka yang tidak mengenakan helm. Selain itu, model tersebut mencapai rata-rata Average Precision (mAP) sebesar 99% pada ambang batas IoU 0.5 (mAP50) dan 66% pada ambang batas IoU 0.75 (mAP75).'),
(3, 'RANCANG BANGUN SISTEM MONITORING PESERTA PRAKTIK KERJA LAPANGAN BERBASIS WEB ', 'Sistem monitoring peserta Praktik Kerja Lapangan (PKL) berbasis web merupakan sistem yang dibangun sebagai solusi atas permasalahan di PT XYZ. Tujuannya adalah untuk mempermudah proses presensi, mempermudah perhitungan Hari Kerja bulanan melalui rekap otomatis yang sebelumnya dilakukan secara manual, serta pengelolaan peserta PKL yang sesuai kebutuhan divisi. Metode yang digunakan mencakup observasi, wawancara, dan studi pustaka, serta pengembangan sistem menggunakan model Waterfall. Hasil penelitian menunjukkan bahwa sistem mampu memfasilitasi presensi online, pencatatan logbook, dan pengelolaan data peserta secara terstruktur. Pengujian black box memperlihatkan bahwa seluruh fungsi telah berjalan sesuai yang diharapkan, sedangkan pengujian kepuasan pengguna menggunakan metode End-User Computing Satisfaction (EUCS) menunjukkan tingkat kepuasan yang sangat tinggi dengan intrepetasi sangat puas. Sistem monitoring ini dapat menjadi solusi dalam mendukung pelaksanaan PKL yang lebih terarah, akurat, dan terdokumentasi dengan baik.'),
(4, 'ANALISIS SENTIMEN PENGGUNA APLIKASI AGODA DI GOOGLE PLAY STORE MENGGUNAKAN ALGORITMA NAIVE BAYES ', 'Kemajuan teknologi telah mendorong digitalisasi di berbagai sektor, termasuk e-commerce yang terus mengalami pertumbuhan pesat, khususnya di Indonesia dengan peningkatan 30,5% pada tahun 2024. Salah satu aplikasi yaiu  Agoda telah diunduh lebih dari 50 juta kali sejak dirilis pada tahun 2011. Penelitian ini bertujuan untuk menganalisis ulasan pengguna aplikasi Agoda di Google Play Store menggunakan algoritma Naïve Bayes. Dari 7885 data ulasan yang dianalisis, ditemukan bahwa pengguna sering mengeluhkan masalah terkait pembatalan, pengembalian dana, proses pemesanan hotel, serta ketidakpuasan terhadap harga dan layanan. Hasil analisis menggunakan algoritma Naïve Bayes menunjukkan akurasi sebesar 91,9% pada skenario pembagian data 60:40 dan 50:50. Hasil ini menunjukkan efektivitas algoritma Naïve Bayes dalam menganalisis ulasan pengguna serta pentingnya pembagian data yang seimbang untuk meningkatkan akurasi model. Penelitian ini memberikan kontribusi dalam mengevaluasi kualitas layanan aplikasi Agoda dan mendukung pengembangan strategi peningkatan layanan melalui analisis data ulasan pengguna.'),
(5, 'SISTEM PENDUKUNG KEPUTUSAN UNTUK PEMBELIAN KPR DENGAN METODE MABAC DI SIDOARJO ', 'Kredit Pemilikan Rumah (KPR) adalah pilihan pembiayaan yang memungkinkan individu untuk membeli rumah dengan cara mencicil. Meskipun demikian, selama proses pemilihan KPR, banyak calon pembeli menghadapi tantangan dalam mengidentifikasi pilihan yang paling sesuai dengan situasi keuangan mereka. Masalah utama yang dihadapi adalah tantangan dalam menentukan uang muka yang diperlukan, menghitung pembayaran bulanan, memilih durasi pinjaman yang sesuai, dan ketidakpastian tentang kelayakan pendapatan untuk pengajuan KPR. Oleh karena itu, penelitian ini bertujuan untuk membuat dan mengimplementasikan Sistem Pendukung Keputusan (SPK) dengan menggunakan metode Multi-Attributive Border Approximation Area Comparison (MABAC) untuk membantu calon pembeli dalam memilih opsi KPR terbaik. Penelitian ini menggunakan enam kriteria utama, yaitu uang muka, cicilan bulanan, manfaat tambahan, jangka waktu pembayaran, dan penghasilan minimum. Pendekatan MABAC digunakan untuk mengevaluasi pilihan perumahan melalui perhitungan yang bergantung pada bobot dan normalisasi kriteria. Temuan menunjukkan bahwa sistem yang dibuat dapat memberikan saran yang obyektif dan tepat untuk mengidentifikasi pilihan KPR yang optimal. Penerapan sistem ini diharapkan dapat membantu individu dalam membuat pilihan keuangan yang lebih terorganisir dan mengurangi kemungkinan memilih rencana hipotek yang tidak sesuai dengan kondisi keuangan mereka.'),
(6, 'SISTEM TANYA JAWAB BERBASIS CHATBOT WEBSITE MENGGUNAKAN GEMINI AI PADA DATA FIQIH KONTEMPORER ', 'Teknologi informasi telah memberikan dampak besar pada berbagai aspek kehidupan, termasuk fiqih. Penelitian ini bertujuan mengembangkan Sistem Tanya Jawab Fiqih yang memungkinkan pengguna memperoleh jawaban cepat dan akurat terkait fiqih kontemporer. Sistem ini menggunakan LangChain dan model Gemini-2.0-flash untuk mencari jawaban dari sembilan buku fiqih kontemporer karya Syekh Al-Qardhawi. Teknologi Large Language Model (LLM) dan similarity search diterapkan guna meningkatkan akurasi dan relevansi jawaban. Penelitian ini mencakup tahap pengumpulan data, analisis, perancangan, implementasi, dan pengujian sistem. Hasil evaluasi menunjukkan sistem ini menghasilkan jawaban yang akurat dengan tingkat kepuasan responden ahli fiqih sebesar 89% dan skor evaluator LangChain rata-rata 95%, keduanya dalam kategori “Sangat Setuju”. Temuan ini menegaskan potensi teknologi informasi dalam studi fiqih serta membuka peluang pengembangan lebih lanjut guna meningkatkan akses informasi fiqih bagi umat Islam.');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id_artikel`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id_artikel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
