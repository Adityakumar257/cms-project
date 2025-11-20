@extends('layouts.app')

@section('title', $page->meta_title ?: $page->title . ' - CMS Blog')

@section('description', $page->meta_description ?: Str::limit(strip_tags($page->content), 160))

@section('keywords', $page->meta_keywords ?: Str::slug($page->title) . ', page, static')

@section('content')
    <article class="card shadow-sm border-0">
        @if($page->featured_image)
            <img src="{{ asset('storage/' . $page->featured_image) }}"
                 class="card-img-top img-fluid"
                 alt="{{ $page->title }}"
                 style="object-fit: cover; height: 400px; width: 100%;">
        @else
            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                <div class="text-center text-muted">
                    <i class="fas fa-image fa-3x mb-3"></i>
                    <p class="mb-0 fs-5">No Featured Image</p>
                </div>
            </div>
        @endif

        <div class="card-body">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                </ol>
            </nav>

            <h1 class="card-title mb-3 display-5 fw-bold text-dark">{{ $page->title }}</h1>

            <div class="d-flex align-items-center text-muted mb-4">
                <small class="me-3">
                    <i class="fas fa-calendar-alt me-1"></i>
                    Last updated: {{ $page->updated_at->format('F d, Y') }}
                </small>
                @if($page->user)
                <small>
                    <i class="fas fa-user me-1"></i>
                    By {{ $page->user->name }}
                </small>
                @endif
            </div>

            <div class="page-content">{!! $page->content !!}</div>

            <!-- Tags/Categories (Optional) -->
            @if($page->meta_keywords)
            <div class="mt-4 pt-4 border-top">
                <h6 class="fw-bold mb-2">Tags:</h6>
                <div class="d-flex flex-wrap gap-2">
                    @foreach(explode(',', $page->meta_keywords) as $keyword)
                        @if(trim($keyword))
                            <span class="badge bg-secondary">{{ trim($keyword) }}</span>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </article>

    <!-- Related Pages (Optional) -->
    @if(isset($relatedPages) && $relatedPages->count() > 0)
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-link me-2"></i>Related Pages</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($relatedPages as $relatedPage)
                <div class="col-md-4 mb-3">
                    <a href="{{ route('page.show', $relatedPage->slug) }}" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm-hover">
                            <div class="card-body">
                                <h6 class="card-title">{{ $relatedPage->title }}</h6>
                                <p class="card-text small text-muted">
                                    {{ Str::limit(strip_tags($relatedPage->content), 80) }}
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <div class="row mt-5">
        <div class="col-md-6">
            <a href="{{ url()->previous() == url()->current() ? route('home') : url()->previous() }}"
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                {{ url()->previous() == url()->current() ? 'Back to Home' : 'Go Back' }}
            </a>
        </div>
        <div class="col-md-6 text-end">
            <!-- Share buttons -->
            <div class="btn-group" role="group">
                <span class="me-2 align-middle text-muted small">Share:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}"
                   class="btn btn-outline-primary btn-sm" target="_blank" title="Share on Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ urlencode($page->title) }}"
                   class="btn btn-outline-info btn-sm" target="_blank" title="Share on Twitter">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ url()->current() }}"
                   class="btn btn-outline-primary btn-sm" target="_blank" title="Share on LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="https://wa.me/?text={{ urlencode($page->title . ' ' . url()->current()) }}"
                   class="btn btn-outline-success btn-sm" target="_blank" title="Share on WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.page-content img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    margin: 1.5rem 0;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}
.page-content img:hover {
    transform: scale(1.02);
}
.page-content {
    line-height: 1.8;
    font-size: 1.1rem;
    color: #2d3748;
}
.page-content p {
    margin-bottom: 1.5rem;
    text-align: justify;
}
.page-content h1 {
    margin-top: 2.5rem;
    margin-bottom: 1.5rem;
    color: #2c3e50;
    font-weight: 700;
    border-bottom: 3px solid #3498db;
    padding-bottom: 0.75rem;
}
.page-content h2 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    color: #2c3e50;
    font-weight: 600;
    border-left: 4px solid #3498db;
    padding-left: 1rem;
}
.page-content h3 {
    margin-top: 1.5rem;
    margin-bottom: 0.75rem;
    color: #2c3e50;
    font-weight: 600;
}
.page-content h4 {
    margin-top: 1.25rem;
    margin-bottom: 0.5rem;
    color: #2c3e50;
    font-weight: 600;
}
.page-content ul, .page-content ol {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}
.page-content li {
    margin-bottom: 0.5rem;
}
.page-content blockquote {
    border-left: 4px solid #3498db;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1.5rem 2rem;
    margin: 2rem 0;
    font-style: italic;
    border-radius: 0 8px 8px 0;
    position: relative;
}
.page-content blockquote:before {
    content: '"';
    font-size: 3rem;
    color: #3498db;
    position: absolute;
    left: 10px;
    top: 5px;
    opacity: 0.3;
}
.page-content table {
    width: 100%;
    margin: 2rem 0;
    border-collapse: collapse;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}
.page-content table, .page-content th, .page-content td {
    border: 1px solid #dee2e6;
}
.page-content th, .page-content td {
    padding: 1rem;
    text-align: left;
}
.page-content th {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    color: white;
    font-weight: 600;
}
.page-content tr:nth-child(even) {
    background-color: #f8f9fa;
}
.page-content tr:hover {
    background-color: #e9ecef;
    transition: background-color 0.3s ease;
}
.page-content a {
    color: #3498db;
    text-decoration: none;
    border-bottom: 1px solid transparent;
    transition: all 0.3s ease;
}
.page-content a:hover {
    color: #2980b9;
    border-bottom: 1px solid #2980b9;
}
.page-content code {
    background: #f8f9fa;
    padding: 0.2rem 0.4rem;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    color: #e74c3c;
}
.page-content pre {
    background: #2d3748;
    color: #e2e8f0;
    padding: 1.5rem;
    border-radius: 8px;
    overflow-x: auto;
    margin: 1.5rem 0;
}
.breadcrumb {
    background: transparent;
    padding: 0;
}
.breadcrumb-item a {
    color: #6c757d;
    text-decoration: none;
}
.breadcrumb-item a:hover {
    color: #3498db;
}
.breadcrumb-item.active {
    color: #495057;
}
.shadow-sm-hover {
    transition: all 0.3s ease;
}
.shadow-sm-hover:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
}
</style>
@endpush

@push('scripts')
<script>
// Add smooth scrolling for anchor links within the content
document.addEventListener('DOMContentLoaded', function() {
    const anchorLinks = document.querySelectorAll('.page-content a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add copy to clipboard for code blocks
    const codeBlocks = document.querySelectorAll('.page-content pre');
    codeBlocks.forEach(block => {
        const button = document.createElement('button');
        button.innerHTML = '<i class="fas fa-copy"></i>';
        button.className = 'btn btn-sm btn-outline-secondary position-absolute';
        button.style.top = '10px';
        button.style.right = '10px';
        button.style.zIndex = '10';

        button.addEventListener('click', function() {
            const code = block.querySelector('code')?.innerText || block.innerText;
            navigator.clipboard.writeText(code).then(() => {
                button.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(() => {
                    button.innerHTML = '<i class="fas fa-copy"></i>';
                }, 2000);
            });
        });

        block.style.position = 'relative';
        block.appendChild(button);
    });
});
</script>
@endpush
