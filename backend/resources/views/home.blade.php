@extends('layouts.app')

@section('title', 'Home - Latest Posts')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0">Latest Posts</h1>
                <a href="{{ route('blog.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-list me-1"></i>View All Posts
                </a>
            </div>

            @if($posts->count() > 0)
                @foreach($posts as $post)
                    <article class="card mb-4 shadow-sm border-0">
                        <div class="row g-0">
                            <div class="col-md-4">
                                @if($post->featured_image)
                                    <img src="{{ asset('storage/' . $post->featured_image) }}"
                                         class="img-fluid rounded-start h-100"
                                         alt="{{ $post->title }}"
                                         style="object-fit: cover; width: 100%; height: 200px;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center h-100 rounded-start" style="min-height: 200px;">
                                        <div class="text-center text-muted">
                                            <i class="fas fa-image fa-2x mb-2"></i>
                                            <p class="small mb-0">No Image</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-8">
                                <div class="card-body d-flex flex-column h-100">
                                    <div class="card-top">
                                        <h2 class="card-title h5">
                                            <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark">
                                                {{ $post->title }}
                                            </a>
                                        </h2>
                                        <p class="card-text text-muted small">
                                            {{ Str::limit(strip_tags($post->content), 150) }}
                                        </p>
                                    </div>
                                    <div class="card-bottom mt-auto">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i>{{ $post->user->name ?? 'Admin' }}
                                                <i class="fas fa-calendar ms-2 me-1"></i>{{ $post->created_at->format('M d, Y') }}
                                            </small>
                                            <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-primary btn-sm">
                                                Read More <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach

                @if($posts->count() > 3)
                    <div class="d-flex justify-content-center mt-4">
                        <a href="{{ route('blog.index') }}" class="btn btn-primary px-4">
                            <i class="fas fa-newspaper me-2"></i>View All Posts
                        </a>
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <div class="py-5">
                        <i class="fas fa-newspaper fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted">No posts yet.</h3>
                        <p class="text-muted mb-4">Stay tuned for exciting content coming soon!</p>
                        <a href="{{ route('blog.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-blog me-2"></i>Explore Blog
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Recent Posts Widget -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Posts</h5>
                </div>
                <div class="list-group list-group-flush">
                    @foreach($posts->take(5) as $recent)
                        <a href="{{ route('blog.show', $recent->slug) }}"
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 small">{{ Str::limit($recent->title, 40) }}</h6>
                                <small class="text-muted">{{ $recent->created_at->format('M d') }}</small>
                            </div>
                            <i class="fas fa-chevron-right text-muted small"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Static Quick Links Section -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Quick Links</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('blog.index') }}" class="btn btn-outline-primary text-start">
                            <i class="fas fa-newspaper me-2"></i>All Blog Posts
                        </a>

                        <!-- Static About -->
                        <a href="/about" class="btn btn-outline-secondary text-start">
                            <i class="fas fa-info-circle me-2"></i>About Us
                        </a>

                        <!-- Static Contact -->
                        <a href="/contact" class="btn btn-outline-success text-start">
                            <i class="fas fa-envelope me-2"></i>Contact
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
}
.list-group-item:hover {
    background-color: #f8f9fa;
}
.rounded-start {
    border-top-left-radius: 0.375rem !important;
    border-bottom-left-radius: 0.375rem !important;
}
</style>
@endpush
