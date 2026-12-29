<?php

namespace App\Support;

use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Cache daftar tabel per request agar pemeriksaan ketersediaan tabel
 * tidak menembak database berulang kali (penting untuk latensi jaringan).
 */
class SchemaCache
{
    /**
     * @var array<string, list<string>|null>
     */
    protected static array $tables = [];

    protected static ?int $requestKey = null;

    protected static ?int $appKey = null;

    public static function hasTable(string $table): bool
    {
        $requestKey = spl_object_id(request());
        $appKey = spl_object_id(app());

        if (self::$requestKey !== $requestKey || self::$appKey !== $appKey) {
            self::$requestKey = $requestKey;
            self::$appKey = $appKey;
            self::$tables = [];
        }

        $schema = Schema::getConnection();
        $connectionName = $schema->getName();

        if (! array_key_exists($connectionName, self::$tables)) {
            try {
                $targetSchema = $schema->getDriverName() === 'pgsql' ? 'public' : null;
                self::$tables[$connectionName] = Schema::getTableListing($targetSchema, false);
            } catch (Throwable $e) {
                report($e);
                self::$tables[$connectionName] = null;
            }
        }

        $tables = self::$tables[$connectionName];

        if ($tables === null) {
            try {
                return Schema::hasTable($table);
            } catch (Throwable $e) {
                report($e);

                return false;
            }
        }

        return in_array($table, $tables, true);
    }

    public static function flush(): void
    {
        self::$tables = [];
        self::$requestKey = null;
        self::$appKey = null;
    }
}
