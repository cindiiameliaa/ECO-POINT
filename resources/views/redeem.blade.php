@extends('layouts.app')

@section('title', 'Redeem Points')

@section('content')
<div class="container-fluid py-5" style="background: linear-gradient(135deg, #e8f5e8 0%, #f0f9f0 100%); min-height: 100vh;">
    <div class="container">
        <!-- Header Section -->
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-success mb-3">
                <i class="fas fa-exchange-alt me-3"></i>Redeem Points
            </h1>
            <p class="lead text-muted">Redeem your points for various useful items</p>
            <div class="bg-white rounded-pill px-4 py-2 d-inline-block shadow-sm">
                <i class="fas fa-coins text-warning me-2"></i>
                <span class="fw-bold text-success">Your Points: {{ auth()->user()->points ?? 0 }}</span>
            </div>
        </div>

        <!-- Items Grid -->
        <div class="row g-4">
            <!-- Rice 10kg Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-seedling text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold text-dark">Rice 10 kg</h5>
                        <p class="text-muted mb-3">High-quality rice for your family needs</p>
                        <div class="mb-4">
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="fas fa-coins me-1"></i>50 Points
                            </span>
                        </div>
                        <form action="{{ route('redeem.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="item" value="beras_10kg">
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                                <i class="fas fa-exchange-alt me-2"></i>Redeem Points
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Rice 50kg Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-seedling text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold text-dark">Rice 50 kg</h5>
                        <p class="text-muted mb-3">Bulk rice packaging for monthly needs</p>
                        <div class="mb-4">
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="fas fa-coins me-1"></i>200 Points
                            </span>
                        </div>
                        <form action="{{ route('redeem.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="item" value="beras_50kg">
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                                <i class="fas fa-exchange-alt me-2"></i>Redeem Points
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Cooking Oil 1L Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-tint text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold text-dark">Cooking Oil 1 Liter</h5>
                        <p class="text-muted mb-3">High-quality cooking oil</p>
                        <div class="mb-4">
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="fas fa-coins me-1"></i>100 Points
                            </span>
                        </div>
                        <form action="{{ route('redeem.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="item" value="minyak_1l">
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                                <i class="fas fa-exchange-alt me-2"></i>Redeem Points
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Cooking Oil 500ml Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-tint text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold text-dark">Cooking Oil 500 ml</h5>
                        <p class="text-muted mb-3">Practical cooking oil packaging</p>
                        <div class="mb-4">
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="fas fa-coins me-1"></i>50 Points
                            </span>
                        </div>
                        <form action="{{ route('redeem.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="item" value="minyak_500ml">
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                                <i class="fas fa-exchange-alt me-2"></i>Redeem Points
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- LPG Gas 3kg Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-fire text-danger" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold text-dark">LPG Gas 3 kg</h5>
                        <p class="text-muted mb-3">Gas cylinder for cooking needs</p>
                        <div class="mb-4">
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="fas fa-coins me-1"></i>50 Points
                            </span>
                        </div>
                        <form action="{{ route('redeem.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="item" value="gas_3kg">
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                                <i class="fas fa-exchange-alt me-2"></i>Redeem Points
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 bg-white shadow-sm">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="text-success fw-bold mb-2">
                                    <i class="fas fa-info-circle me-2"></i>Redemption Information
                                </h5>
                                <p class="text-muted mb-0">
                                    Make sure you have enough points before redeeming. 
                                    Redeemed items cannot be returned.
                                </p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <i class="fas fa-recycle text-success" style="font-size: 4rem; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: all 0.3s ease;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.btn-success:hover {
    background-color: #198754;
    border-color: #198754;
    transform: scale(1.02);
}
</style>
@endsection
