@extends('layouts.app')

@section('title', 'Danh mục sản phẩm - SuperWin')
@section('description', 'Khám phá các danh mục sản phẩm máy bơm nước, quạt công nghiệp chất lượng cao tại SuperWin.')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Danh mục sản phẩm</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold mb-3">Danh mục sản phẩm</h1>
        <p class="lead text-muted">Khám phá các sản phẩm chất lượng cao của chúng tôi</p>
    </div>

    <!-- Categories Grid -->
    @if($categories->count() > 0)
        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm category-card">
                    <div class="card-body p-4">
                        <!-- Category Image -->
                        <div class="text-center mb-3">
                            @if($category->image)
                                <img src="{{ $category->image }}" alt="{{ $category->name }}" class="img-fluid rounded" style="max-height: 120px; object-fit: cover;">
                            @else
                                <div class="category-icon bg-primary bg-gradient rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                    <i class="fas fa-cog text-white fa-2x"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Category Info -->
                        <div class="text-center">
                            <h5 class="card-title fw-bold mb-2">{{ $category->name }}</h5>
                            
                            @if($category->description)
                                <p class="card-text text-muted mb-3">{{ Str::limit($category->description, 100) }}</p>
                            @endif

                            <!-- Stats -->
                            <div class="d-flex justify-content-center gap-3 mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-box me-1"></i>
                                    {{ $category->products_count }} sản phẩm
                                </small>
                                @if($category->children_count > 0)
                                    <small class="text-muted">
                                        <i class="fas fa-sitemap me-1"></i>
                                        {{ $category->children_count }} danh mục con
                                    </small>
                                @endif
                            </div>

                            <!-- Action Button -->
                            <a href="{{ route('categories.show', $category->slug) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>Xem sản phẩm
                            </a>
                        </div>

                        <!-- Sub-categories -->
                        @if($category->children->count() > 0)
                            <hr class="my-3">
                            <div class="subcategories">
                                <h6 class="text-muted mb-2 small">Danh mục con:</h6>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($category->children->take(3) as $child)
                                        <a href="{{ route('categories.show', $child->slug) }}" class="badge bg-light text-dark text-decoration-none">
                                            {{ $child->name }}
                                        </a>
                                    @endforeach
                                    @if($category->children->count() > 3)
                                        <span class="badge bg-secondary">+{{ $category->children->count() - 3 }} khác</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($categories->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $categories->links() }}
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-folder-open fa-5x text-muted"></i>
            </div>
            <h3 class="text-muted mb-3">Chưa có danh mục nào</h3>
            <p class="text-muted mb-4">Hiện tại chưa có danh mục sản phẩm nào được hiển thị.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">
                <i class="fas fa-home me-1"></i>Về trang chủ
            </a>
        </div>
    @endif
</div>

<div class="floating-contact-icons">
    <!-- Zalo Icon -->
    <div class="floating-icon zalo-icon">
        <a href="https://zalo.me/0971687711" target="_blank" title="Chat qua Zalo">
            <img src="images/Icon_of_Zalo.png" alt="Zalo">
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
.category-card {
    transition: all 0.3s ease;
    border-radius: 12px;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

.category-icon {
    transition: transform 0.3s ease;
}

.category-card:hover .category-icon {
    transform: scale(1.1);
}

.subcategories .badge {
    font-size: 0.7rem;
    padding: 4px 8px;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: #6c757d;
}

.breadcrumb a {
    color: #4facfe;
    text-decoration: none;
}

.breadcrumb a:hover {
    color: #3a8bfd;
}

/* Container cho các floating icons */
.floating-contact-icons {
    position: fixed;
    bottom: 30px;
    right: 30px;
    display: flex;
    flex-direction: column;
    gap: 15px;
    z-index: 1000;
}

/* Style chung cho floating icon */
.floating-icon {
    position: relative;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
    cursor: pointer;
}

.floating-icon:hover {
    transform: translateY(-5px) scale(1.1);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
}

/* Zalo Icon - Hiệu ứng xoay nhẹ khi hover */
.zalo-icon {
    background: transparent;
    box-shadow: none;
    width: 60px;
    height: 60px;
    animation: floatZalo 3s ease-in-out infinite;
}

.zalo-icon:hover {
    transform: translateY(-5px) rotate(10deg) scale(1.15);
    box-shadow: none;
}

.zalo-icon a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    text-decoration: none;
}

