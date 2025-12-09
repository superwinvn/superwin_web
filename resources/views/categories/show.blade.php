@extends('layouts.app')

@section('title', $category->name . ' - SuperWin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Filter (Desktop) -->
        <div class="col-lg-3 col-md-4 d-none d-md-block">
            <div class="category-sidebar">
                <!-- Category Filter -->
                @if($categories->count() > 0)
                <div class="filter-section">
                    <h6 class="filter-subtitle">DANH MỤC</h6>
                    <div class="filter-content">
                            @foreach($categories as $cat)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="{{ $cat->id }}" id="cat{{ $cat->id }}" name="category_id" {{ request('category_id') == $cat->id ? 'checked' : '' }}>
                            <label class="form-check-label" for="cat{{ $cat->id }}">
                                {{ $cat->name }}
                            </label>
                        </div>
                        @endforeach
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="catAll" name="category_id" {{ !request('category_id') ? 'checked' : '' }}>
                            <label class="form-check-label" for="catAll">Tất cả danh mục</label>
                        </div>
                        </div>
                    </div>
                    @endif

                <!-- Brand Filter -->
                    @if($brands->count() > 0)
                <div class="filter-section">
                    <h6 class="filter-subtitle">THƯƠNG HIỆU</h6>
                    <div class="filter-content">
                            @foreach($brands as $brand)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="{{ $brand->id }}" id="brand{{ $brand->id }}" name="brand_id" {{ request('brand_id') == $brand->id ? 'checked' : '' }}>
                            <label class="form-check-label" for="brand{{ $brand->id }}">
                                {{ $brand->name }}
                            </label>
                        </div>
                            @endforeach
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="brandAll" name="brand_id" {{ !request('brand_id') ? 'checked' : '' }}>
                                <label class="form-check-label" for="brandAll">Tất cả thương hiệu</label>
                            </div>
                    </div>
                </div>
                @endif

                <!-- Price Filter -->
                <div class="filter-section">
                    <h6 class="filter-subtitle">KHOẢNG GIÁ</h6>
                    <div class="filter-content">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="0-1000000" id="price1" name="price_range" {{ request('price_range') == '0-1000000' ? 'checked' : '' }}>
                            <label class="form-check-label" for="price1">Dưới 1.000.000đ</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="1000000-3000000" id="price2" name="price_range" {{ request('price_range') == '1000000-3000000' ? 'checked' : '' }}>
                            <label class="form-check-label" for="price2">1.000.000đ - 3.000.000đ</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="3000000-5000000" id="price3" name="price_range" {{ request('price_range') == '3000000-5000000' ? 'checked' : '' }}>
                            <label class="form-check-label" for="price3">3.000.000đ - 5.000.000đ</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="5000000-10000000" id="price4" name="price_range" {{ request('price_range') == '5000000-10000000' ? 'checked' : '' }}>
                            <label class="form-check-label" for="price4">5.000.000đ - 10.000.000đ</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="10000000+" id="price5" name="price_range" {{ request('price_range') == '10000000+' ? 'checked' : '' }}>
                            <label class="form-check-label" for="price5">Trên 10.000.000đ</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="" id="priceAll" name="price_range" {{ !request('price_range') ? 'checked' : '' }}>
                            <label class="form-check-label" for="priceAll">Tất cả</label>
                        </div>
                    </div>
                </div>

                <!-- Filter Actions -->
                <div class="filter-actions">
                    <button type="button" class="btn btn-primary btn-sm w-100 mb-2" onclick="applyFilters()">
                        <i class="fas fa-filter me-2"></i>Áp dụng bộ lọc
                    </button>
                    <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="fas fa-refresh me-2"></i>Xóa bộ lọc
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9 col-md-8 col-12">
            <!-- Mobile Filter Button -->
            <div class="mobile-filter-section mb-3">
                                 <div class="d-flex justify-content-between align-items-center">
                    <button class="mobile-filter-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#categoryShowFilterOffcanvas" aria-controls="categoryShowFilterOffcanvas">
                        <i class="fas fa-sliders-h me-2"></i>
                        <span>Bộ lọc</span>
                    </button>
                    <div class="mobile-sort-options">
                        <select class="form-select form-select-sm" id="mobileSortBy">
                            <option value="newest" {{ request('sort_by') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="bestseller" {{ request('sort_by') == 'bestseller' ? 'selected' : '' }}>Bán chạy</option>
                            <option value="price_low" {{ request('sort_by') == 'price_low' ? 'selected' : '' }}>Giá thấp</option>
                            <option value="price_high" {{ request('sort_by') == 'price_high' ? 'selected' : '' }}>Giá cao</option>
                            <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Tên sản phẩm</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Header -->
            <div class="category-header">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                        @if($category->parent)
                            <li class="breadcrumb-item"><a href="{{ route('categories.show', $category->parent) }}">{{ $category->parent->name }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                        @else
                            <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                        @endif
                    </ol>
                </nav>
                
                <!-- Title Section -->
                <div class="header-top mb-3">
                    <h3 class="category-title">{{ $category->name }}</h3>
                    <p class="category-subtitle">({{ $products->total() }} sản phẩm)</p>
                    @if($category->description)
                        <p class="category-description text-muted">{{ $category->description }}</p>
                    @endif
                </div>

                <!-- Controls Section -->
                <div class="header-controls d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                    <!-- Quick Filters -->
                    <div class="quick-filters">
                        <button class="quick-filter-btn {{ !request('filter') && request('sort_by') != 'bestseller' ? 'active' : '' }}" data-filter="all">Tất cả</button>
                        <button class="quick-filter-btn {{ request('filter') == 'sale' ? 'active' : '' }}" data-filter="sale">Đang giảm giá</button>
                        <button class="quick-filter-btn {{ request('filter') == 'featured' ? 'active' : '' }}" data-filter="featured">Nổi bật</button>
                        <button class="quick-filter-btn {{ request('sort_by') == 'bestseller' ? 'active' : '' }}" data-filter="bestseller">Bán chạy</button>
                    </div>
                    
                    <!-- Sort Options -->
                    <div class="sort-options d-flex gap-2 align-items-center">
                        <select class="form-select form-select-sm" id="perPage">
                            <option value="6" {{ request('per_page') == 6 ? 'selected' : '' }}>6 sản phẩm</option>
                            <option value="12" {{ request('per_page', 12) == 12 ? 'selected' : '' }}>12 sản phẩm</option>
                            <option value="24" {{ request('per_page') == 24 ? 'selected' : '' }}>24 sản phẩm</option>
                            <option value="48" {{ request('per_page') == 48 ? 'selected' : '' }}>48 sản phẩm</option>
                        </select>
                        <select class="form-select form-select-sm" id="sortBy">
                            <option value="newest" {{ request('sort_by', 'newest') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="bestseller" {{ request('sort_by') == 'bestseller' ? 'selected' : '' }}>Bán chạy</option>
                            <option value="price_low" {{ request('sort_by') == 'price_low' ? 'selected' : '' }}>Giá thấp nhất</option>
                            <option value="price_high" {{ request('sort_by') == 'price_high' ? 'selected' : '' }}>Giá cao nhất</option>
                            <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Tên sản phẩm</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                <div class="product-item">
                    <div class="product-card"
                         data-product-id="{{ $product->id }}"
                         data-product-name="{{ $product->name }}"
                         data-product-model="{{ $product->sku ?? 'SW-' . $product->id }}"
                         data-product-price="{{ $product->sale_price ?? $product->price }}"
                         data-product-image="{{ $product->baseImage ? $product->baseImage->url : '/image/sp1.png' }}">
                        <div class="product-image">
                            <a href="{{ route('products.show', $product->slug ?? $product->id) }}">
                            @if($product->baseImage)
                                <img src="{{ $product->baseImage->url }}" alt="{{ $product->name }}" class="img-fluid">
                            @else
                                <img src="/image/sp1.png" alt="{{ $product->name }}" class="img-fluid">
                            @endif
                            </a>

                            @if($product->isOnSale)
                            <span class="discount-badge">
                                    -{{ $product->discount_percentage }}%
                                </span>
                            @endif

                            @if($product->is_featured)
                            <span class="featured-badge">
                                <i class="fas fa-star"></i>
                                </span>
                            @endif
                        </div>

                        <div class="product-content">
                            <div class="product-brand">{{ $product->brand->name ?? 'SuperWin' }}</div>
                            <h6 class="product-name">
                                <a href="{{ route('products.show', $product->slug ?? $product->id) }}">
                                    {{ $product->name }}
                                </a>
                            </h6>

                            <div class="product-rating">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= ($product->average_rating ?? 4) ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                                <span class="rating-count">({{ $product->reviews_count ?? rand(10, 500) }})</span>
                            </div>

                            <div class="product-price">
                                    @if($product->isOnSale)
                                <span class="sale-price">{{ number_format($product->sale_price) }}đ</span>
                                <span class="original-price">{{ number_format($product->price) }}đ</span>
                                    @else
                                <span class="regular-price">{{ number_format($product->price) }}đ</span>
                                    @endif
                                </div>
                                
                                    <!-- <div class="vat-status">
                                        @if($product->is_vat)
                                            <small class="text-warning"><i class="fas fa-exclamation-circle me-1"></i>Chưa bao gồm VAT</small>
                                        @else
                                            <small class="text-success"><i class="fas fa-check-circle me-1"></i>Đã bao gồm VAT</small>
                                        @endif
                                    </div> -->

                            <!-- <button class="product-btn" onclick="addToCart('{{ $product->id }}')">
                                Xem Ngay
                                    </button> -->
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    <p class="text-muted small mb-3">
                        Hiển thị {{ $products->firstItem() }}-{{ $products->lastItem() }} trong {{ $products->total() }} sản phẩm
                    </p>
                </div>
                @if($products->hasPages())
                <nav class="custom-pagination">
                    <ul class="pagination">
                        {{-- Previous Page Link --}}
                        @if ($products->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">‹</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $products->appends(request()->query())->previousPageUrl() }}" rel="prev">‹</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @php
                            $start = max(1, $products->currentPage() - 2);
                            $end = min($products->lastPage(), $products->currentPage() + 2);
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $products->appends(request()->query())->url(1) }}">1</a>
                            </li>
                            @if($start > 2)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif

                        @for($page = $start; $page <= $end; $page++)
                            @if ($page == $products->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $products->appends(request()->query())->url($page) }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endfor

                        @if($end < $products->lastPage())
                            @if($end < $products->lastPage() - 1)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $products->appends(request()->query())->url($products->lastPage()) }}">{{ $products->lastPage() }}</a>
                            </li>
                        @endif

                        {{-- Next Page Link --}}
                        @if ($products->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $products->appends(request()->query())->nextPageUrl() }}" rel="next">›</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">›</span>
                            </li>
                        @endif
                    </ul>
                </nav>
                @endif
            </div>
            @else
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h5>Không có sản phẩm nào</h5>
                <p>Danh mục <strong>{{ $category->name }}</strong> hiện chưa có sản phẩm nào.</p>
                @if($category->parent)
                    <a href="{{ route('categories.show', $category->parent) }}" class="btn btn-outline-primary me-2">Xem {{ $category->parent->name }}</a>
                @endif
                <a href="{{ route('home') }}" class="btn btn-primary">Về trang chủ</a>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Suggested Products Section (Reused from Home) -->
@if(isset($suggestedProducts) && $suggestedProducts->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="suggested-section-wrapper">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary mb-2">Gợi Ý Cho Bạn</h3>
                <p class="text-muted small mb-0">Sản phẩm được chọn lọc dành riêng cho bạn</p>
            </div>

            <div class="suggested-products-grid">
            @foreach($suggestedProducts->shuffle()->take(12) as $product)
                <div class="suggested-product-item">
                    <div class="suggested-product-card">
                        <div class="suggested-product-image">
                            <a href="{{ route('products.show', $product->slug ?? $product->id) }}">
                                @if($product->baseImage)
                                <img src="{{ $product->baseImage->url }}" alt="{{ $product->name }}" class="img-fluid">
                                @else
                                <img src="/image/sp1.png" alt="{{ $product->name }}" class="img-fluid">
                                @endif
                            </a>

                            @if($product->isOnSale)
                            <span class="suggested-discount-badge">
                                -{{ $product->discount_percentage }}%
                            </span>
                            @endif
                        </div>

                        <div class="suggested-product-content">
                            <h6 class="suggested-product-name">{{ $product->name }}</h6>

                            <div class="suggested-price-section">
                                @if($product->isOnSale)
                                <div class="suggested-sale-price">{{ number_format($product->price) }}đ</div>
                                <!-- <div class="suggested-original-price">{{ number_format($product->price) }}đ</div> -->
                                @else
                                <div class="suggested-regular-price">{{ number_format($product->price) }}đ</div>
                                @endif
                            </div>

                            <div class="suggested-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= ($product->average_rating ?? 4) ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                    <span class="suggested-rating-count">({{ $product->reviews_count ?? rand(10, 100) }})</span>
                            </div>

                            <a href="{{ route('products.show', $product->slug ?? $product->id) }}">
                                <button class="suggested-buy-btn">
                                    Xem Ngay
                                </button>
                            </a>
                        </div>
                    </div>
                </div>  
                @endforeach
            </div>

            <div class="text-center mt-4">
                <button class="suggested-view-more-btn">
                    Xem thêm
                </button>
            </div>
        </div>
    </div>
    <div class="floating-contact-icons">
        <!-- Zalo Icon -->
        <div class="floating-icon zalo-icon">
            <a href="https://zalo.me/0971687711" target="_blank" title="Chat qua Zalo">
                <img src="{{ asset('images/Icon_of_Zalo.png') }}" alt="Zalo">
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
</section>
@endif

<!-- Mobile Filter Offcanvas -->
<div class="offcanvas offcanvas-start mobile-filter-offcanvas" tabindex="-1" id="categoryShowFilterOffcanvas" aria-labelledby="categoryShowFilterOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="categoryShowFilterOffcanvasLabel">
            <i class="fas fa-filter me-2"></i>Bộ lọc sản phẩm
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <!-- Category Filter -->
        @if($categories->count() > 0)
        <div class="filter-section">
            <h6 class="filter-subtitle">DANH MỤC</h6>
            <div class="filter-content">
                @foreach($categories as $cat)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="{{ $cat->id }}" id="mobile-cat{{ $cat->id }}" name="category_id" {{ request('category_id') == $cat->id ? 'checked' : '' }}>
                    <label class="form-check-label" for="mobile-cat{{ $cat->id }}">
                        {{ $cat->name }}
                    </label>
                </div>
                @endforeach
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="mobile-catAll" name="category_id" {{ !request('category_id') ? 'checked' : '' }}>
                    <label class="form-check-label" for="mobile-catAll">Tất cả danh mục</label>
                </div>
            </div>
        </div>
        @endif

        <!-- Brand Filter -->
        @if($brands->count() > 0)
        <div class="filter-section">
            <h6 class="filter-subtitle">THƯƠNG HIỆU</h6>
            <div class="filter-content">
                @foreach($brands as $brand)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="{{ $brand->id }}" id="mobile-brand{{ $brand->id }}" name="brand_id" {{ request('brand_id') == $brand->id ? 'checked' : '' }}>
                    <label class="form-check-label" for="mobile-brand{{ $brand->id }}">
                        {{ $brand->name }}
                    </label>
                </div>
                @endforeach
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="mobile-brandAll" name="brand_id" {{ !request('brand_id') ? 'checked' : '' }}>
                    <label class="form-check-label" for="mobile-brandAll">Tất cả thương hiệu</label>
                </div>
            </div>
        </div>
        @endif

        <!-- Price Filter -->
        <div class="filter-section">
            <h6 class="filter-subtitle">KHOẢNG GIÁ</h6>
            <div class="filter-content">
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="0-1000000" id="mobile-price1" name="price_range" {{ request('price_range') == '0-1000000' ? 'checked' : '' }}>
                    <label class="form-check-label" for="mobile-price1">Dưới 1.000.000đ</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="1000000-3000000" id="mobile-price2" name="price_range" {{ request('price_range') == '1000000-3000000' ? 'checked' : '' }}>
                    <label class="form-check-label" for="mobile-price2">1.000.000đ - 3.000.000đ</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="3000000-5000000" id="mobile-price3" name="price_range" {{ request('price_range') == '3000000-5000000' ? 'checked' : '' }}>
                    <label class="form-check-label" for="mobile-price3">3.000.000đ - 5.000.000đ</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="5000000-10000000" id="mobile-price4" name="price_range" {{ request('price_range') == '5000000-10000000' ? 'checked' : '' }}>
                    <label class="form-check-label" for="mobile-price4">5.000.000đ - 10.000.000đ</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="10000000+" id="mobile-price5" name="price_range" {{ request('price_range') == '10000000+' ? 'checked' : '' }}>
                    <label class="form-check-label" for="mobile-price5">Trên 10.000.000đ</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="" id="mobile-priceAll" name="price_range" {{ !request('price_range') ? 'checked' : '' }}>
                    <label class="form-check-label" for="mobile-priceAll">Tất cả</label>
                </div>
            </div>
        </div>

        <!-- Filter Actions -->
        <div class="filter-actions">
            <button type="button" class="btn btn-primary btn-sm w-100 mb-2" onclick="applyMobileFilters()">
                <i class="fas fa-filter me-2"></i>Áp dụng
            </button>
            <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-secondary btn-sm w-100">
                <i class="fas fa-refresh me-2"></i>Xóa bộ lọc
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Filter functionality
document.addEventListener('DOMContentLoaded', function() {
    // Quick filter buttons
    const quickFilterBtns = document.querySelectorAll('.quick-filter-btn');
    quickFilterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            quickFilterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');
            filterProducts(filter);
        });
    });

    // Sort functionality
    const sortSelect = document.getElementById('sortBy');
    sortSelect.addEventListener('change', function() {
        const sortBy = this.value;
        sortProducts(sortBy);
    });

    // Per page functionality
    const perPageSelect = document.getElementById('perPage');
    perPageSelect.addEventListener('change', function() {
        const perPage = this.value;
        changePerPage(perPage);
    });

    // Mobile sort functionality
    const mobileSortSelect = document.getElementById('mobileSortBy');
    if (mobileSortSelect) {
        mobileSortSelect.addEventListener('change', function() {
            const sortBy = this.value;
            sortProducts(sortBy);
        });
    }

    // Handle category checkboxes (only one can be selected)
    const categoryCheckboxes = document.querySelectorAll('input[name="category_id"]');
    categoryCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                categoryCheckboxes.forEach(cb => {
                    if (cb !== this) cb.checked = false;
                });
            }
        });
    });

    // Handle brand checkboxes (only one can be selected)
    const brandCheckboxes = document.querySelectorAll('input[name="brand_id"]');
    brandCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                brandCheckboxes.forEach(cb => {
                    if (cb !== this) cb.checked = false;
                });
            }
        });
    });
});

