<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Admin Panel - PPDB SMK Bakti Nusantara 666</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.admin_sidebar')

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Dashboard Admin</h2>
                        <p class="text-muted mb-0">Sistem PPDB SMK Bakti Nusantara 666</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="text-end me-3">
                            <small class="text-muted d-block">Selamat datang,</small>
                            <span class="fw-semibold">{{ Auth::user()->nama }}</span>
                        </div>
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-user text-white"></i>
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
                                        <h3 class="text-white fw-bold mb-2">Selamat Datang di Admin Panel!</h3>
                                        <p class="text-white opacity-75 mb-0">Kelola sistem PPDB SMK Bakti Nusantara 666 dengan mudah dan efisien</p>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <i class="fas fa-shield-alt text-white" style="font-size: 4rem; opacity: 0.3;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div class="card-body text-center py-4">
                                <div class="mb-3">
                                    <i class="fas fa-users text-primary" style="font-size: 3rem;"></i>
                                </div>
                                <h6 class="fw-semibold text-muted mb-2">Total Pengguna</h6>
                                <h3 class="text-primary fw-bold mb-0">{{ $stats['total_pengguna'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div class="card-body text-center py-4">
                                <div class="mb-3">
                                    <i class="fas fa-user-graduate text-success" style="font-size: 3rem;"></i>
                                </div>
                                <h6 class="fw-semibold text-muted mb-2">Total Pendaftar</h6>
                                <h3 class="text-success fw-bold mb-0">{{ $stats['pendaftar'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div class="card-body text-center py-4">
                                <div class="mb-3">
                                    <i class="fas fa-check-circle text-info" style="font-size: 3rem;"></i>
                                </div>
                                <h6 class="fw-semibold text-muted mb-2">Terverifikasi</h6>
                                <h3 class="text-info fw-bold mb-0">{{ $stats['terverifikasi'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div class="card-body text-center py-4">
                                <div class="mb-3">
                                    <i class="fas fa-clock text-warning" style="font-size: 3rem;"></i>
                                </div>
                                <h6 class="fw-semibold text-muted mb-2">Menunggu Verifikasi</h6>
                                <h3 class="text-warning fw-bold mb-0">{{ $stats['pending'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div class="card-body text-center py-4">
                                <div class="mb-3">
                                    <i class="fas fa-credit-card text-warning" style="font-size: 3rem;"></i>
                                </div>
                                <h6 class="fw-semibold text-muted mb-2">Menunggu Pembayaran</h6>
                                <h3 class="text-warning fw-bold mb-0">{{ $stats['menunggu_pembayaran'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div class="card-body text-center py-4">
                                <div class="mb-3">
                                    <i class="fas fa-trophy text-success" style="font-size: 3rem;"></i>
                                </div>
                                <h6 class="fw-semibold text-muted mb-2">Selesai</h6>
                                <h3 class="text-success fw-bold mb-0">{{ $stats['selesai'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Hover effects for sidebar links
document.querySelectorAll('.nav-link:not(.active)').forEach(link => {
    link.addEventListener('mouseenter', function() {
        this.style.background = 'rgba(255,255,255,0.1)';
    });
    link.addEventListener('mouseleave', function() {
        this.style.background = 'transparent';
    });
});
</script>
</body>
</html>