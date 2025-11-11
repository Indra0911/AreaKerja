2222222222222222<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Auth Controllers
use App\Http\Controllers\Publik\TipsKerjaController;
use App\Http\Controllers\SuperAdmin\ProfilController;
use App\Http\Controllers\Finance\PaketHargaController;
use App\Http\Controllers\SuperAdmin\AccountController;
use App\Http\Controllers\Publik\Pelamar\HomeController;
use App\Http\Controllers\SuperAdmin\AkunBekuController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\GantiSandiController;
use App\Http\Controllers\SuperAdmin\SocialLinkController;

// SuperAdmin Controllers
use App\Http\Controllers\SuperAdmin\Finance\RiwayatController;
use App\Http\Controllers\Perusahaan\PerusahaanProfilController;
use App\Http\Controllers\Superadmin\Datapelamar\CalonController;
use App\Http\Controllers\Perusahaan\PerusahaanLowonganController;
use App\Http\Controllers\SuperAdmin\DataPelamar\KandidatController;
use App\Http\Controllers\SuperAdmin\DataPerusahaan\TalentController;
use App\Http\Controllers\SuperAdmin\DataPerusahaan\RecruitController;
use App\Http\Controllers\Superadmin\Datapelamar\NonKandidatController;
use App\Http\Controllers\SuperAdmin\DataPerusahaan\LowonganController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\SuperAdmin\DataPerusahaan\PerusahaanController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Auth\Admin\LoginController as AdminLoginController;

// Admin Controllers
use App\Http\Controllers\Auth\Publik\LoginController as PublikLoginController;
use App\Http\Controllers\Admin\TipsKerjaController as AdminTipsKerjaController;
use App\Http\Controllers\Auth\Finance\LoginController as FinanceLoginController;
use App\Http\Controllers\SuperAdmin\EventController as SuperAdminEventController;
use App\Http\Controllers\Auth\Admin\RegisterController as AdminRegisterController;
use App\Http\Controllers\Auth\Publik\RegisterController as PublikRegisterController;
use App\Http\Controllers\Admin\Pelamar\KandidatController as AdminKandidatController;
use App\Http\Controllers\Auth\Finance\RegisterController as FinanceRegisterController;
use App\Http\Controllers\Auth\SuperAdmin\LoginController as SuperAdminLoginController;
use App\Http\Controllers\Auth\Publik\ResetSandiController as PublikResetSandiController;
use App\Http\Controllers\SuperAdmin\TipsKerjaController as SuperAdminTipsKerjaController;
use App\Http\Controllers\Admin\Pelamar\NonKandidatController as AdminNonKandidatController;
use App\Http\Controllers\Auth\SuperAdmin\RegisterController as SuperAdminRegisterController;
use App\Http\Controllers\Admin\Pelamar\CalonKandidatController as AdminCalonKandidatController;



// Finance Controller
use App\Http\Controllers\SuperAdmin\Finance\PaketHargaController as SuperAdminPaketHargaController;

// Perusahaan Controller
use App\Http\Controllers\Perusahaan\TopUpKoinController;

// Public Controllers
use App\Http\Controllers\Admin\DataPerusahaan\Perusahaan\LowonganController as AdminLowonganController;
use App\Http\Controllers\Admin\DataPerusahaan\Perusahaan\PerusahaanController as AdminPerusahaanController;
use App\Http\Controllers\Admin\DataPerusahaan\TalentHunter\TalentHunterController as AdminTalentHunterController;





/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/



// =====================
// Auth Routes
// =====================

