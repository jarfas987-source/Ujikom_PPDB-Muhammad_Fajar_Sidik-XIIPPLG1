<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Verifikasi Pembayaran - Keuangan</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.keuangan_sidebar')

        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Verifikasi Pembayaran</h2>
                        <p class="text-muted mb-0">Kelola dan verifikasi bukti pembayaran pendaftar</p>
                    </div>
                </div>

                <!-- Filter -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body">
                        <form method="GET" action="{{ route('keuangan.verifikasi') }}">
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
                                    <label class="form-label">Filter Status</label>
                                    <select name="status_pembayaran" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="PENDING" {{ request('status_pembayaran') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                                        <option value="TERBAYAR" {{ request('status_pembayaran') == 'TERBAYAR' ? 'selected' : '' }}>Terbayar</option>
                                        <option value="PERBAIKAN" {{ request('status_pembayaran') == 'PERBAIKAN' ? 'selected' : '' }}>Perbaikan</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-filter me-2"></i>Filter
                                    </button>
                                    <a href="{{ route('keuangan.verifikasi') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Data Pembayaran -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="fw-bold mb-0">Data Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Pendaftaran</th>
                                        <th>Nama</th>
                                        <th>Jurusan</th>
                                        <th>Wilayah</th>
                                        <th>Nominal</th>
                                        <th>Metode</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pembayaran as $item)
                                    <tr>
                                        <td>{{ $item->pendaftar->no_pendaftaran }}</td>
                                        <td>{{ $item->pendaftar->dataSiswa->nama ?? '-' }}</td>
                                        <td>{{ $item->pendaftar->jurusan->nama ?? '-' }}</td>
                                        <td>{{ $item->pendaftar->wilayah->kabupaten ?? '-' }}</td>
                                        <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                        <td>{{ $item->metode_pembayaran }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($item->status_pembayaran == 'PENDING') bg-warning
                                                @elseif($item->status_pembayaran == 'TERBAYAR') bg-success
                                                @elseif($item->status_pembayaran == 'PERBAIKAN') bg-info
                
                                                @endif">
                                                {{ $item->status_pembayaran }}
                                            </span>
                                        </td>
                                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @if($item->status_pembayaran != 'TERBAYAR')
                                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#verifikasiModal{{ $item->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Tidak ada data pembayaran</td>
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

<!-- Modal untuk setiap pembayaran -->
@foreach($pembayaran as $item)
<!-- Modal Detail -->
<div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr><td><strong>No. Pendaftaran</strong></td><td>: {{ $item->pendaftar->no_pendaftaran }}</td></tr>
                    <tr><td><strong>Nama</strong></td><td>: {{ $item->pendaftar->dataSiswa->nama ?? '-' }}</td></tr>
                    <tr><td><strong>Gelombang</strong></td><td>: {{ $item->pendaftar->gelombang->nama ?? '-' }}</td></tr>
                    <tr><td><strong>Nominal</strong></td><td>: Rp {{ number_format($item->nominal, 0, ',', '.') }}</td></tr>
                    <tr><td><strong>Metode</strong></td><td>: {{ $item->metode_pembayaran }}</td></tr>
                    <tr><td><strong>Status</strong></td><td>: {{ $item->status_pembayaran }}</td></tr>
                </table>
                @if($item->bukti_bayar)
                <div class="mt-3">
                    <strong>Bukti Bayar:</strong><br>
                    <img src="{{ asset('uploads/bukti_bayar/' . $item->bukti_bayar) }}" class="img-fluid mt-2" style="max-height: 300px;">
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Verifikasi -->
@if($item->status_pembayaran != 'TERBAYAR')
<div class="modal fade" id="verifikasiModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verifikasi Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('keuangan.update-status', $item->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status Pembayaran</label>
                        <select name="status_pembayaran" class="form-select" id="statusSelect{{ $item->id }}" required>
                            <option value="">Pilih Status</option>
                            <option value="TERBAYAR">Terbayar</option>
                            <option value="PERBAIKAN">Perbaikan</option>
                        </select>
                    </div>
                    <div class="mb-3" id="catatanDiv{{ $item->id }}" style="display: none;">
                        <label class="form-label">Catatan <span class="text-danger">*</span></label>
                        <textarea name="catatan_keuangan" class="form-control" rows="3" placeholder="Catatan untuk perbaikan pembayaran"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
@foreach($pembayaran as $item)
@if($item->status_pembayaran != 'TERBAYAR')
document.getElementById('statusSelect{{ $item->id }}').addEventListener('change', function() {
    const catatanDiv = document.getElementById('catatanDiv{{ $item->id }}');
    
    if (this.value === 'PERBAIKAN') {
        catatanDiv.style.display = 'block';
        catatanDiv.querySelector('textarea').required = true;
    } else {
        catatanDiv.style.display = 'none';
        catatanDiv.querySelector('textarea').required = false;
        catatanDiv.querySelector('textarea').value = '';
    }
});
@endif
@endforeach
</script>
</body>
</html>