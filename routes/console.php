<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('make:admin {email}', function (string $email) {
    $user = \App\Models\User::where('email', $email)->first();
    if (!$user) {
        $this->error("User dengan email {$email} tidak ditemukan.");
        return 1;
    }
    $user->update(['role' => 'admin']);
    $this->info("User {$user->name} ({$email}) berhasil diubah menjadi role admin!");
})->purpose('Ubah role user yang ada menjadi admin');

Artisan::command('make:user {email}', function (string $email) {
    $user = \App\Models\User::where('email', $email)->first();
    if (!$user) {
        $this->error("User dengan email {$email} tidak ditemukan.");
        return 1;
    }
    $user->update(['role' => 'user']);
    $this->info("User {$user->name} ({$email}) berhasil diubah kembali menjadi role user biasa!");
})->purpose('Ubah role akun menjadi user biasa');

Artisan::command('create:admin {name=Admin} {email=admin@sipruba.com} {password=admin123}', function (string $name, string $email, string $password) {
    $user = \App\Models\User::updateOrCreate(
        ['email' => $email],
        [
            'name' => $name,
            'password' => bcrypt($password),
            'role' => 'admin',
        ]
    );
    $this->info("Akun admin berhasil dibuat / diperbarui!");
    $this->line("Email   : {$email}");
    $this->line("Password: {$password}");
})->purpose('Buat atau perbarui akun admin baru');
