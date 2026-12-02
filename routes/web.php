<?php

use Illuminate\Support\Facades\Route;
// --- Controller Publik ---
use App\Http\Controllers\ProposalSubmissionController;
use App\Http\Controllers\StatusCheckController;
use App\Http\Controllers\RevisionController;
use App\Http\Controllers\LpjController;
use App\Http\Controllers\StatistikController;
// --- Controller Admin ---
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProposalController;
use App\Http\Controllers\Admin\LpjManagementController;
use App\Http\Controllers\Admin\ReportController;
use App\Models\Revisi;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ProfileController;

// --- TAMBAHAN YANG DIPERLUKAN ---
use App\Http\Controllers\Admin\MasterIndikatorController; // Perlu Anda buat
use App\Http\Controllers\Admin\ProposalPenilaianController; // Perlu Anda buat
// --- AKHIR TAMBAHAN ---


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

//================ RUTE PUBLIK ================//

// Halaman utama adalah halaman Statistik
Route::get('/', [StatistikController::class, 'index'])->name('home');

// Halaman form pengajuan proposal punya URL sendiri
Route::get('/ajukan-proposal', [ProposalSubmissionController::class, 'create'])->name('proposal.create');

// Rute pendukung
Route::post('/ajukan-proposal', [ProposalSubmissionController::class, 'store'])->name('proposal.store');
Route::get('/proposal-sukses', function () {
    $nomorTiket = session('nomor_tiket');
    if (!$nomorTiket) { return redirect()->route('home'); }
    return view('proposal.success', ['nomor_tiket' => $nomorTiket]);
})->name('proposal.success');

// Rute untuk Cek Status
Route::post('/cek-status', [StatusCheckController::class, 'checkStatus'])->name('status.check');
Route::get('/status/{proposal:nomor_tiket}', [StatusCheckController::class, 'show'])->name('status.show');

// Rute untuk Revisi dan LPJ
Route::post('/proposal/{proposal}/revisi', [RevisionController::class, 'store'])->name('revision.store');
Route::post('/proposal/{proposal}/lpj', [LpjController::class, 'store'])->name('lpj.store');


//================ RUTE ADMIN ================//
Route::prefix('admin')->name('admin.')->group(function () {
    
    Route::middleware('guest:admin')->controller(LoginController::class)->group(function () {
        Route::get('login', 'showLoginForm')->name('login');
        Route::post('login', 'login')->middleware('throttle:5,1');
    });

    // START: RUTE TERPROTEKSI (HARUS LOGIN)
    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // ROUTE LAPORAN
        Route::get('laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('laporan/export', [ReportController::class, 'export'])->name('reports.export');
        
        // Profil admin
        Route::view('profile', 'admin.profile')->name('profile');
        Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('profile/update', [ProfileController::class, 'update'])->name('profile.update');

        Route::controller(ProposalController::class)->prefix('proposals')->name('proposals.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{proposal}', 'show')->name('show');
            Route::get('/{proposal}/download', 'download')->name('download');
            Route::patch('/{proposal}', 'update')->name('update'); // Ini untuk update data (oleh Admin) & status (oleh Verifikator/Pim)
            Route::delete('/{proposal}', 'destroy')->name('destroy');
            
            // --- PERUBAHAN ---
            // Route::post('/{proposal}/indikator', 'simpanIndikator')->name('indikator.store');
            // ^ ROUTE DI ATAS DIHAPUS KARENA INI LOGIKA LAMA (input indikator per proposal)
        });

        // --- TAMBAHAN BARU (1): Route untuk Pimpinan menyimpan Nilai ---
        // Menggunakan controller terpisah agar rapi
        Route::controller(ProposalPenilaianController::class)->group(function () {
            Route::patch('/proposals/{proposal}/penilaian', 'update')->name('proposals.penilaian.update');
        });
        // --- AKHIR TAMBAHAN BARU (1) ---


        Route::get('/revisions/{revisi}/download', function(Revisi $revisi) {
            if (!Storage::exists($revisi->file_revisi)) { abort(404, 'File revisi tidak ditemukan.'); }
            return Storage::download($revisi->file_revisi);
        })->name('revisions.download');

        Route::controller(LpjManagementController::class)->prefix('lpj')->name('lpj.')->group(function() {
            Route::get('/', 'index')->name('index');
            Route::get('/{lpj}', 'show')->name('show');
            Route::get('/{lpj}/download', 'download')->name('download');
            Route::patch('/{lpj}', 'update')->name('update');
        });

        // =================================================================================
        // RUTE KHUSUS ADMIN PUSAT (ROLE: Pusat)
        // =================================================================================
        
        // Manajemen User (Sudah ada)
        Route::middleware(['role:Pusat'])->prefix('user-management')->name('user-management.')->group(function () { 
             Route::get('/', [UserManagementController::class, 'index'])->name('index');
             Route::get('/create', [UserManagementController::class, 'create'])->name('create');
             Route::post('/', [UserManagementController::class, 'store'])->name('store');
             Route::get('/{admin}/edit', [UserManagementController::class, 'edit'])->name('edit');
             Route::put('/{admin}', [UserManagementController::class, 'update'])->name('update');
             Route::post('/{id}/toggle-active', [UserManagementController::class, 'toggleActive'])->name('toggleActive');
             Route::post('/{id}/change-role', [UserManagementController::class, 'changeRole'])->name('changeRole');
        });

        // --- TAMBAHAN BARU (2): Route untuk Admin Pusat mengatur Master Indikator ---
        // Ini adalah halaman CRUD baru (index, create, store, edit, update, destroy)
        Route::middleware(['role:Pusat'])->prefix('master-indikator')->name('master-indikator.')->group(function () {
            Route::get('/', [MasterIndikatorController::class, 'index'])->name('index');
            Route::get('/create', [MasterIndikatorController::class, 'create'])->name('create');
            Route::post('/', [MasterIndikatorController::class, 'store'])->name('store');
            Route::get('/{indikator}/edit', [MasterIndikatorController::class, 'edit'])->name('edit');
            Route::put('/{indikator}', [MasterIndikatorController::class, 'update'])->name('update');
            Route::delete('/{indikator}', [MasterIndikatorController::class, 'destroy'])->name('destroy');
            
        });
        // --- AKHIR TAMBAHAN BARU (2) ---

    });
    // END: RUTE TERPROTEKSI
});
