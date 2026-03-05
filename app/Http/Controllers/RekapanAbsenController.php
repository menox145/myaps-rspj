<?php

namespace App\Http\Controllers;

use App\Models\Absen;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RekapanAbsenController extends Controller
{
    // Batas jam masuk untuk terlambat (dari config)
    private function getJamMasukBatas()
    {
        return config('absen.jam_masuk_batas', '07:30:00');
    }
    /**
     * Display rekapan absen for admin (all users)
     */
    public function index(Request $request)
    {
        $query = Absen::with('user')->orderBy('tanggal', 'desc');

        // Filter by date range
        if ($request->has('tanggal_mulai') && $request->tanggal_mulai) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->has('tanggal_akhir') && $request->tanggal_akhir) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        // Filter by user (karyawan)
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $rekapan = $query->get();

        // Get jam masuk batas from config
        $jamMasukBatas = $this->getJamMasukBatas();

        // Get all karyawan for filter dropdown
        $karyawans = User::where('role', 'karyawan')->orderBy('name')->get();

        return view('absen.rekapan', compact('rekapan', 'karyawans', 'jamMasukBatas'));
    }

    /**
     * Display rekapan absen for karyawan (own attendance)
     */
    public function myRekapan(Request $request)
    {
        $query = Absen::where('user_id', auth()->user()->id)
            ->orderBy('tanggal', 'desc');

        // Filter by date range
        if ($request->has('tanggal_mulai') && $request->tanggal_mulai) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->has('tanggal_akhir') && $request->tanggal_akhir) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $rekapan = $query->get();

        // Get jam masuk batas from config
        $jamMasukBatas = $this->getJamMasukBatas();

        // Calculate statistics
        $totalHari = $rekapan->count();
        $hadir = $rekapan->whereNotNull('jam_masuk')->count();
        $terlambat = $rekapan->filter(function ($item) {
            return $item->jam_masuk && $item->jam_masuk > $this->getJamMasukBatas();
        })->count();
        $tanpaPulang = $rekapan->whereNull('jam_pulang')->count();

        return view('absen.my-rekapan', compact('rekapan', 'totalHari', 'hadir', 'terlambat', 'tanpaPulang', 'jamMasukBatas'));
    }

    /**
     * Export rekapan absen to CSV
     */
    public function export(Request $request)
    {
        $query = Absen::with('user');

        // Apply same filters as index
        if ($request->has('tanggal_mulai') && $request->tanggal_mulai) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->has('tanggal_akhir') && $request->tanggal_akhir) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $rekapan = $query->orderBy('tanggal', 'desc')->get();

        $filename = 'rekapan_absen_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($rekapan) {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, ['No', 'Nama Karyawan', 'Tanggal', 'Jam Masuk', 'Jam Pulang', 'Status', 'Keterangan']);

            $no = 1;
            foreach ($rekapan as $item) {
                $status = $item->jam_masuk ? 'Hadir' : 'Tidak Hadir';
                $keterangan = '';

                if ($item->jam_masuk && $item->jam_masuk > $this->getJamMasukBatas()) {
                    $keterangan = 'Terlambat';
                }
                if (!$item->jam_pulang) {
                    $keterangan = $keterangan ? $keterangan . ', Tidak Absen Pulang' : 'Tidak Absen Pulang';
                }

                fputcsv($file, [
                    $no++,
                    $item->user->name,
                    Carbon::parse($item->tanggal)->format('d-m-Y'),
                    $item->jam_masuk ?? '-',
                    $item->jam_pulang ?? '-',
                    $status,
                    $keterangan
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export own attendance to CSV (for karyawan)
     */
    public function exportMyRekapan(Request $request)
    {
        $query = Absen::where('user_id', auth()->user()->id);

        if ($request->has('tanggal_mulai') && $request->tanggal_mulai) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->has('tanggal_akhir') && $request->tanggal_akhir) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $rekapan = $query->orderBy('tanggal', 'desc')->get();

        $filename = 'rekap_absen_saya_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($rekapan) {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, ['No', 'Tanggal', 'Jam Masuk', 'Jam Pulang', 'Status', 'Keterangan']);

            $no = 1;
            foreach ($rekapan as $item) {
                $status = $item->jam_masuk ? 'Hadir' : 'Tidak Hadir';
                $keterangan = '';

                if ($item->jam_masuk && $item->jam_masuk > $this->getJamMasukBatas()) {
                    $keterangan = 'Terlambat';
                }
                if (!$item->jam_pulang) {
                    $keterangan = $keterangan ? $keterangan . ', Tidak Absen Pulang' : 'Tidak Absen Pulang';
                }

                fputcsv($file, [
                    $no++,
                    Carbon::parse($item->tanggal)->format('d-m-Y'),
                    $item->jam_masuk ?? '-',
                    $item->jam_pulang ?? '-',
                    $status,
                    $keterangan
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