function applyFilters() {
    const url = new URL(window.location);

    // Get selected category (checkbox)
    const selectedCategory = document.querySelector('input[name="category_id"]:checked');
    if (selectedCategory && selectedCategory.value) {
        url.searchParams.set('category_id', selectedCategory.value);
    } else {
        url.searchParams.delete('category_id');
    }

    // Get selected brand (checkbox)
    const selectedBrand = document.querySelector('input[name="brand_id"]:checked');
    if (selectedBrand && selectedBrand.value) {
        url.searchParams.set('brand_id', selectedBrand.value);
    } else {
        url.searchParams.delete('brand_id');
    }

    // Get selected price range (radio)
    const selectedPrice = document.querySelector('input[name="price_range"]:checked');
    if (selectedPrice && selectedPrice.value) {
        url.searchParams.set('price_range', selectedPrice.value);
    } else {
        url.searchParams.delete('price_range');
    }

    url.searchParams.delete('page'); // Reset to first page
    window.location.href = url.toString();
}

function filterProducts(filter) {
    const url = new URL(window.location);

    switch(filter) {
        case 'sale':
            url.searchParams.set('filter', 'sale');
            break;
        case 'featured':
            url.searchParams.set('filter', 'featured');
            break;
        case 'bestseller':
            url.searchParams.set('sort_by', 'bestseller');
            url.searchParams.delete('filter');
            break;
        case 'all':
        default:
            url.searchParams.delete('filter');
            break;
    }

    url.searchParams.delete('page'); // Reset to first page
    window.location.href = url.toString();
}

