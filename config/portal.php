<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nilai yang Diizinkan (pengganti enum database)
    |--------------------------------------------------------------------------
    | Seluruh kolom kategori/status disimpan sebagai string agar portabel antara
    | MySQL/MariaDB dan PostgreSQL. Validasi nilai diizinkan dilakukan di sini.
    */

    'roles' => ['admin', 'editor'],

    'jenjang' => ['D3', 'D4'],

    'kategori_berita' => ['berita', 'pengumuman', 'agenda'],

    'kategori_galeri' => ['fasilitas', 'praktik', 'event', 'wisata_edukasi'],

    'media_type' => ['image', 'video'],

    'status_pesan' => ['baru', 'dibaca', 'dibalas'],

    'jenis_kelamin' => ['L', 'P'],

    'status_pendaftar' => ['baru', 'diproses', 'diterima', 'ditolak'],

    'akreditasi_saran' => ['Unggul', 'Baik Sekali', 'Baik', 'A', 'B', 'C'],

    /*
    |--------------------------------------------------------------------------
    | Batas Validasi Unggahan
    |--------------------------------------------------------------------------
    */

    'upload' => [
        // Disk penyimpanan media CMS: "s3" (S3-compatible/Supabase Storage)
        // bila kredensial AWS tersedia, atau "public" (storage:link) untuk lokal.
        'disk' => env('MEDIA_DISK') ?: (
            env('APP_ENV') === 'testing'
                ? 'public'
                : (env('AWS_ACCESS_KEY_ID') && env('AWS_SECRET_ACCESS_KEY') && (env('AWS_BUCKET') || env('AWS_URL')) ? 's3' : 'public')
        ),
        'image_mimes' => 'jpg,jpeg,png,webp',
        'image_mimetypes' => 'image/jpeg,image/png,image/webp',
        'image_max_kb' => 2048,
        'logo_max_kb' => 1024,
        'gallery_image_max_kb' => 4096,
        'video_mimes' => 'mp4,webm',
        'video_mimetypes' => 'video/mp4,video/webm',
        'video_max_kb' => 51200,
        'pdf_mimes' => 'pdf',
        'pdf_mimetypes' => 'application/pdf',
        'pdf_max_kb' => 5120,
    ],

];
