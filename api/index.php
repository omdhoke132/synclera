<?php

// Synclera entry point for Vercel (vercel-php runtime).
// Vercel functions have a read-only filesystem except /tmp, so the
// SQLite database and Laravel's writable storage are kept in /tmp.

$storagePath = '/tmp/storage';
$dbPath = '/tmp/database.sqlite';

foreach ([
    $storagePath . '/app/public',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/framework/views',
    $storagePath . '/logs',
] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

if (!file_exists($dbPath)) {
    touch($dbPath);
}

foreach ([
    'APP_STORAGE_PATH' => $storagePath,
    'DB_DATABASE' => $dbPath,
] as $key => $value) {
    $_SERVER[$key] = $value;
    $_ENV[$key] = $value;
    putenv($key . '=' . $value);
}

// First cold start on a fresh instance: create the tables and seed
// the demo data (admin / faculty / student accounts) once.
if (filesize($dbPath) === 0) {
    require __DIR__ . '/../vendor/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
}

require __DIR__ . '/../public/index.php';
