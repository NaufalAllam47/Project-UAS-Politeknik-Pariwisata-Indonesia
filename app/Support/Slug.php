<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Pembuatan slug unik di layer PHP (tanpa trigger / stored procedure database).
 */
class Slug
{
    /**
     * Hasilkan slug unik untuk model. Kandidat slug yang sudah dipakai akan
     * mendapat akhiran -2, -3, dan seterusnya.
     */
    public static function unique(Model $model, string $source, ?string $candidate = null, string $column = 'slug', int $maxLength = 180): string
    {
        $base = trim((string) Str::slug((string) $candidate));

        if ($base === '') {
            $base = trim((string) Str::slug($source));
        }

        if ($base === '') {
            $base = 'item';
        }

        $base = rtrim(mb_substr($base, 0, $maxLength), '-');
        $base = $base === '' ? 'item' : $base;

        $slug = $base;
        $suffixNumber = 2;

        while (static::exists($model, $column, $slug)) {
            $suffix = '-' . $suffixNumber;
            $allowed = max(1, $maxLength - mb_strlen($suffix));
            $slug = rtrim(mb_substr($base, 0, $allowed), '-') . $suffix;
            $suffixNumber++;
        }

        return $slug;
    }

    protected static function exists(Model $model, string $column, string $slug): bool
    {
        $query = $model->newQuery()->where($column, $slug);

        if ($model->exists) {
            $query->whereKeyNot($model->getKey());
        }

        return $query->exists();
    }
}