function sortProducts(sortBy) {
    const url = new URL(window.location);
    url.searchParams.set('sort_by', sortBy);
    url.searchParams.delete('page'); // Reset to first page
    window.location.href = url.toString();
}

function changePerPage(perPage) {
    const url = new URL(window.location);
    url.searchParams.set('per_page', perPage);
    url.searchParams.delete('page'); // Reset to first page
    window.location.href = url.toString();
}

function applyMobileFilters() {
    const url = new URL(window.location);

    // Get selected category from mobile filter
    const selectedCategory = document.querySelector('#categoryShowFilterOffcanvas input[name="category_id"]:checked');
    if (selectedCategory && selectedCategory.value) {
        url.searchParams.set('category_id', selectedCategory.value);
    } else {
        url.searchParams.delete('category_id');
    }

    // Get selected brand from mobile filter
    const selectedBrand = document.querySelector('#categoryShowFilterOffcanvas input[name="brand_id"]:checked');
    if (selectedBrand && selectedBrand.value) {
        url.searchParams.set('brand_id', selectedBrand.value);
    } else {
        url.searchParams.delete('brand_id');
    }

    // Get selected price range from mobile filter
    const selectedPrice = document.querySelector('#categoryShowFilterOffcanvas input[name="price_range"]:checked');
    if (selectedPrice && selectedPrice.value) {
        url.searchParams.set('price_range', selectedPrice.value);
    } else {
        url.searchParams.delete('price_range');
    }

    url.searchParams.delete('page'); // Reset to first page
    window.location.href = url.toString();
}

