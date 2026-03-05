<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Get karyawan user
$karyawan = App\Models\User::where('role', 'karyawan')->first();

if (!$karyawan) {
    echo "Karyawan user not found!\n";
    exit;
}

// Create sample absen data
$absenData = [
    // Today - on time
    [
        'user_id' => $karyawan->id,
        'tanggal' => date('Y-m-d'),
        'jam_masuk' => '07:00:00',
        'jam_pulang' => '16:00:00',
    ],
    // Yesterday - late
    [
        'user_id' => $karyawan->id,
        'tanggal' => date('Y-m-d', strtotime('-1 day')),
        'jam_masuk' => '08:00:00',
        'jam_pulang' => '17:00:00',
    ],
    // 2 days ago - on time
    [
        'user_id' => $karyawan->id,
        'tanggal' => date('Y-m-d', strtotime('-2 days')),
        'jam_masuk' => '07:30:00',
        'jam_pulang' => null, // No jam pulang
    ],
    // 3 days ago - absent
    [
        'user_id' => $karyawan->id,
        'tanggal' => date('Y-m-d', strtotime('-3 days')),
        'jam_masuk' => null,
        'jam_pulang' => null,
    ],
    // 4 days ago - on time
    [
        'user_id' => $karyawan->id,
        'tanggal' => date('Y-m-d', strtotime('-4 days')),
        'jam_masuk' => '07:15:00',
        'jam_pulang' => '16:30:00',
    ],
    // 5 days ago - late
    [
        'user_id' => $karyawan->id,
        'tanggal' => date('Y-m-d', strtotime('-5 days')),
        'jam_masuk' => '09:00:00',
        'jam_pulang' => '18:00:00',
    ],
];

foreach ($absenData as $data) {
    App\Models\Absen::create($data);
    echo "Created absen for {$data['tanggal']}\n";
}

echo "\nDone! Created " . count($absenData) . " sample absen records.\n";
echo "You can now test the filter and export functionality.\n";
