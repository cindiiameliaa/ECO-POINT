<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>EcoPoint - @yield('title')</title>
    <!-- Added Bootstrap CSS and custom eco-friendly styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" />
    <style>
        :root {
            --eco-primary: #2d5016;
            --eco-secondary: #4a7c59;
            --eco-light: #8fbc8f;
            --eco-accent: #90ee90;
        }
        
        .navbar-eco {
            background: linear-gradient(135deg, var(--eco-primary) 0%, var(--eco-secondary) 100%);
            box-shadow: 0 2px 10px rgba(45, 80, 22, 0.3);
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: white !important;
        }
        
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--eco-accent) !important;
            transform: translateY(-1px);
        }
        
        .btn-eco {
            background: var(--eco-light);
            border: none;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-eco:hover {
            background: var(--eco-accent);
            color: var(--eco-primary);
            transform: translateY(-1px);
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .alert-eco-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 1px solid var(--eco-light);
            color: var(--eco-primary);
        }
        
        .alert-eco-error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border: 1px solid #f1aeb5;
            color: #721c24;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Replaced simple nav with Bootstrap navbar with eco theme -->
    <nav class="navbar navbar-expand-lg navbar-eco">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-leaf me-2"></i>EcoPoint
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    style="border: 1px solid rgba(255,255,255,0.3);">
                <span class="navbar-toggler-icon" style="background-image: url('data:image/svg+xml,%3csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 30 30\'%3e%3cpath stroke=\'rgba%28255, 255, 255, 0.75%29\' stroke-linecap=\'round\' stroke-miterlimit=\'10\' stroke-width=\'2\' d=\'M4 7h22M4 15h22M4 23h22\'/%3e%3c/svg%3e');"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('setor.index') }}">
                            <i class="fas fa-recycle me-1"></i>Deposit Trash
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('redeem.index') }}">
                            <i class="fas fa-gift me-1"></i>Redeem Points
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">
                            <i class="fas fa-info-circle me-1"></i>About
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-eco btn-sm ms-2">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Improved flash message styling with eco theme -->
        @if(session('success'))
            <div class="alert alert-eco-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-eco-error alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="footer-eco mt-5">
    <div class="container py-4">
        <div class="row">
            <!-- Kolom 1 -->
            <div class="col-md-4 mb-3">
                <h5 class="text-white">
                    <i class="fas fa-leaf me-2"></i>EcoPoint
                </h5>
                <p class="text-white-50">
                    A platform for exchanging trash into points that can be redeemed for exciting rewards. Together, we protect the Earth.
                </p>
            </div>

            <!-- Kolom 2 -->
            <div class="col-md-4 mb-3">
                <h5 class="text-white">Navigation</h5>
                <ul class="list-unstyled text-white-50">
                    <li><a href="{{ route('dashboard') }}" class="footer-link">Dashboard</a></li>
                    <li><a href="{{ route('setor.index') }}" class="footer-link">Deposit Trash</a></li>
                    <li><a href="{{ route('redeem.index') }}" class="footer-link"> Redeem Points</a></li>
                    <li><a href="{{ route('about') }}" class="footer-link">About</a></li>
                </ul>
            </div>

            <!-- Kolom 3 -->
            <div class="col-md-4 mb-3">
                <h5 class="text-white">Contact Us</h5>
                <p class="text-white-50 mb-1"><i class="fas fa-map-marker-alt me-2"></i>SoekarnoHatta Street</p>
                <p class="text-white-50 mb-1"><i class="fas fa-envelope me-2"></i>ecopoint@gmail.com</p>
                <p class="text-white-50"><i class="fas fa-phone me-2"></i>+62 812-3456-7890</p>
            </div>
        </div>

        <hr class="border-light" />

        <div class="text-center text-white-50">
            &copy; {{ date('Y') }} EcoPoint. All Rights Reserved.
        </div>
    </div>
</footer>

<style>
    .footer-eco {
        background: linear-gradient(135deg, var(--eco-primary) 0%, var(--eco-secondary) 100%);
    }
    .footer-link {
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .footer-link:hover {
        color: var(--eco-accent);
    }
</style>


    <!-- Added Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
