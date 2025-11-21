@extends('layout.main')

@section('title', 'Panduan Pendaftaran - PPDB SMK Bakti Nusantara 666')

@section('content')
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

    .step-item {
        border-left: 3px solid #007bff;
        padding-left: 20px;
        margin-bottom: 25px;
        position: relative;
    }

    .step-number {
        background: #007bff;
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        position: absolute;
        left: -16px;
        top: 0;
    }
</style>

<div class="container mt-5 pt-5 fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="text-center text-primary mb-5 mt-4">Panduan Pendaftaran</h2>

            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <h5 class="text-primary mb-2">Buat Akun</h5>
                        <p class="mb-0">Daftar akun baru dengan email dan password yang mudah diingat.</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">2</div>
                        <h5 class="text-primary mb-2">Isi Data Siswa</h5>
                        <p class="mb-0">Lengkapi data pribadi seperti nama, NISN, tanggal lahir, dan nomor telepon.</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">3</div>
                        <h5 class="text-primary mb-2">Isi Data Orang Tua</h5>
                        <p class="mb-0">Masukkan nama dan pekerjaan ayah serta ibu.</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">4</div>
                        <h5 class="text-primary mb-2">Pilih Jurusan</h5>
                        <p class="mb-0">Pilih jurusan yang diinginkan: RPL, DKV, Animasi, Akuntansi, atau Pemasaran.</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">5</div>
                        <h5 class="text-primary mb-2">Upload Berkas</h5>
                        <p class="mb-0">Upload foto, ijazah, dan dokumen pendukung lainnya.</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">6</div>
                        <h5 class="text-primary mb-2">Bayar & Tunggu Hasil</h5>
                        <p class="mb-0">Lakukan pembayaran sesuai gelombang, lalu tunggu pengumuman hasil seleksi.</p>
                    </div>

                    <div class="alert alert-info mt-4">
                        <strong>Catatan:</strong> Pastikan semua data yang diisi sudah benar dan lengkap sebelum mengirim formulir.
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ url('/form') }}" class="btn btn-lg px-5 py-3 text-white" style="background: linear-gradient(45deg, #007bff, #0056b3); border: none; border-radius: 25px; font-weight: bold; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,123,255,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,123,255,0.3)'">
                            <i class="fas fa-edit me-2"></i>Mulai Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection