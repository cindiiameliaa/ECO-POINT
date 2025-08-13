@extends('layouts.app')

@section('title', 'Dashboard - Eco Point')

@section('content')
<div class="container-fluid py-4">
    <!-- Enhanced header with animated background and better typography -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg overflow-hidden" style="background: linear-gradient(135deg, #1e3c1a 0%, #2d5a27 50%, #4a7c59 100%); position: relative;">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="leaves" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23leaves)"/></svg></div>
                <div class="card-body text-white p-5 position-relative">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="display-5 fw-bold mb-3 animate__animated animate__fadeInUp">
                                <i class="fas fa-leaf me-3 text-success"></i>
                                Welcome, {{ auth()->user()->name }}!
                            </h1>
                            <p class="lead mb-4 animate__animated animate__fadeInUp animate__delay-1s">Let's work together to protect the environment and earn eco points for a greener future</p>
                            <div class="d-flex align-items-center">
                                <small class="text-light opacity-75">Member since {{ auth()->user()->created_at->format('M Y') }}</small>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="position-relative">
                                <i class="fas fa-seedling fa-4x opacity-50 position-absolute" style="top: -10px; right: 20px;"></i>
                                <i class="fas fa-globe-americas fa-5x text-success opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced points section with progress bars and better visual hierarchy -->
    <div class="row mb-4">
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3 pulse-animation" 
                         style="width: 90px; height: 90px; background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%); box-shadow: 0 8px 25px rgba(39, 174, 96, 0.3);">
                        <i class="fas fa-coins fa-2x text-white"></i>
                    </div>
                    <h2 class="fw-bold text-success mb-2 counter">{{ number_format(auth()->user()->points) }}</h2>
                    <p class="text-muted mb-3"> Your Total Eco Points</p>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ min((auth()->user()->points / 1000) * 100, 100) }}%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">{{ 1000 - auth()->user()->points > 0 ? (1000 - auth()->user()->points) . ' points to reach Gold level' : 'Gold level achieved!' }}</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px; background: linear-gradient(135deg, #16a085 0%, #1abc9c 100%);">
                        <i class="fas fa-recycle fa-2x text-white"></i>
                    </div>
                    <h3 class="fw-bold text-info mb-2">Active</h3>
                    <p class="text-muted mb-0">Account Status</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 90px; height: 90px; background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); box-shadow: 0 8px 25px rgba(243, 156, 18, 0.3);">
                        <i class="fas fa-trophy fa-2x text-white"></i>
                    </div>
                    <h3 class="fw-bold mb-2" style="color: #f39c12;">
                        @if(auth()->user()->points >= 1000)
                            <i class="fas fa-crown me-1"></i>Gold
                        @elseif(auth()->user()->points >= 500)
                            <i class="fas fa-medal me-1"></i>Silver
                        @else
                            <i class="fas fa-award me-1"></i>Bronze
                        @endif
                    </h3>
                    <p class="text-muted mb-0">Eco Warrior Level</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Removed footer section completely -->
</div>

<style>
    /* Enhanced animations and hover effects */
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .pulse-animation {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { box-shadow: 0 8px 25px rgba(39, 174, 96, 0.3); }
        50% { box-shadow: 0 8px 35px rgba(39, 174, 96, 0.5); }
        100% { box-shadow: 0 8px 25px rgba(39, 174, 96, 0.3); }
    }
    
    .counter {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-weight: 700;
    }
    
    .hover-text-white:hover {
        color: white !important;
        transition: color 0.3s ease;
    }
    
    body {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
    }
</style>
@endsection
