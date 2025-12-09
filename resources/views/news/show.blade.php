@extends('layouts.app')

@section('title', ($news->meta_title ?? $news->title) . ' - SuperWin')

@section('description', $news->meta_description ?? Str::limit(strip_tags($news->content), 160))
@section('keywords', $news->meta_keywords)

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('news') }}">Tin tức</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($news->title, 100) }}</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <!-- Main Content -->
        <div class="col-12 news-main-content">
            <article class="bg-white rounded shadow-sm p-4 mb-4">
                <!-- Header -->
                <header class="mb-4">
                    @if($news->is_featured)
                        <span class="badge bg-warning text-dark mb-2">
                            <i class="fas fa-star"></i> Tin nổi bật
                        </span>
                    @endif
                    <h1 class="fw-bold mb-3">{{ $news->title }}</h1>
                    <div class="d-flex flex-wrap align-items-center text-muted small mb-3">
                        <span class="me-3">
                            <i class="far fa-calendar-alt me-1"></i>
                            {{ $news->published_at ? $news->published_at->format('d/m/Y H:i') : $news->created_at->format('d/m/Y H:i') }}
                        </span>
                        <span class="me-3">
                            <i class="far fa-eye me-1"></i>
                            {{ number_format($news->view_count) }} lượt xem
                        </span>
                    </div>
                </header>

                <!-- Featured Image -->
                @if($news->image)
                    <div class="mb-4">
                        <img src="{{ asset($news->image) }}" 
                             alt="{{ $news->title }}" 
                             class="img-fluid rounded w-100"
                             style="max-height: 700px; object-fit: cover;">
                    </div>
                @endif

                <!-- Content -->
                <div class="news-content">
                    {!! $news->content !!}
                </div>
            </article>

            <!-- Back Button -->
            <div class="mb-4 text-center">
                <a href="{{ route('news') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách tin tức
                </a>
            </div>

            <!-- Related News -->
            @if($relatedNews && $relatedNews->count() > 0)
                <div class="bg-white rounded shadow-sm p-4 mt-4">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-newspaper me-2"></i>Tin tức liên quan
                    </h4>
                    <div class="row g-4">
                        @foreach($relatedNews as $related)
                            <div class="col-md-4">
                                <a href="{{ route('news.show', $related->slug) }}" class="text-decoration-none text-dark">
                                    <div class="card h-100 border-0 shadow-sm related-news-card">
                                        @if($related->image)
                                            <div class="position-relative overflow-hidden" style="height: 200px;">
                                                <img src="{{ asset($related->image) }}" 
                                                     alt="{{ $related->title }}"
                                                     class="card-img-top w-100 h-100"
                                                     style="object-fit: cover; transition: transform 0.3s ease;">
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center justify-content-center bg-light" style="height: 200px;">
                                                <i class="fas fa-newspaper fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold mb-2" style="min-height: 48px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                                {{ $related->title }}
                                            </h6>
                                            <small class="text-muted">
                                                <i class="far fa-calendar-alt me-1"></i>
                                                {{ $related->published_at ? $related->published_at->format('d/m/Y') : $related->created_at->format('d/m/Y') }}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .news-content {
        line-height: 1.8;
        color: #333;
    }

    .news-content img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 1rem 0;
    }

    .news-content p {
        margin-bottom: 1rem;
    }

    .news-content h2,
    .news-content h3,
    .news-content h4 {
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .news-content ul,
    .news-content ol {
        margin-bottom: 1rem;
        padding-left: 2rem;
    }

    .news-content blockquote {
        border-left: 4px solid #0d6efd;
        padding-left: 1rem;
        margin: 1rem 0;
        font-style: italic;
        color: #666;
    }

    /* Set width 1380px and center content */
    .news-main-content {
        max-width: 1380px;
        margin: 0 auto;
    }

    @media (max-width: 1400px) {
        .news-main-content {
            max-width: 100%;
        }
    }

    /* Related News Card Styles */
    .related-news-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 8px;
        overflow: hidden;
    }

    .related-news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15) !important;
    }

    .related-news-card:hover .card-img-top {
        transform: scale(1.05);
    }

    .related-news-card .card-title {
        color: #333;
        transition: color 0.3s ease;
    }

    .related-news-card:hover .card-title {
        color: #0d6efd;
    }
</style>
@endpush
