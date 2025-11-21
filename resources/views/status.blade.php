@extends('layout.main')

@section('title', 'Status Pendaftaran - PPDB SMK Bakti Nusantara 666')

@section('content')
<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2 class="text-center text-primary mb-5 mt-4">Status Pendaftaran</h2>
            
            @if($pendaftar)
            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Informasi Pendaftaran</h5>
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
                            <h5 class="text-primary mb-3">Status</h5>
                            <div class="alert 
                                @if($pendaftar->status == 'SUBMIT') alert-warning
                                @elseif($pendaftar->status == 'VERIFIKASI') alert-info
                                @elseif($pendaftar->status == 'DITERIMA') alert-success
                                @elseif($pendaftar->status == 'DITOLAK') alert-danger
                                @elseif($pendaftar->status == 'PERBAIKAN') alert-warning
                                @elseif($pendaftar->status == 'SELESAI') alert-success
                                @else alert-secondary
                                @endif">
                                <i class="fas fa-info-circle me-2"></i>
                                Status: <strong>
                                    @if($pendaftar->status == 'PERBAIKAN') Perlu Perbaikan
                                    @elseif($pendaftar->status == 'SELESAI') Selesai
                                    @else {{ $pendaftar->status }}
                                    @endif
                                </strong>
                                
                                @if($pendaftar->status == 'PERBAIKAN' && $pendaftar->catatan_verifikasi)
                                <hr>
                                <strong>Catatan:</strong><br>
                                {{ $pendaftar->catatan_verifikasi }}
                                @endif
                            </div>
                            
                            @if($pendaftar->status == 'PERBAIKAN')
                            <div class="mt-3">
                                <a href="{{ url('/form') }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-2"></i>Isi Ulang Formulir
                                </a>
                            </div>
                            @endif
                            
                            @if($pendaftar->status == 'DITERIMA')
                            <div class="mt-4">
                                <h6 class="text-success mb-3"><i class="fas fa-money-bill-wave me-2"></i>Biaya Pendaftaran</h6>
                                <div class="alert alert-info">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>Biaya Pendaftaran {{ $pendaftar->gelombang->nama ?? '' }}</strong>
                                            <br><span class="h5 text-primary">Rp {{ number_format($pendaftar->gelombang->biaya_daftar ?? 150000, 0, ',', '.') }}</span>
                                        </div>
                                        <a href="{{ url('/pembayaran') }}" class="btn btn-success">
                                            <i class="fas fa-credit-card me-2"></i>Mulai Pembayaran
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            @if($pendaftar->status == 'SELESAI')
                            <div class="mt-4">
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <strong>Selamat! Pendaftaran Anda telah selesai.</strong>
                                </div>
                                <div class="text-center">
                                    <a href="{{ route('export.bukti-pendaftaran') }}" class="btn btn-success">
                                        <i class="fas fa-download me-2"></i>Download Bukti Pendaftaran
                                    </a>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="text-center">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>Anda belum melakukan pendaftaran.
                </div>
                <a href="{{ url('/form') }}" class="btn btn-primary">
                    <i class="fas fa-edit me-2"></i>Isi Formulir Pendaftaran
                </a>
            </div>
            @endif
        </div>
    </div>
</div>


@endsection