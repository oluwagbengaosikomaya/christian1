@extends('layouts.admin')

@section('title', 'Edit Post')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Edit Post</h2>
        <p class="text-muted mb-0">Update post information</p>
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

                <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" id="postForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Post Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-lg" value="{{ old('title', $post->title) }}" required>
                        <small class="text-muted">Enter a compelling and descriptive title</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Content <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="10" required>{{ old('description', $post->description) }}</textarea>
                        <small class="text-muted">Write the full content of your post</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Author Name</label>
                        <input type="text" name="author" class="form-control" value="{{ old('author', $post->author ?? 'Christian Aid Team') }}" placeholder="e.g., John Doe">
                        <small class="text-muted">Who wrote this post?</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Featured Image</label>
                        
                        @if($post->image && file_exists(public_path('uploads/posts/' . $post->image)))
                            <div class="mb-3">
                                <p class="mb-2 fw-bold">Current Image:</p>
                                <img src="{{ asset('uploads/posts/' . $post->image) }}" alt="{{ $post->title }}" class="img-thumbnail" style="max-width: 400px; max-height: 250px;">
                            </div>
                        @elseif($post->image)
                            <div class="mb-3">
                                <p class="mb-2 fw-bold">Current Image:</p>
                                <div class="img-placeholder img-placeholder-post pattern-dots" style="max-width: 400px; height: 250px; border-radius: 8px;">
                                    <div class="icon-placeholder">
                                        <i class="fas fa-newspaper"></i>
                                        <span>News Story</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <input type="file" name="image" class="form-control" accept="image/*" id="featuredImage">
                        <small class="text-muted">Upload a new image to replace the current one (JPG, PNG, max 2MB)</small>
                        
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <p class="mb-2 fw-bold">New Preview:</p>
                            <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-width: 400px; max-height: 250px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Tags</label>
                        <input type="text" name="tags" class="form-control" value="{{ old('tags', $post->tags ?? '') }}" placeholder="e.g., education, healthcare, water">
                        <small class="text-muted">Comma-separated tags for better organization</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-save"></i> Update Post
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
                <h5 class="card-title mb-3"><i class="fas fa-info-circle text-info"></i> Post Info</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <strong>Published:</strong><br>
                        <small class="text-muted">{{ $post->created_at->format('M d, Y h:i A') }}</small>
                    </li>
                    <li class="mb-2">
                        <strong>Last Updated:</strong><br>
                        <small class="text-muted">{{ $post->updated_at->format('M d, Y h:i A') }}</small>
                    </li>
                    <li class="mb-0">
                        <strong>Post ID:</strong><br>
                        <small class="text-muted">#{{ $post->id }}</small>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card border-0 shadow-sm bg-light">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="fas fa-chart-line text-success"></i> Quick Stats</h5>
                <p class="small mb-2"><strong>Views:</strong> 1,234</p>
                <p class="small mb-2"><strong>Shares:</strong> 45</p>
                <p class="small mb-0"><strong>Status:</strong> <span class="badge bg-success">Published</span></p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="fas fa-eye text-primary"></i> Quick Actions</h5>
                <a href="{{ route('post.show', $post->id) }}" class="btn btn-outline-primary btn-sm w-100 mb-2" target="_blank">
                    <i class="fas fa-external-link-alt"></i> View Post
                </a>
                <button type="button" class="btn btn-outline-info btn-sm w-100" onclick="copyPostLink()">
                    <i class="fas fa-link"></i> Copy Link
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3 border-danger">
            <div class="card-body">
                <h5 class="card-title mb-3 text-danger"><i class="fas fa-exclamation-triangle"></i> Danger Zone</h5>
                <p class="small mb-3">Deleting this post is permanent and cannot be undone.</p>
                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="fas fa-trash"></i> Delete Post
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
        const btn = $(this).find('button[type="submit"]');
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Updating...').prop('disabled', true);
    });

    // Copy post link
    function copyPostLink() {
        const url = "{{ route('post.show', $post->id) }}";
        navigator.clipboard.writeText(url).then(function() {
            alert('Post link copied to clipboard!');
        });
    }
</script>
@endpush
