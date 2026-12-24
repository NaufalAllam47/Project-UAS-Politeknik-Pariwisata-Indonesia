# Product Requirements Document (PRD): Website Politeknik Pariwisata Indonesia

## Informasi Dokumen dan Detail

- Nama Produk       :Portal Web Resmi Politeknik Pariwisata Indonesia
- Versi Dokumen	    :1.0
- Target Pengguna   :Calon mahasiswa, orang tua, mahasiswa aktif, dosen, mitra industri, dan alumni
- Platform	Web     :Responsif (Desktop, Tablet, Mobile)

## 1. Latar Belakang & Tujuan Produk

Latar Belakang
Industri pariwisata dan perhotelan membutuhkan tenaga kerja vokasi yang kompeten. Website resmi institusi bukan hanya sekadar papan informasi, melainkan wajah digital (digital storefront) yang harus mampu meyakinkan calon mahasiswa, menampilkan fasilitas praktik berstandar industri, dan mempermudah alur penerimaan mahasiswa baru (PMB).

Tujuan Utama
Meningkatkan konversi pendaftar PMB melalui alur informasi dan navigasi pendaftaran yang jelas.
Menampilkan kredibilitas vokasi (akreditasi, fasilitas lab praktik, tingkat serapan kerja lulusan, dan kemitraan industri perhotelan/travel).
Menjadi pusat informasi terpadu bagi mahasiswa aktif, dosen, dan publik terkait berita, pengumuman, dan layanan akademik.

## 2. Target Pengguna (User Personas)

- Calon Mahasiswa & Orang Tua: Mencari informasi jurusan/prodi, prospek kerja, biaya kuliah, beasiswa, dan cara mendaftar.
- Mahasiswa Aktif & Dosen: Membutuhkan akses cepat ke kalender akademik, pengumuman kampus, tautan LMS/SIAKAD, dan agenda kegiatan.
- Mitra Industri / HRD Perhotelan & Pariwisata: Mencari informasi kerja sama magang (internship), career center, dan rekrutmen lulusan.
- Admin / Humas Kampus: Mengelola semua konten, pengguna, berita, jadwal PMB, galeri fasilitas, dan data program studi secara mandiri.

## 3. Ruang Lingkup Fitur (Scope of Features)

A. Fitur Publik (Frontend)
Modul	Deskripsi & Fungsionalitas Utama	Prioritas
- Beranda (Home)	Hero section visual kampus/praktik, ringkasan statistik (jumlah alumni bekerja, mitra industri, prodi), highlight program studi, berita terbaru, dan tombol CTA (Daftar PMB).	P0 (Wajib)
- Profil Kampus	Sejarah, visi & misi, struktur organisasi, sambutan Direktur, dan daftar akreditasi institusi/prodi.	P0 (Wajib)
- Program Studi (Prodi)	Halaman detail per prodi (misal: Manajemen Perhotelan, Usaha Perjalanan Wisata, Seni Kuliner) berisi kurikulum ringkas, profil lulusan, prospek karier, dan gelar.	P0 (Wajib)
- Penerimaan Mahasiswa Baru (PMB)	Informasi jalur masuk, syarat pendaftaran, jadwal seleksi, rincian biaya pendidikan, info beasiswa, dan tautan/form pendaftaran terintegrasi.	P0 (Wajib)
- Fasilitas & Galeri	Showcase fasilitas praktik (hotel praktik, dapur/kitchen lab, bar, lab komputer reservasi) lengkap dengan foto beresolusi tinggi atau virtual tour.	P1 (Penting)
- Berita, Agenda & Pengumuman	Artikel kegiatan kampus, event pariwisata, dan pengumuman resmi dengan fitur kategori, pencarian, dan arsip.	P0 (Wajib)
- Karier & Kerja Sama (CDC)	Daftar mitra industri (hotel, maskapai, agen travel), info magang, dan lowongan kerja bagi alumni.	P1 (Penting)
- Kontak & Lokasi	Formulir pesan/pertanyaan, nomor WhatsApp humas, email resmi, media sosial, dan integrasi peta (Google Maps).	P0 (Wajib)
- Dukungan Multi-Bahasa	Pengalih bahasa (Indonesia & Inggris) mengingat karakteristik sektor pariwisata yang berskala internasional.	P2 (Opsional)
- Paket Wisata Edukasi Halaman khusus untuk sekolah/instansi/umum yang ingin memesan paket tur kampus, table manner, cooking class, atau kunjungan industri lengkap dengan harga, durasi, kuota, fasilitas termasuk, dan tombol CTA pemesanan/WhatsApp.  P1 (Penting) |


