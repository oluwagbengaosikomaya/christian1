@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Contact Messages</h2>
        <p class="text-muted mb-0">View and manage contact form submissions</p>
    </div>
    <span class="badge bg-primary">Total: {{ $contacts->total() }}</span>
</div>

<!-- Statistics -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Messages</p>
                        <h4 class="mb-0">{{ $contacts->total() }}</h4>
                    </div>
                    <div class="text-primary" style="font-size: 2rem;">
                        <i class="fas fa-envelope"></i>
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
                        <h4 class="mb-0">{{ $contacts->where('created_at', '>=', now()->startOfMonth())->count() }}</h4>
                    </div>
                    <div class="text-success" style="font-size: 2rem;">
                        <i class="fas fa-calendar-check"></i>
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
                        <p class="text-muted mb-1">Today</p>
                        <h4 class="mb-0">{{ $contacts->where('created_at', '>=', now()->startOfDay())->count() }}</h4>
                    </div>
                    <div class="text-info" style="font-size: 2rem;">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Messages Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0"><i class="fas fa-inbox"></i> All Messages</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>From</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                        <tr>
                            <td>
                                <div>
                                    <strong>{{ $contact->first_name }} {{ $contact->last_name }}</strong><br>
                                    <small class="text-muted">
                                        <i class="fas fa-envelope"></i> {{ $contact->email }}<br>
                                        @if($contact->phone_number)
                                            <i class="fas fa-phone"></i> {{ $contact->phone_number }}
                                        @endif
                                    </small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $contact->subject ?? 'General Inquiry' }}</span>
                            </td>
                            <td>
                                {{ Str::limit($contact->message, 80) }}
                            </td>
                            <td>
                                <small>{{ $contact->created_at->format('M d, Y') }}</small><br>
                                <small class="text-muted">{{ $contact->created_at->format('h:i A') }}</small>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#messageModal{{ $contact->id }}">
                                    <i class="fas fa-eye"></i> View
                                </button>
                            </td>
                        </tr>

                        <!-- Message Modal -->
                        <div class="modal fade" id="messageModal{{ $contact->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">
                                            <i class="fas fa-envelope-open"></i> Message Details
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <h6 class="text-muted">From:</h6>
                                                <p class="mb-0"><strong>{{ $contact->first_name }} {{ $contact->last_name }}</strong></p>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="text-muted">Date:</h6>
                                                <p class="mb-0">{{ $contact->created_at->format('M d, Y h:i A') }}</p>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <h6 class="text-muted">Email:</h6>
                                                <p class="mb-0">{{ $contact->email }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="text-muted">Phone:</h6>
                                                <p class="mb-0">{{ $contact->phone_number ?? 'N/A' }}</p>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <h6 class="text-muted">Subject:</h6>
                                            <p class="mb-0">{{ $contact->subject ?? 'General Inquiry' }}</p>
                                        </div>
                                        <div>
                                            <h6 class="text-muted">Message:</h6>
                                            <div class="p-3 bg-light rounded">
                                                {{ $contact->message }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <a href="mailto:{{ $contact->email }}" class="btn btn-primary">
                                            <i class="fas fa-reply"></i> Reply via Email
                                        </a>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                                <h5>No Messages Yet</h5>
                                <p class="text-muted">Contact form submissions will appear here</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $contacts->links() }}
        </div>
    </div>
</div>
@endsection
