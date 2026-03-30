@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Edit Project</h2>
        <p class="text-muted mb-0">Update project information</p>
    </div>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Projects
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <h6 class="mb-2"><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</h6>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" id="projectForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Project Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name', $project->name) }}" required>
                        <small class="text-muted">Enter a clear and descriptive project name</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="6" required>{{ old('description', $project->description) }}</textarea>
                        <small class="text-muted">Provide detailed information about the project</small>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Location</label>
                            <input type="text" name="location" class="form-control" value="{{ old('location', $project->location) }}" placeholder="e.g., Lagos, Nigeria">
                            <small class="text-muted">Where is this project located?</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Project Manager</label>
                            <input type="text" name="manager" class="form-control" value="{{ old('manager', $project->manager) }}" placeholder="e.g., John Doe">
                            <small class="text-muted">Who is managing this project?</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Funding Goal (₦)</label>
                        <input type="number" name="amount" class="form-control form-control-lg" value="{{ old('amount', $project->amount) }}" min="0" step="0.01" placeholder="e.g., 1000000">
                        <small class="text-muted">Target amount to raise for this project</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Cover Picture</label>
                        
                        @if($project->cover_picture && file_exists(public_path('uploads/projects/' . $project->cover_picture)))
                            <div class="mb-3">
                                <p class="mb-2 fw-bold">Current Image:</p>
                                <img src="{{ asset('uploads/projects/' . $project->cover_picture) }}" alt="{{ $project->name }}" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                            </div>
                        @elseif($project->cover_picture)
                            <div class="mb-3">
                                <p class="mb-2 fw-bold">Current Image:</p>
                                <div class="img-placeholder img-placeholder-project pattern-dots" style="max-width: 300px; height: 200px; border-radius: 8px;">
                                    <div class="icon-placeholder">
                                        <i class="fas fa-hands-helping"></i>
                                        <span>Project</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <input type="file" name="cover_picture" class="form-control" accept="image/*" id="coverPicture">
                        <small class="text-muted">Upload a new cover image to replace the current one (JPG, PNG, max 2MB)</small>
                        
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <p class="mb-2 fw-bold">New Preview:</p>
                            <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">Select Category (Optional)</option>
                            <option value="1" {{ old('category_id', $project->category_id) == 1 ? 'selected' : '' }}>Education</option>
                            <option value="2" {{ old('category_id', $project->category_id) == 2 ? 'selected' : '' }}>Healthcare</option>
                            <option value="3" {{ old('category_id', $project->category_id) == 3 ? 'selected' : '' }}>Water & Sanitation</option>
                            <option value="4" {{ old('category_id', $project->category_id) == 4 ? 'selected' : '' }}>Food Security</option>
                            <option value="5" {{ old('category_id', $project->category_id) == 5 ? 'selected' : '' }}>Emergency Relief</option>
                            <option value="6" {{ old('category_id', $project->category_id) == 6 ? 'selected' : '' }}>Women Empowerment</option>
                        </select>
                        <small class="text-muted">Categorize this project</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-save"></i> Update Project
                        </button>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="fas fa-info-circle text-info"></i> Project Info</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <strong>Created:</strong><br>
                        <small class="text-muted">{{ $project->created_at->format('M d, Y h:i A') }}</small>
                    </li>
                    <li class="mb-2">
                        <strong>Last Updated:</strong><br>
                        <small class="text-muted">{{ $project->updated_at->format('M d, Y h:i A') }}</small>
                    </li>
                    <li class="mb-0">
                        <strong>Project ID:</strong><br>
                        <small class="text-muted">#{{ $project->id }}</small>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card border-0 shadow-sm bg-light">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="fas fa-chart-line text-success"></i> Quick Stats</h5>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small">Funding Progress</span>
                        <span class="small fw-bold">75%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                </div>
                <p class="small mb-2"><strong>Estimated Reach:</strong> 500+ people</p>
                <p class="small mb-0"><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3 border-danger">
            <div class="card-body">
                <h5 class="card-title mb-3 text-danger"><i class="fas fa-exclamation-triangle"></i> Danger Zone</h5>
                <p class="small mb-3">Deleting this project is permanent and cannot be undone.</p>
                <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this project? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="fas fa-trash"></i> Delete Project
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Image preview
    document.getElementById('coverPicture').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });

    // Form submission
    $('#projectForm').on('submit', function() {
        const btn = $(this).find('button[type="submit"]');
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Updating...').prop('disabled', true);
    });
</script>
@endpush
