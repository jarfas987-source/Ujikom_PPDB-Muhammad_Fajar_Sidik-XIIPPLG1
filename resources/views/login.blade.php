<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/baknus.ico') }}">
    <title>Login - PPDB SMK Bakti Nusantara 666</title>
    <style>
        .btn-login {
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
            <div class="col-lg-8 col-xl-6">
                <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
                    <div class="row g-0">
                        <!-- Left Side - Logo and Text -->
                        <div class="col-md-5 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);">
                            <div class="text-center text-white p-4">
                                <img src="{{ asset('assets/img/logo/baknus.png') }}" alt="Logo SMK Bakti Nusantara 666" width="80" height="80" class="mb-3">
                                <h5 class="fw-bold mb-2">SMK Bakti Nusantara 666</h5>
                                <p class="mb-0 opacity-75 small">Sistem PPDB</p>
                            </div>
                        </div>
                        
                        <!-- Right Side - Login Form -->
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <div class="text-center mb-3">
                                    <h4 class="fw-bold text-dark">Login</h4>
                                    <p class="text-muted small">Masukkan email dan password</p>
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
                                
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-semibold">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required style="border-radius: 8px;" placeholder="Email Anda">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="password" class="form-label fw-semibold">Password</label>
                                        <div class="position-relative">
                                            <input type="password" class="form-control" id="password" name="password" required style="border-radius: 8px; padding-right: 40px;" placeholder="Password Anda">
                                            <i class="fas fa-eye position-absolute" id="togglePassword" style="top: 50%; right: 12px; transform: translateY(-50%); cursor: pointer; color: #6c757d;"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary w-100 py-2 btn-login" style="border-radius: 10px; background: linear-gradient(45deg, #007bff, #0056b3); border: none; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,123,255,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                                            <i class="fas fa-sign-in-alt me-2"></i>Masuk
                                        </button>
                                    </div>
                                    
                                    <div>
                                        <a href="{{ url('/register') }}" class="btn btn-outline-primary w-100 py-2 btn-login" style="border-radius: 10px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,123,255,0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                                            <i class="fas fa-user-plus me-2"></i>Registrasi
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const togglePassword = document.getElementById('togglePassword');
const password = document.getElementById('password');

togglePassword.addEventListener('click', function() {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});
</script>
</body>
</html>