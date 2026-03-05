<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Create or Update Admin User
$admin = App\Models\User::updateOrCreate(
    ['email' => 'admin@example.com'],
    [
        'name' => 'Admin',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]
);

echo "Admin user: " . $admin->email . " (role: " . $admin->role . ")\n";

// Create or Update Karyawan User
$karyawan = App\Models\User::updateOrCreate(
    ['email' => 'karyawan@example.com'],
    [
        'name' => 'Karyawan',
        'password' => bcrypt('password'),
        'role' => 'karyawan'
    ]
);

echo "Karyawan user: " . $karyawan->email . " (role: " . $karyawan->role . ")\n";

echo "\nDone! You can now login with:\n";
echo "Admin: admin@example.com / password\n";
echo "Karyawan: karyawan@example.com / password\n";