// Add to cart function (placeholder)
function addToCart(productId) {
    console.log('Add to cart:', productId);
    // Implement add to cart functionality
}
</script>
@endpush

@push('styles')
<style>
/* Category Page Styles */
@media screen and (min-width: 1024px) and (max-width: 1439px) {
  .container-fluid {
    width: 95%;
    max-width: 1320px;
    margin: 20px auto;
  }
}

/* Desktop trung bình (1440px - 1679px) */
@media screen and (min-width: 1440px) and (max-width: 1679px) {
  .container-fluid {
    width: 1320px;
    margin: 20px auto;
  }
}

/* Desktop lớn và màn hình wide (1680px - 1919px) */
@media screen and (min-width: 1680px) and (max-width: 1919px) {
  .container-fluid {
    width: 1400px;
    margin: 40px auto;
  }
}

/* Màn hình 2K (1920px - 2559px) */
@media screen and (min-width: 1920px) and (max-width: 2559px) {
  .container-fluid {
    width: 1600px;
    margin: 50px auto;
  }
}

/* Màn hình 4K và siêu lớn (2560px+) */
@media screen and (min-width: 2560px) {
  .container-fluid {
    width: 2000px;
    margin: 60px auto;
  }
}

/* Tối ưu cho màn hình siêu rộng (Ultra-wide) */
@media screen and (min-width: 3440px) {
  .container-fluid {
    width: 2400px;
    margin: 80px auto;
  }
}
.category-sidebar {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    padding: 20px;
    position: sticky;
    top: 110px;
}

