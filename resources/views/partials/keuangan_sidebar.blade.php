<!-- Sidebar -->
<div class="col-md-3 col-lg-2 px-0">
    <div class="text-white p-3" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); position: fixed; top: 0; left: 0; height: 100vh; width: 16.666667%; overflow-y: auto; z-index: 1000;">
        <div class="text-center mb-4">
            <img src="{{ asset('assets/img/logo/baknus.png') }}" alt="Logo" width="60" height="60" class="mb-3">
            <h5 class="fw-bold">SMK Bakti Nusantara 666</h5>
            <p class="small opacity-75">Keuangan Panel</p>
        </div>
        <nav class="nav flex-column">
            <div class="border-top border-light opacity-25 mb-2"></div>
            <small class="text-white-50 mb-2 d-block">KEUANGAN</small>
            
            <a class="nav-link text-white rounded mb-1 {{ request()->is('keuangan') ? 'active' : '' }}" href="/keuangan" @if(request()->is('keuangan')) style="background: rgba(255,255,255,0.2);" @endif><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
            <a class="nav-link text-white rounded mb-1 {{ request()->is('keuangan/verifikasi') ? 'active' : '' }}" href="/keuangan/verifikasi" @if(request()->is('keuangan/verifikasi')) style="background: rgba(255,255,255,0.2);" @endif><i class="fas fa-check-double me-2"></i>Verifikasi Pembayaran</a>
            <a class="nav-link text-white rounded mb-1 {{ request()->is('keuangan/rekap') ? 'active' : '' }}" href="/keuangan/rekap" @if(request()->is('keuangan/rekap')) style="background: rgba(255,255,255,0.2);" @endif><i class="fas fa-chart-line me-2"></i>Rekap Keuangan</a>
        </nav>
        <hr class="text-white opacity-50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </button>
        </form>
    </div>
</div>
