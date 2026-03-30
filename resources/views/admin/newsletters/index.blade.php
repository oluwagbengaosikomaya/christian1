@extends('layouts.admin')

@section('title', 'Newsletter Subscribers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Newsletter Subscribers</h2>
        <p class="text-muted mb-0">Manage newsletter subscriptions</p>
    </div>
    <div>
        <button class="btn btn-success" onclick="exportSubscribers()">
            <i class="fas fa-download"></i> Export CSV
        </button>
    </div>
</div>

<!-- Statistics -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Subscribers</p>
                        <h4 class="mb-0">{{ $newsletters->total() }}</h4>
                    </div>
                    <div class="text-primary" style="font-size: 2rem;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">This Month</p>
                        <h4 class="mb-0">{{ $newsletters->where('created_at', '>=', now()->startOfMonth())->count() }}</h4>
                    </div>
                    <div class="text-success" style="font-size: 2rem;">
                        <i class="fas fa-user-plus"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">This Week</p>
                        <h4 class="mb-0">{{ $newsletters->where('created_at', '>=', now()->startOfWeek())->count() }}</h4>
                    </div>
                    <div class="text-info" style="font-size: 2rem;">
                        <i class="fas fa-calendar-week"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Subscribers Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0"><i class="fas fa-mail-bulk"></i> All Subscribers</h5>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" id="searchSubscriber" placeholder="Search subscribers...">
                    <button class="btn btn-outline-secondary"><i class="fas fa-search"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Subscriber</th>
                        <th>Email</th>
                        <th>Subscribed On</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="subscriberTableBody">
                    @forelse($newsletters as $newsletter)
                        <tr>
                            <td>{{ $loop->iteration + ($newsletters->currentPage() - 1) * $newsletters->perPage() }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                        {{ substr($newsletter->first_name, 0, 1) }}{{ substr($newsletter->last_name, 0, 1) }}
                                    </div>
                                    <strong>{{ $newsletter->first_name }} {{ $newsletter->last_name }}</strong>
                                </div>
                            </td>
                            <td>
                                <i class="fas fa-envelope text-muted"></i> {{ $newsletter->email }}
                            </td>
                            <td>
                                <small>{{ $newsletter->created_at->format('M d, Y') }}</small><br>
                                <small class="text-muted">{{ $newsletter->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Active
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" title="Send Email" onclick="sendEmail('{{ $newsletter->email }}')">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                    <button class="btn btn-outline-danger" title="Unsubscribe" onclick="confirmUnsubscribe({{ $newsletter->id }})">
                                        <i class="fas fa-user-times"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-mail-bulk fa-4x text-muted mb-3"></i>
                                <h5>No Subscribers Yet</h5>
                                <p class="text-muted">Newsletter subscriptions will appear here</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $newsletters->links() }}
        </div>
    </div>
</div>

<!-- Growth Chart -->
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0"><i class="fas fa-chart-line"></i> Subscriber Growth</h5>
    </div>
    <div class="card-body">
        <canvas id="subscriberChart" height="80"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Search functionality
    $('#searchSubscriber').on('keyup', function() {
        let value = $(this).val().toLowerCase();
        $('#subscriberTableBody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Export subscribers
    function exportSubscribers() {
        alert('Export functionality will be implemented');
    }

    // Send email
    function sendEmail(email) {
        window.location.href = 'mailto:' + email;
    }

    // Confirm unsubscribe
    function confirmUnsubscribe(id) {
        if(confirm('Are you sure you want to unsubscribe this user?')) {
            alert('Unsubscribe functionality will be implemented');
        }
    }

    // Subscriber Growth Chart
    const ctx = document.getElementById('subscriberChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Subscribers',
                data: [12, 19, 25, 32, 45, 58, 72, 85, 98, 112, 125, {{ $newsletters->total() }}],
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endpush
