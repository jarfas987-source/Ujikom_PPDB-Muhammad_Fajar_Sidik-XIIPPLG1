<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Verifikasi Berkas - Verifikator Admin</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.verifikator_sidebar')

        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Verifikasi Berkas</h2>
                        <p class="text-muted mb-0">Kelola dan verifikasi berkas yang diupload pendaftar</p>
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Filter -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body">
                        <form method="GET" action="{{ route('verifikator.berkas') }}">
                            <div class="row align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label">Filter Jenis Berkas</label>
                                    <select name="jenis" class="form-select">
                                        <option value="">Semua Jenis</option>
                                        @foreach($jenisBerkas as $jenis)
                                        <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $jenis)) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Filter Status</label>
                                    <select name="valid" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="1" {{ request('valid') == '1' ? 'selected' : '' }}>Valid</option>
                                        <option value="0" {{ request('valid') == '0' ? 'selected' : '' }}>Belum Diverifikasi</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-filter me-2"></i>Filter
                                    </button>
                                    <a href="{{ route('verifikator.berkas') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Data Berkas -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="fw-bold mb-0">Data Berkas</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Pendaftaran</th>
                                        <th>Nama Pendaftar</th>
                                        <th>Jenis Berkas</th>
                                        <th>Nama File</th>
                                        <th>Ukuran</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($berkas as $item)
                                    <tr>
                                        <td>{{ $item->pendaftar->no_pendaftaran ?? '-' }}</td>
                                        <td>{{ $item->pendaftar->dataSiswa->nama ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ ucfirst(str_replace('_', ' ', $item->jenis)) }}
                                            </span>
                                        </td>
                                        <td>{{ $item->nama_file }}</td>
                                        <td>{{ $item->ukuran_kb }} KB</td>
                                        <td>
                                            <span class="badge {{ $item->valid ? 'bg-success' : 'bg-warning' }}">
                                                {{ $item->valid ? 'Valid' : 'Belum Diverifikasi' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ asset('uploads/berkas/' . $item->nama_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i>Lihat
                                                </a>
                                                <button type="button" class="btn btn-sm btn-outline-success" onclick="verifikasiBerkas({{ $item->id }}, '{{ $item->jenis }}', {{ $item->valid }}, '{{ $item->catatan }}')">
                                                    <i class="fas fa-check me-1"></i>Verifikasi
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data berkas</td>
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

<!-- Modal Verifikasi Berkas -->
<div class="modal fade" id="modalVerifikasiBerkas" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verifikasi Berkas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formVerifikasiBerkas">
                    <input type="hidden" id="berkasId">
                    <div class="mb-3">
                        <label class="form-label">Jenis Berkas</label>
                        <input type="text" id="jenisBerkas" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status Verifikasi</label>
                        <select id="statusValid" class="form-select" required>
                            <option value="">Pilih Status</option>
                            <option value="1">Valid</option>
                            <option value="0">Tidak Valid</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea id="catatanBerkas" class="form-control" rows="3" placeholder="Catatan verifikasi (opsional)"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="simpanVerifikasiBerkas()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function verifikasiBerkas(id, jenis, valid, catatan) {
    document.getElementById('berkasId').value = id;
    document.getElementById('jenisBerkas').value = jenis.replace('_', ' ').toUpperCase();
    document.getElementById('statusValid').value = valid;
    document.getElementById('catatanBerkas').value = catatan || '';
    
    new bootstrap.Modal(document.getElementById('modalVerifikasiBerkas')).show();
}

function simpanVerifikasiBerkas() {
    const berkasId = document.getElementById('berkasId').value;
    const valid = document.getElementById('statusValid').value;
    const catatan = document.getElementById('catatanBerkas').value;
    
    if (!valid) {
        alert('Silakan pilih status verifikasi');
        return;
    }
    
    fetch(`/verifikator-admin/verifikasi-berkas/${berkasId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            valid: parseInt(valid),
            catatan: catatan
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Status berkas berhasil diupdate');
            location.reload();
        } else {
            alert('Terjadi kesalahan');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan');
    });
}
</script>

</body>
</html>