.filter-section {
    border-bottom: 1px solid #eee;
    padding-bottom: 20px;
    margin-bottom: 20px;
}

.filter-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.filter-title {
    color: #2c3e50;
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 15px;
}

.filter-subtitle {
    color: #7f8c8d;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 12px;
}

.filter-content .form-check {
    margin-bottom: 8px;
}

.filter-content .form-check-label {
    font-size: 0.9rem;
    color: #34495e;
    cursor: pointer;
}

.category-header {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    padding: 10px;
    margin-bottom: 10px;
}

.header-top {
    text-align: center;
}

.header-controls {
    border-top: 1px solid #eee;
    padding-top: 15px;
    gap: 15px;
}

@media (max-width: 991px) {
    .header-controls {
        flex-direction: column !important;
        align-items: center !important;
        gap: 15px;
    }
    
    .quick-filters {
        justify-content: center;
        width: 100%;
    }
    
    .sort-options {
        display: none !important;
    }
}

.category-title {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 5px;
}

    .category-subtitle {
        color: #7f8c8d;
        font-size: 0.9rem;
        margin: 0;
    }

    .category-description {
        font-size: 0.9rem;
        margin-top: 8px;
        line-height: 1.4;
    }

    .breadcrumb {
        background: none;
        padding: 0;
        margin: 0;
        font-size: 0.85rem;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #6c757d;
        font-weight: bold;
    }

    .breadcrumb-item a {
        color: #3498db;
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: #2980b9;
        text-decoration: underline;
    }

    .breadcrumb-item.active {
        color: #6c757d;
    }

