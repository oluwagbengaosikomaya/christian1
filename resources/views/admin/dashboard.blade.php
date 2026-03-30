@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .stat-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }
    .chart-container {
        position: relative;
        height: 300px;
    }
    .activity-item {
        padding: 15px;
        border-left: 3px solid #dee2e6;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    .activity-item:hover {
        border-left-color: #dc3545;
        background: #f8f9fa;
    }
    .quick-action {
        border: 2px dashed #dee2e6;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .quick-action:hover {
        border-color: #dc3545;
        background: #fff5f5;
    }
</style>
@endpush

@section('content')
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
    <div>
        <h2 class="mb-1">Dashboard Overview</h2>
        <p class="text-muted mb-0">Welcome back, {{ Auth::guard('admin')->user()->username }}!</p>
    </div>
    <div>
        <span class="badge bg-success"><i class="fas fa-circle"></i> System Online</span>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="0">
        <div class="stat-card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Donors</p>
                        <h3 class="mb-0 fw-bold">{{ $totalDonors }}</h3>
                        <small class="text-success"><i class="fas fa-arrow-up"></i> 12% this month</small>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Active Projects</p>
                        <h3 class="mb-0 fw-bold">{{ $totalProjects }}</h3>
                        <small class="text-success"><i class="fas fa-arrow-up"></i> 8% this month</small>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Blog Posts</p>
                        <h3 class="mb-0 fw-bold">{{ $totalPosts }}</h3>
                        <small class="text-info"><i class="fas fa-minus"></i> No change</small>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="fas fa-newspaper"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Donations</p>
                        <h3 class="mb-0 fw-bold">₦{{ number_format($totalPayments, 0) }}</h3>
                        <small class="text-success"><i class="fas fa-arrow-up"></i> 25% this month</small>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8" data-aos="fade-up">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-chart-line text-primary"></i> Donation Trends</h5>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary active">Week</button>
                        <button class="btn btn-outline-secondary">Month</button>
                        <button class="btn btn-outline-secondary">Year</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="donationChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0"><i class="fas fa-chart-pie text-success"></i> Donation Sources</h5>
            </div>
            <div class="card-body">
                <canvas id="sourceChart"></canvas>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-primary"></i> Online</span>
                        <strong>65%</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-success"></i> Mobile</span>
                        <strong>25%</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="fas fa-circle text-warning"></i> Other</span>
                        <strong>10%</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity & Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-lg-8" data-aos="fade-up">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-history text-info"></i> Recent Payments</h5>
                    <a href="{{ route('admin.donors') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Donor</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPayments as $payment)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                {{ substr($payment->donor->first_name, 0, 1) }}{{ substr($payment->donor->last_name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $payment->donor->first_name }} {{ $payment->donor->last_name }}</div>
                                                <small class="text-muted">{{ $payment->donor->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold text-success">₦{{ number_format($payment->amount_paid, 2) }}</td>
                                    <td>
                                        <small>{{ $payment->created_at->format('M d, Y') }}</small><br>
                                        <small class="text-muted">{{ $payment->created_at->format('H:i A') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger') }}">
                                            <i class="fas fa-{{ $payment->status === 'completed' ? 'check-circle' : ($payment->status === 'pending' ? 'clock' : 'times-circle') }}"></i>
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No payments yet</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0"><i class="fas fa-bolt text-warning"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.projects.create') }}" class="quick-action d-block mb-3 text-decoration-none">
                    <i class="fas fa-plus-circle fa-2x text-primary mb-2"></i>
                    <p class="mb-0 fw-bold">Add New Project</p>
                </a>
                <a href="{{ route('admin.posts.create') }}" class="quick-action d-block mb-3 text-decoration-none">
                    <i class="fas fa-pen fa-2x text-success mb-2"></i>
                    <p class="mb-0 fw-bold">Create Blog Post</p>
                </a>
                <a href="{{ route('admin.donors') }}" class="quick-action d-block text-decoration-none">
                    <i class="fas fa-users fa-2x text-info mb-2"></i>
                    <p class="mb-0 fw-bold">Manage Donors</p>
                </a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0"><i class="fas fa-bell text-danger"></i> Recent Activity</h5>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                <div class="activity-item">
                    <small class="text-muted">2 hours ago</small>
                    <p class="mb-0">New donor registered</p>
                </div>
                <div class="activity-item">
                    <small class="text-muted">5 hours ago</small>
                    <p class="mb-0">Payment received: ₦50,000</p>
                </div>
                <div class="activity-item">
                    <small class="text-muted">1 day ago</small>
                    <p class="mb-0">New project created</p>
                </div>
                <div class="activity-item">
                    <small class="text-muted">2 days ago</small>
                    <p class="mb-0">Blog post published</p>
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

    // Donation Trends Chart
    const donationCtx = document.getElementById('donationChart').getContext('2d');
    new Chart(donationCtx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Donations',
                data: [12000, 19000, 15000, 25000, 22000, 30000, 28000],
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₦' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Source Chart
    const sourceCtx = document.getElementById('sourceChart').getContext('2d');
    new Chart(sourceCtx, {
        type: 'doughnut',
        data: {
            labels: ['Online', 'Mobile', 'Other'],
            datasets: [{
                data: [65, 25, 10],
                backgroundColor: ['#0d6efd', '#198754', '#ffc107']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
