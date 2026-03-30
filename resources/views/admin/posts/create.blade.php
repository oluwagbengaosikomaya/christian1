@extends('layouts.admin')

@section('title', 'Create Post')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Create New Post</h2>
        <p class="text-muted mb-0">Add a new blog post or story</p>
    </div>
    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Posts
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

                <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" id="postForm">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Post Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-lg" value="{{ old('title') }}" required>
                        <small class="text-muted">Enter a compelling and descriptive title</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Content <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="10" required>{{ old('description') }}</textarea>
                        <small class="text-muted">Write the full content of your post</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Author Name</label>
                        <input type="text" name="author" class="form-control" value="{{ old('author', 'Christian Aid Team') }}" placeholder="e.g., John Doe">
                        <small class="text-muted">Who wrote this post?</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Featured Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*" id="featuredImage">
                        <small class="text-muted">Upload a featured image (JPG, PNG, max 2MB)</small>
                        
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <p class="mb-2 fw-bold">Preview:</p>
                            <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-width: 400px; max-height: 250px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Tags</label>
                        <input type="text" name="tags" class="form-control" value="{{ old('tags') }}" placeholder="e.g., education, healthcare, water">
                        <small class="text-muted">Comma-separated tags for better organization</small>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-save"></i> Publish Post
                        </button>
                        <button type="submit" name="draft" value="1" class="btn btn-outline-secondary btn-lg px-4">
                            <i class="fas fa-file"></i> Save as Draft
                        </button>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary btn-lg px-4">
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
                <h5 class="card-title mb-3"><i class="fas fa-info-circle text-primary"></i> Writing Tips</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Use engaging headlines</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Tell compelling stories</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Include real examples</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Add high-quality images</li>
                    <li class="mb-0"><i class="fas fa-check text-success me-2"></i> Keep it authentic</li>
                </ul>
            </div>
        </div>

        <div class="card border-0 shadow-sm bg-light">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="fas fa-lightbulb text-warning"></i> Content Guidelines</h5>
                <p class="small mb-2"><strong>Title:</strong> 50-70 characters for best SEO</p>
                <p class="small mb-2"><strong>Content:</strong> Minimum 300 words recommended</p>
                <p class="small mb-2"><strong>Images:</strong> Use authentic photos with proper attribution</p>
                <p class="small mb-0"><strong>Tone:</strong> Professional yet compassionate</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Image preview
    document.getElementById('featuredImage').addEventListener('change', function(e) {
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
    $('#postForm').on('submit', function() {
        const btn = $(this).find('button[type="submit"]:focus');
        const originalText = btn.html();
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Publishing...').prop('disabled', true);
    });
</script>
@endpush
