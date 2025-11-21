<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Verifikasi Data - Verifikator Admin</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.verifikator_sidebar')

        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Verifikasi Data Pendaftar</h2>
                        <p class="text-muted mb-0">Kelola dan verifikasi data pendaftar PPDB</p>
                    </div>
                </div>

                <!-- Filter -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body">
                        <form method="GET" action="{{ route('verifikator.verifikasi') }}">
                            <div class="row align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">Filter Jurusan</label>
                                    <select name="jurusan_id" class="form-select">
                                        <option value="">Semua Jurusan</option>
                                        @foreach($jurusan as $item)
                                        <option value="{{ $item->id }}" {{ request('jurusan_id') == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Filter Gelombang</label>
                                    <select name="gelombang_id" class="form-select">
                                        <option value="">Semua Gelombang</option>
                                        @foreach($gelombang as $item)
                                        <option value="{{ $item->id }}" {{ request('gelombang_id') == $item->id ? 'selected' : '' }}>{{ $item->nama }} ({{ $item->tahun }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Filter Wilayah</label>
                                    <select name="wilayah_id" class="form-select">
                                        <option value="">Semua Wilayah</option>
                                        @foreach($wilayah as $item)
                                        <option value="{{ $item->id }}" {{ request('wilayah_id') == $item->id ? 'selected' : '' }}>{{ $item->kabupaten }}, {{ $item->kecamatan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-filter me-2"></i>Filter
                                    </button>
                                    <a href="{{ route('verifikator.verifikasi') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Data Pendaftar -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="fw-bold mb-0">Data Pendaftar</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Pendaftaran</th>
                                        <th>Nama</th>
                                        <th>Jurusan</th>
                                        <th>Gelombang</th>
                                        <th>Wilayah</th>
                                        <th>Berkas</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendaftar as $item)
                                    <tr>
                                        <td>{{ $item->no_pendaftaran }}</td>
                                        <td>{{ $item->dataSiswa->nama ?? '-' }}</td>
                                        <td>{{ $item->jurusan->nama ?? '-' }}</td>
                                        <td>{{ $item->gelombang->nama ?? '-' }}</td>
                                        <td>{{ $item->wilayah->kabupaten ?? '-' }}</td>
                                        <td>
                                            @if($item->berkas->count() > 0)
                                                <span class="badge bg-info">{{ $item->berkas->count() }} berkas</span>
                                                <br><small class="text-muted">{{ $item->berkas->where('valid', 1)->count() }} valid</small>
                                            @else
                                                <span class="badge bg-secondary">Belum ada</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge 
                                                @if($item->status == 'SUBMIT') bg-warning
                                                @elseif($item->status == 'VERIFIKASI') bg-info
                                                @elseif($item->status == 'DITERIMA') bg-success
                                                @elseif($item->status == 'SELESAI') bg-success
                                                @elseif($item->status == 'DITOLAK') bg-danger
                                                @else bg-secondary
                                                @endif">
                                                @if($item->status == 'SELESAI') SELESAI @else {{ $item->status }} @endif
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('verifikator.detail', $item->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye me-1"></i>Detail
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data pendaftar</td>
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