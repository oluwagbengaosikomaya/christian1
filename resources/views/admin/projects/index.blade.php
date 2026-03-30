@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="mb-1">Manage Projects</h2>
        <p class="text-muted mb-0">Create and manage humanitarian projects</p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Project
    </a>
</div>

<!-- Statistics -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Projects</p>
                        <h4 class="mb-0">{{ $projects->total() }}</h4>
                    </div>
                    <div class="text-primary" style="font-size: 2rem;">
                        <i class="fas fa-project-diagram"></i>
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
                        <p class="text-muted mb-1">Total Funding Goal</p>
                        <h4 class="mb-0">₦{{ number_format($projects->sum('amount'), 0) }}</h4>
                    </div>
                    <div class="text-success" style="font-size: 2rem;">
                        <i class="fas fa-hand-holding-usd"></i>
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
                        <h4 class="mb-0">{{ $projects->where('created_at', '>=', now()->startOfMonth())->count() }}</h4>
                    </div>
                    <div class="text-info" style="font-size: 2rem;">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Projects Grid -->
<div class="row g-4">
    @forelse($projects as $project)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                @if($project->cover_picture && file_exists(public_path('uploads/projects/' . $project->cover_picture)))
                    <img src="{{ asset('uploads/projects/' . $project->cover_picture) }}" class="card-img-top" alt="{{ $project->name }}" style="height: 200px; object-fit: cover;">
                @else
                    <div class="img-placeholder img-placeholder-project pattern-dots" style="height: 200px;">
                        <div class="icon-placeholder">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ Str::limit($project->name, 50) }}</h5>
                    <p class="card-text text-muted small">
                        <i class="fas fa-map-marker-alt"></i> {{ $project->location ?? 'Global' }}
                    </p>
                    <p class="card-text">{{ Str::limit($project->description, 100) }}</p>
                    
                    @if($project->amount)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-muted">Goal:</small>
                                <small class="fw-bold">₦{{ number_format($project->amount) }}</small>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: 75%"></div>
                            </div>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="far fa-clock"></i> {{ $project->created_at->diffForHumans() }}
                        </small>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="fas fa-project-diagram fa-4x text-muted mb-3"></i>
                    <h5>No Projects Yet</h5>
                    <p class="text-muted">Start by creating your first project</p>
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Project
                    </a>
                </div>
            </div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $projects->links() }}
</div>
@endsection
