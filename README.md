# 🎬 K-REC | Sistem Rekomendasi Drama Korea

K-REC adalah sebuah aplikasi berbasis web sederhana yang mengimplementasikan **Sistem Rekomendasi** untuk judul Drama Korea (K-Drama). Aplikasi ini dikembangkan menggunakan **PHP Native** dan dirancang untuk memenuhi tugas mata kuliah Sistem Rekomendasi.

## 🧠 Algoritma & Metode
Aplikasi ini menggunakan pendekatan **Content-Based Filtering** untuk memberikan rekomendasi drama yang mirip dengan drama yang sedang dilihat pengguna. Proses perhitungannya dilakukan sepenuhnya dari sisi *server* (PHP) dengan tahapan berikut:

1. **Text Preprocessing:** Menggabungkan judul dan abstraksi (sinopsis) drama, mengubahnya menjadi huruf kecil (*case folding*), menghapus tanda baca, dan memecahnya menjadi token kata (*tokenization*).
2. **Stopword Removal:** Membuang kata-kata hubung bahasa Indonesia (seperti "yang", "dan", "di", dll) yang tidak memiliki bobot makna signifikan.
3. **TF-IDF (Term Frequency - Inverse Document Frequency):** Menghitung bobot setiap kata unik di dalam seluruh dokumen (drama) untuk mengetahui seberapa penting sebuah kata terhadap suatu drama.
4. **Cosine Similarity:** Menghitung tingkat kemiripan (sudut vektor) antara drama yang sedang dibuka dengan seluruh drama lainnya di dalam *database*.
5. **Top-N Recommendation:** Mengurutkan hasil tingkat kemiripan tertinggi dan menampilkan 3 (tiga) rekomendasi drama terbaik.

## 🚀 Fitur Utama
* **Halaman Beranda:** Menampilkan daftar seluruh Drama Korea yang tersedia dalam bentuk *grid* / *carousel* horizontal.
* **Detail Drama:** Menampilkan informasi detail beserta abstraksi/sinopsis drama.
* **Drama Terkait (Rekomendasi):** Menampilkan 3 rekomendasi drama yang paling relevan secara otomatis berdasarkan perhitungan *Cosine Similarity*.
* **Responsive UI:** Antarmuka modern yang dibangun menggunakan *Tailwind CSS*.

## 🛠️ Teknologi yang Digunakan
* **Backend:** PHP Native
* **Database:** MySQL
* **Frontend:** HTML5, CSS3, Tailwind CSS

## ⚙️ Cara Instalasi & Menjalankan di Server Lokal

1. **Clone Repository**
   ```bash
   git clone https://github.com/wisnufadhillah/sistem-rekomendasi-film.git
