@extends('layout.main')

@section('title', 'Formulir Pendaftaran - PPDB SMK Bakti Nusantara 666')

@section('content')

@if(isset($sudahDaftar) && $sudahDaftar)
<!-- Modal untuk user yang sudah daftar -->
<div class="modal fade" id="sudahDaftarModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-info-circle text-primary me-2"></i>Informasi</h5>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-check-circle text-success mb-3" style="font-size: 3rem;"></i>
                <h5>Anda telah mengisi formulir</h5>
                <p class="text-muted">Anda sudah melakukan pendaftaran sebelumnya.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ url('/status') }}" class="btn btn-primary">
                    <i class="fas fa-eye me-2"></i>Lihat Status Pendaftaran
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = new bootstrap.Modal(document.getElementById('sudahDaftarModal'));
    modal.show();
});
</script>
@endif
<style>
.fade-in {
    opacity: 0;
    animation: fadeIn 0.8s ease-in-out forwards;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
<div class="container mt-5 pt-5 fade-in">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2 class="text-center text-primary mb-5 mt-4">Formulir Pendaftaran Siswa Baru</h2>
            
            @if(isset($sudahDaftar) && $sudahDaftar)
            <div class="text-center">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>Anda sudah melakukan pendaftaran sebelumnya.
                </div>
            </div>
            @else

            <!-- Alert Messages -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <form action="{{ route('form.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Pilihan Gelombang & Jurusan -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Pilihan Pendaftaran</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Gelombang Pendaftaran</label>
                                    <select class="form-select" name="gelombang_id" required>
                                        <option value="">Pilih Gelombang</option>
                                        @foreach($gelombang as $item)
                                        <option value="{{ $item->id }}" {{ (isset($existingPendaftar) && $existingPendaftar->gelombang_id == $item->id) ? 'selected' : '' }}>{{ $item->nama }} ({{ $item->tahun }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Program Keahlian</label>
                                    <select class="form-select" name="jurusan_id" required>
                                        <option value="">Pilih Program Keahlian</option>
                                        @foreach($jurusan as $item)
                                        <option value="{{ $item->id }}" {{ (isset($existingPendaftar) && $existingPendaftar->jurusan_id == $item->id) ? 'selected' : '' }}>{{ $item->nama }} ({{ $item->kode }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Wilayah Alamat</label>
                                    <select class="form-select" name="wilayah_id" required>
                                        <option value="">Pilih Wilayah</option>
                                        @foreach($wilayah as $item)
                                        <option value="{{ $item->id }}" {{ (isset($existingPendaftar) && $existingPendaftar->wilayah_id == $item->id) ? 'selected' : '' }}>{{ $item->kabupaten }}, {{ $item->kecamatan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Identitas Siswa -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Identitas Siswa</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" name="nama" value="{{ $existingPendaftar->dataSiswa->nama ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">NISN</label>
                                    <input type="text" class="form-control" name="nisn" value="{{ $existingPendaftar->dataSiswa->nisn ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tempat Lahir</label>
                                    <input type="text" class="form-control" name="tempat_lahir" value="{{ $existingPendaftar->dataSiswa->tempat_lahir ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control" name="tanggal_lahir" value="{{ $existingPendaftar->dataSiswa->tanggal_lahir ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" name="jk" required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" {{ (isset($existingPendaftar) && $existingPendaftar->dataSiswa && $existingPendaftar->dataSiswa->jk == 'L') ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ (isset($existingPendaftar) && $existingPendaftar->dataSiswa && $existingPendaftar->dataSiswa->jk == 'P') ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Agama</label>
                                    <input type="text" class="form-control" name="agama" value="{{ $existingPendaftar->dataSiswa->agama ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No. Telepon</label>
                                    <input type="tel" class="form-control" name="hp" value="{{ $existingPendaftar->dataSiswa->hp ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Berat Badan (kg)</label>
                                    <input type="number" class="form-control" name="bb" step="0.01" value="{{ $existingPendaftar->dataSiswa->bb ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tinggi Badan (cm)</label>
                                    <input type="number" class="form-control" name="tb" step="0.01" value="{{ $existingPendaftar->dataSiswa->tb ?? '' }}" required>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea class="form-control" name="alamat" rows="3" required>{{ $existingPendaftar->dataSiswa->alamat ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Data Orang Tua -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Data Orang Tua</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Ayah</label>
                                    <input type="text" class="form-control" name="nama_ayah" value="{{ $existingPendaftar->dataOrtu->nama_ayah ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Ibu</label>
                                    <input type="text" class="form-control" name="nama_ibu" value="{{ $existingPendaftar->dataOrtu->nama_ibu ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Pekerjaan Ayah</label>
                                    <input type="text" class="form-control" name="pekerjaan_ayah" value="{{ $existingPendaftar->dataOrtu->pekerjaan_ayah ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Pekerjaan Ibu</label>
                                    <input type="text" class="form-control" name="pekerjaan_ibu" value="{{ $existingPendaftar->dataOrtu->pekerjaan_ibu ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Penghasilan Ayah</label>
                                    <input type="text" class="form-control" name="penghasilan_ayah" value="{{ $existingPendaftar->dataOrtu->penghasilan_ayah ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Penghasilan Ibu</label>
                                    <input type="text" class="form-control" name="penghasilan_ibu" value="{{ $existingPendaftar->dataOrtu->penghasilan_ibu ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No. Telepon Ayah</label>
                                    <input type="tel" class="form-control" name="hp_ayah" value="{{ $existingPendaftar->dataOrtu->hp_ayah ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No. Telepon Ibu</label>
                                    <input type="tel" class="form-control" name="hp_ibu" value="{{ $existingPendaftar->dataOrtu->hp_ibu ?? '' }}" required>
                                </div>
                            </div>
                        </div>

                        <!-- Asal Sekolah -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Asal Sekolah</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">NPSN</label>
                                    <input type="text" class="form-control" name="npsn" value="{{ $existingPendaftar->asalSekolah->npsn ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Sekolah</label>
                                    <input type="text" class="form-control" name="nama_sekolah" value="{{ $existingPendaftar->asalSekolah->nama_sekolah ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kabupaten Sekolah</label>
                                    <input type="text" class="form-control" name="kabupaten_sekolah" value="{{ $existingPendaftar->asalSekolah->kabupaten ?? '' }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nilai Rata-rata</label>
                                    <input type="number" class="form-control" name="nilai_rata" step="0.01" min="0" max="100" value="{{ $existingPendaftar->asalSekolah->nilai_rata ?? '' }}" required>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Dokumen -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Upload Dokumen</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fotokopi Ijazah SMP/MTs</label>
                                    <input type="file" class="form-control" name="ijazah" accept=".pdf,.jpg,.jpeg,.png" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fotokopi KTP Orang Tua</label>
                                    <input type="file" class="form-control" name="ktp_ortu" accept=".pdf,.jpg,.jpeg,.png" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fotokopi Kartu Keluarga</label>
                                    <input type="file" class="form-control" name="kartu_keluarga" accept=".pdf,.jpg,.jpeg,.png" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fotokopi Akta Kelahiran</label>
                                    <input type="file" class="form-control" name="akta_kelahiran" accept=".pdf,.jpg,.jpeg,.png" required>
                                </div>
                            </div>
                            <div class="alert alert-info">
                                <small><i class="fas fa-info-circle me-2"></i>Format file yang diterima: PDF, JPG, JPEG, dan PNG.</small>
                            </div>
                        </div>

                        <!-- Biaya Pendaftaran -->
                        <div class="mb-4">
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-money-bill-wave me-2"></i>Biaya Pendaftaran</h6>
                                <p class="mb-0">Biaya pendaftaran dapat dibayarkan setelah formulir ini di terima.</p>
                            </div>
                        </div>

                        <!-- Warning Text -->
                        <div class="text-center mb-3">
                            <small class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i>Pastikan data Anda telah sesuai dan benar sebelum mengirim formulir.</small>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-lg px-5 py-3 text-white" style="background: linear-gradient(45deg, #007bff, #0056b3); border: none; border-radius: 25px; font-weight: bold; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,123,255,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,123,255,0.3)'">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    if (!confirm('Apakah Anda yakin data yang diisi sudah benar? Data yang sudah dikirim tidak dapat diubah kembali.')) {
        e.preventDefault();
    }
});
</script>

@endif

@endsection
