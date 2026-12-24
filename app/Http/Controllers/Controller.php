<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Schema;

abstract class Controller
{
    /**
     * Cek ketersediaan tabel tanpa mengasumsikan migrasi sudah dijalankan.
     */
    protected function hasTable(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
