<?php

namespace App\Support;

class Media
{
    /**
     * Resolusi path media ke URL yang aman.
     * Mendukung URL eksternal http(s), path public, dan path storage.
     */
    public static function url(?string $path, string $fallback = 'images/placeholder.svg'): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return asset($fallback);
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        if (str_starts_with($path, '//')) {
            return 'https:' . $path;
        }

        // Tolak skema berbahaya seperti javascript: atau data:.
        if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $path)) {
            return asset($fallback);
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'uploads/')) {
            return MediaStorage::url($path);
        }

        if (str_starts_with($path, 'images/')
            || str_starts_with($path, 'assets/')
            || str_starts_with($path, 'storage/')
            || str_starts_with($path, 'brosur/')
        ) {
            return asset($path);
        }

        return asset('storage/' . $path);
    }

    /**
     * Hanya izinkan URL eksternal http(s) untuk tautan keluar.
     */
    public static function externalUrl(?string $url): ?string
    {
        $url = trim((string) $url);

        return preg_match('#^https?://#i', $url) ? $url : null;
    }

    /**
     * URL thumbnail galeri (mendukung video YouTube).
     */
    public static function galleryThumbnail(?string $filePath, ?string $mediaType = 'image'): string
    {
        $path = trim((string) $filePath);

        if ($mediaType === 'video') {
            if (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})#i', $path, $matches)) {
                return 'https://img.youtube.com/vi/' . $matches[1] . '/hqdefault.jpg';
            }

            return asset('images/placeholder-video.svg');
        }

        return self::url($path, 'images/placeholder-gallery.svg');
    }

    /**
     * URL embed video (YouTube / Vimeo) bila dikenali.
     */
    public static function videoEmbed(?string $url): ?string
    {
        $url = trim((string) $url);

        if (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})#i', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        if (preg_match('#vimeo\.com/(\d+)#i', $url, $matches)) {
            return 'https://player.vimeo.com/video/' . $matches[1];
        }

        return null;
    }

    /**
     * Gambar sampul program studi (opsional, dapat dioverride dari kolom gambar_path).
     */
    public static function prodiCover(?string $slug): string
    {
        return match ($slug) {
            'manajemen-perhotelan' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1000&q=80',
            'usaha-perjalanan-wisata' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1000&q=80',
            'seni-kuliner' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=80',
            default => asset('images/placeholder-prodi.svg'),
        };
    }

    public static function initials(?string $name, int $limit = 2): string
    {
        $words = preg_split('/\s+/u', trim((string) $name)) ?: [];
        $words = array_values(array_filter($words));

        if ($words === []) {
            return 'PP';
        }

        $initials = '';
        foreach (array_slice($words, 0, $limit) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $initials;
    }
}
