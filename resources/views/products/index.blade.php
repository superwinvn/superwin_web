@extends('layouts.app')

@section('title', 'Sản phẩm - SuperWin')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Bộ lọc</h5>

                    <!-- Search -->
                    <div class="mb-4">
                        <label class="form-label">Tìm kiếm</label>
                        <form action="{{ route('products.index') }}" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Tìm sản phẩm...">
                                <button class="btn btn-outline-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Categories -->
                    @if($categories->count() > 0)
                    <div class="mb-4">
                        <label class="form-label">Danh mục</label>
                        <div class="list-group list-group-flush">
                            @foreach($categories as $category)
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                               class="list-group-item list-group-item-action {{ request('category') == $category->slug ? 'active' : '' }}">
                                {{ $category->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Brands -->
                    @if($brands->count() > 0)
                    <div class="mb-4">
                        <label class="form-label">Thương hiệu</label>
                        <div class="list-group list-group-flush">
                            @foreach($brands as $brand)
                            <a href="{{ route('products.index', ['brand' => $brand->slug]) }}"
                               class="list-group-item list-group-item-action {{ request('brand') == $brand->slug ? 'active' : '' }}">
                                {{ $brand->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Price Range -->
                    <div class="mb-4">
                        <label class="form-label">Khoảng giá</label>
                        <form action="{{ route('products.index') }}" method="GET">
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" class="form-control" name="min_price" value="{{ request('min_price') }}" placeholder="Từ">
                                </div>
                                <div class="col-6">
                                    <input type="number" class="form-control" name="max_price" value="{{ request('max_price') }}" placeholder="Đến">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100 mt-2">Lọc</button>
                        </form>
                    </div>

                    <!-- Sort -->
                    <div class="mb-4">
                        <label class="form-label">Sắp xếp</label>
                        <form action="{{ route('products.index') }}" method="GET" id="sortForm">
                            <select class="form-select" name="sort" onchange="this.form.submit()">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Tên A-Z</option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Tên Z-A</option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Phổ biến</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Sản phẩm</h4>
                <span class="text-muted">{{ $products->total() }} sản phẩm</span>
            </div>

            <!-- Products -->
            @if($products->count() > 0)
            <div class="row g-4">
                @foreach($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <a href="{{ route('products.show', $product->slug ?? $product->id) }}" class="position-relative">
                            @if($product->baseImage)
                                <img src="{{ $product->baseImage->url }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                            @else
                                <img src="/image/sp1.png" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                            @endif

                            @if($product->isOnSale)
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                                    -{{ $product->discount_percentage }}%
                                </span>
                            @endif

                            @if($product->is_featured)
                                <span class="badge bg-warning position-absolute top-0 start-0 m-2">
                                    <i class="fas fa-star"></i> Nổi bật
                                </span>
                            @endif
                        </a>

                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">
                                <a href="{{ route('products.show', $product->slug ?? $product->id) }}" class="text-decoration-none text-dark">
                                    {{ $product->name }}
                                </a>
                            </h6>
                            <p class="card-text text-muted small">{{ Str::limit($product->short_description, 80) }}</p>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    @if($product->isOnSale)
                                        <span class="text-danger fw-bold">{{ number_format($product->sale_price) }}đ</span>
                                        <span class="text-muted text-decoration-line-through">{{ number_format($product->price) }}đ</span>
                                    @else
                                        <span class="text-primary fw-bold">{{ number_format($product->price) }}đ</span>
                                    @endif
                                </div>
                                
                                <div class="vat-status mb-2">
                                    @if($product->is_vat)
                                        <small class="text-warning"><i class="fas fa-exclamation-circle me-1"></i>Chưa bao gồm VAT</small>
                                    @else
                                        <small class="text-success"><i class="fas fa-check-circle me-1"></i>Đã bao gồm VAT</small>
                                    @endif
                                </div>

                                <div class="d-grid">
                                    <button onclick="addToCart('{{ $product->id }}')" class="btn btn-primary btn-sm">
                                        <i class="fas fa-shopping-cart me-1"></i>Thêm vào giỏ
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h5>Không tìm thấy sản phẩm</h5>
                <p class="text-muted">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Xem tất cả sản phẩm</a>
            </div>
            <div class="col-md-3 text-center">
                <div class="p-3">
                    <i class="fas fa-undo text-primary fa-3x mb-3"></i>
                    <h5>Đổi trả dễ dàng</h5>
                    <p class="text-muted">30 ngày đổi trả miễn phí</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function addToCart(productId) {
    // Show loading state
    showNotification('Đang thêm vào giỏ hàng...', 'info');

    // Simulate API call
    setTimeout(() => {
        showNotification('Đã thêm vào giỏ hàng thành công!', 'success');
    }, 1000);
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show`;
    notification.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';

    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    document.body.appendChild(notification);

    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
@endpush

@push('styles')
<style>
/* ===== PRODUCTS LIST PAGE STYLES ===== */
:root {
            --primary-color: #0d6efd;
            --primary-dark: #0b5ed7;
            --primary-darker: #0a58ca;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --success-color: #28a745;
            --text-dark: #212529;
            --text-muted: #6c757d;
            --border-color: #dee2e6;
            --bg-light: #f8f9fa;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: var(--text-dark);
            background: #fafbfc;
        }

        /* ===== CONTAINER ===== */
        .products-container {
            padding: 2rem 0 3rem;
        }

        /* ===== SIDEBAR FILTERS ===== */
        .filter-sidebar {
            position: sticky;
            top: 20px;
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            padding: 1.75rem;
        }

        .filter-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
            border-bottom: 3px solid var(--primary-color);
        }

        .filter-section {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }

        .filter-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .filter-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.875rem;
            font-size: 0.95rem;
            display: block;
        }

        /* Search Box */
        .search-box .input-group {
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        .search-box .form-control {
            border: 1px solid var(--border-color);
            border-right: none;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .search-box .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: none;
            background: #f8f9ff;
        }

        .search-box .btn {
            border: 1px solid var(--border-color);
            border-left: none;
            padding: 0.75rem 1.25rem;
            background: white;
            color: var(--primary-color);
            transition: var(--transition);
        }

        .search-box .form-control:focus + .btn {
            border-color: var(--primary-color);
        }

        .search-box .btn:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        /* Filter Lists */
        .filter-list {
            max-height: 300px;
            overflow-y: auto;
            margin: 0 -0.5rem;
            padding: 0 0.5rem;
        }

        .filter-list::-webkit-scrollbar {
            width: 6px;
        }

        .filter-list::-webkit-scrollbar-track {
            background: #f1f3f5;
            border-radius: 10px;
        }

        .filter-list::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 10px;
            transition: var(--transition);
        }

        .filter-list::-webkit-scrollbar-thumb:hover {
            background: #a0aec0;
        }

        .filter-item {
            display: block;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
            background: transparent;
        }

        .filter-item:hover {
            background: #f0f4ff;
            padding-left: 1.25rem;
            color: var(--primary-color);
        }

        .filter-item.active {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25);
        }

        /* Price Range */
        .price-inputs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .price-inputs .form-control {
            border-radius: 8px;
            font-size: 0.9rem;
            padding: 0.65rem 0.875rem;
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .price-inputs .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }

        .filter-btn {
            width: 100%;
            padding: 0.7rem;
            font-weight: 600;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            color: white;
            transition: var(--transition);
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(13, 110, 253, 0.3);
        }

        /* Sort Select */
        .sort-select {
            border-radius: 8px;
            padding: 0.7rem 2.5rem 0.7rem 1rem;
            border: 1px solid var(--border-color);
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
            background: white;
        }

        .sort-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
            background: #f8f9ff;
        }

        /* ===== PRODUCTS SECTION ===== */
        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 1.25rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e9ecef;
        }

        .products-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .products-count {
            font-size: 1rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Product Card */
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .product-image-wrapper {
            position: relative;
            overflow: hidden;
            background: #f8f9fa;
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover .product-image {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            font-weight: 600;
            padding: 0.4rem 0.9rem;
            border-radius: 20px;
            font-size: 0.8rem;
            z-index: 2;
        }

        .badge-sale {
            top: 12px;
            right: 12px;
            background: var(--danger-color);
            color: white;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.4);
        }

        .badge-featured {
            top: 12px;
            left: 12px;
            background: var(--warning-color);
            color: #333;
            box-shadow: 0 2px 8px rgba(255, 193, 7, 0.4);
        }

        .product-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .product-name {
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.4;
            margin-bottom: 0.75rem;
            min-height: 2.8em;
            color: var(--text-dark);
            text-decoration: none;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.3s;
        }

        .product-name:hover {
            color: var(--primary-color);
        }

        .product-description {
            font-size: 0.85rem;
            line-height: 1.5;
            color: var(--text-muted);
            margin-bottom: 1rem;
            min-height: 2.5em;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-footer {
            margin-top: auto;
        }

        .product-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            gap: 0.5rem;
        }

        .price-current {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .price-sale {
            color: var(--danger-color);
        }

        .price-original {
            font-size: 1rem;
            color: #999;
            text-decoration: line-through;
        }

        .vat-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 0.875rem;
        }

        .vat-badge i {
            font-size: 0.75rem;
        }

        .vat-included {
            color: var(--success-color);
        }

        .vat-excluded {
            color: var(--warning-color);
        }

        .add-cart-btn {
            width: 100%;
            padding: 0.75rem;
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            color: white;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .add-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(13, 110, 253, 0.35);
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-darker));
        }

        .add-cart-btn:active {
            transform: translateY(0);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 16px;
            margin: 2rem 0;
        }

        .empty-icon {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1.5rem;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #495057;
            margin-bottom: 0.75rem;
        }

        .empty-text {
            color: var(--text-muted);
            margin-bottom: 2rem;
            font-size: 1rem;
        }

        .empty-btn {
            padding: 0.875rem 2.5rem;
            font-weight: 600;
            border-radius: 25px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            color: white;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
            transition: var(--transition);
        }

        .empty-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
        }

        /* Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 3rem;
        }

        .pagination {
            display: flex;
            gap: 0.5rem;
        }

        .page-link {
            padding: 0.65rem 1rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            color: var(--primary-color);
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            background: white;
        }

        .page-link:hover:not(.disabled):not(.active) {
            background: #e7f3ff;
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 3px 8px rgba(13, 110, 253, 0.15);
        }

        .page-link.active {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-color: var(--primary-color);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }

        .page-link.disabled {
            color: #adb5bd;
            background: #f8f9fa;
            border-color: var(--border-color);
            cursor: not-allowed;
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 320px;
            padding: 1rem 1.25rem;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            animation: slideIn 0.3s ease-out;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .notification.success {
            background: white;
            border-left: 4px solid var(--success-color);
        }

        .notification.info {
            background: white;
            border-left: 4px solid var(--primary-color);
        }

        .notification i {
            font-size: 1.25rem;
        }

        .notification.success i {
            color: var(--success-color);
        }

        .notification.info i {
            color: var(--primary-color);
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 991px) {
            .filter-sidebar {
                position: relative;
                top: 0;
                margin-bottom: 2rem;
            }

            .product-image {
                height: 200px;
            }
        }

        @media (max-width: 767px) {
            .products-container {
                padding: 1.5rem 0 2rem;
            }

            .filter-sidebar {
                padding: 1.5rem;
            }

            .filter-title {
                font-size: 1.25rem;
            }

            .products-title {
                font-size: 1.5rem;
            }

            .product-image {
                height: 180px;
            }

            .product-body {
                padding: 1rem;
            }

            .price-current {
                font-size: 1.2rem;
            }

            .pagination {
                flex-wrap: wrap;
            }

            .page-link {
                padding: 0.5rem 0.75rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 575px) {
            .products-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .notification {
                min-width: calc(100vw - 40px);
                left: 20px;
                right: 20px;
            }
        }
</style>
@endpush
@endsection
