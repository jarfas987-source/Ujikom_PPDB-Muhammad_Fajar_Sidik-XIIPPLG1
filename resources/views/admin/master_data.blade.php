<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Master Data - Admin Panel</title>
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
                        <h2 class="fw-bold text-dark">Master Data</h2>
                        <p class="text-muted mb-0">Kelola data jurusan, gelombang, dan wilayah</p>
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

                <!-- Stats Card -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-graduation-cap text-primary" style="font-size: 2rem;"></i>
                                <h6>Total Jurusan</h6>
                                <h4 class="text-primary fw-bold">{{ $jurusan->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-calendar-alt text-success" style="font-size: 2rem;"></i>
                                <h6>Total Gelombang</h6>
                                <h4 class="text-success fw-bold">{{ $gelombang->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-map-marker-alt text-warning" style="font-size: 2rem;"></i>
                                <h6>Total Wilayah</h6>
                                <h4 class="text-warning fw-bold">{{ $wilayah->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs -->
                <ul class="nav nav-tabs mb-4" id="masterDataTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="jurusan-tab" data-bs-toggle="tab" data-bs-target="#jurusan" type="button" role="tab">
                            <i class="fas fa-graduation-cap me-2"></i>Jurusan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="gelombang-tab" data-bs-toggle="tab" data-bs-target="#gelombang" type="button" role="tab">
                            <i class="fas fa-calendar-alt me-2"></i>Gelombang
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="wilayah-tab" data-bs-toggle="tab" data-bs-target="#wilayah" type="button" role="tab">
                            <i class="fas fa-map-marker-alt me-2"></i>Wilayah
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="masterDataTabsContent">
                    <!-- Jurusan Tab -->
                    <div class="tab-pane fade show active" id="jurusan" role="tabpanel">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center" style="border-radius: 15px 15px 0 0;">
                                <h5 class="mb-0 fw-semibold">Data Jurusan</h5>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addJurusanModal">
                                    <i class="fas fa-plus me-2"></i>Tambah Jurusan
                                </button>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-4 py-3">No</th>
                                                <th class="py-3">Kode</th>
                                                <th class="py-3">Nama Jurusan</th>
                                                <th class="py-3">Kuota</th>
                                                <th class="py-3">Dibuat</th>
                                                <th class="py-3">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($jurusan as $index => $item)
                                            <tr>
                                                <td class="px-4 py-3">{{ $index + 1 }}</td>
                                                <td class="py-3"><span class="badge bg-primary">{{ $item->kode }}</span></td>
                                                <td class="py-3">{{ $item->nama }}</td>
                                                <td class="py-3">{{ $item->kuota }} siswa</td>
                                                <td class="py-3">{{ $item->created_at->format('d/m/Y') }}</td>
                                                <td class="py-3">
                                                    <div class="btn-group" role="group">
                                                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editJurusanModal{{ $item->id }}" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted">Belum ada data jurusan</p>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gelombang Tab -->
                    <div class="tab-pane fade" id="gelombang" role="tabpanel">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center" style="border-radius: 15px 15px 0 0;">
                                <h5 class="mb-0 fw-semibold">Data Gelombang</h5>
                                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addGelombangModal">
                                    <i class="fas fa-plus me-2"></i>Tambah Gelombang
                                </button>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-4 py-3">No</th>
                                                <th class="py-3">Nama</th>
                                                <th class="py-3">Tahun</th>
                                                <th class="py-3">Periode</th>
                                                <th class="py-3">Biaya Daftar</th>
                                                <th class="py-3">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($gelombang as $index => $item)
                                            <tr>
                                                <td class="px-4 py-3">{{ $index + 1 }}</td>
                                                <td class="py-3">{{ $item->nama }}</td>
                                                <td class="py-3"><span class="badge bg-info">{{ $item->tahun }}</span></td>
                                                <td class="py-3">{{ $item->tgl_mulai->format('d/m/Y') }} - {{ $item->tgl_selesai->format('d/m/Y') }}</td>
                                                <td class="py-3">Rp {{ number_format($item->biaya_daftar, 0, ',', '.') }}</td>
                                                <td class="py-3">
                                                    <div class="btn-group" role="group">
                                                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editGelombangModal{{ $item->id }}" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted">Belum ada data gelombang</p>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Wilayah Tab -->
                    <div class="tab-pane fade" id="wilayah" role="tabpanel">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center" style="border-radius: 15px 15px 0 0;">
                                <h5 class="mb-0 fw-semibold">Data Wilayah</h5>
                                <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#addWilayahModal">
                                    <i class="fas fa-plus me-2"></i>Tambah Wilayah
                                </button>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-4 py-3">No</th>
                                                <th class="py-3">Provinsi</th>
                                                <th class="py-3">Kabupaten</th>
                                                <th class="py-3">Kecamatan</th>
                                                <th class="py-3">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($wilayah as $index => $item)
                                            <tr>
                                                <td class="px-4 py-3">{{ $index + 1 }}</td>
                                                <td class="py-3">{{ $item->provinsi }}</td>
                                                <td class="py-3">{{ $item->kabupaten }}</td>
                                                <td class="py-3">{{ $item->kecamatan }}</td>
                                                <td class="py-3">
                                                    <div class="btn-group" role="group">
                                                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editWilayahModal{{ $item->id }}" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4">
                                                    <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted">Belum ada data wilayah</p>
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
    </div>
</div>

<!-- Modal Tambah Jurusan -->
<div class="modal fade" id="addJurusanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Jurusan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.master-data.store-jurusan') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Jurusan</label>
                        <input type="text" class="form-control" name="kode" required maxlength="10">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Jurusan</label>
                        <input type="text" class="form-control" name="nama" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kuota</label>
                        <input type="number" class="form-control" name="kuota" required min="1">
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

<!-- Modal Tambah Gelombang -->
<div class="modal fade" id="addGelombangModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Gelombang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.master-data.store-gelombang') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Gelombang</label>
                        <input type="text" class="form-control" name="nama" required maxlength="50">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" class="form-control" name="tahun" required min="2020" value="{{ date('Y') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="tgl_mulai" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" name="tgl_selesai" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Biaya Daftar</label>
                        <input type="number" class="form-control" name="biaya_daftar" required min="0" step="0.01">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Wilayah -->
<div class="modal fade" id="addWilayahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Wilayah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.master-data.store-wilayah') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Provinsi</label>
                        <input type="text" class="form-control" name="provinsi" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kabupaten</label>
                        <input type="text" class="form-control" name="kabupaten" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" class="form-control" name="kecamatan" required maxlength="100">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit untuk setiap Jurusan -->
@foreach($jurusan as $item)
<div class="modal fade" id="editJurusanModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Jurusan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.master-data.update-jurusan', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Jurusan</label>
                        <input type="text" class="form-control" name="kode" value="{{ $item->kode }}" required maxlength="10">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Jurusan</label>
                        <input type="text" class="form-control" name="nama" value="{{ $item->nama }}" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kuota</label>
                        <input type="number" class="form-control" name="kuota" value="{{ $item->kuota }}" required min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Modal Edit untuk setiap Gelombang -->
@foreach($gelombang as $item)
<div class="modal fade" id="editGelombangModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Gelombang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.master-data.update-gelombang', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Gelombang</label>
                        <input type="text" class="form-control" name="nama" value="{{ $item->nama }}" required maxlength="50">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" class="form-control" name="tahun" value="{{ $item->tahun }}" required min="2020">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="tgl_mulai" value="{{ $item->tgl_mulai->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" name="tgl_selesai" value="{{ $item->tgl_selesai->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Biaya Daftar</label>
                        <input type="number" class="form-control" name="biaya_daftar" value="{{ $item->biaya_daftar }}" required min="0" step="0.01">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Modal Edit untuk setiap Wilayah -->
@foreach($wilayah as $item)
<div class="modal fade" id="editWilayahModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Wilayah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.master-data.update-wilayah', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Provinsi</label>
                        <input type="text" class="form-control" name="provinsi" value="{{ $item->provinsi }}" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kabupaten</label>
                        <input type="text" class="form-control" name="kabupaten" value="{{ $item->kabupaten }}" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" class="form-control" name="kecamatan" value="{{ $item->kecamatan }}" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kelurahan</label>
                        <input type="text" class="form-control" name="kelurahan" value="{{ $item->kelurahan }}" maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" class="form-control" name="kodepos" value="{{ $item->kodepos }}" maxlength="10">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>