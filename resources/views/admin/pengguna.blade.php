<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Pengguna - Admin Panel</title>
</head>
<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">

<div class="container-fluid">
    <div class="row">
        @include('partials.admin_sidebar')

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10" style="margin-left: 16.666667%;">
            <div class="p-4">
                <!-- Alert Messages -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Data Pengguna</h2>
                        <p class="text-muted mb-0">Kelola data pengguna sistem PPDB</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="text-end me-3">
                            <small class="text-muted d-block">Selamat datang,</small>
                            <span class="fw-semibold">{{ Auth::user()->nama }}</span>
                        </div>
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-user text-white"></i>
                        </div>
                    </div>
                </div>

                <!-- Stats Card -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-2x text-primary mb-3"></i>
                                <h6>Total Pengguna</h6>
                                <h4 class="text-primary fw-bold">{{ $stats['total_pengguna'] }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-user-graduate fa-2x text-success mb-3"></i>
                                <h6>Pendaftar</h6>
                                <h4 class="text-success fw-bold">{{ $stats['pendaftar'] }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-shield-alt fa-2x text-danger mb-3"></i>
                                <h6>Admin</h6>
                                <h4 class="text-danger fw-bold">{{ $stats['admin'] }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-user-tie fa-2x text-warning mb-3"></i>
                                <h6>Staf</h6>
                                <h4 class="text-warning fw-bold">{{ $stats['staff'] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tambah Akun -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Buat Akun Baru</h6>
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal">
                                <i class="fas fa-plus me-2"></i>Tambah Akun
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Filter -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h6 class="mb-0">Filter Pengguna</h6>
                            </div>
                            <div class="col-md-6">
                                <div class="btn-group w-100" role="group">
                                    <a href="{{ route('admin.pengguna') }}?filter=all" class="btn {{ $filter == 'all' ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
                                    <a href="{{ route('admin.pengguna') }}?filter=pendaftar" class="btn {{ $filter == 'pendaftar' ? 'btn-primary' : 'btn-outline-primary' }}">Pendaftar</a>
                                    <a href="{{ route('admin.pengguna') }}?filter=petugas" class="btn {{ $filter == 'petugas' ? 'btn-primary' : 'btn-outline-primary' }}">Staf</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                        <h5 class="mb-0 fw-semibold">Daftar Pengguna</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="px-4 py-3">No</th>
                                        <th class="py-3">Nama</th>
                                        <th class="py-3">Email</th>
                                        <th class="py-3">No. HP</th>
                                        <th class="py-3">Password</th>
                                        <th class="py-3">Role</th>
                                        <th class="py-3">Status</th>
                                        <th class="py-3">Terdaftar</th>
                                        <th class="py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pengguna as $index => $user)
                                    <tr>
                                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                        <td class="py-3">{{ $user->nama }}</td>
                                        <td class="py-3">{{ $user->email }}</td>
                                        <td class="py-3">{{ $user->hp }}</td>
                                        <td class="py-3">
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-lock me-1"></i>Encrypted
                                            </span>
                                        </td>
                                        <td class="py-3">
                                            @if($user->role == 'admin')
                                                <span class="badge bg-danger">Admin</span>
                                            @elseif($user->role == 'pendaftar')
                                                <span class="badge bg-success">Pendaftar</span>
                                            @elseif($user->role == 'verifikator_adm')
                                                <span class="badge bg-warning">Verifikator ADM</span>
                                            @elseif($user->role == 'keuangan')
                                                <span class="badge bg-primary">Keuangan</span>
                                            @elseif($user->role == 'kepsek')
                                                <span class="badge bg-dark">Kepsek</span>
                                            @else
                                                <span class="badge bg-info">{{ ucfirst($user->role) }}</span>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            @if($user->aktif == 1)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-danger">Tidak Aktif</span>
                                            @endif
                                        </td>
                                        <td class="py-3">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="py-3">
                                            @if($user->email === 'admin@smkbaknus666.sch.id')
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-lock me-1"></i>Terkunci
                                                </span>
                                            @else
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-sm btn-primary" onclick="openEditModal({{ $user->id }}, '{{ $user->nama }}', '{{ $user->email }}', '{{ $user->hp }}', '{{ $user->role }}')"
                                                        title="Edit Pengguna">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    @if($user->role === 'pendaftar')
                                                    <button class="btn btn-sm btn-outline-danger" onclick="confirmDeleteUser({{ $user->id }}, '{{ $user->nama }}')" title="Hapus Akun Pendaftar">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Belum ada pengguna terdaftar</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Akun -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createModalLabel">Buat Akun Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.pengguna.create') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="create_nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="create_nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="create_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="create_email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="create_hp" class="form-label">No. HP</label>
                        <input type="text" class="form-control" id="create_hp" name="hp" required>
                    </div>
                    <div class="mb-3">
                        <label for="create_role" class="form-label">Role</label>
                        <select class="form-select" id="create_role" name="role" required>
                            <option value="pendaftar">Pendaftar</option>
                            <option value="admin">Admin</option>
                            <option value="verifikator_adm">Verifikator ADM</option>
                            <option value="keuangan">Keuangan</option>
                            <option value="kepsek">Kepsek</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="create_password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="create_password" name="password" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('create_password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label for="create_password_confirmation" class="form-label">Konfirmasi Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="create_password_confirmation" name="password_confirmation" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('create_password_confirmation', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Buat Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pengguna -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="edit_nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="edit_email" name="email" readonly style="background-color: #e9ecef;">
                        <small class="text-muted">Email tidak dapat diubah</small>
                    </div>
                    <div class="mb-3">
                        <label for="edit_hp" class="form-label">No. HP</label>
                        <input type="text" class="form-control" id="edit_hp" name="hp" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_role" class="form-label">Role</label>
                        <select class="form-select" id="edit_role" name="role" required>
                            <option value="pendaftar">Pendaftar</option>
                            <option value="admin">Admin</option>
                            <option value="verifikator_adm">Verifikator ADM</option>
                            <option value="keuangan">Keuangan</option>
                            <option value="kepsek">Kepsek</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password" class="form-label">Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="edit_password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('edit_password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="edit_password_confirmation" name="password_confirmation" placeholder="Kosongkan jika tidak ingin mengubah password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('edit_password_confirmation', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let editModal;

document.addEventListener('DOMContentLoaded', function() {
    editModal = new bootstrap.Modal(document.getElementById('editModal'));
});

// Buka modal edit
function openEditModal(id, nama, email, hp, role) {
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_hp').value = hp;
    document.getElementById('edit_role').value = role;
    document.getElementById('edit_password').value = '';
    document.getElementById('edit_password_confirmation').value = '';
    
    document.getElementById('editForm').action = '/admin/pengguna/' + id + '/update';
    editModal.show();
}

// Toggle password visibility
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Konfirmasi hapus user
function confirmDeleteUser(id, nama) {
    if (confirm(`Apakah Anda yakin ingin menghapus akun ${nama}? Semua data terkait akan ikut terhapus.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/pengguna/' + id + '/delete';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
</body>
</html>