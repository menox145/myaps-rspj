<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absen;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


class AbsenController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        // $today = Carbon::parse('2026-02-23')->toDateString();

        $todayAbsen = Absen::where('user_id', auth()->user()->id)
            ->whereDate('tanggal', $today)
            ->first();

        $riwayat = Absen::where('user_id', auth()->user()->id)
            ->latest()
            ->get();

        return view('absen.index', compact('todayAbsen', 'riwayat'));
    }
    public function absenMasuk(Request $request)
    {


        $today = Carbon::today();
        // $today = Carbon::parse('2026-02-23')->toDateString();

        // CEK SUDAH ABSEN ATAU BELUM
        $cek = Absen::where('user_id', auth()->user()->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($cek) {
            return back()->with('error', 'Kamu sudah absen hari ini!');
        }

        // ==========================
        // VALIDASI RADIUS DIMULAI
        // ==========================

        // Titik kantor (ganti sesuai lokasi kamu)
        $officeLat = -6.17316773928574;
        $officeLon = 106.87586636348799;
        // $officeLat = -0.0263;
        // $officeLon = 109.3425;
        $radius = 100; // radius dalam meter

        $userLat = $request->latitude;
        $userLon = $request->longitude;

        // kalau GPS gagal kirim
        if (!$userLat || !$userLon) {
            return back()->with('error', 'Lokasi tidak ditemukan!');
        }

        $distance = $this->calculateDistance($officeLat, $officeLon, $userLat, $userLon);


        if ($distance > $radius) {
            return back()->with('error', 'Kamu berada di luar radius absensi!');
        }

        // ==========================
        // JIKA LOLOS RADIUS
        // ==========================

        Absen::create([
            'user_id' => auth()->user()->id,
            'tanggal' => $today,
            'jam_masuk' => Carbon::now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Absen masuk berhasil!');
    }


    public function absenPulang()
    {
        $today = Carbon::today();
        // $today = Carbon::parse('2026-02-23')->toDateString();

        $absen = Absen::where('user_id', auth()->user()->id)
            ->where('tanggal', $today)
            ->first();

        if (!$absen) {
            return back()->with('error', 'Kamu belum absen masuk!');
        }

        if ($absen->jam_pulang) {
            return back()->with('error', 'Kamu sudah absen pulang!');
        }

        $absen->update([
            'jam_pulang' => Carbon::now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Absen pulang berhasil!');
    }
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
