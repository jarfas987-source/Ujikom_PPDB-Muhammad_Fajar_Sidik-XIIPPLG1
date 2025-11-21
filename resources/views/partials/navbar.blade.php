<!-- Navbar Start -->
  <nav class="navbar navbar-expand-lg navbar-light fixed-top navbar-transparent shadow-sm" id="mainNavbar" style="backdrop-filter: blur(10px);">
    <div class="container-fluid px-5">
      <a class="navbar-brand d-flex align-items-center" href="/">
        <img src="{{ asset('assets/img/logo/baknus.png') }}" alt="Logo" width="62" height="62" class="me-4">
        PPDB SMK Bakti Nusantara 666
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <div class="navbar-nav ms-auto">
          <a class="nav-link active" aria-current="page" href="{{ url('/') }}">Beranda</a>
          <a class="nav-link" href="{{ url('/panduan') }}">Panduan</a>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Pendaftaran
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="{{ url('/form') }}">Formulir Pendaftaran</a></li>
              <li><a class="dropdown-item" href="{{ url('/status') }}">Status Pendaftaran</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="{{ url('/pembayaran')}}">Pembayaran</a></li>
            </ul>
          </li>

          @auth
            <div class="nav-item dropdown ms-3">
              <a class="nav-link dropdown-toggle btn btn-outline-primary px-3 py-2" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 25px;">
                <i class="fas fa-user me-2"></i>{{ Auth::user()->nama }}
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><h6 class="dropdown-header">{{ Auth::user()->email }}</h6></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                      <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </button>
                  </form>
                </li>
              </ul>
            </div>
          @else
            <a class="btn btn-primary ms-3 px-4 py-2" href="{{ url('/login') }}" style="border-radius: 25px;">Login</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>
  <!-- Navbar End -->