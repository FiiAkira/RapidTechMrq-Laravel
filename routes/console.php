<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Buat atau perbarui akun admin galeri:  php artisan admin:buat
Artisan::command('admin:buat', function () {
    $nama = $this->ask('Nama admin');
    $email = $this->ask('Email admin');
    $password = $this->secret('Password (minimal 8 karakter)');

    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 8) {
        $this->error('Email tidak valid atau password kurang dari 8 karakter.');

        return 1;
    }

    $user = \App\Models\User::updateOrCreate(
        ['email' => $email],
        ['name' => $nama ?: 'Admin', 'password' => $password],
    );

    $this->info(($user->wasRecentlyCreated ? 'Akun admin dibuat: ' : 'Password admin diperbarui: ').$email);
    $this->line('Login di: '.url('/admin/login'));

    return 0;
})->purpose('Buat atau perbarui akun admin galeri RapidTech');

// Cek teks website yang belum punya terjemahan English:  php artisan bahasa:cek
// Membuka halaman /en, /en/galeri, dan satu postingan galeri, lalu mencatat teks yang tidak ada di lang/en.json.
Artisan::command('bahasa:cek', function () {
    $hilang = [];
    app('translator')->handleMissingKeysUsing(function ($key, $replace, $locale) use (&$hilang) {
        if ($locale === 'en') {
            $hilang[$key] = true;
        }

        return $key;
    });

    $halaman = ['/en', '/en/galeri'];
    try {
        if ($post = \App\Models\Post::tampil()->latest()->first()) {
            $halaman[] = '/en/galeri/'.$post->slug;
        }
    } catch (\Throwable) {
        // Database belum siap: cukup cek beranda dan galeri.
    }

    $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
    foreach ($halaman as $url) {
        $respons = $kernel->handle(\Illuminate\Http\Request::create($url));
        $this->line(($respons->getStatusCode() === 200 ? '<info>OK</info>  ' : '<error>'.$respons->getStatusCode().'</error> ').$url);
    }

    // Nama layanan dipakai di galeri walau belum ada postingannya.
    app()->setLocale('en');
    foreach (\App\Models\Post::LAYANAN as $layanan) {
        __($layanan);
    }

    if (! $hilang) {
        $this->info('Semua teks sudah punya terjemahan English.');

        return 0;
    }

    $this->warn(count($hilang).' teks belum diterjemahkan. Tambahkan ke lang/en.json:');
    foreach (array_keys($hilang) as $teks) {
        $this->line('  "'.$teks.'": "",');
    }

    return 1;
})->purpose('Cek teks website yang belum punya terjemahan English');
