@extends('layouts.app')

@section('title', $post->title . ' - CMS Blog')

@section('description', Str::limit(strip_tags($post->content), 160))

@section('keywords', Str::slug($post->title) . ', blog, article')

@section('content')
    <article class="card shadow-sm">
        @if($post->featured_image)
            <!-- Method 1: Asset function use karein -->
            <img src="{{ asset('storage/' . $post->featured_image) }}" class="card-img-top img-fluid" alt="{{ $post->title }}" style="object-fit: cover; height: 400px; width: 100%;">

            <!-- Method 2: Ya fir URL function use karein -->
            <!-- <img src="{{ url('storage/' . $post->featured_image) }}" class="card-img-top img-fluid" alt="{{ $post->title }}" style="object-fit: cover; height: 400px; width: 100%;"> -->

            <!-- Method 3: Storage facade use karein -->
            <!-- <img src="{{ Storage::url($post->featured_image) }}" class="card-img-top img-fluid" alt="{{ $post->title }}" style="object-fit: cover; height: 400px; width: 100%;"> -->
        @else
            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                <span class="text-muted fs-4">No Featured Image</span>
            </div>
        @endif
        <div class="card-body">
            <h1 class="card-title mb-3">{{ $post->title }}</h1>
            <small class="text-muted mb-3 d-block">
                By {{ $post->user->name ?? 'Admin' }} on {{ $post->created_at->format('F d, Y') }}
                @if($post->published) | Published @endif
            </small>
            <div class="post-content">{!! $post->content !!}</div>  <!-- HTML rendered -->
        </div>
    </article>

    <div class="row mt-5">
        <div class="col-md-6">
            <a href="{{ route('blog.index') }}" class="btn btn-outline-secondary">&larr; Back to Blog</a>
        </div>
        <div class="col-md-6 text-end">
            <!-- Share buttons or related posts -->
            <a href="#" class="btn btn-outline-primary">Share</a>
        </div>
    </div>
@endsection

@push('styles')
<style>
.post-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1rem 0;
}
.post-content {
    line-height: 1.6;
    font-size: 1.1rem;
}
.post-content p {
    margin-bottom: 1rem;
}
.post-content h2, .post-content h3, .post-content h4 {
    margin-top: 1.5rem;
    margin-bottom: 1rem;
}
</style>
@endpush
