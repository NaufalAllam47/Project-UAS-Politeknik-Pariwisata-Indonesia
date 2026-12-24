# Prompt Desain UI/UX: Website Politeknik Pariwisata

Dokumen ini berisi kumpulan prompt desain yang siap disalin untuk menghasilkan desain antarmuka (UI/UX) website Politeknik Pariwisata Indonesia sesuai dengan PRD yang telah disusun.

## 1. Master Prompt (Untuk Seluruh Halaman / Landing Page Utama)

Buatkan desain UI/UX modern, elegan, dan responsif (mobile-first) untuk Portal Web Resmi "Politeknik Pariwisata Indonesia" menggunakan Tailwind CSS.

### 1. Gaya Visual & Palet Warna
- Kesan: Profesional, hangat (hospitality), premium, dan terpercaya layaknya institusi vokasi pariwisata & hotel bintang 5.
- Warna Utama (Primary): Deep Navy Blue (#0F2A44) untuk kesan kredibilitas dan akademik.
- Warna Aksen (Accent): Warm Gold / Amber (#D4AF37 atau #C89B3C) untuk tombol CTA, badge akreditasi, dan highlight penting.
- Warna Latar (Background): Off-white (#F8FAFC) dan Pure White (#FFFFFF) dengan ruang kosong (whitespace) yang lega.
- Warna Teks: Charcoal (#1E293B) untuk judul/isi dan Slate Gray (#64748B) untuk teks pendukung.
- Tipografi: Kombinasi Serif modern (misal: Playfair Display atau Plus Jakarta Sans bold) untuk judul besar agar terasa elegan, dan Sans-serif bersih (Inter / Plus Jakarta Sans) untuk teks isi.

### 2. Struktur Navigasi (Header / Navbar)
- Sticky top navbar transparan di hero yang berubah menjadi solid putih saat di-scroll.
- Kiri: Logo Politeknik Pariwisata.
- Tengah: Menu (Beranda, Profil, Program Studi, Wisata Edukasi, Galeri, Berita & Agenda, Kontak).
- Kanan: Tombol CTA utama "Daftar PMB" berwarna Warm Gold/Navy dengan rounded pill.

### 3. Susunan Section Halaman Beranda (Home)
1. Hero Section:
   - Gambar latar full-width suasana praktik mahasiswa perhotelan/kuliner/hospitality yang cerah dengan overlay gelap lembut.
   - Headline besar: "Wujudkan Karier Global di Industri Pariwisata & Perhotelan".
   - Subheadline singkat tentang pendidikan vokasi berstandar internasional & Teaching Hotel.
   - 2 tombol CTA: "Daftar PMB Sekarang" (Primary) dan "Jelajahi Wisata Edukasi" (Secondary/Outline).

2. Statistik & Kredibilitas (Floating Card di bawah Hero):
   - 4 angka kunci: "92% Lulusan Terserap Kerja", "50+ Mitra Industri Global", "Akreditasi Unggul", "12+ Fasilitas Praktik Standar Hotel".

3. Program Studi Unggulan:
   - Grid 3 kolom kartu modern untuk:
     * Manajemen Perhotelan (D4 - Unggul)
     * Usaha Perjalanan Wisata (D4 - Baik Sekali)
     * Seni Kuliner (D3 - Unggul)
   - Setiap kartu menampilkan foto, badge jenjang & akreditasi, deskripsi singkat, dan link "Lihat Detail".

4. Highlight Paket Wisata Edukasi (Tour Packages):
   - Section berlatar lembut dengan judul "Wisata Edukasi & Workshop Kampus".
   - Menampilkan 3 kartu paket dengan foto, badge durasi, harga per pax (format Rupiah), daftar singkat fasilitas termasuk (ikon centang), kuota minimal, dan tombol "Pesan via WhatsApp":
     * Table Manner & Teaching Hotel Tour (1 Hari - Rp 250.000)
     * Junior Chef Cooking & Pastry Class (Half Day - Rp 185.000)
     * Hospitality & Tourism Career Camp (2H1M - Rp 650.000)

5. Galeri Kampus & Kegiatan:
   - Filter tab interaktif: Semua | Fasilitas | Praktik | Event | Wisata Edukasi.
   - Grid foto masonry/seragam dengan sudut membulat (rounded-xl) dan efek hover zoom halus beserta caption.

6. Berita, Agenda & Pengumuman Terbaru:
   - Layout 3 kolom artikel berita dengan tanggal, badge kategori (Berita/Pengumuman/Agenda), judul, dan tombol "Baca Selengkapnya".

7. Mitra Industri & Footer:
   - Deretan logo mitra industri (hotel, maskapai, agen travel) dalam tampilan grayscale yang berwarna saat di-hover.
   - Footer berwarna Deep Navy Blue berisi profil singkat kampus, tautan cepat, alamat, nomor WhatsApp humas, email resmi, dan tautan SIAKAD.

## 2. Prompt Halaman Khusus: Wisata Edukasi (`tour_packages`)

Buatkan desain halaman "Paket Wisata Edukasi" untuk website Politeknik Pariwisata menggunakan Tailwind CSS (tema Deep Navy #0F2A44, Warm Gold #C89B3C, background #F8FAFC).

Komponen halaman:
- Page Header minimalis dengan breadcrumb (Beranda / Wisata Edukasi) dan judul besar.
- Bar filter sederhana berdasarkan Program Studi terkait atau durasi.
- Daftar kartu paket wisata edukasi (2 atau 3 kolom) yang menampilkan:
  * Thumbnail 16:9 dengan badge durasi di sudut atas.
  * Nama paket, harga (decimal Rupiah), dan info kapasitas (Min - Max peserta).
  * Deskripsi singkat dan daftar fasilitas termasuk (check icon).
  * Tombol "Detail Paket" dan "Pesan Sekarang".
- Bagian FAQ singkat tentang cara pemesanan rombongan sekolah/instansi.

## 3. Prompt Halaman Khusus: Galeri Kegiatan (`galleries`)

Buatkan desain halaman "Galeri Kampus & Kegiatan" yang bersih dan responsif untuk Politeknik Pariwisata Indonesia menggunakan Tailwind CSS.

Komponen halaman:
- Header dengan judul "Galeri Kampus & Aktivitas".
- Tab filter kategori berbentuk pill: Semua, Fasilitas, Praktik, Event, Wisata Edukasi.
- Grid foto responsif (1 kolom mobile, 2 kolom tablet, 3-4 kolom desktop) dengan rasio rapi.
- Indikator ikon play pada item bertipe video (`media_type = 'video'`).
- Modal/Lightbox interaktif saat foto diklik untuk melihat gambar ukuran penuh beserta judul dan caption.

## 4. Prompt Dashboard Admin CMS (Opsional)

Buatkan desain dashboard Admin CMS yang bersih dan minimalis untuk pengelola konten Politeknik Pariwisata Indonesia menggunakan Tailwind CSS.

Komponen utama:
- Sidebar kiri berwarna Deep Navy (#0F2A44) dengan menu: Dashboard, Program Studi, Fasilitas, Paket Wisata (Tour Packages), Galeri, Berita & Agenda, Jadwal PMB, Mitra Industri, Pesan Kontak, Pengaturan.
- Topbar dengan profil pengguna (Super Admin / Editor) dan tombol logout.
- Halaman Dashboard menampilkan 4 stat card ringkas (Total Prodi, Paket Wisata Aktif, Total Galeri, Pesan Baru) dan tabel aktivitas terbaru.
- Gaya tabel modern dengan search bar, badge status (Aktif/Nonaktif menggunakan warna soft), serta tombol aksi Edit/Hapus.
