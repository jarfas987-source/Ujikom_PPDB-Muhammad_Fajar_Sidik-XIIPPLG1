@extends('layout.main')

@section('title', 'Beranda - PPDB SMK Bakti Nusantara 666')

@section('content')
<!-- Banner Start -->
<section class="banner-section">
  <div class="banner-container">
    <img src="{{ asset('assets/img/baknus_banner.png') }}" alt="Banner PPDB" class="banner-image">
    <div class="banner-overlay"></div>
    <div class="banner-text">
      @auth
        <h1>Selamat Datang, {{ Auth::user()->nama }}!</h1>
        <h2>PPDB SMK Bakti Nusantara 666 - Tahun Ajaran 2025/2026</h2>
      @else
        <h1>Selamat Datang di PPDB SMK Bakti Nusantara 666</h1>
        <h2>Tahun Ajaran 2025/2026</h2>
      @endauth
    </div>
    <div class="banner-motto">
      <h3>Membentuk karakter <em>SAJUTA</em>:</h3>
      <h4><em>Santun, Jujur, Taat</em></h4>
    </div>
  </div>
</section>
<!-- Banner End -->

<!-- Main Content -->
<section class="main-content py-5">
  <div class="container">
    <!-- Program Keahlian -->
    <div class="text-center mb-5">
      <h2>Program Keahlian</h2>
      <p class="mt-3">Pilih program keahlian yang sesuai dengan minat dan bakat Anda</p>
    </div>
    <div class="row justify-content-center mb-5">
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
          <div class="card-body text-center">
            <div class="mb-3">
              <img src="{{ asset('assets/img/logo/RPL.png') }}" alt="RPL" width="60" height="60">
            </div>
            <h5 class="card-title">Rekayasa Perangkat Lunak</h5>
            <p class="card-text">Mempelajari pengembangan aplikasi, website, dan sistem informasi.</p>
            <ul class="list-unstyled text-start">
              <li><i class="fas fa-check text-success me-2"></i>Pemrograman Web</li>
              <li><i class="fas fa-check text-success me-2"></i>Mobile Development</li>
              <li><i class="fas fa-check text-success me-2"></i>Database Management</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
          <div class="card-body text-center">
            <div class="mb-3">
              <img src="{{ asset('assets/img/logo/DKV.png') }}" alt="DKV" width="60" height="60">
            </div>
            <h5 class="card-title">Desain Komunikasi Visual</h5>
            <p class="card-text">Mempelajari desain grafis, branding, dan komunikasi visual.</p>
            <ul class="list-unstyled text-start">
              <li><i class="fas fa-check text-success me-2"></i>Desain Grafis</li>
              <li><i class="fas fa-check text-success me-2"></i>Branding & Logo</li>
              <li><i class="fas fa-check text-success me-2"></i>Layout Design</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
          <div class="card-body text-center">
            <div class="mb-3">
              <img src="{{ asset('assets/img/logo/Animasi.png') }}" alt="Animasi" width="60" height="60">
            </div>
            <h5 class="card-title">Animasi</h5>
            <p class="card-text">Mempelajari pembuatan animasi 2D, 3D, dan motion graphics.</p>
            <ul class="list-unstyled text-start">
              <li><i class="fas fa-check text-success me-2"></i>Animasi 2D & 3D</li>
              <li><i class="fas fa-check text-success me-2"></i>Motion Graphics</li>
              <li><i class="fas fa-check text-success me-2"></i>Video Editing</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
          <div class="card-body text-center">
            <div class="mb-3">
              <img src="{{ asset('assets/img/logo/AKT.png') }}" alt="Akuntansi" width="60" height="60">
            </div>
            <h5 class="card-title">Akuntansi</h5>
            <p class="card-text">Mempelajari pencatatan, pengelolaan, dan pelaporan keuangan perusahaan.</p>
            <ul class="list-unstyled text-start">
              <li><i class="fas fa-check text-success me-2"></i>Pembukuan</li>
              <li><i class="fas fa-check text-success me-2"></i>Laporan Keuangan</li>
              <li><i class="fas fa-check text-success me-2"></i>Perpajakan</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
          <div class="card-body text-center">
            <div class="mb-3">
              <img src="{{ asset('assets/img/logo/Pemasaran.png') }}" alt="Pemasaran" width="60" height="60">
            </div>
            <h5 class="card-title">Pemasaran</h5>
            <p class="card-text">Mempelajari strategi pemasaran, digital marketing, dan manajemen penjualan.</p>
            <ul class="list-unstyled text-start">
              <li><i class="fas fa-check text-success me-2"></i>Digital Marketing</li>
              <li><i class="fas fa-check text-success me-2"></i>Sales Management</li>
              <li><i class="fas fa-check text-success me-2"></i>Market Research</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <hr class="my-5">

    <!-- Timeline Pendaftaran -->
    <div class="text-center mb-5">
      <h2>Informasi Gelombang Pendaftaran</h2>
    </div>
    <div class="row justify-content-center mb-5">
      <div class="col-lg-10">
        <div class="timeline">
          <!-- Gelombang Pertama -->
          <div class="row justify-content-center mb-4">
            <div class="col-12 text-center mb-3">
              <h4 class="text-primary fw-bold">GELOMBANG PERTAMA</h4>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card text-center h-100 border-primary">
                <div class="card-body">
                  <div class="mb-3">
                    <i class="fas fa-calendar-alt fa-2x text-primary"></i>
                  </div>
                  <h6 class="card-title">Pendaftaran Gelombang Pertama</h6>
                  <p class="card-text"><strong>1 November - 31 Januari</strong></p>
                  <p class="card-text text-success"><strong>Biaya: Rp 1.500.000</strong></p>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card text-center h-100 border-success">
                <div class="card-body">
                  <div class="mb-3">
                    <i class="fas fa-bullhorn fa-2x text-success"></i>
                  </div>
                  <h6 class="card-title">Pengumuman Hasil</h6>
                  <p class="card-text"><strong>5 Februari 2025</strong></p>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card text-center h-100 border-info">
                <div class="card-body">
                  <div class="mb-3">
                    <i class="fas fa-user-check fa-2x text-info"></i>
                  </div>
                  <h6 class="card-title">Daftar Ulang</h6>
                  <p class="card-text"><strong>6-10 Februari 2025</strong></p>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Gelombang Kedua -->
          <div class="row justify-content-center">
            <div class="col-12 text-center mb-3">
              <h4 class="text-warning fw-bold">GELOMBANG KEDUA</h4>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card text-center h-100 border-warning">
                <div class="card-body">
                  <div class="mb-3">
                    <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                  </div>
                  <h6 class="card-title">Pendaftaran Gelombang Kedua</h6>
                  <p class="card-text"><strong>1 Februari - 31 April</strong></p>
                  <p class="card-text text-danger"><strong>Biaya: Rp 2.150.000</strong></p>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card text-center h-100 border-success">
                <div class="card-body">
                  <div class="mb-3">
                    <i class="fas fa-bullhorn fa-2x text-success"></i>
                  </div>
                  <h6 class="card-title">Pengumuman Hasil</h6>
                  <p class="card-text"><strong>5 Mei 2025</strong></p>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card text-center h-100 border-info">
                <div class="card-body">
                  <div class="mb-3">
                    <i class="fas fa-user-check fa-2x text-info"></i>
                  </div>
                  <h6 class="card-title">Daftar Ulang</h6>
                  <p class="card-text"><strong>6-10 Mei 2025</strong></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Persyaratan Pendaftaran -->
    <div class="text-center mb-5">
      <h2>Persyaratan Pendaftaran</h2>
    </div>
    <div class="row justify-content-center mb-5">
      <div class="col-lg-8">
        <div class="card border-0" style="border-radius: 15px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); box-shadow: 0 10px 30px rgba(0, 123, 255, 0.3), 0 4px 15px rgba(0, 0, 0, 0.1);">
          <div class="card-body">
            <h5 class="card-title text-center mb-4 text-white">Dokumen yang Harus Disiapkan:</h5>
            <div class="row">
              <div class="col-md-6">
                <ul class="list-unstyled text-white">
                  <li class="mb-2"><i class="fas fa-check text-light me-2"></i>Fotokopi Ijazah SMP/MTs</li>
                  <li class="mb-2"><i class="fas fa-check text-light me-2"></i>Fotokopi KTP Orang Tua</li>
                  <li class="mb-2"><i class="fas fa-check text-light me-2"></i>Fotokopi Kartu Keluarga</li>
                </ul>
              </div>
              <div class="col-md-6">
                <ul class="list-unstyled text-white">
                  <li class="mb-2"><i class="fas fa-check text-light me-2"></i>Fotokopi Akta Kelahiran</li>
                  <li class="mb-2"><i class="fas fa-check text-light me-2"></i>Biaya Pendaftaran Gelombang 1: Rp 1.500.000</li>
                  <li class="mb-2"><i class="fas fa-check text-light me-2"></i>Biaya Pendaftaran Gelombang 2: Rp 2.150.000</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <hr class="my-4">

    <div class="text-center mb-5">
      <h2>Alur Pendaftaran :</h2>
    </div>
    <div class="row justify-content-center">
      <div class="col-md-4 mb-4">
        <div class="card h-100 position-relative shadow-sm border-0" style="border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
          <div class="position-absolute top-0 start-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; margin: 10px;">
            <span class="fw-bold">1</span>
          </div>
          <div class="card-body text-center pt-5">
            <div class="mb-3">
              <i class="fas fa-edit fa-3x text-primary"></i>
            </div>
            <h5 class="card-title">Isi Formulir Pendaftaran</h5>
            <p class="card-text">Lengkapi data diri dan informasi yang diperlukan dalam formulir pendaftaran online.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card h-100 position-relative shadow-sm border-0" style="border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
          <div class="position-absolute top-0 start-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; margin: 10px;">
            <span class="fw-bold">2</span>
          </div>
          <div class="card-body text-center pt-5">
            <div class="mb-3">
              <i class="fas fa-cogs fa-3x text-primary"></i>
            </div>
            <h5 class="card-title">Memproses Pendaftaran</h5>
            <p class="card-text">Tim kami akan memverifikasi dan memproses data pendaftaran yang telah Anda kirimkan.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card h-100 position-relative shadow-sm border-0" style="border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
          <div class="position-absolute top-0 start-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; margin: 10px;">
            <span class="fw-bold">3</span>
          </div>
          <div class="card-body text-center pt-5">
            <div class="mb-3">
              <i class="fas fa-credit-card fa-3x text-primary"></i>
            </div>
            <h5 class="card-title">Pembayaran</h5>
            <p class="card-text">Lakukan pembayaran biaya pendaftaran sesuai dengan instruksi yang diberikan.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="text-center mt-4">
      <a class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow me-3" href="{{ url('/panduan')}}" style="font-size: 1.2rem; transition: all 0.3s ease; background: linear-gradient(45deg, #007bff, #0056b3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,123,255,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.2)'">Pelajari Panduan</a>
      <a class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow" href="{{ url('/form') }}" style="font-size: 1.2rem; transition: all 0.3s ease; background: linear-gradient(45deg, #007bff, #0056b3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,123,255,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.2)'">Daftar Sekarang</a>
    </div>


    <hr class="my-5">

    <!-- Kontak Detail -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-10">
        <div class="card shadow border-0" style="border-radius: 20px; background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);">
          <div class="card-body p-4">
            <div class="row align-items-center">
              <div class="col-md-4 text-center mb-4 mb-md-0 pe-4">
                <img src="{{ asset('assets/img/logo/baknus.png') }}" alt="Logo SMK Bakti Nusantara 666" width="120" height="120" class="mb-3">
                <hr class="mx-auto" style="width: 80%; opacity: 0.3;">
                <h5 class="fw-bold mb-3">SMK Bakti Nusantara 666</h5>
                <p class="text-muted fst-italic">"Membentuk generasi muda yang berkarakter mulia, berintegritas tinggi, dan memiliki dedikasi dalam mengabdi kepada bangsa dan negara"</p>
              </div>
              <div class="col-md-8 ps-4">
                <div class="row">
                  <div class="col-md-6">
                    <h6 class="fw-bold mb-3"><i class="fas fa-map-marker-alt text-primary me-2"></i>Alamat</h6>
                    <p class="mb-4">Jl. Percobaan Cileunyi Km 17,1 No. 65<br>Cimekar, Cileunyi<br>Kabupaten Bandung, Jawa Barat</p>

                    <h6 class="fw-bold mb-3"><i class="fas fa-phone text-primary me-2"></i>Kontak</h6>
                    <p class="mb-2">Telepon: (021) 1234-5678</p>
                    <p class="mb-4">WhatsApp: +62 812-3456-7890</p>
                  </div>
                  <div class="col-md-6">
                    <h6 class="fw-bold mb-3"><i class="fas fa-envelope text-primary me-2"></i>Email</h6>
                    <p class="mb-4">info@smkbaknus666.sch.id<br>ppdb@smkbaknus666.sch.id</p>

                    <h6 class="fw-bold mb-3"><i class="fas fa-clock text-primary me-2"></i>Jam Operasional</h6>
                    <p class="mb-2">Senin - Jumat: 07:00 - 16:00</p>
                    <p class="mb-2">Sabtu: 07:00 - 12:00</p>
                    <p class="mb-0">Minggu: Tutup</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


  </div>
</section>
<!-- Main Content End -->
@endsection

