<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - EcoPoint</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #2d5a27 0%, #4a7c59 50%, #6b8e23 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .form-control:focus {
            border-color: #4a7c59 !important;
            box-shadow: 0 0 0 0.2rem rgba(74, 124, 89, 0.25) !important;
            background: #ffffff !important;
        }

        .btn:focus {
            box-shadow: 0 0 0 0.2rem rgba(45, 90, 39, 0.25) !important;
        }
    </style>
</head>
<body>
    <div class="min-vh-100 d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card shadow-lg border-0" style="border-radius: 20px; backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.95);">
                        <div class="card-body p-5">
                            <!-- Header -->
                            <div class="text-center mb-4">
                                <div class="mb-3">
                                    <i class="fas fa-leaf" style="font-size: 3rem; color: #2d5a27;"></i>
                                </div>
                                <h2 class="fw-bold mb-2" style="color: #2d5a27;">SIGN UP</h2>
                            </div>

                            <!-- Registration Form -->
                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <!-- Name -->
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold" style="color: #2d5a27;">
                                        <i class="fas fa-user me-2"></i>FullName
                                    </label>
                                    <input id="name" 
                                           type="text" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                           style="border-radius: 12px; border: 2px solid #e8f5e8; background: #f8fdf8;" 
                                           required 
                                           autofocus 
                                           autocomplete="name"
                                           placeholder="Input Your FullName">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email Address -->
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold" style="color: #2d5a27;">
                                        <i class="fas fa-envelope me-2"></i>Email
                                    </label>
                                    <input id="email" 
                                           type="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                           style="border-radius: 12px; border: 2px solid #e8f5e8; background: #f8fdf8;" 
                                           required 
                                           autocomplete="username"
                                           placeholder="Example@email.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold" style="color: #2d5a27;">
                                        <i class="fas fa-lock me-2"></i>Password
                                    </label>
                                    <input id="password" 
                                           type="password" 
                                           name="password" 
                                           class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                           style="border-radius: 12px; border: 2px solid #e8f5e8; background: #f8fdf8;" 
                                           required 
                                           autocomplete="new-password"
                                           placeholder="Minimum 8 Characters">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label fw-semibold" style="color: #2d5a27;">
                                        <i class="fas fa-lock me-2"></i>Confirm Password
                                    </label>
                                    <input id="password_confirmation" 
                                           type="password" 
                                           name="password_confirmation" 
                                           class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror" 
                                           style="border-radius: 12px; border: 2px solid #e8f5e8; background: #f8fdf8;" 
                                           required 
                                           autocomplete="new-password"
                                           placeholder="Repeat Your Password">
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid mb-3">
                                    <button type="submit" 
                                            class="btn btn-lg fw-semibold" 
                                            style="background: linear-gradient(135deg, #2d5a27, #4a7c59); border: none; border-radius: 12px; color: white; transition: all 0.3s ease;"
                                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(45, 90, 39, 0.3)'"
                                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(45, 90, 39, 0.2)'">
                                        <i class="fas fa-user-plus me-2"></i>SIGN UP
                                    </button>
                                </div>

                                <!-- Login Link -->
                                <div class="text-center">
                                    <p class="mb-0 text-muted">
                                        Have a Account? 
                                        <a href="{{ route('login') }}" 
                                           class="fw-semibold text-decoration-none" 
                                           style="color: #2d5a27;">
                                            SIGN IN
                                        </a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
