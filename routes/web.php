<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\KepsekController;

# ========================================
# PUBLIC ROUTES - Halaman umum yang dapat diakses tanpa login
# ========================================

Route::get('/', function () {
    if (Auth::check()) {
        switch (Auth::user()->role) {
            case 'admin':
                return redirect('/admin');
            case 'verifikator_adm':
            case 'Verifikator ADM':
                return redirect('/verifikator-admin');
            case 'keuangan':
                return redirect('/keuangan');
            case 'kepsek':
                return redirect('/kepsek');
        }
    }
    return view('home');
})->name('home');

Route::get('/customer_service', function () {
    return view('customer_service');
});

Route::get('/panduan', function () {
    return view('panduan');
});

# ========================================
# AUTHENTICATION ROUTES - Login, Register, OTP, Logout
# ========================================

Route::get('/login', function () {
    return view('login');
});
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/register', function () {
    return view('register');
});
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::post('/verify-email', [\App\Http\Controllers\OtpController::class, 'verifyEmail'])->name('verify.email');
Route::post('/send-otp', [\App\Http\Controllers\OtpController::class, 'sendOtp'])->name('send.otp');
Route::post('/verify-otp', [\App\Http\Controllers\OtpController::class, 'verifyOtp'])->name('verify.otp');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

# ========================================
# PENDAFTAR ROUTES - Formulir, Status, Pembayaran
# ========================================

Route::get('/form', function () {
    if (Auth::check() && Auth::user()->role === 'pendaftar') {
        return app(\App\Http\Controllers\FormController::class)->index();
    }
    return redirect('/login')->withErrors(['email' => 'Silakan login sebagai pendaftar untuk mengakses formulir.']);
})->name('form');

Route::post('/form', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'pendaftar') {
        return app(\App\Http\Controllers\FormController::class)->store($request);
    }
    return redirect('/login')->withErrors(['email' => 'Silakan login sebagai pendaftar untuk mengakses formulir.']);
})->name('form.store');

Route::get('/status', function () {
    if (Auth::check() && Auth::user()->role === 'pendaftar') {
        return app(\App\Http\Controllers\StatusController::class)->index();
    }
    return redirect('/login')->withErrors(['email' => 'Silakan login sebagai pendaftar untuk melihat status.']);
})->name('status');

Route::get('/pembayaran', function () {
    if (Auth::check() && Auth::user()->role === 'pendaftar') {
        return app(\App\Http\Controllers\PembayaranController::class)->index();
    }
    return redirect('/login')->withErrors(['email' => 'Silakan login sebagai pendaftar untuk mengakses pembayaran.']);
})->name('pembayaran');

Route::post('/pembayaran/upload', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'pendaftar') {
        return app(\App\Http\Controllers\PembayaranController::class)->uploadBukti($request);
    }
    return redirect('/login')->withErrors(['email' => 'Silakan login sebagai pendaftar.']);
})->name('pembayaran.upload');

# ========================================
# ADMIN ROUTES - Dashboard, Pengguna, Master Data, Monitoring
# ========================================

