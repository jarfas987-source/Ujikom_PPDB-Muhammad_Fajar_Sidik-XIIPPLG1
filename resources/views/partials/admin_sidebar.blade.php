<!-- Sidebar -->
<div class="col-md-3 col-lg-2 px-0">
    <div class="text-white p-3" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); position: fixed; top: 0; left: 0; height: 100vh; width: 16.666667%; z-index: 1000;">
        <div class="text-center mb-4">
            <img src="{{ asset('assets/img/logo/baknus.png') }}" alt="Logo" width="60" height="60" class="mb-3">
            <h5 class="fw-bold">SMK Bakti Nusantara 666</h5>
            <p class="small opacity-75">Admin Panel</p>
        </div>
        <nav class="nav flex-column">
            <div class="border-top border-light opacity-25 mb-2"></div>
            <small class="text-white-50 mb-2 d-block">INFORMASI</small>
            
            <a class="nav-link text-white rounded mb-1 {{ request()->is('admin') ? 'active' : '' }}" href="/admin" @if(request()->is('admin')) style="background: rgba(255,255,255,0.2);" @endif><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
            <a class="nav-link text-white rounded mb-1 {{ request()->is('admin/pengguna') ? 'active' : '' }}" href="/admin/pengguna" @if(request()->is('admin/pengguna')) style="background: rgba(255,255,255,0.2);" @endif><i class="fas fa-users me-2"></i>Pengguna</a>
            <a class="nav-link text-white rounded mb-3 {{ request()->is('admin/log-aktivitas') ? 'active' : '' }}" href="/admin/log-aktivitas" @if(request()->is('admin/log-aktivitas')) style="background: rgba(255,255,255,0.2);" @endif><i class="fas fa-history me-2"></i>Log Aktivitas</a>
            
            <div class="border-top border-light opacity-25 mb-2"></div>
            <small class="text-white-50 mb-2 d-block">MANAJEMEN DATA</small>
            
            <a class="nav-link text-white rounded mb-1 {{ request()->is('admin/master-data') ? 'active' : '' }}" href="/admin/master-data" @if(request()->is('admin/master-data')) style="background: rgba(255,255,255,0.2);" @endif><i class="fas fa-database me-2"></i>Master Data</a>
            <a class="nav-link text-white rounded mb-1 {{ request()->is('admin/monitoring-berkas') ? 'active' : '' }}" href="/admin/monitoring-berkas" @if(request()->is('admin/monitoring-berkas')) style="background: rgba(255,255,255,0.2);" @endif><i class="fas fa-file-alt me-2"></i>Monitoring Berkas</a>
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