// ---------------------
// Publik Auth
// ---------------------
Route::prefix('publik')->name('publik.')->group(function () {
    // Register Pelamar
    Route::get('/register', [PublikRegisterController::class, 'showPelamarForm'])->name('register.pelamar');
    Route::post('/register', [PublikRegisterController::class, 'registerPelamar'])->name('register.pelamar.submit');
    
    // Register Perusahaan
    Route::get('/register/perusahaan', [PublikRegisterController::class, 'showPerusahaanForm'])->name('register.perusahaan');
    Route::post('/register/perusahaan', [PublikRegisterController::class, 'registerPerusahaan'])->name('register.perusahaan.submit');
    
    // Login
    Route::get('/login', [PublikLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [PublikLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [PublikLoginController::class, 'logout'])->name('logout');
    
    // Lupa Sandi
    Route::view('/lupa-sandi/sandi', 'auth.publik.lupa-sandi.sandi')->name('lupa.sandi');
    Route::view('/lupa-sandi/verifikasi', 'auth.publik.lupa-sandi.verifikasi')->name('lupa-sandi.verifikasi');
    Route::view('/lupa-sandi/reset', 'auth.publik.lupa-sandi.reset')->name('lupa-sandi.reset');
});

// ---------------------
// Admin Auth
// ---------------------
Route::prefix('admin')->name('admin.')->group(function () {
    // Register
    Route::get('/register', [AdminRegisterController::class, 'showAdminForm'])->name('register');
    Route::post('/register', [AdminRegisterController::class, 'registerAdmin'])->name('register.submit');
    
    // Login
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
});

// ---------------------
// Super Admin Auth
// ---------------------
Route::prefix('superadmin')->name('superadmin.')->group(function () {
    // Register
    Route::get('/register', [SuperAdminRegisterController::class, 'showSuperAdminForm'])->name('register');
    Route::post('/register', [SuperAdminRegisterController::class, 'registerSuperAdmin'])->name('register.submit');
    
    // Login
    Route::get('/login', [SuperAdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [SuperAdminLoginController::class, 'login'])->name('login.submit');
    
    // Forgot Password
    Route::get('/forgot-password', function () {
        return view('auth.superadmin.forgot.email');
    })->name('forgot.email');
    
    Route::get('/forgot-password/verifikasi', function () {
        return view('auth.superadmin.forgot.verifikasi');
    })->name('forgot.verifikasi');
    
    Route::get('/forgot-password/riset', function () {
        return view('auth.superadmin.forgot.riset');
    })->name('forgot.riset');
    
    // Logout (protected)
    Route::middleware(['auth', 'role:superadmin'])->post('/logout', [SuperAdminLoginController::class, 'logout'])->name('logout');
});

// ---------------------
// Finance Auth
// ---------------------
Route::prefix('finance')->name('finance.')->group(function () {
    // Register
    Route::get('/register', [FinanceRegisterController::class, 'showAdminForm'])->name('register');
    Route::post('/register', [FinanceRegisterController::class, 'registerFinance'])->name('register.submit');
    
    // Login
    Route::get('/login', [FinanceLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [FinanceLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [FinanceLoginController::class, 'logout'])->name('logout');
    
    // Lupa Kata Sandi
    Route::view('/forget', 'auth.finance.forget.sandi')->name('forget');
    Route::view('/forget/verifikasi', 'auth.finance.forget.verifikasi')->name('forget.verifikasi');
    Route::view('/forget/reset', 'auth.finance.forget.reset')->name('forget.reset');
});

// =====================
// Protected Routes
// =====================

// =====================
// Public Routes
// =====================
Route::prefix('/')->name('publik.')->group(function () {
    // Redirect root ke home
    Route::get('/', fn() => redirect()->route('publik.home'));
    // Home
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    // Kandidat
    Route::get('/kandidat', [HomeController::class, 'kandidat'])->name('kandidat.index');
    // Tips (umum)
    Route::get('/tips', [HomeController::class, 'tips'])->name('tips.index');
    // Tips Kerja
    Route::get('/tips/kerja', [TipsKerjaController::class, 'tipsKerja'])->name('tips.tipsKerja');

    Route::get('/tips/kerja/{id}', [TipsKerjaController::class, 'show'])->name('tips.show');
    // Top News
    Route::get('/tips/topnews', [TipsKerjaController::class, 'topnews'])->name('tips.topnews');
    // Bantuan / FAQ
    Route::get('/bantuan-faq', [HomeController::class, 'bantuanFaq'])->name('bantuan-FAQ.index');
    // Hunter
    Route::get('/hunter', [HomeController::class, 'hunter'])->name('hunter.index');
    // Pasang Lamaran
    Route::get('/pasang-lamaran', [HomeController::class, 'pasangLowongan'])->name('pasang-lamaran.index');
});

// Profil Pelamar
Route::prefix('profil')->name('profil.')->group(function () {
    Route::view('/', 'profil.show')->name('show');
    Route::view('/alamat', 'profil.alamat')->name('alamat');
    Route::view('/pelamar', 'profil.pelamar')->name('pelamar');
    Route::view('/transprofil', 'profil.transprofil')->name('transprofil');
});

// Lowongan Tersimpan
Route::get('/savelowongan/tersimpan', function () {
    return view('publik.savelowongan.tersimpan');
})->name('publik.savelowongan.tersimpan');

Route::get('/savelowongan/lainnya', function () {
    return view('publik.savelowongan.lainnya');
})->name('publik.savelowongan.lainnya');

// ---------------------
// Pelamar Routes
// ---------------------
Route::middleware(['auth', 'role:pelamar'])->name('pelamar.')->group(function () {
    
});





 



// ---------------------
// Finance Routes
// ---------------------
Route::middleware(['auth', 'role:finance'])->prefix('finance')->name('finance.')->group(function () {
    // Dashboard
    Route::get('/dashboard', fn() => view('finance.dashboard'))->name('dashboard');
    
    // Paket Harga
    Route::get('/paketharga', [PaketHargaController::class,'index'])->name('paketharga.index');
    Route::put('/paketharga/update/koin', [PaketHargaController::class,'updateKoin'])->name('paketharga.updateKoin');
    Route::put('/paketharga/update/pembayaran', [PaketHargaController::class,'updatePembayaran'])->name('paketharga.updatePembayaran');
    
    // Omset
    Route::get('/omset', fn() => view('finance.omset.index'))->name('omset.index');
    
    // Catatan Transaksi
    Route::get('/note-trans/koin-tunai', fn() => view('finance.note-trans.koin-tunai'))->name('note-trans.koin-tunai');
    Route::get('/note-trans/riwayat-koin', fn() => view('finance.note-trans.riwayat-koin'))->name('note-trans.riwayat-koin');
    Route::get('/note-trans/riwayat-tunai', fn() => view('finance.note-trans.riwayat-tunai'))->name('note-trans.riwayat-tunai');
    
    // Laporan Transaksi
    Route::get('/laporan-trans', fn() => view('finance.laporan-trans.report'))->name('laporan-trans.report');
    Route::get('/laporan-trans/show', fn() => view('finance.laporan-trans.show'))->name('laporan-trans.show');
});






// ---------------------
// Admin Routes
// ---------------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::view('/', 'admin.dashboard')->name('dashboard');
    
    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [AdminProfileController::class, 'index'])->name('index');
        Route::get('/edit/{id}', [AdminProfileController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [AdminProfileController::class, 'update'])->name('update');
    });
    
    // Pelamar
    Route::prefix('pelamar')->name('pelamar.')->group(function () {
        Route::get('/kandidat', [AdminKandidatController::class, 'index'])->name('kandidat.index');
        Route::get('/kandidat/detail/{id}', [AdminKandidatController::class, 'show'])->name('kandidat.show');
        Route::post('/kandidat/{id}/bekukan', [AdminKandidatController::class, 'bekukan'])->name('kandidat.bekukan');
        Route::get('/nonkandidat', [AdminNonKandidatController::class, 'index'])->name('nonkandidat');
        Route::get('/nonkandidat/detail/{id}', [AdminNonKandidatController::class,'show'])->name('nonkandidat.show');
        Route::post('/nonkandidat/{id}/bekukan', [AdminNonKandidatController::class, 'bekukan'])->name('nonkandidat.bekukan');
        Route::get('/calonkandidat', [AdminCalonKandidatController::class,'index'])->name('calonkandidat');
        Route::view('/calonkandidat/detail', 'admin.pelamar.calonkandidat.show')->name('calonkandidat.show');
    });
    
    // Data Perusahaan
    Route::prefix('dataperusahaan')->name('dataperusahaan.')->group(function () {
        // Perusahaan
        Route::get('/perusahaan', [AdminPerusahaanController::class, 'index'])->name('perusahaan.index');
        Route::get('/perusahaan/{id}', [AdminPerusahaanController::class, 'show'])->name('perusahaan.detail');
        Route::get('/lowongan/show/{id}', [AdminLowonganController::class, 'show'])->name('perusahaan.lowongan.show');
        Route::post('/perusahaan/{id}/bekukan', [AdminPerusahaanController::class, 'bekukan'])->name('perusahaan.bekukan');
        
        // Recruitment
        Route::view('/recruitment', 'admin.dataperusahaan.recruitment.index')->name('perusahaan.recruitment.index');
        Route::view('/recruitment/detail', 'admin.dataperusahaan.recruitment.show')->name('perusahaan.recruitment.show');
        Route::view('/recruitment/edit', 'admin.dataperusahaan.recruitment.edit')->name('perusahaan.recruitment.edit');
        
        // Talent Hunter
        Route::get('/talenthunter', [AdminTalentHunterController::class, 'index'])->name('perusahaan.talenthunter.index');
        Route::view('/talenthunter/detail', 'admin.dataperusahaan.talenthunter.show')->name('perusahaan.talenthunter.show');
        Route::view('/talenthunter/create', 'admin.dataperusahaan.talenthunter.create')->name('perusahaan.talenthunter.create');
        Route::view('/talenthunter/edit', 'admin.dataperusahaan.talenthunter.edit')->name('perusahaan.talenthunter.edit');
        
        // Panggilan
        Route::view('/panggilan/index', 'admin.dataperusahaan.panggilan.index')->name('perusahaan.panggilan.index');
    });
    
    // Finance
    Route::view('/finance/koin', 'admin.finance.koin')->name('finance.koin');
    Route::view('/finance/tunai', 'admin.finance.tunai')->name('finance.tunai');
    
    // Tips Kerja
    Route::prefix('tipskerja')->name('tipskerja.')->group(function () {
        Route::get('/', [AdminTipsKerjaController::class, 'index'])->name('index');
        Route::get('/create', [AdminTipsKerjaController::class, 'create'])->name('create');
        Route::post('/', [AdminTipsKerjaController::class, 'store'])->name('store');
        Route::post('/upload-image', [AdminTipsKerjaController::class, 'uploadImage'])->name('upload');
        Route::get('/{id}', [AdminTipsKerjaController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminTipsKerjaController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminTipsKerjaController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminTipsKerjaController::class, 'destroy'])->name('destroy');
        Route::delete('/', [AdminTipsKerjaController::class, 'destroyMultiple'])->name('destroyMultiple');
        Route::post('/bulk-update-status', [AdminTipsKerjaController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
    });
    
    // Event
    Route::prefix('event')->name('event.')->group(function () {
        Route::get('/', [AdminEventController::class, 'index'])->name('index');
        Route::get('/create', [AdminEventController::class, 'create'])->name('create');
        Route::post('/', [AdminEventController::class, 'store'])->name('store');
        Route::get('/{id}', [AdminEventController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminEventController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminEventController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminEventController::class, 'destroy'])->name('destroy');
    });
});





// ---------------------
// Super Admin Routes
// ---------------------
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('sa.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profil
    Route::prefix('profil')->name('profil.')->group(function () {
        Route::get('/', [ProfilController::class, 'index'])->name('index');
        Route::get('/{id}/edit', [ProfilController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProfilController::class, 'update'])->name('update');
        Route::delete('/{id}/remove-photo', [ProfilController::class, 'removePhoto'])->name('removePhoto');
    });
    
    // Data Pelamar - Kandidat
    Route::prefix('datapelamar/kandidat')->name('datapelamar.kandidat.')->group(function () {
        Route::get('/', [KandidatController::class, 'index'])->name('index');
        Route::get('/create', [KandidatController::class, 'create'])->name('create');
        Route::post('/', [KandidatController::class, 'store'])->name('store');
        Route::get('/{id}', [KandidatController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [KandidatController::class, 'edit'])->name('edit');
        Route::put('/{id}', [KandidatController::class, 'update'])->name('update');
        Route::delete('/{id}', [KandidatController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/cetak', [KandidatController::class, 'cetakCV'])->name('cetak');
        Route::get('/{id}/preview', [KandidatController::class, 'previewCV'])->name('preview');

    });
    
    // Data Pelamar - Calon Kandidat
    Route::prefix('calonkandidat')->name('cadat.')->group(function () {
        Route::get('/', [CalonController::class, 'index'])->name('index');
        Route::get('/create', [CalonController::class, 'create'])->name('create');
        Route::post('/', [CalonController::class, 'store'])->name('store');
        Route::get('/{id}', [CalonController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CalonController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CalonController::class, 'update'])->name('update');
        Route::patch('/{id}/status', [CalonController::class, 'updateStatus'])->name('updateStatus');
        Route::delete('/{id}', [CalonController::class, 'destroy'])->name('destroy');
    }); 
    
    // Data Pelamar - Non Kandidat
    Route::prefix('nonkandidat')->name('nonkandidat.')->group(function () {
        Route::get('/', [NonKandidatController::class, 'index'])->name('index');
        Route::get('/create', [NonKandidatController::class, 'create'])->name('create');
        Route::post('/', [NonKandidatController::class, 'store'])->name('store');
        Route::get('/{id}', [NonKandidatController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [NonKandidatController::class, 'edit'])->name('edit');
        Route::put('/{id}', [NonKandidatController::class, 'update'])->name('update');
        Route::delete('/{id}', [NonKandidatController::class, 'destroy'])->name('destroy');
    });
    
    // Data Perusahaan
    Route::prefix('dataperusahaan')->name('dtcompeny.')->group(function () {
        // Perusahaan
        Route::get('/perusahaan', [PerusahaanController::class, 'index'])->name('perusahaan.index');
        Route::get('/perusahaan/create', [PerusahaanController::class, 'create'])->name('perusahaan.create');
        Route::post('/perusahaan', [PerusahaanController::class, 'store'])->name('perusahaan.store');
        Route::get('/perusahaan/{id}', [PerusahaanController::class, 'show'])->name('perusahaan.detail');
        Route::get('/perusahaan/{id}/edit', [PerusahaanController::class, 'edit'])->name('perusahaan.edit');
        Route::put('/perusahaan/{id}', [PerusahaanController::class, 'update'])->name('perusahaan.update');
        Route::delete('/perusahaan/{id}', [PerusahaanController::class, 'destroy'])->name('perusahaan.destroy');
         
        // Lowongan
        Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan.index');
        Route::get('/lowongan/create/{perusahaan_id?}', [LowonganController::class, 'create'])->name('lowongan.create');
        Route::post('/lowongan', [LowonganController::class, 'store'])->name('lowongan.store');
        Route::get('/lowongan/{id}', [LowonganController::class, 'show'])->name('lowongan.show');
        Route::get('/lowongan/{id}/edit', [LowonganController::class, 'edit'])->name('lowongan.edit');
        Route::put('/lowongan/{id}', [LowonganController::class, 'update'])->name('lowongan.update');
        Route::delete('/lowongan/{id}', [LowonganController::class, 'destroy'])->name('lowongan.destroy');
        Route::post('/lowongan/{id}/toggle-recommend', [LowonganController::class, 'toggleRecommend'])->name('lowongan.toggle-recommend');
        
        // Recruitment
        Route::get('/recruit', [RecruitController::class, 'index'])->name('recruit.index');
        Route::get('/detail{id}', [RecruitController::class, 'show'])->name('recruit.show');
        Route::get('{id}/edit', [RecruitController::class, 'edit'])->name('recruit.edit');
        Route::put('{id}', [RecruitController::class, 'update'])->name('recruit.update');
        Route::delete('{id}', [RecruitController::class, 'destroy'])->name('recruit.destroy');
        Route::get('{id}/cetak-cv', [RecruitController::class, 'cetakCV'])->name('recruit.cetakCV');
        
        // Talent Hunter
        Route::prefix('talenthunter')->name('talenthunter.')->group(function () {
            Route::get('/', [TalentController::class, 'index'])->name('index');
            Route::get('/create', [TalentController::class, 'create'])->name('create');
            Route::post('/', [TalentController::class, 'store'])->name('store');
            Route::get('/{id}', [TalentController::class, 'show'])->name('detail');
            Route::get('/{id}/edit', [TalentController::class, 'edit'])->name('edit');
            Route::put('/{id}', [TalentController::class, 'update'])->name('update');
            Route::delete('/{id}', [TalentController::class, 'destroy'])->name('destroy');
        });
        
        // Panggilan
        Route::view('/panggilan/index', 'superadmin.dataperusahaan.panggilan.index')->name('perusahaan.panggilan.index');
    });
    
    // FiINANCE PAKET HARGA
    Route::prefix('finance/paket-harga')->name('paket-harga.')->group(function () {
        Route::get('/', [SuperAdminPaketHargaController::class, 'index'])->name('index');
        Route::get('/{type}/{id}/edit', [SuperAdminPaketHargaController::class, 'edit'])->name('edit');
        Route::post('/updateALL', [SuperAdminPaketHargaController::class, 'updateAll'])->name('updateAll');
    });
     
    // FINANCE RIWAYAT TRANSAKSI
    Route::prefix('finance/riwayat')->name('finance.riwayat.')->group(function () {
        Route::get('/', [RiwayatController::class, 'index'])->name('index');
        Route::get('tunai', [RiwayatController::class, 'showTunai'])->name('showtunai');
        Route::get('koin', [RiwayatController::class, 'showKoin'])->name('showkoin');
        Route::get('cash/{id}', [RiwayatController::class, 'showCash'])->name('showCash');
        Route::get('koin/{id}', [RiwayatController::class, 'showKoinDetail'])->name('showKoin');
        Route::get('receipt/cash/{id}', [RiwayatController::class, 'getCashReceipt'])->name('receiptCash');
        Route::get('receipt/koin/{id}', [RiwayatController::class, 'getKoinReceipt'])->name('receiptKoin');
    });

    //LAPORAN TRANSAKSI
    Route::view('/finance/laporan', 'superadmin.finance.laporan.index')->name('laporan.index');
    
    // Akun Freeze
    Route::prefix('/akunbeku')->name('akunbeku.')->group(function () {
        Route::get('/', [AkunBekuController::class, 'index'])->name('index');
        Route::get('/{id}', [AkunBekuController::class, 'show'])->name('show');
        Route::post('/{id}/freeze', [AkunBekuController::class, 'freeze'])->name('freeze');
        Route::post('/{id}/unfreeze', [AkunBekuController::class, 'unfreeze'])->name('unfreeze');
        Route::delete('/{id}', [AkunBekuController::class, 'destroy'])->name('destroy');
    });
    
    // Tips Kerja
    Route::prefix('tipskerja')->name('tipskerja.')->group(function () {
        Route::get('/', [SuperAdminTipsKerjaController::class, 'index'])->name('index');
        Route::get('/create', [SuperAdminTipsKerjaController::class, 'create'])->name('create');
        Route::post('/', [SuperAdminTipsKerjaController::class, 'store'])->name('store');
        Route::post('/upload-image', [SuperAdminTipsKerjaController::class, 'uploadImage'])->name('upload');
        Route::get('/{id}', [SuperAdminTipsKerjaController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [SuperAdminTipsKerjaController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SuperAdminTipsKerjaController::class, 'update'])->name('update');
        Route::delete('/{id}', [SuperAdminTipsKerjaController::class, 'destroy'])->name('destroy');
        Route::delete('/', [SuperAdminTipsKerjaController::class, 'destroyMultiple'])->name('destroyMultiple');
        Route::post('/bulk-update-status', [SuperAdminTipsKerjaController::class, 'bulkUpdateStatus'])->name('bulkUpdateStatus');
    });
    
    // Event
    Route::prefix('event')->name('event.')->group(function () {
        Route::get('/', [SuperAdminEventController::class, 'index'])->name('index');
        Route::get('/create', [SuperAdminEventController::class, 'create'])->name('create');
        Route::post('/', [SuperAdminEventController::class, 'store'])->name('store');
        Route::get('/{id}', [SuperAdminEventController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [SuperAdminEventController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SuperAdminEventController::class, 'update'])->name('update');
        Route::delete('/{id}', [SuperAdminEventController::class, 'destroy'])->name('destroy');
    });
    
    // Account Management
    Route::prefix('account')->name('user.')->group(function () {
        Route::get('/user', [AccountController::class, 'index'])->name('index');
        Route::get('/user/create', [AccountController::class, 'create'])->name('create');
        Route::post('/user', [AccountController::class, 'store'])->name('store');
        Route::get('/user/{id}', [AccountController::class, 'show'])->name('view');
        Route::get('/user/{user}/edit', [AccountController::class, 'edit'])->name('edit');
        Route::put('/user/{user}', [AccountController::class, 'update'])->name('update');
        Route::delete('/user/{id}', [AccountController::class, 'destroy'])->name('destroy');
    });
    
    // Pengaturan
    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::get('/', [GantiSandiController::class, 'index'])->name('index');
        Route::put('/ganti-sandi', [GantiSandiController::class, 'update'])->name('ganti_sandi.update');
    });
    
    // Sosial Media & Header
    Route::prefix('sosial')->name('sosial.')->group(function () {
        Route::get('/', [SocialLinkController::class, 'index'])->name('index');
        Route::post('/sosial', [SocialLinkController::class, 'storeSocial'])->name('store');
        Route::delete('/sosial/{id}', [SocialLinkController::class, 'destroySocial'])->name('destroySocial');
        Route::post('/header', [SocialLinkController::class, 'storeHeader'])->name('storeHeader');
        Route::delete('/header/{id}', [SocialLinkController::class, 'destroyHeader'])->name('destroyHeader');
    });
});








// ---------------------
// Perusahaan Routes
// ---------------------
Route::prefix('perusahaan')->name('perusahaan.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [PerusahaanLowonganController::class, 'dashboard'])
        ->name('dashboard');

    // Profil (dengan middleware auth)
    Route::prefix('profil')->middleware(['auth'])->name('profil.')->group(function () {
        Route::get('/', [PerusahaanProfilController::class, 'index'])->name('index');
        Route::get('/edit', [PerusahaanProfilController::class, 'edit'])->name('edit');
        Route::post('/update', [PerusahaanProfilController::class, 'update'])->name('update');

        // Alamat
        Route::prefix('alamat')->name('alamat.')->group(function () {
            Route::get('/', [PerusahaanProfilController::class, 'alamatIndex'])->name('index');
            Route::get('/create', [PerusahaanProfilController::class, 'alamatCreate'])->name('create');
            Route::post('/store', [PerusahaanProfilController::class, 'alamatStore'])->name('store');
            Route::get('/{id}/edit1', [PerusahaanProfilController::class, 'alamatEdit1'])->name('edit1');
            Route::post('/{id}/update', [PerusahaanProfilController::class, 'alamatUpdate'])->name('update');
            Route::delete('/{id}', [PerusahaanProfilController::class, 'alamatDestroy'])->name('destroy');
        });
    });

    // Lowongan
    Route::prefix('lowongan')->name('lowongan.')->group(function () {
        Route::get('/', [PerusahaanLowonganController::class, 'index'])->name('index');
        Route::get('/create', [PerusahaanLowonganController::class, 'create'])->name('create');
        Route::post('/', [PerusahaanLowonganController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PerusahaanLowonganController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PerusahaanLowonganController::class, 'update'])->name('update');
        Route::delete('/{id}', [PerusahaanLowonganController::class, 'destroy'])->name('delete');
        Route::get('/{id}/detail', [PerusahaanLowonganController::class, 'show'])->name('detail');
        Route::get('/pilih', [PerusahaanLowonganController::class, 'pilih'])->name('pilih');
    });

    // Kandidat
    Route::prefix('kandidat')->name('kandidat.')->group(function () {
        Route::get('/', fn() => view('perusahaan.kandidat.index'))->name('index');
    });

    // Kandidats (jika ini memang halaman berbeda dari "kandidat")
    Route::prefix('Kandidats')->name('Kandidats.')->group(function () {
        Route::get('/', fn() => view('perusahaan.Kandidats.index'))->name('index');
    });

    // Pengaturan
    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::get('/', fn() => view('perusahaan.pengaturan.index1'))->name('index1');
        Route::get('/reset', fn() => view('perusahaan.pengaturan.index'))->name('index');
        Route::get('/email', fn() => view('perusahaan.pengaturan.email'))->name('email');
    });

    // Pasang Lowongan
    Route::prefix('pasang_lowongan')->name('pasang_lowongan.')->group(function () {
        Route::get('/', fn() => view('perusahaan.pasang_lowongan.index'))->name('index');
    });

    // Talent Hunter
    Route::prefix('talent_hunter')->name('talent_hunter.')->group(function () {
        Route::get('/', fn() => view('perusahaan.talent_hunter.index'))->name('index');
    });

    // Berlangganan
    Route::prefix('berlangganan')->name('berlangganan.')->group(function () {
        Route::get('/', fn() => view('perusahaan.berlangganan.index'))->name('index');
        Route::get('/detail', fn() => view('perusahaan.berlangganan.detail'))->name('detail');
        Route::get('/request', fn() => view('perusahaan.berlangganan.request'))->name('request');
        Route::get('/napek', fn() => view('perusahaan.berlangganan.napek'))->name('napek');
        Route::get('/laphar', fn() => view('perusahaan.berlangganan.laphar'))->name('laphar');
        Route::get('/pekber', fn() => view('perusahaan.berlangganan.pekber'))->name('pekber');
        Route::get('/laporan1', fn() => view('perusahaan.berlangganan.laporan1'))->name('laporan1');
    });

    // Event
    Route::prefix('event')->name('event.')->group(function () {
        Route::get('/', fn() => view('perusahaan.event.index'))->name('index');
        Route::get('/daftar', fn() => view('perusahaan.event.daftar'))->name('daftar');
    });

    // Pelamar
    Route::prefix('Pelamar')->name('Pelamar.')->group(function () {
        Route::get('/', fn() => view('perusahaan.Pelamar.index'))->name('index');
        Route::get('/terima', fn() => view('perusahaan.Pelamar.terima'))->name('terima');
        Route::get('/lolos', fn() => view('perusahaan.Pelamar.lolos'))->name('lolos');
    });

    // Koin
    Route::prefix('Koin')->name('Koin.')->group(function () {
        Route::get('/', [TopUpKoinController::class, 'index'])->name('index');
        Route::get('/metode', fn() => view('perusahaan.Koin.metode'))->name('metode');
        Route::get('/detail', fn() => view('perusahaan.Koin.detail'))->name('detail');
        Route::get('/detail1', fn() => view('perusahaan.Koin.detail1'))->name('detail1');
    });

    // Transaksi
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::get('/', fn() => view('perusahaan.transaksi.index'))->name('index');
    });
});