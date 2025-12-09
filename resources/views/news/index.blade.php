@extends('layouts.app')

@section('title', 'Tin tức - SuperWin')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Tin tức & Sự kiện</h1>
        <p class="text-muted">Cập nhật những tin tức mới nhất về sản phẩm và dịch vụ</p>
    </div>

    @if($news->count() > 0)
        <div class="row g-4 mb-4">
            @foreach($news as $item)
            <div class="col-md-4 col-lg-4">
                <div class="card h-100 shadow-sm border-0 news-card">
                    <a href="{{ route('news.show', $item->slug) }}" class="text-decoration-none">
                        <div class="position-relative overflow-hidden" style="height: 220px; background: #f8f9fa;">
                            @if($item->image)
                                <img src="{{ asset($item->image) }}" 
                                     alt="{{ $item->title }}" 
                                     class="card-img-top h-100 w-100 object-fit-cover"
                                     style="object-fit: cover; transition: transform 0.3s ease;">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                    <i class="fas fa-newspaper fa-3x text-muted"></i>
                                </div>
                            @endif
                            @if($item->is_featured)
                                <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark">
                                    <i class="fas fa-star"></i> Nổi bật
                                </span>
                            @endif
                        </div>
                    </a>
                    <div class="card-body d-flex flex-column">
                        <a href="{{ route('news.show', $item->slug) }}" class="text-decoration-none text-dark">
                            <h5 class="card-title fw-bold mb-2" style="min-height: 48px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $item->title }}
                            </h5>
                        </a>
                        @if($item->excerpt)
                            <p class="card-text text-muted small mb-3" style="min-height: 60px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $item->excerpt }}
                            </p>
                        @else
                            <p class="card-text text-muted small mb-3" style="min-height: 60px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ Str::limit(strip_tags($item->content), 120) }}
                            </p>
                        @endif
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="far fa-calendar-alt me-1"></i>
                                {{ $item->published_at ? $item->published_at->format('d/m/Y') : $item->created_at->format('d/m/Y') }}
                            </small>
                            <small class="text-muted">
                                <i class="far fa-eye me-1"></i>
                                {{ number_format($item->view_count) }}
                            </small>
                        </div>
                        <a href="{{ route('news.show', $item->slug) }}" class="btn btn-primary btn-sm mt-3">
                            Đọc thêm <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($news->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $news->links() }}
        </div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
            <h5>Chưa có tin tức</h5>
            <p class="text-muted">Hiện tại chưa có tin tức nào được xuất bản</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Về trang chủ</a>
        </div>
    @endif
</div>

<div class="floating-contact-icons">
    <!-- Zalo Icon -->
    <div class="floating-icon zalo-icon">
        <a href="https://zalo.me/0971687711" target="_blank" title="Chat qua Zalo">
            <img src="images/Icon_of_Zalo.png" alt="Zalo" style="width: 60px; height: 60px; border-radius: 8px;">
        </a>
        <div class="icon-tooltip">Chat Zalo</div>
    </div>

    <!-- Phone Icon -->
    <div class="floating-icon phone-icon">
        <a href="tel:0971687711" title="Gọi ngay">
            <i class="fas fa-phone-alt"></i>
        </a>
        <div class="icon-tooltip">Gọi ngay</div>
    </div>
</div>
@endsection 
@push('styles')
<style>
/* Floating Contact Icons */
    .floating-contact-icons {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .floating-icon {
        position: relative;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        animation: pulse 2s infinite;
    }

    .floating-icon a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        text-decoration: none;
        color: white;
        font-size: 24px;
        transition: all 0.3s ease;
    }

    .zalo-icon:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 25px rgba(0, 104, 255, 0.4);
    }

    .phone-icon {
        background: linear-gradient(135deg, #25d366, #128c7e);
    }

    .phone-icon:hover {
        background: linear-gradient(135deg, #128c7e, #075e54);
        transform: scale(1.1);
        box-shadow: 0 6px 25px rgba(37, 211, 102, 0.4);
    }

    .icon-tooltip {
        position: absolute;
        right: 70px;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12px;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .icon-tooltip::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 100%;
        transform: translateY(-50%);
        border: 6px solid transparent;
        border-left-color: rgba(0, 0, 0, 0.8);
    }

    .floating-icon:hover .icon-tooltip {
        opacity: 1;
        visibility: visible;
        right: 75px;
    }

    /* Pulse Animation */
    @keyframes pulse {
        0% {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15), 0 0 0 0 rgba(0, 104, 255, 0.7);
        }
        70% {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15), 0 0 0 10px rgba(0, 104, 255, 0);
        }
        100% {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15), 0 0 0 0 rgba(0, 104, 255, 0);
        }
    }

    .phone-icon {
        animation: pulse-phone 2s infinite;
    }

    @keyframes pulse-phone {
        0% {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15), 0 0 0 0 rgba(37, 211, 102, 0.7);
        }
        70% {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15), 0 0 0 10px rgba(37, 211, 102, 0);
        }
        100% {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15), 0 0 0 0 rgba(37, 211, 102, 0);
        }
    }

    /* Floating Icons Responsive */
    @media (max-width: 768px) {
        .floating-contact-icons {
            right: 15px;
            bottom: 15px;
            gap: 12px;
        }

        .floating-icon {
            width: 50px;
            height: 50px;
        }

        .floating-icon a {
            font-size: 20px;
        }

        .icon-tooltip {
            right: 60px;
            font-size: 11px;
            padding: 6px 10px;
        }

        .floating-icon:hover .icon-tooltip {
            right: 65px;
        }
    }

    @media (max-width: 480px) {
        .floating-contact-icons {
            right: 10px;
            bottom: 10px;
        }

        .floating-icon {
            width: 45px;
            height: 45px;
        }

        .floating-icon a {
            font-size: 18px;
        }
    }

    /* News Card Styles */
    .news-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 8px;
        overflow: hidden;
    }

    .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15) !important;
    }

    .news-card .card-img-top {
        transition: transform 0.3s ease;
    }

    .news-card:hover .card-img-top {
        transform: scale(1.05);
    }

    .news-card .card-title {
        color: #333;
        transition: color 0.3s ease;
    }

    .news-card:hover .card-title {
        color: #0d6efd;
    }

    .object-fit-cover {
        object-fit: cover;
    }

    @media (max-width: 768px) {
        .col-md-4 {
            margin-bottom: 1.5rem;
        }
    }
</style>
@endpush

