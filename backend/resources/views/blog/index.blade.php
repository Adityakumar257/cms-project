@extends('layouts.app')

@section('title', 'Blog - All Posts')

@section('content')
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Blog Posts</h1>
            @if($posts->count() > 0)
                @foreach($posts as $post)
                    <article class="card mb-4 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-3">
                                @if($post->featured_image)
                                    <!-- Method 1: Asset function use karein -->
                                    <img src="{{ asset('storage/' . $post->featured_image) }}" class="img-fluid rounded-start h-100" alt="{{ $post->title }}" style="object-fit: cover; width: 100%; height: 200px;">

                                    <!-- Method 2: Ya fir URL function use karein -->
                                    <!-- <img src="{{ url('storage/' . $post->featured_image) }}" class="img-fluid rounded-start h-100" alt="{{ $post->title }}" style="object-fit: cover; width: 100%; height: 200px;"> -->
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center h-100" style="min-height: 200px;">
                                        <span class="text-muted">No Image</span>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-9">
                                <div class="card-body">
                                    <h2 class="card-title">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none">{{ $post->title }}</a>
                                    </h2>
                                    <p class="card-text">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                                    <small class="text-muted">By {{ $post->user->name ?? 'Admin' }} on {{ $post->created_at->format('M d, Y') }} | {{ $post->published ? 'Published' : 'Draft' }}</small>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline-primary mt-2">Read More &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach

                <div class="d-flex justify-content-center mt-4">
                    {!! $posts->appends(request()->query())->links() !!}
                </div>
            @else
                <div class="text-center py-5">
                    <h3>No blog posts yet.</h3>
                    <p>Stay tuned for updates!</p>
                </div>
            @endif
        </div>
    </div>
@endsection
