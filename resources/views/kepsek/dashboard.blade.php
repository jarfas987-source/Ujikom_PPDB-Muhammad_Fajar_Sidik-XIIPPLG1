<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Dashboard Kepala Sekolah - PPDB SMK Bakti Nusantara 666</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.kepsek_sidebar')

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Dashboard Eksekutif</h2>
                        <p class="text-muted mb-0">Kepala Sekolah - PPDB SMK Bakti Nusantara 666</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <a href="{{ route('export.dashboard-kepsek') }}" class="btn btn-success me-3">
                            <i class="fas fa-download me-2"></i>Download Laporan PDF
                        </a>
                        <div class="text-end me-3">
                            <small class="text-muted d-block">Selamat datang,</small>
                            <span class="fw-semibold">{{ Auth::user()->nama }}</span>
                        </div>
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-user-tie text-white"></i>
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
                                        <h3 class="text-white fw-bold mb-2">Dashboard Eksekutif PPDB</h3>
                                        <p class="text-white opacity-75 mb-0">Monitoring dan analisis data PPDB secara komprehensif</p>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <i class="fas fa-chart-line text-white" style="font-size: 4rem; opacity: 0.3;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KPI Ringkas -->
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-2x text-primary mb-3"></i>
                                <h6 class="fw-semibold">Total Pendaftar</h6>
                                <h3 class="text-primary fw-bold">{{ $stats['total_pendaftar'] }}</h3>
                                <small class="text-muted">siswa diterima</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-percentage fa-2x text-info mb-3"></i>
                                <h6 class="fw-semibold">Rasio Kuota</h6>
                                <h3 class="text-info fw-bold">{{ $stats['rasio_kuota'] }}%</h3>
                                <small class="text-muted">pendaftar dengan kuota</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                                <h6 class="fw-semibold">Diterima</h6>
                                <h3 class="text-success fw-bold">{{ $stats['diterima'] }}</h3>
                                <small class="text-muted">{{ $stats['rasio_diterima'] }}% dari total</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-chart-line fa-2x text-warning mb-3"></i>
                                <h6 class="fw-semibold">Tren Hari Ini</h6>
                                <h3 class="text-warning fw-bold">{{ end($stats['tren_harian'])['jumlah'] }}</h3>
                                <small class="text-muted">pendaftar baru</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row mb-4">
                    <!-- Tren Harian Chart -->
                    <div class="col-lg-8 mb-4">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-transparent border-0 pt-4">
                                <h5 class="fw-bold mb-0">Tren Pendaftaran Harian</h5>
                                <small class="text-muted">7 hari terakhir</small>
                            </div>
                            <div class="card-body">
                                <canvas id="trenChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Komposisi Wilayah -->
                    <div class="col-lg-4 mb-4">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-transparent border-0 pt-4">
                                <h5 class="fw-bold mb-0">Komposisi Wilayah</h5>
                                <small class="text-muted">Top 5 wilayah</small>
                            </div>
                            <div class="card-body">
                                @if($stats['komposisi_wilayah']->count() > 0)
                                    @foreach($stats['komposisi_wilayah'] as $wilayah)
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-0">{{ $wilayah->nama_wilayah }}</h6>
                                            <small class="text-muted">{{ $wilayah->jumlah }} pendaftar</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-primary">{{ $stats['total_pendaftar'] > 0 ? round(($wilayah->jumlah / $stats['total_pendaftar']) * 100, 1) : 0 }}%</span>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-chart-pie fa-2x mb-3 opacity-50"></i>
                                        <p class="mb-0">Belum ada data pendaftar</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pendaftar vs Kuota per Jurusan -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-transparent border-0 pt-4">
                                <h5 class="fw-bold mb-0">Pendaftar vs Kuota per Jurusan</h5>
                                <small class="text-muted">Perbandingan pendaftar dengan kuota yang tersedia</small>
                            </div>
                            <div class="card-body">
                                <canvas id="jurusanChart" height="80"></canvas>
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
// Tren Harian Chart
const trenCtx = document.getElementById('trenChart').getContext('2d');
new Chart(trenCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($stats['tren_harian'], 'tanggal')) !!},
        datasets: [{
            label: 'Pendaftar',
            data: {!! json_encode(array_column($stats['tren_harian'], 'jumlah')) !!},
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Jurusan Chart
const jurusanCtx = document.getElementById('jurusanChart').getContext('2d');
new Chart(jurusanCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($stats['data_jurusan']->pluck('nama_jurusan')) !!},
        datasets: [{
            label: 'Pendaftar',
            data: {!! json_encode($stats['data_jurusan']->pluck('jumlah')) !!},
            backgroundColor: '#007bff'
        }, {
            label: 'Kuota',
            data: {!! json_encode($stats['data_jurusan']->pluck('kuota')) !!},
            backgroundColor: '#e9ecef'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
</body>
</html>