.zalo-icon img {
    width: 60px;
    height: 60px;
    object-fit: contain;
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.15));
    transition: all 0.3s ease;
}

.zalo-icon:hover img {
    filter: drop-shadow(0 8px 16px rgba(24, 119, 242, 0.4)) brightness(1.1);
}

/* Animation float cho Zalo */
@keyframes floatZalo {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-8px);
    }
}

/* Phone Icon - Màu xanh lá giống iPhone */
.phone-icon {
    background: linear-gradient(135deg, #34C759 0%, #30D158 100%);
    animation: pulse 2s infinite;
}

.phone-icon:hover {
    animation: shake 0.5s ease-in-out, pulse 2s infinite;
}

.phone-icon a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    text-decoration: none;
    color: #ffffff;
}

.phone-icon i {
    font-size: 24px;
    animation: ring 2s ease-in-out infinite;
}

/* Animation pulse cho phone icon */
@keyframes pulse {
    0%, 100% {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15), 0 0 0 0 rgba(52, 199, 89, 0.7);
    }
    50% {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15), 0 0 0 10px rgba(52, 199, 89, 0);
    }
}

/* Animation rung cho phone icon khi hover */
@keyframes shake {
    0%, 100% { transform: translateY(-5px) rotate(0deg) scale(1.1); }
    10% { transform: translateY(-5px) rotate(-10deg) scale(1.1); }
    20% { transform: translateY(-5px) rotate(10deg) scale(1.1); }
    30% { transform: translateY(-5px) rotate(-10deg) scale(1.1); }
    40% { transform: translateY(-5px) rotate(10deg) scale(1.1); }
    50% { transform: translateY(-5px) rotate(0deg) scale(1.1); }
}

/* Animation rung chuông cho icon phone */
@keyframes ring {
    0%, 100% { transform: rotate(0deg); }
    10% { transform: rotate(-15deg); }
    20% { transform: rotate(15deg); }
    30% { transform: rotate(-15deg); }
    40% { transform: rotate(15deg); }
    50% { transform: rotate(0deg); }
}

/* Tooltip với hiệu ứng bounce */
.icon-tooltip {
    position: absolute;
    right: 70px;
    top: 50%;
    transform: translateY(-50%);
    background: #000;
    color: #fff;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    pointer-events: none;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.icon-tooltip::after {
    content: '';
    position: absolute;
    right: -6px;
    top: 50%;
    transform: translateY(-50%);
    border: 6px solid transparent;
    border-left-color:rgb(94, 94, 94);
}

.floating-icon:hover .icon-tooltip {
    opacity: 1;
    visibility: visible;
    right: 75px;
    animation: bounceIn 0.5s ease;
}

@keyframes bounceIn {
    0% {
        transform: translateY(-50%) scale(0);
    }
    50% {
        transform: translateY(-50%) scale(1.1);
    }
    100% {
        transform: translateY(-50%) scale(1);
    }
}

/* Responsive cho tablet */
@media (max-width: 992px) {
    .floating-contact-icons {
        bottom: 25px;
        right: 25px;
        gap: 12px;
    }
    
    .floating-icon {
        width: 55px;
        height: 55px;
    }
    
    .zalo-icon {
        width: 55px;
        height: 55px;
    }
    
    .zalo-icon img {
        width: 55px;
        height: 55px;
    }
    
    .phone-icon i {
        font-size: 22px;
    }
}

/* Responsive cho mobile */
@media (max-width: 768px) {
    .floating-contact-icons {
        bottom: 20px;
        right: 20px;
        gap: 10px;
    }
    
    .floating-icon {
        width: 50px;
        height: 50px;
    }
    
    .zalo-icon {
        width: 50px;
        height: 50px;
    }
    
    .zalo-icon img {
        width: 50px;
        height: 50px;
    }
    
    .phone-icon i {
        font-size: 20px;
    }
    
    .icon-tooltip {
        font-size: 12px;
        padding: 6px 10px;
        right: 60px;
    }
    
    .floating-icon:hover .icon-tooltip {
        right: 65px;
    }
}

/* Hiệu ứng active khi click */
.floating-icon:active {
    transform: scale(0.95);
    transition: transform 0.1s ease;
}
</style>
@endpush