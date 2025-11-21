<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Dashboard Keuangan - PPDB SMK Bakti Nusantara 666</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.keuangan_sidebar')

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Dashboard Keuangan</h2>
                        <p class="text-muted mb-0">Sistem Keuangan PPDB SMK Bakti Nusantara 666</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="text-end me-3">
                            <small class="text-muted d-block">Selamat datang,</small>
                            <span class="fw-semibold">{{ Auth::user()->nama }}</span>
                        </div>
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-coins text-white"></i>
                        </div>
                    </div>
                </div>

                <!-- Welcome Card -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm" style="border-radius: 20px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);">
                            <div class="card-body text-center py-4">
                                <div class="row align-items-center">
                                    <div class="col-md-8 text-md-start text-center">
                                        <h3 class="text-white fw-bold mb-2">Panel Keuangan PPDB</h3>
                                        <p class="text-white opacity-75 mb-0">Kelola dan verifikasi pembayaran pendaftar PPDB</p>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <i class="fas fa-money-check-alt text-white" style="font-size: 4rem; opacity: 0.3;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-money-bill-wave fa-2x text-success mb-3"></i>
                                <h6 class="fw-semibold">Total Pemasukan</h6>
                                <h4 class="text-success fw-bold">Rp {{ number_format($stats['total_pembayaran'], 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-2x text-warning mb-3"></i>
                                <h6 class="fw-semibold">Menunggu Pembayaran</h6>
                                <h3 class="text-warning fw-bold">{{ $stats['menunggu_pembayaran'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                                <h6 class="fw-semibold">Terbayar</h6>
                                <h3 class="text-success fw-bold">{{ $stats['terbayar'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-edit fa-2x text-info mb-3"></i>
                                <h6 class="fw-semibold">Perbaikan</h6>
                                <h3 class="text-info fw-bold">{{ $stats['perbaikan'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-trophy fa-2x text-success mb-3"></i>
                                <h6 class="fw-semibold">Selesai</h6>
                                <h3 class="text-success fw-bold">{{ $stats['selesai'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
