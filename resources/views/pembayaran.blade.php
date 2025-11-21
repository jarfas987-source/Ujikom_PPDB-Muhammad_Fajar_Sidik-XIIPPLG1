@extends('layout.main')

@section('title', 'Pembayaran - PPDB SMK Bakti Nusantara 666')

@section('content')
<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2 class="text-center text-primary mb-5 mt-4">Pembayaran Pendaftaran</h2>
            
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            
            @if($pendaftar && $pendaftar->status == 'SELESAI')
            <div class="text-center">
                <div class="card border-success shadow-lg">
                    <div class="card-body py-5">
                        <i class="fas fa-check-circle fa-4x text-success mb-4"></i>
                        <h3 class="text-success fw-bold mb-3">Pembayaran Selesai!</h3>
                        <p class="text-muted mb-4">Lihat halaman status pendaftaran untuk info lebih lanjut</p>
                        <a href="{{ url('/status') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-eye me-2"></i>Lihat Status Pendaftaran
                        </a>
                    </div>
                </div>
            </div>
            @elseif($pendaftar && ($pendaftar->status == 'DITERIMA' || $pendaftar->status == 'PERBAIKAN BAYAR'))
            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <!-- Info Pembayaran -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Informasi Pembayaran</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>No. Pendaftaran</strong></td>
                                    <td>: {{ $pendaftar->no_pendaftaran }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama</strong></td>
                                    <td>: {{ $pendaftar->dataSiswa->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Gelombang</strong></td>
                                    <td>: {{ $pendaftar->gelombang->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jurusan</strong></td>
                                    <td>: {{ $pendaftar->jurusan->nama ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-success mb-3">Biaya Pendaftaran</h5>
                            <div class="alert alert-info">
                                <div class="text-center">
                                    <h3 class="text-primary fw-bold">Rp {{ number_format($pendaftar->gelombang->biaya_daftar ?? 150000, 0, ',', '.') }}</h3>
                                    <small class="text-muted">Biaya Pendaftaran {{ $pendaftar->gelombang->nama ?? '' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                        $pembayaranAktif = $pendaftar->pembayaran->whereIn('status_pembayaran', ['PENDING', 'PERBAIKAN']);
                        $pembayaranTerbayar = $pendaftar->pembayaran->where('status_pembayaran', 'TERBAYAR');
                    @endphp
                    
                    @php
                        $pembayaranPerbaikan = $pendaftar->pembayaran->where('status_pembayaran', 'PERBAIKAN')->first();
                    @endphp
                    
                    @if($pembayaranTerbayar->isNotEmpty())
                    <!-- Status Terbayar -->
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Status Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-success">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <strong>Status:</strong> <span class="badge bg-success">Terbayar</span><br>
                                        <strong>Metode:</strong> {{ $pembayaranTerbayar->first()->metode_pembayaran }}<br>
                                        <strong>Nominal:</strong> Rp {{ number_format($pembayaranTerbayar->first()->nominal, 0, ',', '.') }}
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <i class="fas fa-check-circle fa-3x text-success"></i>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    @elseif($pendaftar->status == 'PERBAIKAN BAYAR')
                    <!-- Pembayaran Perlu Perbaikan -->
                    <div class="card border-warning">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Perbaikan Bayar</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <strong>Catatan:</strong> {{ $pembayaranPerbaikan->catatan_keuangan }}
                            </div>
                            <div class="text-center">
                                <button class="btn btn-primary" onclick="showPaymentOptions()">
                                    <i class="fas fa-redo me-2"></i>Ulangi Pembayaran
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Form Pembayaran (Hidden) -->
                    <div id="paymentForm" class="card border-primary mt-3" style="display: none;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Pilih Metode Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-6 col-md-4 mb-3">
                                    <button class="btn btn-outline-primary w-100 h-100 py-3" onclick="selectPayment('DANA')">
                                        <i class="fas fa-wallet fa-2x mb-2"></i><br>DANA
                                    </button>
                                </div>
                                <div class="col-6 col-md-4 mb-3">
                                    <button class="btn btn-outline-primary w-100 h-100 py-3" onclick="selectPayment('Supermarket')">
                                        <i class="fas fa-store fa-2x mb-2"></i><br>Supermarket
                                    </button>
                                </div>
                                <div class="col-6 col-md-4 mb-3">
                                    <button class="btn btn-outline-primary w-100 h-100 py-3" onclick="selectPayment('Kartu Kredit')">
                                        <i class="fas fa-credit-card fa-2x mb-2"></i><br>Kartu Kredit
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Form Upload Bukti -->
                            <div id="uploadForm2" style="display: none;">
                                <div class="alert alert-warning">
                                    <strong>Metode Terpilih: </strong><span id="selectedMethod2"></span><br>
                                    <strong>Kirim ke rekening berikut: </strong>123-456-789 (Bank BCA a.n SMK Bakti Nusantara 666)
                                </div>
                                <form action="{{ route('pembayaran.upload') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Upload Bukti Pembayaran <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" name="bukti_bayar" accept="image/*,.pdf" required>
                                        <small class="text-muted">Format: JPG, PNG, PDF.</small>
                                    </div>
                                    <input type="hidden" name="metode_pembayaran" id="hiddenMethod2">
                                    <input type="hidden" name="nominal" value="{{ $pendaftar->gelombang->biaya_daftar ?? 150000 }}">
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success btn-lg px-5">
                                            <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @elseif($pembayaranAktif->isEmpty())
                    <!-- Form Pembayaran -->
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Pilih Metode Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-6 col-md-4 mb-3">
                                    <button class="btn btn-outline-primary w-100 h-100 py-3" onclick="selectPayment('DANA')">
                                        <i class="fas fa-wallet fa-2x mb-2"></i><br>DANA
                                    </button>
                                </div>
                                <div class="col-6 col-md-4 mb-3">
                                    <button class="btn btn-outline-primary w-100 h-100 py-3" onclick="selectPayment('Supermarket')">
                                        <i class="fas fa-store fa-2x mb-2"></i><br>Supermarket
                                    </button>
                                </div>
                                <div class="col-6 col-md-4 mb-3">
                                    <button class="btn btn-outline-primary w-100 h-100 py-3" onclick="selectPayment('Kartu Kredit')">
                                        <i class="fas fa-credit-card fa-2x mb-2"></i><br>Kartu Kredit
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Form Upload Bukti -->
                            <div id="uploadForm" style="display: none;">
                                <div class="alert alert-warning">
                                    <strong>Metode Terpilih: </strong><span id="selectedMethod"></span><br>
                                    <strong>Kirim ke rekening berikut: </strong>123-456-789 (Bank BCA a.n SMK Bakti Nusantara 666)
                                </div>
                                <form action="{{ route('pembayaran.upload') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Upload Bukti Pembayaran <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" name="bukti_bayar" accept="image/*,.pdf" required>
                                        <small class="text-muted">Format: JPG, PNG, PDF</small>
                                    </div>
                                    <input type="hidden" name="metode_pembayaran" id="hiddenMethod">
                                    <input type="hidden" name="nominal" value="{{ $pendaftar->gelombang->biaya_daftar ?? 150000 }}">
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success btn-lg px-5">
                                            <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- Status Pembayaran -->
                    <div class="card border-info">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Status Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            @foreach($pendaftar->pembayaran->whereIn('status_pembayaran', ['PENDING', 'PERBAIKAN']) as $pembayaran)
                            <div class="alert 
                                @if($pembayaran->status_pembayaran == 'PENDING') alert-warning
                                @elseif($pembayaran->status_pembayaran == 'TERBAYAR') alert-success
                                @endif">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <strong>Metode:</strong> {{ $pembayaran->metode_pembayaran }}<br>
                                        <strong>Nominal:</strong> Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}<br>
                                        <strong>Status:</strong> 
                                        @if($pembayaran->status_pembayaran == 'PENDING')
                                            <span class="badge bg-warning">Menunggu Verifikasi</span>
                                        @elseif($pembayaran->status_pembayaran == 'PERBAIKAN')
                                            <span class="badge bg-info">Perlu Perbaikan</span>
                                        @elseif($pembayaran->status_pembayaran == 'TERBAYAR')
                                            <span class="badge bg-success">Terbayar</span>
                                        @endif
                                    </div>
                                    <div class="col-md-4 text-center">
                                        @if($pembayaran->status_pembayaran == 'PENDING')
                                            <i class="fas fa-clock fa-3x text-warning"></i>
                                        @elseif($pembayaran->status_pembayaran == 'PERBAIKAN')
                                            <i class="fas fa-exclamation-triangle fa-3x text-info"></i>
                                        @elseif($pembayaran->status_pembayaran == 'TERBAYAR')
                                            <i class="fas fa-check-circle fa-3x text-success"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @else
            <div class="text-center">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    @if(!$pendaftar)
                        Anda belum melakukan pendaftaran.
                    @elseif($pendaftar->status != 'DITERIMA')
                        Pembayaran belum dapat dilakukan. Status pendaftaran Anda: <strong>{{ $pendaftar->status }}</strong>
                    @else
                        Tidak ada pembayaran yang perlu dilakukan.
                    @endif
                </div>
                @if(!$pendaftar)
                <a href="{{ url('/form') }}" class="btn btn-primary">
                    <i class="fas fa-edit me-2"></i>Isi Formulir Pendaftaran
                </a>
                @else
                <a href="{{ url('/status') }}" class="btn btn-primary">
                    <i class="fas fa-eye me-2"></i>Lihat Status Pendaftaran
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function selectPayment(method) {
    // For original form
    if (document.getElementById('selectedMethod')) {
        document.getElementById('selectedMethod').textContent = method;
        document.getElementById('hiddenMethod').value = method;
        document.getElementById('uploadForm').style.display = 'block';
        document.getElementById('uploadForm').scrollIntoView({ behavior: 'smooth' });
    }
    
    // For retry form
    if (document.getElementById('selectedMethod2')) {
        document.getElementById('selectedMethod2').textContent = method;
        document.getElementById('hiddenMethod2').value = method;
        document.getElementById('uploadForm2').style.display = 'block';
        document.getElementById('uploadForm2').scrollIntoView({ behavior: 'smooth' });
    }
}

function showPaymentOptions() {
    document.getElementById('paymentForm').style.display = 'block';
    document.getElementById('paymentForm').scrollIntoView({ behavior: 'smooth' });
}
</script>

@endsection
