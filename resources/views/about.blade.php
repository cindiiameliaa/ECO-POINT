@extends('layouts.app')

@section('title', 'About EcoPoint')

@section('content')
<div class="container-fluid p-0">
    <!-- Hero Section -->
    <div class="hero-section text-white text-center py-5" style="background: linear-gradient(135deg, #2d5016 0%, #4a7c59 50%, #68a085 100%); min-height: 40vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <i class="fas fa-leaf fa-3x mb-3" style="color: #a8e6a3;"></i>
                    <h1 class="display-4 fw-bold mb-3">About EcoPoint</h1>
                    <p class="lead">A Digital Waste Bank Platform for a Greener Future</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- What is EcoPoint Card -->
                <div class="card shadow-sm mb-4 border-0" style="border-left: 5px solid #4a7c59 !important;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-circle me-3" style="background: linear-gradient(135deg, #4a7c59, #68a085); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-question-circle text-white"></i>
                            </div>
                            <h3 class="card-title mb-0 fw-bold" style="color: #2d5016;">What is EcoPoint?</h3>
                        </div>
                        <p class="card-text text-muted fs-5 lh-relaxed">
                            EcoPoint is a digital waste bank website that makes it easier for the community to manage waste and earn points that can be exchanged for basic necessities.
                        </p>
                    </div>
                </div>

                <!-- Purpose Card -->
                <div class="card shadow-sm mb-4 border-0" style="border-left: 5px solid #68a085 !important;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-circle me-3" style="background: linear-gradient(135deg, #68a085, #a8e6a3); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-bullseye text-white"></i>
                            </div>
                            <h3 class="card-title mb-0 fw-bold" style="color: #2d5016;">EcoPoint’s Purpose</h3>
                        </div>
                        <p class="card-text text-muted fs-5 lh-relaxed">
                            To motivate the community to be more environmentally conscious by managing waste responsibly and providing added value through a point system.
                        </p>
                    </div>
                </div>

                <!-- Features Section -->
                <div class="row mt-5">
                    <div class="col-md-4 mb-4">
                        <div class="text-center p-4 h-100 border rounded-3" style="background: linear-gradient(135deg, #f8fffe, #e8f5e8); border-color: #a8e6a3 !important;">
                            <div class="icon-circle mx-auto mb-3" style="background: linear-gradient(135deg, #4a7c59, #68a085); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-recycle text-white fa-lg"></i>
                            </div>
                            <h5 class="fw-bold" style="color: #2d5016;">Waste Management</h5>
                            <p class="text-muted small">A digital system to manage waste easily and efficiently</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="text-center p-4 h-100 border rounded-3" style="background: linear-gradient(135deg, #f8fffe, #e8f5e8); border-color: #a8e6a3 !important;">
                            <div class="icon-circle mx-auto mb-3" style="background: linear-gradient(135deg, #4a7c59, #68a085); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-coins text-white fa-lg"></i>
                            </div>
                            <h5 class="fw-bold" style="color: #2d5016;">Earn Points</h5>
                            <p class="text-muted small">Collect points from every waste deposit you make</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="text-center p-4 h-100 border rounded-3" style="background: linear-gradient(135deg, #f8fffe, #e8f5e8); border-color: #a8e6a3 !important;">
                            <div class="icon-circle mx-auto mb-3" style="background: linear-gradient(135deg, #4a7c59, #68a085); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-gift text-white fa-lg"></i>
                            </div>
                            <h5 class="fw-bold" style="color: #2d5016;">Redeem Rewards</h5>
                            <p class="text-muted small">Exchange points for daily basic necessities</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
