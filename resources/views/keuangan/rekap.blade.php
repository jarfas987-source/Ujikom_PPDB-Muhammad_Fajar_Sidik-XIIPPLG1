<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Rekap Keuangan - Keuangan</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.keuangan_sidebar')

        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Rekap Keuangan</h2>
                        <p class="text-muted mb-0">Laporan pemasukan keuangan PPDB</p>
                    </div>
                    <a href="{{ route('export.laporan-keuangan') }}" class="btn btn-success">
                        <i class="fas fa-download me-2"></i>Download Laporan PDF
                    </a>
                </div>

                <!-- Total Keseluruhan -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);">
                            <div class="card-body text-center py-4">
                                <h3 class="text-white fw-bold mb-2">Total Pemasukan Keseluruhan</h3>
                                <h1 class="text-white fw-bold">Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</h1>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rekap per Gelombang -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-primary text-white">
                                <h5 class="fw-bold mb-0"><i class="fas fa-wave-square me-2"></i>Rekap per Gelombang</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Gelombang</th>
                                                <th>Jumlah</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($rekapGelombang as $item)
                                            <tr>
                                                <td>{{ $item->gelombang }} ({{ $item->tahun }})</td>
                                                <td>{{ $item->jumlah }}</td>
                                                <td class="fw-bold text-success">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="3" class="text-center">Belum ada data</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-primary text-white">
                                <h5 class="fw-bold mb-0"><i class="fas fa-graduation-cap me-2"></i>Rekap per Jurusan</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Jurusan</th>
                                                <th>Jumlah</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($rekapJurusan as $item)
                                            <tr>
                                                <td>{{ $item->jurusan }} ({{ $item->kode }})</td>
                                                <td>{{ $item->jumlah }}</td>
                                                <td class="fw-bold text-success">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="3" class="text-center">Belum ada data</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rekap per Periode -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="fw-bold mb-0"><i class="fas fa-calendar-alt me-2"></i>Rekap per Periode (Bulanan)</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Periode</th>
                                        <th>Jumlah Transaksi</th>
                                        <th>Total Pemasukan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($rekapPeriode as $item)
                                    <tr>
                                        <td>
                                            @php
                                                $namaBulan = [
                                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                                ];
                                            @endphp
                                            {{ $namaBulan[$item->bulan] }} {{ $item->tahun }}
                                        </td>
                                        <td>{{ $item->jumlah }} transaksi</td>
                                        <td class="fw-bold text-success">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center">Belum ada data pembayaran</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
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