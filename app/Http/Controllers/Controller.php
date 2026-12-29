<?php

namespace App\Http\Controllers;

use App\Support\SchemaCache;

abstract class Controller
{
    /**
     * Cek ketersediaan tabel tanpa mengasumsikan migrasi sudah dijalankan.
     */
    protected function hasTable(string $table): bool
    {
        return SchemaCache::hasTable($table);
    }
}
