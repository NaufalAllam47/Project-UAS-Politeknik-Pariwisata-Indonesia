<?php

$s3Env = static function (string $key) {
    $clean = static function ($value): ?string {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        if (strlen($value) >= 2) {
            $first = $value[0];
            $last = $value[strlen($value) - 1];

            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }

        return $value === '' ? null : $value;
    };

    // Utamakan nama S3_* (tidak bentrok dengan env bawaan platform/Vercel),
    // lalu fallback ke AWS_* untuk kompatibilitas.
    $value = $clean(env($key));

    if ($value !== null) {
        return $value;
    }

    if (str_starts_with($key, 'S3_')) {
        return $clean(env('AWS_' . substr($key, 3)));
    }

    return null;
};

$s3Bool = static function ($value, bool $default = false): bool {
    if ($value === null || $value === '') {
        return $default;
    }

    if (is_bool($value)) {
        return $value;
    }

    $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

    return $parsed ?? $default;
};

$s3KeyId = $s3Env('S3_ACCESS_KEY_ID');
$s3Secret = $s3Env('S3_SECRET_ACCESS_KEY');
$s3Url = $s3Env('S3_URL');
$s3Url = $s3Url !== null ? rtrim($s3Url, '/') : null;
$s3Bucket = $s3Env('S3_BUCKET');
$s3Endpoint = $s3Env('S3_ENDPOINT');
$s3Endpoint = $s3Endpoint !== null ? rtrim($s3Endpoint, '/') : null;
$s3Region = $s3Env('S3_DEFAULT_REGION') ?: 'ap-southeast-1';
$s3PathStyle = $s3Bool($s3Env('S3_USE_PATH_STYLE_ENDPOINT'), false);

$s3Verify = $s3Env('S3_VERIFY_SSL');
if ($s3Verify === null) {
    $s3Verify = true;
} elseif (filter_var($s3Verify, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) !== null) {
    $s3Verify = $s3Bool($s3Verify, true);
} elseif (! is_file($s3Verify)) {
    // Path CA lokal tidak tersedia di server (mis. Vercel): pakai CA bawaan sistem.
    $s3Verify = true;
}

// URL publik Supabase Storage memuat nama bucket, jadi gunakan bucket tersebut
// agar URL yang dihasilkan selalu cocok dengan lokasi berkas yang diunggah.
if (is_string($s3Url) && preg_match('#^https?://[^/]+/storage/v1/object/public/([^/?]+)#', $s3Url, $matches)) {
    $s3Bucket = rawurldecode($matches[1]);
}

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => $s3KeyId,
            'secret' => $s3Secret,
            'region' => $s3Region,
            'bucket' => $s3Bucket,
            'url' => $s3Url,
            'endpoint' => $s3Endpoint,
            'use_path_style_endpoint' => $s3PathStyle,
            'http' => [
                'verify' => $s3Verify,
            ],
            'throw' => true,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
