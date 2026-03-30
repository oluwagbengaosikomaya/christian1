@extends('layouts.admin')

@section('title', 'Manage Donors')

@push('styles')
<style>
    .donor-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 10px;
    }
    .donor-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .status-badge {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Manage Donors</h2>
        <p class="text-muted mb-0">View and manage all registered donors</p>
    </div>
    <div>
        <span class="badge bg-primary">Total: {{ $donors->total() }}</span>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Donors</p>
                        <h4 class="mb-0">{{ $donors->total() }}</h4>
                    </div>
                    <div class="text-primary" style="font-size: 2rem;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Active Donors</p>
                        <h4 class="mb-0">{{ $donors->where('status', 'Active')->count() }}</h4>
                    </div>
                    <div class="text-success" style="font-size: 2rem;">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Inactive Donors</p>
                        <h4 class="mb-0">{{ $donors->where('status', 'Inactive')->count() }}</h4>
                    </div>
                    <div class="text-warning" style="font-size: 2rem;">
                        <i class="fas fa-user-times"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">New This Month</p>
                        <h4 class="mb-0">{{ $donors->where('created_at', '>=', now()->startOfMonth())->count() }}</h4>
                    </div>
                    <div class="text-info" style="font-size: 2rem;">
                        <i class="fas fa-user-plus"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Donors Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <h5 class="mb-0"><i class="fas fa-list"></i> All Donors</h5>
            </div>
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" id="searchDonor" placeholder="Search donors...">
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
                        <th>Donor</th>
                        <th>Contact</th>
                        <th>Location</th>
                        <th>Joined</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="donorTableBody">
                    @forelse($donors as $donor)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-md bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); font-weight: 600; font-size: 1.1rem;">
                                        {{ substr($donor->first_name, 0, 1) }}{{ substr($donor->last_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark mb-1" style="font-size: 1rem;">{{ $donor->first_name }} {{ $donor->last_name }}</div>
                                        <span class="badge bg-light text-muted border" style="font-size: 0.75rem; font-weight: 500;">
                                            <i class="fas fa-hashtag" style="font-size: 0.7rem;"></i>{{ $donor->id }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <i class="fas fa-envelope text-muted"></i> {{ $donor->email }}<br>
                                    <i class="fas fa-phone text-muted"></i> {{ $donor->phone_number }}
                                </div>
                            </td>
                            <td>
                                <i class="fas fa-map-marker-alt text-muted"></i>
                                {{ Str::limit($donor->address ?? 'N/A', 30) }}
                            </td>
                            <td>
                                <small>{{ $donor->created_at->format('M d, Y') }}</small><br>
                                <small class="text-muted">{{ $donor->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <span class="status-badge bg-{{ $donor->status === 'Active' ? 'success' : 'warning' }} text-white">
                                    <i class="fas fa-circle" style="font-size: 0.5rem;"></i> {{ $donor->status }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-info" title="View Details" data-bs-toggle="modal" data-bs-target="#donorModal{{ $donor->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <form action="{{ route('admin.donors.toggle', $donor->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-{{ $donor->status === 'Active' ? 'warning' : 'success' }}" title="Toggle Status">
                                            <i class="fas fa-{{ $donor->status === 'Active' ? 'ban' : 'check' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.donors.delete', $donor->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this donor?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No donors found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $donors->links() }}
        </div>
    </div>
</div>
<!-- Donor Modals (outside table to fix invalid HTML structure) -->
@foreach($donors as $donor)
<div class="modal fade" id="donorModal{{ $donor->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user"></i> Donor Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Personal Information</h6>
                        <table class="table table-sm">
                            <tr><th>Name:</th><td>{{ $donor->first_name }} {{ $donor->last_name }}</td></tr>
                            <tr><th>Email:</th><td>{{ $donor->email }}</td></tr>
                            <tr><th>Phone:</th><td>{{ $donor->phone_number }}</td></tr>
                            <tr><th>Address:</th><td>{{ $donor->address ?? 'N/A' }}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Account Information</h6>
                        <table class="table table-sm">
                            <tr>
                                <th>Status:</th>
                                <td><span class="badge bg-{{ $donor->status === 'Active' ? 'success' : 'warning' }}">{{ $donor->status }}</span></td>
                            </tr>
                            <tr><th>Joined:</th><td>{{ $donor->created_at->format('M d, Y H:i A') }}</td></tr>
                            <tr><th>Last Updated:</th><td>{{ $donor->updated_at->format('M d, Y H:i A') }}</td></tr>
                            <tr><th>Total Donations:</th><td class="fw-bold text-success">₦{{ number_format($donor->payments->sum('amount_paid'), 2) }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection

@push('scripts')
<script>
    $('#searchDonor').on('keyup', function() {
        let value = $(this).val().toLowerCase();
        $('#donorTableBody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
</script>
@endpush
