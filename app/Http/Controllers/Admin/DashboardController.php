<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lpj;
use App\Models\Proposal;
use App\Models\Admin; 
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection; // Import Collection

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard admin dengan statistik yang disesuaikan berdasarkan peran.
     */
    public function index()
    {
        /** @var \App\Models\Admin $admin */ 
        $admin = Auth::guard('admin')->user();
        
        $summary = [];
        $additionalStats = [];
        $chartData = null;
        $recentActivities = null;
        $tugasMendesak = null;
        $regionalStats = null;

        // Mendapatkan waktu saat ini sesuai timezone aplikasi
        $now = Carbon::now();

        // ------------------------------------------------------------------
        // Logika ringkasan tugas utama berdasarkan peran
        // ------------------------------------------------------------------
        if ($admin->role == 'Pusat') {
            $summary['count'] = Proposal::whereNull('subdit')->count();
            $summary['action'] = 'menunggu penugasan';
        }
        elseif ($admin->role == 'Verifikator') {
            $summary['count'] = Proposal::where('subdit', $admin->subdit)
                                             ->where('status_verifikasi', 'Menunggu')->count();
            $summary['action'] = 'menunggu verifikasi di subdit Anda';
        }
        elseif ($admin->role == 'Pimpinan') {
            $summary['count'] = Proposal::where('status_verifikasi', 'Lengkap')
                                             ->where('status_seleksi', 'Menunggu')->count();
            $summary['action'] = 'menunggu keputusan seleksi';
        }
        elseif ($admin->role == 'Provinsi') {
            $summary['count'] = Proposal::whereHas('pengusul', function ($query) use ($admin) {
                $query->where('provinsi', $admin->provinsi);
            })->count();
            $summary['action'] = 'proposal di wilayah Anda';
        }

        // ------------------------------------------------------------------
        // Ambil statistik tambahan untuk Admin Pusat & Pimpinan
        // ------------------------------------------------------------------
        if (in_array($admin->role, ['Pusat', 'Pimpinan'])) {
            $additionalStats['menunggu_verifikasi'] = Proposal::where('status_verifikasi', 'Menunggu')->count();
            $additionalStats['menunggu_seleksi'] = Proposal::where('status_verifikasi', 'Lengkap')->where('status_seleksi', 'Menunggu')->count();
            $additionalStats['lpj_menunggu'] = Lpj::where('status_verifikasi', 'Menunggu')->count();

            // Data untuk chart (7 hari terakhir)
            $proposalsByDay = Proposal::select(DB::raw('DATE(tanggal_pengajuan) as date'), DB::raw('count(*) as count'))
                ->where('tanggal_pengajuan', '>=', $now->copy()->subDays(7)->startOfDay())
                ->groupBy('date')->orderBy('date', 'ASC')->pluck('count', 'date');

            $labels = [];
            $data = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = $now->copy()->subDays($i)->format('Y-m-d');
                $labels[] = Carbon::parse($date)->translatedFormat('d M');
                $data[] = $proposalsByDay->get($date, 0);
            }

            $chartData = ['labels' => $labels, 'data' => $data];
            $recentActivities = Proposal::with('pengusul')->orderBy('updated_at', 'desc')->take(5)->get();
        }

        // ------------------------------------------------------------------
        // Logika statistik untuk Verifikator
        // ------------------------------------------------------------------
        if ($admin->role == 'Verifikator') {
            // Kinerja mingguan: proposal yang status verifikasinya sudah berubah (bukan lagi 'Menunggu')
            $proposalsVerified = Proposal::where('updated_at', '>=', $now->copy()->subDays(7)->startOfDay())
                                             ->where('subdit', $admin->subdit) // Filter berdasarkan subdit admin
                                             ->where('status_verifikasi', '!=', 'Menunggu')
                                             ->count();
            $additionalStats['kinerja_mingguan'] = $proposalsVerified;
            $additionalStats['avg_waktu_verifikasi'] = 'N/A'; // Placeholder
            
            // Tugas mendesak (paling lama menunggu)
            $tugasMendesak = Proposal::with('pengusul')
                                             ->where('status_verifikasi', 'Menunggu')
                                             ->where('subdit', $admin->subdit)
                                             ->orderBy('tanggal_pengajuan', 'asc')->take(3)->get();
        }

        // ------------------------------------------------------------------
        // Logika statistik untuk Admin Provinsi
        // ------------------------------------------------------------------
        if ($admin->role == 'Provinsi') {
            $proposalsInProvince = Proposal::whereHas('pengusul', function ($query) use ($admin) {
                $query->where('provinsi', $admin->provinsi);
            })->with('pengusul')->get();

            // Gunakan array default agar aman saat indexing
            $defaultStatusCounts = ['Menunggu' => 0, 'Lengkap' => 0, 'Tidak Lengkap' => 0]; 
            
            // Hitung status verifikasi. Gunakan ->map->count()->all() untuk hasil array yang aman.
            // Baris 114 yang dipermasalahkan:
            /** @var Collection $verifCollection */
            $verifCollection = $proposalsInProvince->groupBy('status_verifikasi')->map->count();
            $verifCounts = $verifCollection->all(); // Menggunakan all() untuk menghindari potential error toArray()
            
            // Baris 115:
            $statusCounts = array_merge($defaultStatusCounts, $verifCounts);

            // Tambahkan hitungan status seleksi final
            $statusCounts['Lolos'] = $proposalsInProvince->where('status_seleksi', 'Lolos')->count();
            $statusCounts['Tidak Lolos'] = $proposalsInProvince->where('status_seleksi', 'Tidak Lolos')->count();

            $regionalStats['status_chart_data'] = [
                'labels' => ['Menunggu Verifikasi', 'Lengkap', 'Tidak Lengkap', 'Lolos', 'Tidak Lolos'],
                'data' => [
                    $statusCounts['Menunggu'] ?? 0,
                    $statusCounts['Lengkap'] ?? 0,
                    $statusCounts['Tidak Lengkap'] ?? 0,
                    $statusCounts['Lolos'] ?? 0,
                    $statusCounts['Tidak Lolos'] ?? 0,
                ]
            ];

            // Proposal berdasarkan kota/kabupaten
            $regionalStats['proposals_by_city'] = $proposalsInProvince->groupBy('pengusul.kota')->map(function ($proposals) {
                return count($proposals);
            });
        }

        return view('admin.dashboard', compact('summary', 'additionalStats', 'chartData', 'recentActivities', 'tugasMendesak', 'regionalStats'));
    }
}