Route::get('/admin', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        $stats = [
            'total_pengguna' => \App\Models\Pengguna::count(),
            'pendaftar' => \App\Models\Pendaftar::count(),
            'terverifikasi' => \App\Models\Pendaftar::where('status', 'DITERIMA')->count(),
            'selesai' => \App\Models\Pendaftar::where('status', 'SELESAI')->count(),
            'pending' => \App\Models\Pendaftar::where('status', 'SUBMIT')->count(),
            'menunggu_pembayaran' => \App\Models\Pembayaran::where('status_pembayaran', 'PENDING')->count(),
            'gelombang' => \App\Models\Gelombang::count()
        ];
        return view('admin.dashboard', compact('stats'));
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin');

# Admin - Pengguna Management
Route::get('/admin/pengguna', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(PenggunaController::class)->index($request);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.pengguna');

Route::post('/admin/pengguna/create', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(PenggunaController::class)->create($request);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.pengguna.create');

Route::put('/admin/pengguna/{id}/update', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(PenggunaController::class)->update($request, $id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.pengguna.update');

Route::post('/admin/pengguna/{id}/update-role', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(PenggunaController::class)->updateRole($request, $id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.pengguna.updateRole');

Route::delete('/admin/pengguna/{id}/delete', function ($id) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(PenggunaController::class)->delete($id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.pengguna.delete');

# Admin - Log Aktivitas
Route::get('/admin/log-aktivitas', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\LogAktivitasController::class)->index($request);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.log-aktivitas');

# Admin - Master Data Management
Route::get('/admin/master-data', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MasterDataController::class)->index();
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.master-data');

Route::post('/admin/master-data/jurusan', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MasterDataController::class)->storeJurusan($request);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.master-data.store-jurusan');

Route::post('/admin/master-data/gelombang', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MasterDataController::class)->storeGelombang($request);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.master-data.store-gelombang');

Route::post('/admin/master-data/wilayah', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MasterDataController::class)->storeWilayah($request);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.master-data.store-wilayah');

Route::delete('/admin/master-data/jurusan/{id}', function ($id) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MasterDataController::class)->deleteJurusan($id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.master-data.delete-jurusan');

Route::delete('/admin/master-data/gelombang/{id}', function ($id) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MasterDataController::class)->deleteGelombang($id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.master-data.delete-gelombang');

Route::delete('/admin/master-data/wilayah/{id}', function ($id) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MasterDataController::class)->deleteWilayah($id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.master-data.delete-wilayah');

Route::put('/admin/master-data/jurusan/{id}', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MasterDataController::class)->updateJurusan($request, $id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.master-data.update-jurusan');

Route::put('/admin/master-data/gelombang/{id}', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MasterDataController::class)->updateGelombang($request, $id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.master-data.update-gelombang');

Route::put('/admin/master-data/wilayah/{id}', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MasterDataController::class)->updateWilayah($request, $id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.master-data.update-wilayah');

# Admin - Monitoring Berkas
Route::get('/admin/monitoring-berkas', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MonitoringBerkasController::class)->index($request);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.monitoring-berkas');

Route::delete('/admin/monitoring-berkas/{id}/delete', function ($id) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MonitoringBerkasController::class)->delete($id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.monitoring-berkas.delete');

Route::put('/admin/monitoring-berkas/{id}/update', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return app(\App\Http\Controllers\MonitoringBerkasController::class)->update($request, $id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
})->name('admin.monitoring-berkas.update');

# ========================================
# VERIFIKATOR ADMIN ROUTES - Verifikasi Data dan Berkas
# ========================================

Route::get('/verifikator-admin', function () {
    if (Auth::check() && (Auth::user()->role === 'verifikator_adm' || Auth::user()->role === 'Verifikator ADM')) {
        return app(\App\Http\Controllers\VerifikatorController::class)->index();
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan verifikator admin.']);
})->name('verifikator.dashboard');

Route::get('/verifikator-admin/verifikasi', function (Request $request) {
    if (Auth::check() && (Auth::user()->role === 'verifikator_adm' || Auth::user()->role === 'Verifikator ADM')) {
        return app(\App\Http\Controllers\VerifikatorController::class)->verifikasiData($request);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan verifikator admin.']);
})->name('verifikator.verifikasi');

Route::get('/verifikator-admin/detail/{id}', function ($id) {
    if (Auth::check() && (Auth::user()->role === 'verifikator_adm' || Auth::user()->role === 'Verifikator ADM')) {
        return app(\App\Http\Controllers\VerifikatorController::class)->detail($id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan verifikator admin.']);
})->name('verifikator.detail');

Route::post('/verifikator-admin/update-status/{id}', function ($id, Request $request) {
    if (Auth::check() && (Auth::user()->role === 'verifikator_adm' || Auth::user()->role === 'Verifikator ADM')) {
        return app(\App\Http\Controllers\VerifikatorController::class)->updateStatus($request, $id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan verifikator admin.']);
})->name('verifikator.update-status');

Route::get('/verifikator-admin/berkas', function (Request $request) {
    if (Auth::check() && (Auth::user()->role === 'verifikator_adm' || Auth::user()->role === 'Verifikator ADM')) {
        return app(\App\Http\Controllers\VerifikatorController::class)->verifikasiBerkasPage($request);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan verifikator admin.']);
})->name('verifikator.berkas');

Route::post('/verifikator-admin/verifikasi-berkas/{id}', function ($id, Request $request) {
    if (Auth::check() && (Auth::user()->role === 'verifikator_adm' || Auth::user()->role === 'Verifikator ADM')) {
        return app(\App\Http\Controllers\VerifikatorController::class)->verifikasiBerkas($request, $id);
    }
    return response()->json(['error' => 'Akses ditolak'], 403);
})->name('verifikator.verifikasi-berkas');

# ========================================
# KEUANGAN ROUTES - Verifikasi Pembayaran dan Rekap
# ========================================

Route::get('/keuangan', function () {
    if (Auth::check() && Auth::user()->role === 'keuangan') {
        return app(\App\Http\Controllers\KeuanganController::class)->index();
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan staff keuangan.']);
})->name('keuangan.dashboard');

Route::get('/keuangan/verifikasi', function (Request $request) {
    if (Auth::check() && Auth::user()->role === 'keuangan') {
        return app(\App\Http\Controllers\KeuanganController::class)->verifikasi($request);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan staff keuangan.']);
})->name('keuangan.verifikasi');

Route::get('/keuangan/rekap', function () {
    if (Auth::check() && Auth::user()->role === 'keuangan') {
        return app(\App\Http\Controllers\KeuanganController::class)->rekap();
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan staff keuangan.']);
})->name('keuangan.rekap');

Route::post('/keuangan/update-status/{id}', function ($id, Request $request) {
    if (Auth::check() && Auth::user()->role === 'keuangan') {
        return app(\App\Http\Controllers\KeuanganController::class)->updateStatus($request, $id);
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan staff keuangan.']);
})->name('keuangan.update-status');

# ========================================
# KEPALA SEKOLAH ROUTES - Dashboard dan Laporan
# ========================================

Route::get('/kepsek', function () {
    if (Auth::check() && Auth::user()->role === 'kepsek') {
        return app(KepsekController::class)->index();
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan kepala sekolah.']);
})->name('kepsek.dashboard');

# ========================================
# EXPORT ROUTES - PDF dan Laporan
# ========================================

Route::get('/export/bukti-pendaftaran', function () {
    if (Auth::check() && Auth::user()->role === 'pendaftar') {
        return app(\App\Http\Controllers\ExportController::class)->buktiPendaftaran();
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak.']);
})->name('export.bukti-pendaftaran');

Route::get('/export/laporan-keuangan', function () {
    if (Auth::check() && Auth::user()->role === 'keuangan') {
        return app(\App\Http\Controllers\ExportController::class)->laporanKeuangan();
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak.']);
})->name('export.laporan-keuangan');

Route::get('/export/dashboard-kepsek', function () {
    if (Auth::check() && Auth::user()->role === 'kepsek') {
        return app(\App\Http\Controllers\ExportController::class)->dashboardKepsek();
    }
    return redirect('/login')->withErrors(['email' => 'Akses ditolak.']);
})->name('export.dashboard-kepsek');
