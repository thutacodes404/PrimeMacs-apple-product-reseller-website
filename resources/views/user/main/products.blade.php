@extends('user.layouts.master')

@section('content')
<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
    :root {
        --luxe-black: #000000;
        --luxe-white: #ffffff;
        --luxe-light: #f8f9fa;
        --luxe-border: #eaeaea;
        --luxe-text: #333333;
        --luxe-text-light: #777777;
        --luxe-accent: #ff6b6b;
    }

    .luxe-page {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: var(--luxe-text);
        background-color: var(--luxe-white);
        line-height: 1.6;
    }

    /* Header */
    .luxe-header {
        text-align: center;
        padding: 2rem 0 1rem;
        margin-bottom: 2rem;
        border-bottom: 1px solid var(--luxe-border);
    }

    .luxe-header h1 {
        font-weight: 400;
        font-size: 2.2rem;
        letter-spacing: 3px;
        color: var(--luxe-black);
        margin: 0;
    }

    /* Layout */
    .luxe-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Category Section */
    .category-section {
        margin-bottom: 2rem;
        padding: 1.5rem;
        background-color: var(--luxe-white);
        border: 1px solid var(--luxe-border);
    }

    .category-title {
        font-weight: 500;
        font-size: 1.1rem;
        margin-bottom: 1.2rem;
        color: var(--luxe-black);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .category-item {
        padding: 0.8rem 0;
        border-bottom: 1px solid var(--luxe-border);
        transition: all 0.2s ease;
    }

    .category-item:last-child {
        border-bottom: none;
    }

    .category-item a {
        display: flex;
        justify-content: space-between;
        align-items: center;
        text-decoration: none;
        color: var(--luxe-text);
        font-weight: 400;
    }

    .category-item a:hover {
        color: var(--luxe-black);
    }

    .luxe-badge {
        font-size: 0.75rem;
        padding: 0.2rem 0.6rem;
        background-color: var(--luxe-black);
        color: var(--luxe-white);
        border-radius: 2px;
    }

    /* Buttons */
    .btn-luxe {
        display: block;
        width: 100%;
        padding: 0.9rem;
        margin-bottom: 0.8rem;
        background-color: var(--luxe-white);
        color: var(--luxe-black);
        border: 1px solid var(--luxe-black);
        border-radius: 0;
        font-weight: 400;
        text-align: center;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-luxe:hover {
        background-color: var(--luxe-black);
        color: var(--luxe-white);
    }

    /* Search */
    .search-container {
        margin-bottom: 2rem;
    }

    .search-box {
        display: flex;
        border: 1px solid var(--luxe-border);
        overflow: hidden;
    }

    .search-input {
        flex-grow: 1;
        border: none;
        padding: 0.9rem 1rem;
        font-size: 0.95rem;
        background: var(--luxe-white);
    }

    .search-input:focus {
        outline: none;
    }

    .search-btn {
        border: none;
        padding: 0 1.2rem;
        background-color: var(--luxe-black);
        color: var(--luxe-white);
        cursor: pointer;
    }

    /* Product Cards - 3 per row */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 992px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .product-grid {
            grid-template-columns: 1fr;
        }
    }

    .product-item {
        background: var(--luxe-white);
        border: 1px solid var(--luxe-border);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .product-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .product-img-container {
        position: relative;
        overflow: hidden;
    }

    .product-img-fixed {
        width: 100%;
        height: 250px;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }

    .product-item:hover .product-img-fixed {
        transform: scale(1.05);
    }

    .product-info {
        padding: 1.2rem;
    }

    .product-name {
        font-weight: 400;
        margin-bottom: 0.5rem;
        color: var(--luxe-black);
        font-size: 1rem;
        line-height: 1.4;
    }

    .product-price {
        font-weight: 500;
        color: var(--luxe-black);
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }

    .product-actions {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        flex: 1;
        padding: 0.6rem;
        background: var(--luxe-white);
        border: 1px solid var(--luxe-border);
        color: var(--luxe-black);
        text-align: center;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .action-btn:hover {
        background: var(--luxe-black);
        color: var(--luxe-white);
        border-color: var(--luxe-black);
    }

    .add-to-cart-btn {
        background: var(--luxe-black);
        color: var(--luxe-white);
        border: 1px solid var(--luxe-black);
    }

    .add-to-cart-btn:hover {
        background: var(--luxe-accent);
        border-color: var(--luxe-accent);
    }

    /* Cart & History */
    .utility-buttons {
        display: flex;
        gap: 0.8rem;
        margin-bottom: 1.5rem;
    }

    .utility-btn {
        position: relative;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--luxe-white);
        border: 1px solid var(--luxe-border);
        color: var(--luxe-black);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .utility-btn:hover {
        background: var(--luxe-black);
        color: var(--luxe-white);
        border-color: var(--luxe-black);
    }

    .badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #d10000;
        color: white;
        font-size: 0.7rem;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* No products */
    .no-products {
        text-align: center;
        padding: 3rem 1rem;
        background: var(--luxe-white);
        border: 1px solid var(--luxe-border);
        grid-column: 1 / -1;
    }

    .lu{
        margin-top: 80px;
    }
    .no-products i {
        font-size: 2.5rem;
        color: #ddd;
        margin-bottom: 1rem;
    }

    .no-products h4 {
        font-weight: 400;
        margin-bottom: 0.5rem;
        color: var(--luxe-black);
    }

    .no-products p {
        color: var(--luxe-text-light);
        margin-bottom: 1.5rem;
    }

    /* Toast notification */
    .toast-notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: var(--luxe-black);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 4px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 10px;
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.3s ease;
    }

    .toast-notification.show {
        transform: translateY(0);
        opacity: 1;
    }

    /* Out of Stock Overlay */
    .out-of-stock-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }

    .out-of-stock-badge {
        background: #ff3b30;
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 14px;
        transform: rotate(-15deg);
        box-shadow: 0 4px 12px rgba(255, 59, 48, 0.3);
    }

    /* Disabled state for out of stock buttons */
    .add-to-cart-btn:disabled {
        background: #86868b;
        cursor: not-allowed;
        border-color: #86868b;
    }

    .add-to-cart-btn:disabled:hover {
        background: #86868b;
        border-color: #86868b;
        transform: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .luxe-header {
            padding: 1.5rem 0 1rem;
        }

        .luxe-header h1 {
            font-size: 1.8rem;
        }

        .product-img-fixed {
            height: 200px;
        }

        .utility-buttons {
            margin-bottom: 1rem;
        }

        .search-container {
            width: 100% !important;
        }
    }

    /* Loading spinner for add to cart */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }

    .btn-loading:after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        top: 50%;
        left: 50%;
        margin: -10px 0 0 -10px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }


    /* Pagination Styles */
    .pagination {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 0.5rem;
    }

    .pagination li {
        display: inline-block;
    }

    .pagination li a,
    .pagination li span {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 0.5rem;
        border: 1px solid var(--luxe-border);
        color: var(--luxe-text);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .pagination li a:hover {
        background: var(--luxe-black);
        color: var(--luxe-white);
        border-color: var(--luxe-black);
    }

    .pagination li.active span {
        background: var(--luxe-black);
        color: var(--luxe-white);
        border-color: var(--luxe-black);
    }

    .pagination li.disabled span {
        color: var(--luxe-text-light);
        cursor: not-allowed;
    }
</style>

<div class="lu">
    <div class="luxe-page">
    <!-- Header -->
    <div class="luxe-header">
        <h1>OUR PRODUCTS</h1>
    </div>
    <div class="luxe-container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 col-md-4">
                <!-- Categories -->
                <div class="category-section">
                    <h5 class="category-title">Filter by Categories</h5>

                    <div class="category-item">
                        <a href="{{ route('user#products') }}">
                            <span>All Products</span>
                            <span class="luxe-badge">{{ $category->sum('products_count') ?? 0 }}</span>
                        </a>
                    </div>

                    @foreach($category as $c)
                    <div class="category-item">
                        <a href="{{ route('user#filter', $c->id) }}">
                            <span>{{ $c->name }}</span>
                            <span class="luxe-badge">{{ $c->products_count ?? 0 }}</span>
                        </a>
                    </div>
                    @endforeach
                </div>

                @auth
                <a href="{{ route('user#cartList') }}" class="btn-luxe">Order Now</a>
                @else
                <a href="#" class="btn-luxe" id="orderNowLink">Order Now</a>
                @endauth
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-8">
                <!-- Utility Buttons and Search -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-column flex-md-row">
                    <div class="utility-buttons mb-3 mb-md-0">
                        <!-- Cart Button -->
                        @auth
                        <a href="{{ route('user#cartList') }}" class="utility-btn">
                            <i class="fas fa-shopping-cart"></i>
                            @if(!empty($cart) && count($cart) > 0)
                            <span class="badge">{{ count($cart) }}</span>
                            @endif
                        </a>
                        @else
                        <a href="#" class="utility-btn" id="cartLink">
                            <i class="fas fa-shopping-cart"></i>
                        </a>
                        @endauth
                    </div>

                    <div class="search-container" style="width: 60%;">
                        <form action="{{ route('user#products') }}" method="GET">
                            @csrf
                            <div class="search-box">
                                <input type="text" name="key"
                                    class="search-input"
                                    placeholder="Search products..."
                                    value="{{ request('key') }}">
                                <button class="search-btn" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="product-grid" id="dataList">
                    @if ($pizza->count())
                    @foreach ($pizza as $p)
                    <div class="product-item">
                        @php
                        $images = !empty($p->images)
                        ? (is_array($p->images) ? $p->images : json_decode($p->images, true))
                        : [];
                        @endphp

                        <div class="product-img-container">
                            @if (!empty($images) && isset($images[0]))
                            <img src="{{ asset('storage/products/' . $images[0]) }}"
                                class="product-img-fixed"
                                alt="{{ $p->name }}"
                                onerror="this.onerror=null; this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22250%22%20height%3D%22250%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20250%20250%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_18d15b4b74b%20text%20%7B%20fill%3A%2399%3Bfont-weight%3Anormal%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A14pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_18d15b4b74b%22%3E%3Crect%20width%3D%22250%22%20height%3D%22250%22%20fill%3D%22%23f5f5f5%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2295%22%20y%3D%22130%22%3ENo%20Image%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E';">
                            @else
                            <div class="product-img-fixed" style="background: #f5f5f5; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="color: #999; font-size: 2rem;"></i>
                            </div>
                            @endif
                            
                            <!-- Out of Stock Overlay -->
                            @if($p->quantity <= 0)
                                <div class="out-of-stock-overlay">
                                    <div class="out-of-stock-badge">OUT OF STOCK</div>
                                </div>
                            @endif
                        </div>

                        <div class="product-info">
                            <div class="product-name">{{ $p->name }}</div>
                            <input type="hidden" value="{{$p->id}}" id="pizzaId">
                            <div class="product-price">{{ number_format($p->price) }} kyats</div>
                            <div class="product-actions">
                                <button class="action-btn add-to-cart-btn" 
                                        data-product-id="{{ $p->id }}"
                                        data-product-stock="{{ $p->quantity }}"
                                        @if($p->quantity <= 0) disabled @endif>
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                                <a href="{{ route('user#pizzaDetails',$p->id) }}" class="action-btn">
                                    <i class="fas fa-info"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <!-- No products message -->
                    <div class="no-products">
                        <i class="fas fa-box-open"></i>
                        <h4>No Products Found</h4>
                        <p>Try adjusting your search or explore other categories.</p>
                        <a href="{{ route('user#products') }}" class="btn-luxe" style="display: inline-block; width: auto; padding: 0.7rem 1.5rem;">
                            Browse All Products
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Pagination - Only show if pagination is available -->
                @if ($pizza->count() && method_exists($pizza, 'links'))
                <div class="d-flex justify-content-end mt-4">
                    {{ $pizza->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
</div>

<!-- Toast Notification for Add to Cart -->
<div class="toast-notification" id="cartToast">
    <i class="fas fa-check-circle"></i>
    <span id="cartToastMessage">Product added to cart successfully!</span>
</div>

<!-- Toast Notification for Authentication -->
<div class="toast-notification" id="authToast">
    <i class="fas fa-exclamation-circle"></i>
    <span id="authToastMessage">Please login to access this feature</span>
</div>

<!-- Toast Notification for Out of Stock -->
<div class="toast-notification" id="stockToast">
    <i class="fas fa-exclamation-triangle"></i>
    <span id="stockToastMessage">Product is out of stock</span>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        // Add to cart functionality
        $('.add-to-cart-btn').click(function(e) {
            e.preventDefault();

            const productId = $(this).data('product-id');
            const stockQuantity = $(this).data('product-stock');
            const button = $(this);

            // Check if product is out of stock
            if (stockQuantity <= 0) {
                showStockToast('This product is currently out of stock');
                return;
            }

            // Check if user is logged in
            @if(Auth::check())
                // User is logged in - proceed with adding to cart
                button.prop('disabled', true).addClass('btn-loading');

                // AJAX request to add to cart
                $.ajax({
                    type: 'GET',
                    url: '{{ route("ajax#addToCart") }}',
                    data: {
                        'userId': '{{ Auth::id() }}',
                        'pizzaId': productId,
                        'count': 1
                    },
                    success: function(response) {
                        button.prop('disabled', false).removeClass('btn-loading');

                        if (response.status === 'success') {
                            showCartToast(response.message || 'Product added to cart successfully!');
                            updateCartBadge(response.cartCount);
                        } else {
                            showCartToast('Error: ' + (response.message || 'Unknown error occurred'));
                        }
                    },
                    error: function(xhr) {
                        button.prop('disabled', false).removeClass('btn-loading');
                        if (xhr.status === 400) {
                            showStockToast(xhr.responseJSON.message || 'Cannot add to cart');
                        } else {
                            showCartToast('Failed to add product to cart. Please try again.');
                        }
                    }
                });
            @else
                // User is not logged in - show auth message
                showAuthToast('Please login to add items to cart');
                
                // Redirect to login page after a delay
                setTimeout(function() {
                    window.location.href = '{{ route("auth#loginPage") }}';
                }, 2000);
            @endif
        });

        // Function to update cart badge with actual count
        function updateCartBadge(count) {
            const cartLink = $('.utility-buttons a').first();
            const badge = cartLink.find('.badge');

            if (badge.length) {
                badge.text(count);
            } else {
                cartLink.append(`<span class="badge">${count}</span>`);
            }
        }

        // Cart link click handler for non-logged in users
        $('#cartLink').click(function(e) {
            e.preventDefault();
            showAuthToast('Please login to view your cart');
            
            // Redirect to login page after a delay
            setTimeout(function() {
                window.location.href = '{{ route("auth#loginPage") }}';
            }, 2000);
        });
        
        // Order Now link click handler for non-logged in users
        $('#orderNowLink').click(function(e) {
            e.preventDefault();
            showAuthToast('Please login to place an order');
            
            // Redirect to login page after a delay
            setTimeout(function() {
                window.location.href = '{{ route("auth#loginPage") }}';
            }, 2000);
        });

        // Show cart toast notification
        function showCartToast(message) {
            $('#cartToastMessage').text(message);
            $('#cartToast').addClass('show');

            // Hide after 3 seconds
            setTimeout(function() {
                $('#cartToast').removeClass('show');
            }, 3000);
        }

        // Show auth toast notification
        function showAuthToast(message) {
            $('#authToastMessage').text(message);
            $('#authToast').addClass('show');

            // Hide after 3 seconds
            setTimeout(function() {
                $('#authToast').removeClass('show');
            }, 3000);
        }

        // Show stock toast notification
        function showStockToast(message) {
            $('#stockToastMessage').text(message);
            $('#stockToast').addClass('show');

            // Hide after 3 seconds
            setTimeout(function() {
                $('#stockToast').removeClass('show');
            }, 3000);
        }

        // Close toasts on click
        $('.toast-notification').click(function() {
            $(this).removeClass('show');
        });

        // Fallback image handling
        $('.product-img-fixed').on('error', function() {
            $(this).replaceWith(`
                <div class="product-img-fixed" style="background: #f5f5f5; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-image" style="color: #999; font-size: 2rem;"></i>
                </div>
            `);
        });
    });
</script>

@endsection