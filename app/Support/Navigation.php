<?php

namespace App\Support;

use App\Models\ProgramStudi;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

class Navigation
{
    /**
     * @var Collection<int, ProgramStudi>|null
     */
    protected static ?Collection $prodis = null;

    protected static ?int $cacheKey = null;

    /**
     * Daftar program studi aktif untuk mega-menu / footer.
     *
     * @return Collection<int, ProgramStudi>
     */
    public static function prodis(): Collection
    {
        $requestKey = spl_object_id(request());

        if (self::$prodis !== null && self::$cacheKey === $requestKey) {
            return self::$prodis;
        }

        try {
            if (Schema::hasTable('program_studis')) {
                self::$prodis = ProgramStudi::query()
                    ->where('is_active', true)
                    ->orderBy('nama')
                    ->get(['id', 'nama', 'slug', 'jenjang', 'akreditasi']);
            } else {
                self::$prodis = DemoContent::prodis();
            }
        } catch (Throwable $e) {
            report($e);
            self::$prodis = collect();
        }

        self::$cacheKey = $requestKey;

        return self::$prodis;
    }
}
