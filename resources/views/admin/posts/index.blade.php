@extends('layouts.admin')

@section('title', 'Manage Posts')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="mb-1">Manage Blog Posts</h2>
        <p class="text-muted mb-0">Create and manage blog posts and stories</p>
    </div>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Post
    </a>
</div>

<!-- Statistics -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Posts</p>
                        <h4 class="mb-0">{{ $posts->total() }}</h4>
                    </div>
                    <div class="text-primary" style="font-size: 2rem;">
                        <i class="fas fa-newspaper"></i>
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
                        <p class="text-muted mb-1">Published This Month</p>
                        <h4 class="mb-0">{{ $posts->where('created_at', '>=', now()->startOfMonth())->count() }}</h4>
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
                        <p class="text-muted mb-1">Total Views</p>
                        <h4 class="mb-0">12.5K</h4>
                    </div>
                    <div class="text-info" style="font-size: 2rem;">
                        <i class="fas fa-eye"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Posts Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0"><i class="fas fa-list"></i> All Posts</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 50%;">Title</th>
                        <th>Author</th>
                        <th>Published</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        <tr>
                            <td>
                                <div class="d-flex align-items-start">
                                    @if($post->image && file_exists(public_path('uploads/posts/' . $post->image)))
                                        <img src="{{ asset('uploads/posts/' . $post->image) }}" alt="{{ $post->title }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="img-placeholder img-placeholder-post rounded me-3" style="width: 60px; height: 60px; min-width: 60px;">
                                            <i class="fas fa-newspaper" style="font-size: 1.5rem;"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h6 class="mb-1">{{ Str::limit($post->title, 60) }}</h6>
                                        <small class="text-muted">{{ Str::limit($post->description, 80) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <i class="fas fa-user-circle text-muted"></i> {{ $post->author ?? 'Admin' }}
                            </td>
                            <td>
                                <small>{{ $post->created_at->format('M d, Y') }}</small><br>
                                <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('post.show', $post->id) }}" class="btn btn-outline-info" title="View" target="_blank">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
                            <td colspan="4" class="text-center py-5">
                                <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                                <h5>No Posts Yet</h5>
                                <p class="text-muted">Start by creating your first blog post</p>
                                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create Post
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection
