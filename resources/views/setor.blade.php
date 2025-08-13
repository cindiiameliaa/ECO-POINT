@extends('layouts.app')

@section('title', 'Setor Sampah')

@section('content')
<div class="container-fluid py-4" style="background: linear-gradient(135deg, #e8f5e8 0%, #f0f9f0 100%); min-height: 100vh;">
    <!-- Added header section with eco-friendly styling -->
    <div class="row justify-content-center mb-4">
        <div class="col-lg-10">
            <div class="text-center mb-4">
                <h1 class="display-5 fw-bold text-success mb-2">
                    <i class="fas fa-recycle me-2"></i>Deposit Trash
                </h1>
                <p class="lead text-muted">Exchange your waste for EcoPoints and help the environment</p>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Transformed form into modern Bootstrap card -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px;">
                <div class="card-header bg-success text-white py-3" style="border-radius: 15px 15px 0 0;">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>Deposit Trash Form
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('setor.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="trash_type" class="form-label fw-semibold text-dark">
                                    <i class="fas fa-trash-alt me-2 text-success"></i>Trash Type
                                </label>
                                <select name="trash_type" id="trash_type" class="form-select form-select-lg" required style="border: 2px solid #e8f5e8; border-radius: 10px;">
                                    <option value="">Select Trash Type...</option>
                                    <option value="plastik">🥤Plastic</option>
                                    <option value="kertas">📄 Paper</option>
                                    <option value="besi">🔩 Metal</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="weight" class="form-label fw-semibold text-dark">
                                    <i class="fas fa-weight me-2 text-success"></i>Weight (kg)
                                </label>
                                <input type="number" name="weight" id="weight" step="0.1" min="0.1" 
                                       class="form-control form-control-lg" 
                                       placeholder="Enter trash weight..."
                                       style="border: 2px solid #e8f5e8; border-radius: 10px;" required>
                            </div>
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success btn-lg px-5 py-3" 
                                    style="border-radius: 25px; font-weight: 600; box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);">
                                </>Sumbmit
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Transformed table into modern Bootstrap card with better styling -->
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #28a745, #20c997); border-radius: 15px 15px 0 0;">
                    <h4 class="text-white mb-0">
                        <i class="fas fa-history me-2"></i>Trash Deposit History
                    </h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3 px-4 fw-semibold text-dark">
                                    </i>Trash Type
                                    </th>
                                    <th class="py-3 px-4 fw-semibold text-dark">
                                        </i>Weight (kg)
                                    </th>
                                    <th class="py-3 px-4 fw-semibold text-dark">
                                        </i>Points Earned
                                    </th>
                                    <th class="py-3 px-4 fw-semibold text-dark">
                                        </i>Date
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deposits as $deposit)
                                    <tr class="border-bottom">
                                        <td class="py-3 px-4">
                                            <span class="badge bg-light text-dark px-3 py-2" style="border-radius: 20px;">
                                                @if($deposit->trash_type == 'plastik')
                                                    🥤 {{ ucfirst($deposit->trash_type) }}
                                                @elseif($deposit->trash_type == 'kertas')
                                                    📄 {{ ucfirst($deposit->trash_type) }}
                                                @else
                                                    🔩 {{ ucfirst($deposit->trash_type) }}
                                                @endif
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 fw-semibold">{{ $deposit->weight }} kg</td>
                                        <td class="py-3 px-4">
                                            <span class="badge bg-success px-3 py-2" style="border-radius: 20px;">
                                                +{{ $deposit->points_earned }} poin
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-muted">{{ $deposit->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3 text-light"></i>
                                            <p class="mb-0">No trash deposits yet.</p>
                                            <small>Start depositing trash to earn points!</small>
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
@endsection
