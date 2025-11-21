<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Log Aktivitas - Admin PPDB</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.admin_sidebar')

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold"><i class="fas fa-history me-2"></i>Log Aktivitas Petugas</h3>
                        <p class="text-muted">Riwayat aktivitas petugas sistem PPDB</p>
                    </div>
                </div>

                <!-- Filter -->
                <div class="card mb-4 border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.log-aktivitas') }}" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Filter Role</label>
                                <select name="role" class="form-select">
                                    <option value="">Semua Role</option>
                                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="verifikator_adm" {{ request('role') == 'verifikator_adm' ? 'selected' : '' }}>Verifikator</option>
                                    <option value="keuangan" {{ request('role') == 'keuangan' ? 'selected' : '' }}>Keuangan</option>
                                    <option value="kepsek" {{ request('role') == 'kepsek' ? 'selected' : '' }}>Kepala Sekolah</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Filter Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-filter me-1"></i>Filter</button>
                                <a href="{{ route('admin.log-aktivitas') }}" class="btn btn-secondary"><i class="fas fa-redo me-1"></i>Reset</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Log -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">Waktu</th>
                                        <th width="15%">Nama Petugas</th>
                                        <th width="12%">Role</th>
                                        <th width="25%">Aksi</th>
                                        <th width="28%">Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($logs as $index => $log)
                                    <tr>
                                        <td>{{ $logs->firstItem() + $index }}</td>
                                        <td>
                                            <small>{{ $log->waktu->format('d/m/Y H:i:s') }}</small>
                                        </td>
                                        <td>{{ $log->pengguna->nama ?? 'N/A' }}</td>
                                        <td>
                                            @if($log->pengguna)
                                                @if($log->pengguna->role == 'admin')
                                                    <span class="badge bg-danger">Admin</span>
                                                @elseif($log->pengguna->role == 'verifikator_adm')
                                                    <span class="badge bg-warning">Verifikator ADM</span>
                                                @elseif($log->pengguna->role == 'keuangan')
                                                    <span class="badge bg-primary">Keuangan</span>
                                                @elseif($log->pengguna->role == 'kepsek')
                                                    <span class="badge bg-dark">Kepsek</span>
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ $log->keterangan }}</td>
                                        <td><small class="text-muted">{{ $log->detail }}</small></td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Belum ada log aktivitas</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $logs->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