.sort-options .form-select {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 0.9rem;
    min-width: 140px;
    background-color: white;
    transition: all 0.3s ease;
    height: 38px;
}

.sort-options .form-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

.sort-options .form-select:hover {
    border-color: #3498db;
}

.quick-filters {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
}

.quick-filter-btn {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 20px;
    padding: 8px 16px;
    font-size: 0.85rem;
    font-weight: 500;
    color: #6c757d;
    cursor: pointer;
    transition: all 0.3s ease;
    height: 38px;
}

.quick-filter-btn:hover,
.quick-filter-btn.active {
    background: #3498db;
    border-color: #3498db;
    color: white;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

/* Media query cho điện thoại */
@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
}

/* Media query cho điện thoại nhỏ hơn */
@media (max-width: 480px) {
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
}

.product-card {
    background: white;
    border-radius: 5px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
    border: 1px solid #f0f0f0;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.product-image {
    position: relative;
    overflow: hidden;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.discount-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    background: linear-gradient(135deg, #ff6b35, #f7931e);
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.featured-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    background: #f39c12;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
}

.product-content {
    padding: 15px;
    text-align: center;
}

.product-brand {
    font-size: 0.75rem;
    color: #7f8c8d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}

.product-name {
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 8px;
    line-height: 1.3;
    height: 50px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    line-clamp: 2;
}

.product-name a {
    color: #2c3e50;
    text-decoration: none;
}

.product-name a:hover {
    color: #3498db;
}

.product-rating {
    margin-bottom: 8px;
    font-size: 0.8rem;
}

.rating-count {
    color: #95a5a6;
    margin-left: 4px;
    font-size: 0.75rem;
}

.product-price {
    margin-bottom: 12px;
}

.sale-price {
    font-size: 1rem;
    font-weight: 700;
    color: #e74c3c;
    margin-right: 8px;
}

.original-price {
    font-size: 0.8rem;
    color: #95a5a6;
    text-decoration: line-through;
}

.regular-price {
    font-size: 1rem;
    font-weight: 700;
    color: #3498db;
}

.product-btn {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}

.product-btn:hover {
    background: linear-gradient(135deg, #2980b9, #1f5f88);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #7f8c8d;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    color: #bdc3c7;
}

.pagination-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 30px;
}

.pagination-info {
    text-align: center;
    margin-bottom: 10px;
}

/* Custom Pagination Styles */
.custom-pagination .pagination {
    gap: 8px;
    display: inline-flex;
    align-items: center;
    margin: 0;
    padding: 0;
    list-style: none;
}

.custom-pagination .page-item {
    margin: 0;
}

.custom-pagination .page-link {
    border: none;
    border-radius: 4px;
    padding: 8px 12px;
    color: #666;
    text-decoration: none;
    margin: 0;
    transition: all 0.2s ease;
    font-weight: 400;
    background: transparent;
    min-width: 35px;
    text-align: center;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.custom-pagination .page-link:hover {
    background-color: #f0f0f0;
    color: #333;
    text-decoration: none;
}

.custom-pagination .page-item.active .page-link {
    background-color: #ff6b35;
    color: white;
    font-weight: 500;
}

.custom-pagination .page-item.disabled .page-link {
    background-color: transparent;
    color: #ccc;
    cursor: not-allowed;
}

.custom-pagination .page-item.disabled .page-link:hover {
    background-color: transparent;
    color: #ccc;
}

/* Pagination dots */
.custom-pagination .page-item.disabled .page-link:not(:hover) {
    background-color: transparent;
    color: #999;
}

/* Previous and Next buttons */
.custom-pagination .page-item:first-child .page-link,
.custom-pagination .page-item:last-child .page-link {
    font-size: 16px;
    padding: 8px 10px;
}

    /* Suggested Products Section Styles */
    .suggested-section-wrapper {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        padding: 30px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .suggested-section-wrapper:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .suggested-products-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 25px;
        margin-bottom: 20px;
    }

    .suggested-product-item {
        position: relative;
    }

    .suggested-product-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        border: 1px solid #f0f0f0;
    }

    .suggested-product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .suggested-product-image {
        position: relative;
        height: 180px;
        overflow: hidden;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .suggested-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .suggested-product-card:hover .suggested-product-image img {
        transform: scale(1.05);
    }

    .suggested-discount-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: linear-gradient(135deg, #ff6b35, #f7931e);
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .suggested-product-content {
        padding: 15px;
        text-align: center;
    }

    .suggested-product-name {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 8px;
        line-height: 1.3;
        color: #2c3e50;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-clamp: 2;
        overflow: hidden;
        height: 2.34em;
        text-overflow: ellipsis;
        word-wrap: break-word;
    }

    .suggested-price-section {
        margin-bottom: 8px;
    }

    .suggested-sale-price {
        font-size: 1rem;
        font-weight: 700;
        color: #e74c3c;
        margin-bottom: 2px;
    }

    .suggested-original-price {
        font-size: 0.8rem;
        color: #95a5a6;
        text-decoration: line-through;
    }

    .suggested-regular-price {
        font-size: 1rem;
        font-weight: 700;
        color: rgb(24, 113, 255);
    }

    .suggested-rating {
        margin-bottom: 12px;
        font-size: 0.8rem;
    }

    .suggested-rating-count {
        color: #95a5a6;
        margin-left: 4px;
        font-size: 0.75rem;
    }

    .suggested-buy-btn {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }

    .suggested-buy-btn:hover {
        background: linear-gradient(135deg, #2980b9, #1f5f88);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
    }

    .suggested-view-more-btn {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .suggested-view-more-btn:hover {
        background: linear-gradient(135deg, #00f2fe, #4facfe);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79, 172, 254, 0.3);
    }

    /* Responsive for Suggested Products */
    @media (max-width: 1200px) {
        .suggested-products-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }
    }

    @media (max-width: 992px) {
        .suggested-products-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .suggested-section-wrapper {
            padding: 25px;
        }

        .suggested-product-image {
            height: 160px;
        }
    }

    @media (max-width: 768px) {
        .suggested-products-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .suggested-section-wrapper {
            padding: 20px;
            border-radius: 12px;
        }

        .suggested-product-image {
            height: 155px;
        }

        .suggested-product-name {
            font-size: 0.8rem;
            height: 40px;
        }

        .suggested-sale-price,
        .suggested-regular-price {
            font-size: 0.9rem;
        }
    }

    @media (max-width: 576px) {
        .suggested-products-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .suggested-section-wrapper {
            padding: 15px;
            border-radius: 8px;
        }

        .suggested-product-image {
            height: 155px;
            width: 155px;
        }

        .suggested-product-content {
            padding: 10px;
        }

        .suggested-product-name {
            font-size: 0.75rem;
            margin-bottom: 6px;
        }

        .suggested-sale-price,
        .suggested-regular-price {
            font-size: 0.8rem;
        }

        .suggested-buy-btn {
            padding: 6px 12px;
            font-size: 0.7rem;
        }

        .suggested-view-more-btn {
            padding: 10px 20px;
            font-size: 0.8rem;
        }
    }


    /* Brand Section Styles */
    .brand-link-home {
    display: block;
    text-decoration: none;
    color: inherit;
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: white;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    padding: 15px;
}

.brand-link-home::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: 12px;
    padding: 2px;
    background: linear-gradient(45deg, #007bff, #00d4ff, #007bff);
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    opacity: 0;
    transition: opacity 0.3s ease;
    pointer-events: none;
}

.brand-link-home:hover::before {
    opacity: 1;
}

.brand-link-home:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(63, 108, 255, 0.53), 0 0 20px rgba(0, 123, 255, 0.3);
    color: inherit;
    text-decoration: none;
}

    .brand-image-home {
        transition: all 0.3s ease;
        filter: grayscale(20%);
    }

    .brand-link-home:hover .brand-image-home {
        filter: grayscale(0%);
        transform: scale(1.1);
    }

    .brand-placeholder-home {
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef) !important;
        border: 1px solid #dee2e6;
    }

    .brand-link-home:hover .brand-placeholder-home {
        background: linear-gradient(135deg, #3498db, #2980b9) !important;
        color: white;
        border-color: #3498db;
    }

    .brand-name-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        color: white;
        padding: 8px 12px 12px;
        font-size: 0.85rem;
        font-weight: 600;
        text-align: center;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease;
    }

    .brand-link-home:hover .brand-name-overlay {
        opacity: 1;
        transform: translateY(0);
    }

    .brand-item {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 5px;
        padding: 5px 10px;
        border-radius: 8px;
        background-color: #f0f0f0;
        transition: all 0.3s ease;
    }

    .brand-item:hover {
        transform: translateX(5px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    /* Responsive for brand section */
    @media (max-width: 768px) {
        .brand-link-home {
            padding: 12px;
        }

        .brand-name-overlay {
            font-size: 0.75rem;
            padding: 6px 8px 8px;
        }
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

/* Mobile Filter Section */
.mobile-filter-section {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    padding: 15px;
    border: 1px solid rgba(0, 0, 0, 0.05);
    position: relative;
    z-index: 10;
    margin-top: 10px;
    display: block;
}

/* Hide on desktop */
@media (min-width: 992px) {
    .mobile-filter-section {
        display: none !important;
    }
}

.mobile-filter-btn {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    box-shadow: 0 2px 8px rgba(52, 152, 219, 0.2);
}

.mobile-filter-btn:hover {
    background: linear-gradient(135deg, #2980b9, #1f5f88);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
    color: white;
}

.mobile-filter-btn i {
    font-size: 1rem;
}

.mobile-sort-options {
    min-width: 140px;
}

.mobile-sort-options .form-select {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 0.85rem;
    background: white;
    transition: all 0.3s ease;
}

.mobile-sort-options .form-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

/* Offcanvas Customization */
.mobile-filter-offcanvas {
    width: 320px !important;
    box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
    z-index: 1055 !important;
}

.mobile-filter-offcanvas .offcanvas-header {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    border-bottom: none;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.mobile-filter-offcanvas .offcanvas-title {
    font-weight: 700;
    font-size: 1.1rem;
    margin: 0;
}

.mobile-filter-offcanvas .offcanvas-body {
    padding: 20px;
    background: #f8f9fa;
}

.mobile-filter-offcanvas .filter-section {
    background: white;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 15px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.mobile-filter-offcanvas .filter-section:last-child {
    margin-bottom: 0;
}

.mobile-filter-offcanvas .filter-subtitle {
    color: #3498db;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.mobile-filter-offcanvas .form-check {
    margin-bottom: 10px;
    padding-left: 1.8em;
}

.mobile-filter-offcanvas .form-check-input {
    margin-left: -1.8em;
    border: 2px solid #dee2e6;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.mobile-filter-offcanvas .form-check-input:checked {
    background-color: #3498db;
    border-color: #3498db;
}

.mobile-filter-offcanvas .form-check-label {
    font-size: 0.9rem;
    color: #495057;
    cursor: pointer;
    font-weight: 500;
}

.mobile-filter-offcanvas .form-check-label:hover {
    color: #3498db;
}

.mobile-filter-offcanvas .filter-actions {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #dee2e6;
}

.mobile-filter-offcanvas .filter-actions .btn {
    font-weight: 600;
    border-radius: 8px;
    padding: 12px 20px;
    transition: all 0.3s ease;
}

.mobile-filter-offcanvas .filter-actions .btn-primary {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border: none;
    box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
}

.mobile-filter-offcanvas .filter-actions .btn-primary:hover {
    background: linear-gradient(135deg, #2980b9, #1f5f88);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
}

.mobile-filter-offcanvas .filter-actions .btn-outline-secondary {
    border: 2px solid #6c757d;
    color: #6c757d;
}

.mobile-filter-offcanvas .filter-actions .btn-outline-secondary:hover {
    background: #6c757d;
    border-color: #6c757d;
    color: white;
}

.container-fluid {
  width: 1320px;
  margin: 20px auto;
  max-width: 100%;
  box-sizing: border-box;
  padding: 0 20px;
}

/* Desktop nhỏ và Laptop lớn (1024px - 1439px) */
@media screen and (min-width: 1024px) and (max-width: 1439px) {
  .container-fluid {
    width: 95%;
    max-width: 1200px;
    margin: 20px auto;
  }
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
