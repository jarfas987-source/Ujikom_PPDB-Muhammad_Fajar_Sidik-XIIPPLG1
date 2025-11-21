<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Monitoring Berkas - Admin Panel</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.admin_sidebar')

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <!-- Alert Messages -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Monitoring Berkas</h2>
                        <p class="text-muted mb-0">Kelola data pendaftar dan verifikasi berkas</p>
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

                <!-- Filter -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.monitoring-berkas') }}">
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
                                    <a href="{{ route('admin.monitoring-berkas') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Stats Card -->
                <div class="row mb-4">
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3 offset-lg-1">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center py-3">
                                <i class="fas fa-user-graduate fa-2x text-primary mb-2"></i>
                                <h6 class="fw-semibold mb-1">Total Pendaftar</h6>
                                <h4 class="text-primary fw-bold mb-0">{{ $pendaftar->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center py-3">
                                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                                <h6 class="fw-semibold mb-1">Menunggu Verifikasi</h6>
                                <h4 class="text-warning fw-bold mb-0">{{ $pendaftar->where('status', 'SUBMIT')->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center py-3">
                                <i class="fas fa-credit-card fa-2x text-info mb-2"></i>
                                <h6 class="fw-semibold mb-1">Menunggu Pembayaran</h6>
                                <h4 class="text-info fw-bold mb-0">{{ \App\Models\Pembayaran::where('status_pembayaran', 'PENDING')->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center py-3">
                                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                <h6 class="fw-semibold mb-1">Selesai</h6>
                                <h4 class="text-success fw-bold mb-0">{{ $pendaftar->where('status', 'SELESAI')->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-body text-center py-3">
                                <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                                <h6 class="fw-semibold mb-1">Ditolak</h6>
                                <h4 class="text-danger fw-bold mb-0">{{ $pendaftar->where('status', 'DITOLAK')->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                        <h5 class="mb-0 fw-semibold">Daftar Pendaftar</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="px-4 py-3">No</th>
                                        <th class="py-3">No. Pendaftaran</th>
                                        <th class="py-3">Nama Siswa</th>
                                        <th class="py-3">Jurusan</th>
                                        <th class="py-3">Gelombang</th>
                                        <th class="py-3">Wilayah</th>
                                        <th class="py-3">Status</th>
                                        <th class="py-3">Berkas</th>
                                        <th class="py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendaftar as $index => $item)
                                    <tr>
                                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                                        <td class="py-3"><span class="badge bg-info">{{ $item->no_pendaftaran }}</span></td>
                                        <td class="py-3">
                                            <div>
                                                <strong>{{ $item->dataSiswa->nama ?? 'Belum diisi' }}</strong>
                                                <br><small class="text-muted">{{ $item->user->email }}</small>
                                            </div>
                                        </td>
                                        <td class="py-3">{{ $item->jurusan->nama ?? '-' }}</td>
                                        <td class="py-3">{{ $item->gelombang->nama ?? '-' }}</td>
                                        <td class="py-3">{{ $item->wilayah->kabupaten ?? '-' }}</td>
                                        <td class="py-3">
                                            @if($item->status == 'SUBMIT')
                                                <span class="badge bg-warning">Menunggu Verifikasi</span>
                                            @elseif($item->status == 'DITERIMA')
                                                <span class="badge bg-success">Lolos</span>
                                            @elseif($item->status == 'SELESAI')
                                                <span class="badge bg-success">Selesai</span>
                                            @elseif($item->status == 'DITOLAK')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @elseif($item->status == 'PERBAIKAN')
                                                <span class="badge bg-info">Perlu Perbaikan</span>
                                            @elseif($item->status == 'DITERIMA' && !\App\Models\Pembayaran::where('pendaftar_id', $item->id)->where('status_pembayaran', 'TERBAYAR')->exists())
                                                <span class="badge bg-warning">Menunggu Pembayaran</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $item->status }}</span>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            <span class="badge bg-secondary">{{ $item->berkas_count ?? $item->berkas->count() }} berkas</span>
                                        </td>
                                        <td class="py-3">
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}" title="Edit Data">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete({{ $item->id }})" title="Hapus Data">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <i class="fas fa-user-graduate fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Belum ada data pendaftar</p>
                                        </td>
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

<!-- Modal Detail & Status untuk setiap pendaftar -->
@foreach($pendaftar as $item)
<!-- Modal Detail -->
<div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pendaftar - {{ $item->no_pendaftaran }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-primary">Data Siswa</h6>
                        @if($item->dataSiswa)
                        <p><strong>NISN:</strong> {{ $item->dataSiswa->nisn }}</p>
                        <p><strong>Nama:</strong> {{ $item->dataSiswa->nama }}</p>
                        <p><strong>JK:</strong> {{ $item->dataSiswa->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                        <p><strong>TTL:</strong> {{ $item->dataSiswa->tempat_lahir }}, {{ $item->dataSiswa->tanggal_lahir->format('d/m/Y') }}</p>
                        @else
                        <p class="text-muted">Data siswa belum diisi</p>
                        @endif

                        <h6 class="fw-bold mt-3 text-primary">Asal Sekolah</h6>
                        @if($item->asalSekolah)
                        <p><strong>NPSN:</strong> {{ $item->asalSekolah->npsn }}</p>
                        <p><strong>Nama:</strong> {{ $item->asalSekolah->nama_sekolah }}</p>
                        <p><strong>Nilai Rata-rata:</strong> {{ $item->asalSekolah->nilai_rata }}</p>
                        @else
                        <p class="text-muted">Data asal sekolah belum diisi</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-primary">Data Orang Tua</h6>
                        @if($item->dataOrtu)
                        <p><strong>Ayah:</strong> {{ $item->dataOrtu->nama_ayah }}</p>
                        <p><strong>Pekerjaan:</strong> {{ $item->dataOrtu->pekerjaan_ayah }}</p>
                        <p><strong>Ibu:</strong> {{ $item->dataOrtu->nama_ibu }}</p>
                        <p><strong>Pekerjaan:</strong> {{ $item->dataOrtu->pekerjaan_ibu }}</p>
                        @else
                        <p class="text-muted">Data orang tua belum diisi</p>
                        @endif

                        <h6 class="fw-bold mt-3 text-primary">Berkas</h6>
                        @forelse($item->berkas as $berkas)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ $berkas->jenis }}</span>
                            @if($berkas->valid == 1)
                                <i class="fas fa-check-circle text-success"></i>
                            @endif
                        </div>
                        @empty
                        <p class="text-muted">Belum ada berkas</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Data Pendaftar - {{ $item->no_pendaftaran }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.monitoring-berkas.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary">Data Siswa</h6>
                            <div class="mb-3">
                                <label class="form-label">NISN</label>
                                <input type="text" class="form-control" name="nisn" value="{{ $item->dataSiswa->nisn ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" name="nama" value="{{ $item->dataSiswa->nama ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select class="form-select" name="jk">
                                    <option value="L" {{ ($item->dataSiswa->jk ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ ($item->dataSiswa->jk ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary">Data Orang Tua</h6>
                            <div class="mb-3">
                                <label class="form-label">Nama Ayah</label>
                                <input type="text" class="form-control" name="nama_ayah" value="{{ $item->dataOrtu->nama_ayah ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Ibu</label>
                                <input type="text" class="form-control" name="nama_ibu" value="{{ $item->dataOrtu->nama_ibu ?? '' }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data pendaftar ini?')) {
        // Buat form untuk delete
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/monitoring-berkas/' + id + '/delete';
        
        // Tambahkan CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfToken);
        
        // Tambahkan method DELETE
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
</body>
</html>