B. Panel Admin (CMS Backend)
Manajemen Konten (CRUD): Kelola halaman statis (profil, visi-misi), berita, agenda, dan pengumuman dengan rich-text editor.
Manajemen Prodi & Fasilitas: Tambah/ubah deskripsi prodi, kurikulum, dan unggah foto fasilitas.
Manajemen PMB & FAQ: Pembaruan jadwal pendaftaran, brosur PDF yang bisa diunduh, serta daftar pertanyaan yang sering diajukan.
Manajemen Pengguna (Role-Based Access Control): Pembagian hak akses antara Super Admin (pengaturan penuh) dan Editor/Humas (hanya kelola berita dan konten).

## 4. Alur Pengguna Utama (Key User Flow)

Alur Calon Mahasiswa Mendaftar:
Pengunjung masuk ke Beranda → melihat banner PMB & tombol "Daftar Sekarang".
Mengklik menu Program Studi → membaca detail prodi & fasilitas lab praktik.
Membuka halaman PMB → mengecek syarat, biaya, dan jadwal.
Mengunduh brosur digital atau mengklik tombol Daftar Online yang mengarahkan ke sistem registrasi PMB.

Alur Pemesanan Paket Wisata Edukasi:
Pengunjung (guru/instansi/umum) membuka menu Wisata Edukasi.
Memilih salah satu paket (misal: Table Manner & Hotel Tour) → melihat harga, durasi, kuota minimal/maksimal, dan fasilitas termasuk.
Melihat dokumentasi foto kegiatan terkait di bagian Galeri.
Mengklik tombol Pesan / Hubungi via WhatsApp untuk konfirmasi jadwal.

## 5. Kebutuhan Non-Fungsional (Non-Functional Requirements)
Performa: Waktu muat halaman utama (First Contentful Paint) di bawah 2,5 detik. Gambar fasilitas wajib dikompresi (format WebP) dengan fitur lazy loading.
Responsivitas: Tampilan harus optimal di perangkat mobile (mobile-first), mengingat mayoritas calon mahasiswa mengakses via smartphone.
SEO (Search Engine Optimization): Penggunaan struktur HTML5 semantik, URL yang ramah SEO (misal: /prodi/seni-kuliner), meta tags, dan sitemap.xml.
Keamanan: Wajib menggunakan HTTPS/SSL, proteksi terhadap SQL Injection, XSS, CSRF, serta validasi ketat pada formulir kontak dan unggahan file admin.
Aksesibilitas: Kontras warna teks yang jelas, dukungan teks alternatif (alt) pada setiap gambar, dan navigasi keyboard yang baik.

## 6. Data yang Digunakan (Struktur Tabel & Seeder Awal)

| Nama Tabel | Kolom Utama | Fungsi | Contoh Data Awal (Seeder) |

