<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Detail Pendaftar - Verifikator Admin</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.verifikator_sidebar')

        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Detail Pendaftar</h2>
                        <p class="text-muted mb-0">{{ $pendaftar->no_pendaftaran }}</p>
                    </div>
                    <a href="/verifikator-admin/verifikasi" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="row">
                    <!-- Data Siswa -->
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Data Siswa</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr><td><strong>Nama</strong></td><td>: {{ $pendaftar->dataSiswa->nama ?? '-' }}</td></tr>
                                    <tr><td><strong>NISN</strong></td><td>: {{ $pendaftar->dataSiswa->nisn ?? '-' }}</td></tr>
                                    <tr><td><strong>Jenis Kelamin</strong></td><td>: {{ $pendaftar->dataSiswa->jk ?? '-' }}</td></tr>
                                    <tr><td><strong>Tempat, Tanggal Lahir</strong></td><td>: {{ $pendaftar->dataSiswa->tempat_lahir ?? '-' }}, {{ $pendaftar->dataSiswa->tanggal_lahir ?? '-' }}</td></tr>
                                    <tr><td><strong>Agama</strong></td><td>: {{ $pendaftar->dataSiswa->agama ?? '-' }}</td></tr>
                                    <tr><td><strong>No. HP</strong></td><td>: {{ $pendaftar->dataSiswa->hp ?? '-' }}</td></tr>
                                    <tr><td><strong>Peta Sebaran</strong></td><td>: {{ ($pendaftar->latitude && $pendaftar->longitude) ? 'Ada' : 'Tidak Ada' }}</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Data Orang Tua -->
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Data Orang Tua</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr><td><strong>Nama Ayah</strong></td><td>: {{ $pendaftar->dataOrtu->nama_ayah ?? '-' }}</td></tr>
                                    <tr><td><strong>Pekerjaan Ayah</strong></td><td>: {{ $pendaftar->dataOrtu->pekerjaan_ayah ?? '-' }}</td></tr>
                                    <tr><td><strong>Nama Ibu</strong></td><td>: {{ $pendaftar->dataOrtu->nama_ibu ?? '-' }}</td></tr>
                                    <tr><td><strong>Pekerjaan Ibu</strong></td><td>: {{ $pendaftar->dataOrtu->pekerjaan_ibu ?? '-' }}</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Asal Sekolah -->
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-school me-2"></i>Asal Sekolah</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr><td><strong>NPSN</strong></td><td>: {{ $pendaftar->asalSekolah->npsn ?? '-' }}</td></tr>
                                    <tr><td><strong>Nama Sekolah</strong></td><td>: {{ $pendaftar->asalSekolah->nama_sekolah ?? '-' }}</td></tr>
                                    <tr><td><strong>Kabupaten</strong></td><td>: {{ $pendaftar->asalSekolah->kabupaten ?? '-' }}</td></tr>
                                    <tr><td><strong>Nilai Rata-rata</strong></td><td>: {{ $pendaftar->asalSekolah->nilai_rata ?? '-' }}</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Alamat Pendaftar -->
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Alamat Pendaftar</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr><td><strong>Kabupaten</strong></td><td>: {{ $pendaftar->wilayah->kabupaten ?? '-' }}</td></tr>
                                    <tr><td><strong>Kecamatan</strong></td><td>: {{ $pendaftar->wilayah->kecamatan ?? '-' }}</td></tr>
                                    <tr><td><strong>Kelurahan</strong></td><td>: {{ $pendaftar->wilayah->kelurahan ?? '-' }}</td></tr>
                                    <tr><td><strong>Kode Pos</strong></td><td>: {{ $pendaftar->wilayah->kodepos ?? '-' }}</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Berkas Pendaftar -->
                    <div class="col-md-12 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-dark text-white">
                                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Berkas Pendaftar</h5>
                            </div>
                            <div class="card-body">
                                @if($pendaftar->berkas->count() > 0)
                                    <div class="row">
                                        @foreach($pendaftar->berkas as $berkas)
                                        <div class="col-md-6 mb-3">
                                            <div class="card border">
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="fw-bold mb-1">{{ ucfirst(str_replace('_', ' ', $berkas->jenis)) }}</h6>
                                                            <p class="text-muted small mb-2">{{ $berkas->nama_file }}</p>
                                                            <p class="text-muted small mb-0">Ukuran: {{ $berkas->ukuran_kb }} KB</p>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="badge {{ $berkas->valid ? 'bg-success' : 'bg-warning' }} mb-2">
                                                                {{ $berkas->valid ? 'Valid' : 'Belum Diverifikasi' }}
                                                            </span>
                                                            <br>
                                                            <a href="{{ asset('uploads/berkas/' . $berkas->nama_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye me-1"></i>Lihat
                                                            </a>
                                                        </div>
                                                    </div>
                                                    @if($berkas->catatan)
                                                    <div class="mt-2 p-2 bg-light rounded">
                                                        <small class="text-muted"><strong>Catatan:</strong> {{ $berkas->catatan }}</small>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-file-times fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada berkas yang diupload</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Status & Verifikasi -->
                    <div class="col-md-12 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Verifikasi</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('verifikator.update-status', $pendaftar->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Status Saat Ini</label>
                                        <span class="badge bg-secondary ms-2">{{ $pendaftar->status }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Update Status</label>
                                        <select name="status" class="form-select" id="statusSelect" required>
                                            <option value="">Pilih Status</option>
                                            <option value="DITERIMA">Diterima</option>
                                            <option value="DITOLAK">Ditolak</option>
                                            <option value="PERBAIKAN">Perlu Perbaikan</option>
                                        </select>
                                    </div>
                                    <div class="mb-3" id="catatanDiv" style="display: none;">
                                        <label class="form-label">Catatan <span class="text-danger">*</span></label>
                                        <textarea name="catatan" id="catatanField" class="form-control" rows="3" placeholder="Wajib diisi untuk status Perlu Perbaikan"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Update Status
                                    </button>
                                </form>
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
document.getElementById('statusSelect').addEventListener('change', function() {
    const catatanDiv = document.getElementById('catatanDiv');
    const catatanField = document.getElementById('catatanField');
    
    if (this.value === 'PERBAIKAN') {
        catatanDiv.style.display = 'block';
        catatanField.required = true;
    } else {
        catatanDiv.style.display = 'none';
        catatanField.required = false;
        catatanField.value = '';
    }
});
</script>

<!-- Modal Verifikasi Berkas -->
<div class="modal fade" id="modalVerifikasiBerkas" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verifikasi Berkas Pendaftar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formVerifikasiBerkas">
                    <div id="berkasList"></div>
                    <div class="mb-3" id="catatanDiv" style="display: none;">
                        <label class="form-label">Catatan untuk berkas tidak valid</label>
                        <textarea id="catatanBerkas" class="form-control" rows="3" placeholder="Wajib diisi untuk berkas yang tidak valid"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="simpanVerifikasiBerkas()">Simpan Verifikasi</button>
            </div>
        </div>
    </div>
</div>

<script>
function verifikasiBerkas() {
    const berkasList = @json($pendaftar->berkas);
    let html = '';
    
    berkasList.forEach((berkas, index) => {
        html += `
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="fw-bold">${berkas.jenis.replace('_', ' ').toUpperCase()}</h6>
                            <p class="text-muted small mb-0">${berkas.nama_file}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="berkas_${berkas.id}" id="valid_${berkas.id}" value="1" ${berkas.valid == 1 ? 'checked' : ''} onchange="toggleCatatan()">
                                <label class="form-check-label" for="valid_${berkas.id}">Valid</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="berkas_${berkas.id}" id="invalid_${berkas.id}" value="0" ${berkas.valid == 0 ? 'checked' : ''} onchange="toggleCatatan()">
                                <label class="form-check-label" for="invalid_${berkas.id}">Tidak Valid</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    document.getElementById('berkasList').innerHTML = html;
    document.getElementById('catatanBerkas').value = '';
    toggleCatatan();
    
    new bootstrap.Modal(document.getElementById('modalVerifikasiBerkas')).show();
}

function toggleCatatan() {
    const invalidInputs = document.querySelectorAll('input[type="radio"][value="0"]:checked');
    const catatanDiv = document.getElementById('catatanDiv');
    const catatanField = document.getElementById('catatanBerkas');
    
    if (invalidInputs.length > 0) {
        catatanDiv.style.display = 'block';
        catatanField.required = true;
    } else {
        catatanDiv.style.display = 'none';
        catatanField.required = false;
    }
}

function simpanVerifikasiBerkas() {
    const berkasList = @json($pendaftar->berkas);
    const catatan = document.getElementById('catatanBerkas').value;
    const invalidInputs = document.querySelectorAll('input[type="radio"][value="0"]:checked');
    
    if (invalidInputs.length > 0 && !catatan.trim()) {
        alert('Catatan wajib diisi untuk berkas yang tidak valid');
        return;
    }
    
    const promises = berkasList.map(berkas => {
        const validInput = document.querySelector(`input[name="berkas_${berkas.id}"]:checked`);
        if (!validInput) return Promise.resolve();
        
        const isValid = parseInt(validInput.value);
        const berkasData = {
            valid: isValid,
            catatan: isValid === 0 ? catatan : null
        };
        
        return fetch(`/verifikator-admin/verifikasi-berkas/${berkas.id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(berkasData)
        });
    });
    
    Promise.all(promises)
        .then(() => {
            alert('Verifikasi berkas berhasil disimpan');
            location.reload();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
}
</script>

</body>
</html>