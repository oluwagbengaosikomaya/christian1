@extends('layouts.app')

@section('title', 'My Profile - Christian Aid')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 0;
        border-radius: 15px;
        margin-bottom: 30px;
    }
    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: bold;
        color: #667eea;
        border: 5px solid rgba(255,255,255,0.3);
    }
    .stat-box {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    .stat-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    .donation-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .donation-card:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    .impact-badge {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 20px;
        border-radius: 15px;
        text-align: center;
    }
</style>
@endpush

@section('content')
<!-- Profile Header -->
<div class="profile-header" data-aos="fade-down">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-auto mx-auto mx-md-0">
                <div class="profile-avatar">
                    {{ substr($donor->first_name, 0, 1) }}{{ substr($donor->last_name, 0, 1) }}
                </div>
            </div>
            <div class="col-12 col-md text-center text-md-start">
                <h2 class="mb-1">{{ $donor->first_name }} {{ $donor->last_name }}</h2>
                <p class="mb-2"><i class="fas fa-envelope"></i> {{ $donor->email }}</p>
                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Active Donor</span>
            </div>
            <div class="col-12 col-md-auto text-center">
                <a href="{{ route('donor.donate') }}" class="btn btn-light btn-lg w-100 w-md-auto">
                    <i class="fas fa-heart"></i> Make a Donation
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="container mb-4">
    <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
            <div class="stat-box">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Donations</p>
                        <h3 class="mb-0 fw-bold">₦{{ number_format($payments->sum('amount_paid'), 2) }}</h3>
                    </div>
                    <div class="text-primary" style="font-size: 2.5rem;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-box">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Number of Donations</p>
                        <h3 class="mb-0 fw-bold">{{ $payments->count() }}</h3>
                    </div>
                    <div class="text-success" style="font-size: 2.5rem;">
                        <i class="fas fa-donate"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-box">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Member Since</p>
                        <h3 class="mb-0 fw-bold">{{ $donor->created_at->format('M Y') }}</h3>
                    </div>
                    <div class="text-info" style="font-size: 2.5rem;">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Impact Badge -->
<div class="container mb-4" data-aos="fade-up">
    <div class="impact-badge">
        <h4 class="mb-2"><i class="fas fa-heart"></i> Your Impact</h4>
        <p class="mb-0">Your generous donations have helped change lives in communities around the world. Thank you for being a part of our mission!</p>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <div class="row g-4">
        <!-- Profile Information -->
        <div class="col-lg-4" data-aos="fade-right">
            <div class="card donation-card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Profile Information</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('donor.profile.update') }}" method="POST" id="profileForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">First Name</label>
                            <input type="text" name="first_name" class="form-control" value="{{ $donor->first_name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Last Name</label>
                            <input type="text" name="last_name" class="form-control" value="{{ $donor->last_name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" value="{{ $donor->email }}" disabled>
                            <small class="text-muted">Email cannot be changed</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Phone Number</label>
                            <input type="text" name="phone_number" class="form-control" value="{{ $donor->phone_number }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Address</label>
                            <textarea name="address" class="form-control" rows="3">{{ $donor->address }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </form>
                </div>
            </div>

            <div class="card donation-card shadow-sm mt-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Donation Breakdown</h5>
                </div>
                <div class="card-body">
                    <canvas id="donationChart"></canvas>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-circle text-success"></i> Completed</span>
                            <strong>{{ $payments->where('status', 'completed')->count() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-circle text-warning"></i> Pending</span>
                            <strong>{{ $payments->where('status', 'pending')->count() }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment History -->
        <div class="col-lg-8" data-aos="fade-left">
            <div class="card donation-card shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-history"></i> Payment History</h5>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-secondary active">All</button>
                            <button class="btn btn-outline-secondary">Completed</button>
                            <button class="btn btn-outline-secondary">Pending</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Reference</th>
                                    <th>Status</th>
                                    <th>Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $payment)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $payment->created_at->format('M d, Y') }}</strong><br>
                                                <small class="text-muted">{{ $payment->created_at->format('h:i A') }}</small>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-success">₦{{ number_format($payment->amount_paid, 2) }}</td>
                                        <td>
                                            <code>{{ $payment->reference_no }}</code>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger') }}">
                                                <i class="fas fa-{{ $payment->status === 'completed' ? 'check-circle' : ($payment->status === 'pending' ? 'clock' : 'times-circle') }}"></i>
                                                {{ ucfirst($payment->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($payment->status === 'completed')
                                                <button class="btn btn-sm btn-outline-primary" title="Download Receipt">
                                                    <i class="fas fa-download"></i>
                                                </button>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted mb-3">No payment history yet</p>
                                            <a href="{{ route('donor.donate') }}" class="btn btn-primary">
                                                <i class="fas fa-heart"></i> Make Your First Donation
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row g-3 mt-3">
                <div class="col-md-6">
                    <div class="card donation-card shadow-sm text-center p-4">
                        <i class="fas fa-project-diagram fa-3x text-primary mb-3"></i>
                        <h5>Browse Projects</h5>
                        <p class="text-muted">See where your donations make an impact</p>
                        <a href="{{ route('projects.list') }}" class="btn btn-outline-primary">View Projects</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card donation-card shadow-sm text-center p-4">
                        <i class="fas fa-newspaper fa-3x text-success mb-3"></i>
                        <h5>Read Stories</h5>
                        <p class="text-muted">Discover inspiring success stories</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-success">Read Stories</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    AOS.init({ duration: 600, once: true });

    // Donation Breakdown Chart
    const ctx = document.getElementById('donationChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Pending'],
            datasets: [{
                data: [{{ $payments->where('status', 'completed')->count() }}, {{ $payments->where('status', 'pending')->count() }}],
                backgroundColor: ['#198754', '#ffc107']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Form submission
    $('#profileForm').on('submit', function() {
        $(this).find('button[type="submit"]').html('<span class="spinner-border spinner-border-sm me-2"></span>Updating...').prop('disabled', true);
    });
</script>
@endpush