| `users` | `id`, `name`, `email`, `password`, `role` (`admin`, `editor`) | Autentikasi pengelola CMS | 1 akun Super Admin (`admin@poltekpar.ac.id`), 1 akun Humas (`humas@poltekpar.ac.id`) |
| `program_studis` | `id`, `nama`, `slug`, `jenjang` (`D3`, `D4`), `akreditasi`, `deskripsi`, `prospek_karier`, `is_active` | Menyimpan informasi jurusan/prodi | Manajemen Perhotelan (D4 - Unggul), Usaha Perjalanan Wisata (D4 - Baik Sekali), Seni Kuliner (D3 - Unggul) |
| `fasilitas` | `id`, `program_studi_id` (nullable FK), `nama`, `kategori`, `deskripsi`, `gambar_path` | Showcase lab praktik dan sarana kampus | Hotel Praktik (Teaching Hotel), Kitchen Lab & Pastry, Mockup Restaurant & Bar, Lab Komputer Reservasi |
| `tour_packages` | `id`, `program_studi_id` (nullable FK), `nama_paket`, `slug`, `durasi`, `harga`, `kapasitas_min`, `kapasitas_max`, `deskripsi`, `fasilitas_termasuk` (JSON), `thumbnail_path`, `is_active` | Daftar paket wisata edukasi, workshop, dan outing kampus | 1\. Table Manner & Hotel Tour (1 Hari - Rp250.000)<br>2. Junior Chef Cooking Class (Half Day - Rp185.000)<br>3. Hospitality Career Camp** (2H1M - Rp650.000) |
| `galleries` | `id`, `tour_package_id` (nullable FK), `judul`, `kategori` (`fasilitas`, `praktik`, `event`, `wisata_edukasi`), `media_type` (`image`, `video`), `file_path`, `caption`, `is_featured` | Dokumentasi foto/video kampus dan kegiatan paket wisata | Foto praktik front office, sesi pastry workshop, dokumenter kunjungan SMK Pariwisata |
| `beritas` | `id`, `user_id` (FK), `judul`, `slug`, `kategori` (`berita`, `pengumuman`, `agenda`), `konten`, `thumbnail_path`, `published_at` | Artikel, pengumuman resmi, dan jadwal kegiatan | "Pembukaan PMB Gelombang 1 Tahun 2026", "Wisuda Angkatan XII", "Kuliah Umum Manajemen Hotel Bintang 5" |
| `jadwal_pmbs` | `id`, `gelombang`, `jalur_masuk`, `tanggal_buka`, `tanggal_tutup`, `biaya_daftar`, `brosur_url`, `is_active` | Informasi jalur seleksi dan jadwal pendaftaran | Gelombang 1 (Jalur Prestasi), Gelombang 2 (Jalur Reguler/Tes), Jalur Mandiri |
| `mitra_industris` | `id`, `nama_perusahaan`, `sektor`, `logo_path`, `website_url` | Daftar kerja sama hotel, maskapai, dan agen travel | Accor Hotels, Marriott International, Garuda Indonesia, Panorama JTB |
| `pesan_kontaks` | `id`, `nama_pengirim`, `email`, `subjek`, `pesan`, `status` (`baru`, `dibaca`, `dibalas`) | Menyimpan pertanyaan dari formulir halaman Kontak | Pertanyaan calon mahasiswa mengenai beasiswa dan rincian biaya kuliah |
| `pengaturans` | `id`, `kunci` (unique), `nilai` | Konfigurasi dinamis situs (key-value) | `site_name`, `alamat_kampus`, `nomor_wa_humas`, `email_resmi`, `link_siakad` |


## 7. Rekomendasi Arsitektur & Teknologi

Berfokus pada pengembangan kustom yang terstruktur dan mudah dikembangkan:
Backend & CMS: Laravel untuk fleksibilitas pengelolaan database dan Role-Based Access Control.
Frontend: Blade Template / Tailwind CSS (untuk tampilan modern yang ringan dan responsif).
Database: MySQL / MariaDB(lokal) dan kode harus portabel dengan PostgreSQL pakai Eloquent, hindari SQL khusus MySQL.
Penyimpanan Media: Local storage teroptimasi atau Object Storage (S3/Cloud) untuk menampung foto resolusi tinggi dan brosur PDF.

## 8. Metrik Keberhasilan (Success Metrics / KPI)
Jumlah klik CTA "Daftar PMB" meningkat minimal 20% dibandingkan periode sebelumnya.
Tingkat pentalan (Bounce Rate) di halaman Program Studi berada di bawah 45%.
Waktu muat rata-rata di perangkat mobile stabil di bawah 3 detik (skor Google PageSpeed > 80).
Uptime sistem mencapai 99,9% terutama selama masa puncak penerimaan mahasiswa baru.
