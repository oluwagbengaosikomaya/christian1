@extends('layouts.admin')

@section('title', 'Create Project')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Create New Project</h2>
        <p class="text-muted mb-0">Add a new humanitarian project</p>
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

                <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" id="projectForm">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold">Project Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name') }}" required>
                        <small class="text-muted">Enter a clear and descriptive project name</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="6" required>{{ old('description') }}</textarea>
                        <small class="text-muted">Provide detailed information about the project</small>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Location</label>
                            <input type="text" name="location" class="form-control" value="{{ old('location') }}">
                            <small class="text-muted">Where is this project located?</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Project Manager</label>
                            <input type="text" name="manager" class="form-control" value="{{ old('manager') }}">
                            <small class="text-muted">Who is managing this project?</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Funding Goal (₦)</label>
                        <input type="number" name="amount" class="form-control form-control-lg" value="{{ old('amount') }}" min="0" step="0.01">
                        <small class="text-muted">Target amount to raise for this project</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Cover Picture</label>
                        <input type="file" name="cover_picture" class="form-control" accept="image/*" id="coverPicture">
                        <small class="text-muted">Upload a cover image (JPG, PNG, max 2MB)</small>

                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <p class="mb-2 fw-bold">Preview:</p>
                            <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">Select Category (Optional)</option>
                            <option value="1">Education</option>
                            <option value="2">Healthcare</option>
                            <option value="3">Water & Sanitation</option>
                            <option value="4">Food Security</option>
                            <option value="5">Emergency Relief</option>
                            <option value="6">Women Empowerment</option>
                        </select>
                        <small class="text-muted">Categorize this project</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-save"></i> Create Project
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
                <h5 class="card-title mb-3"><i class="fas fa-info-circle text-primary"></i> Tips</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Use clear, descriptive names</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Provide detailed descriptions</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Upload high-quality images</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Set realistic funding goals</li>
                    <li class="mb-0"><i class="fas fa-check text-success me-2"></i> Include location details</li>
                </ul>
            </div>
        </div>

        <div class="card border-0 shadow-sm bg-light">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="fas fa-lightbulb text-warning"></i> Best Practices</h5>
                <p class="small mb-2"><strong>Project Name:</strong> Keep it concise and impactful</p>
                <p class="small mb-2"><strong>Description:</strong> Explain the problem, solution, and impact</p>
                <p class="small mb-2"><strong>Images:</strong> Use authentic photos from the field</p>
                <p class="small mb-0"><strong>Goals:</strong> Be transparent about funding needs</p>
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
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Creating...').prop('disabled', true);
    });
</script>
@endpush
