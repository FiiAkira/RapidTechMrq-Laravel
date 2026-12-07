<?php

/**
 * Vercel Serverless Entry Point for Laravel
 */

// Force Environment Variables langsung ke Runtime PHP Vercel
$envVars = [
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    // APP_KEY sengaja TIDAK ditulis di sini. Isi lewat Environment Variables di dashboard Vercel.
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'CACHE_STORE' => 'array',
    'CACHE_DRIVER' => 'array',
    'SESSION_DRIVER' => 'cookie',
    'QUEUE_CONNECTION' => 'sync',
    'LOG_CHANNEL' => 'stderr',
    'BROADCAST_CONNECTION' => 'log',
    'MAIL_MAILER' => 'log',
];

foreach ($envVars as $key => $value) {
    putenv("{$key}={$value}");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

// Arahkan storage path ke /tmp
putenv('APP_STORAGE=/tmp/storage');
$_ENV['APP_STORAGE'] = '/tmp/storage';
$_SERVER['APP_STORAGE'] = '/tmp/storage';

// Buat direktori penyimpanan di /tmp
$tmpDirs = [
    '/tmp/storage/app/public',
    '/tmp/storage/bootstrap/cache',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/testing',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];

foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Symlink storage/app/public -> public/storage jika belum ada
if (!file_exists(__DIR__ . '/../public/storage')) {
    @symlink('/tmp/storage/app/public', __DIR__ . '/../public/storage');
}

require __DIR__ . '/../public/index.php';