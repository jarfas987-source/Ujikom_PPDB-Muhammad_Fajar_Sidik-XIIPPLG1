<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Registrasi - PPDB SMK Bakti Nusantara 666</title>
    <style>
        .btn-register {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
        }
    </style>
</head>
<body style="font-family: 'Poppins', sans-serif;">

<div class="d-flex align-items-center justify-content-center min-vh-100" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-xl-5">
                <div class="card shadow-lg border-0" style="border-radius: 20px;">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <img src="{{ asset('assets/img/logo/baknus.png') }}" alt="Logo SMK Bakti Nusantara 666" width="80" height="80" class="mb-3">
                            <h4 class="fw-bold text-dark">Registrasi</h4>
                            <p class="text-muted small">Buat akun baru untuk mendaftar</p>
                        </div>
                                
                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                
                                @if($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        @foreach($errors->all() as $error)
                                            {{ $error }}<br>
                                        @endforeach
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                
                                <form method="POST" action="{{ route('register') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" required style="border-radius: 8px;" placeholder="Nama lengkap Anda">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-semibold">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required style="border-radius: 8px;" placeholder="Email Anda">
                                        <small class="text-muted mt-1"><i class="fas fa-info-circle"></i> Pastikan Anda memasukkan alamat email dengan benar!</small>
                                        <input type="hidden" id="emailVerified" name="email_verified" value="0">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="otp" class="form-label fw-semibold">Kode OTP</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="otp" maxlength="6" pattern="[0-9]{6}" style="border-radius: 8px 0 0 8px;" placeholder="Masukkan kode OTP 6 digit">
                                            <button type="button" class="btn btn-outline-success" id="sendOtpBtn" style="border-radius: 0 8px 8px 0;">Kirim OTP</button>
                                        </div>
                                        <div id="otpStatus" class="mt-1"></div>
                                        <button type="button" class="btn btn-sm btn-primary mt-2" id="verifyOtpBtn" style="display: none;">Verifikasi OTP</button>
                                        <div class="mt-2">
                                            <small class="text-muted"><i class="fas fa-info-circle"></i> Kode OTP akan dikirim ke email Anda dan berlaku selama 5 menit</small>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="hp" class="form-label fw-semibold">No. HP</label>
                                        <input type="tel" class="form-control" id="hp" name="hp" value="{{ old('hp') }}" required style="border-radius: 8px;" placeholder="Nomor HP Anda">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="password" class="form-label fw-semibold">Password</label>
                                        <div class="position-relative">
                                            <input type="password" class="form-control" id="password" name="password" required style="border-radius: 8px; padding-right: 40px;" placeholder="Password Anda">
                                            <i class="fas fa-eye position-absolute" id="togglePassword" style="top: 50%; right: 12px; transform: translateY(-50%); cursor: pointer; color: #6c757d;"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                                        <div class="position-relative">
                                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required style="border-radius: 8px; padding-right: 40px;" placeholder="Ulangi password Anda">
                                            <i class="fas fa-eye position-absolute" id="togglePasswordConfirmation" style="top: 50%; right: 12px; transform: translateY(-50%); cursor: pointer; color: #6c757d;"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary w-100 py-2 btn-register" style="border-radius: 10px; background: linear-gradient(45deg, #007bff, #0056b3); border: none; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,123,255,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                                            <i class="fas fa-user-plus me-2"></i>Daftar
                                        </button>
                                    </div>
                                    
                                    <div>
                                        <a href="{{ url('/login') }}" class="btn btn-outline-primary w-100 py-2 btn-register" style="border-radius: 10px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,123,255,0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                                            <i class="fas fa-sign-in-alt me-2"></i>Sudah Punya Akun? Login
                                        </a>
                                    </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let emailVerified = false;
let otpSent = false;

// Only allow numbers in OTP input
document.getElementById('otp').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});

document.getElementById('sendOtpBtn').addEventListener('click', function() {
    const email = document.getElementById('email').value;
    
    if (!email) {
        showStatus('otpStatus', 'Masukkan email terlebih dahulu', 'danger');
        return;
    }
    
    this.disabled = true;
    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
    
    fetch('/send-otp', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
        },
        body: JSON.stringify({ email: email })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showStatus('otpStatus', data.message, 'success');
            document.getElementById('verifyOtpBtn').style.display = 'inline-block';
            document.getElementById('email').readOnly = true;
            otpSent = true;
        } else {
            showStatus('otpStatus', data.message, 'danger');
        }
    })
    .catch(error => {
        showStatus('otpStatus', 'Terjadi kesalahan', 'danger');
    })
    .finally(() => {
        this.disabled = false;
        this.innerHTML = 'Kirim OTP';
    });
});

document.getElementById('verifyOtpBtn').addEventListener('click', function() {
    const email = document.getElementById('email').value;
    const otp = document.getElementById('otp').value;
    
    if (!otp || otp.length !== 6) {
        showStatus('otpStatus', 'Masukkan kode OTP 6 digit', 'danger');
        return;
    }
    
    this.disabled = true;
    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifikasi...';
    
    fetch('/verify-otp', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
        },
        body: JSON.stringify({ email: email, otp: otp })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showStatus('otpStatus', data.message, 'success');
            document.getElementById('emailVerified').value = '1';
            emailVerified = true;
            document.getElementById('otp').readOnly = true;
            this.style.display = 'none';
        } else {
            showStatus('otpStatus', data.message, 'danger');
        }
    })
    .catch(error => {
        showStatus('otpStatus', 'Terjadi kesalahan', 'danger');
    })
    .finally(() => {
        this.disabled = false;
        this.innerHTML = 'Verifikasi OTP';
    });
});

function showStatus(elementId, message, type) {
    const element = document.getElementById(elementId);
    element.innerHTML = `<small class="text-${type === 'success' ? 'success' : 'danger'}"><i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}</small>`;
}

// Prevent form submission if email not verified
document.querySelector('form').addEventListener('submit', function(e) {
    if (!emailVerified) {
        e.preventDefault();
        showStatus('otpStatus', 'Email harus diverifikasi dengan OTP terlebih dahulu', 'danger');
    }
});

// Toggle password visibility
const togglePassword = document.getElementById('togglePassword');
const password = document.getElementById('password');

togglePassword.addEventListener('click', function() {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});

// Toggle password confirmation visibility
const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
const passwordConfirmation = document.getElementById('password_confirmation');

togglePasswordConfirmation.addEventListener('click', function() {
    const type = passwordConfirmation.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordConfirmation.setAttribute('type', type);
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});
</script>
</body>
</html>
