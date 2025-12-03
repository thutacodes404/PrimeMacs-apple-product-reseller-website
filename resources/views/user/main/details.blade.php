@extends('user.layouts.master')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Global Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    body {
        background-color: #fafafa;
        color: #333333;
        line-height: 1.6;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Typography */
    h2{
        font-weight: 600;
        color: #000000ff;
    }
    h3,
    h4 {
        font-weight: 600;
        color: #ffffffff;
    }

    /* Navigation */
    .back-link {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        color: #666;
        font-weight: 500;
        margin-bottom: 20px;
        transition: color 0.2s;
    }

    .back-link:hover {
        color: #1a1a1a;
    }

    /* Product Section */
    .product-section {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        margin-bottom: 60px;
    }

    .product-gallery {
        flex: 1;
        min-width: 300px;
        position: sticky;
        top: 100px;
        align-self: flex-start;
    }

    .product-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 12px;
        background-color: #f5f5f5;
    }

    .product-info {
        flex: 1;
        min-width: 300px;
    }

    .product-title {
        font-size: 28px;
        margin-bottom: 12px;
    }

    .product-rating {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        color: #666;
    }

    .stars {
        color: #FFB800;
        margin-right: 8px;
    }

    .product-price {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 24px;
        color: #1a1a1a;
    }

    .product-description {
        color: #666;
        margin-bottom: 16px;
        line-height: 1.8;
        position: relative;
        overflow: hidden;
    }

    .product-description.collapsed {
        max-height: 120px;
        /* Approximately 5 lines */
    }

    .product-description.expanded {
        max-height: none;
    }

    .read-more-btn {
        background: none;
        border: none;
        color: #1a1a1a;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 8px;
        padding: 4px 0;
    }

    .read-more-btn:hover {
        color: #666;
    }

    /* Quantity Controls */
    .quantity-controls {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
        gap: 15px;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
        background: white;
    }

    .qty-btn {
        width: 40px;
        height: 40px;
        background: #f0f0f0;
        border: none;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qty-btn:hover {
        background: #e0e0e0;
    }

    .qty-input {
        width: 60px;
        height: 40px;
        text-align: center;
        border: none;
        border-left: 1px solid #e0e0e0;
        border-right: 1px solid #e0e0e0;
        font-size: 16px;
        -moz-appearance: textfield;
        background: white;
    }

    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Buttons */
    .add-to-cart {
        background: #1a1a1a;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 28px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
        display: inline-flex;
        align-items: center;
        flex-shrink: 0;
    }

    .add-to-cart:hover {
        background: #333;
    }

    .add-to-cart i {
        margin-right: 10px;
    }

    /* Loading state for button */
    .btn-loading {
        opacity: 0.7;
        pointer-events: none;
    }

    /* Social Sharing */
    .social-sharing {
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid #eee;
    }

    .social-sharing p {
        margin-bottom: 15px;
        color: #666;
        font-weight: 500;
    }

    .social-icons {
        display: flex;
        gap: 15px;
    }

    .social-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        border-radius: 50%;
        color: #666;
        text-decoration: none;
        transition: all 0.2s;
    }

    .social-icon:hover {
        background: #1a1a1a;
        color: white;
    }

    /* Related Products */
    .section-title {
        position: relative;
        margin-bottom: 40px;
        font-size: 24px;
        display: inline-block;
    }

    .section-title span {
        background: #fafafa;
        padding-right: 15px;
        position: relative;
        z-index: 1;
    }

    .section-title:after {
        content: "";
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: #eee;
        z-index: 0;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    .product-card-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .product-card-details {
        padding: 20px;
    }

    .product-card-name {
        font-size: 18px;
        margin-bottom: 10px;
        font-weight: 500;
    }

    .product-card-price {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #1a1a1a;
    }

    .product-card-rating {
        display: flex;
        align-items: center;
        color: #666;
        font-size: 14px;
    }

    .product-card-rating .stars {
        font-size: 14px;
    }

    /* View All Button */
    .view-all {
        text-align: center;
        margin-top: 40px;
        margin-bottom: 10px;
    }

    .view-all-btn {
        display: inline-block;
        padding: 12px 30px;
        background: transparent;
        color: #1a1a1a;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }

    .view-all-btn:hover {
        background: #1a1a1a;
        color: white;
        border-color: #1a1a1a;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .product-section {
            flex-direction: column;
        }

        .product-gallery {
            position: static;
        }

        .product-image {
            height: 300px;
        }

        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }

        .product-description.collapsed {
            max-height: 100px;
        }

        .quantity-controls {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    /* Improved Carousel Styles */
    .carousel-container {
        position: relative;
        width: 100%;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .carousel-slides {
        display: flex;
        transition: transform 0.5s ease;
    }

    .carousel-slide {
        min-width: 100%;
        opacity: 0;
        transition: opacity 0.5s ease;
        position: absolute;
        top: 0;
        left: 0;
    }

    .carousel-slide.active {
        opacity: 1;
        position: relative;
    }

    .carousel-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.9);
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        transition: all 0.3s;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .carousel-btn:hover {
        background: rgba(255, 255, 255, 1);
        transform: translateY(-50%) scale(1.1);
    }

    .carousel-prev {
        left: 20px;
    }

    .carousel-next {
        right: 20px;
    }

    .carousel-indicators {
        position: absolute;
        bottom: 20px;
        left: 0;
        right: 0;
        display: flex;
        justify-content: center;
        gap: 8px;
        z-index: 10;
    }

    .indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }

    .indicator.active {
        background: rgba(255, 255, 255, 1);
        transform: scale(1.2);
    }

    .carousel-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 12px;
    }

    /* Toast notification */
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #333;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        z-index: 1000;
        opacity: 0;
        transform: translateY(-20px);
        transition: all 0.3s ease;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* Product image container */
    .product-img-container {
        width: 100;
        height: 280px;
        overflow: hidden;
        border-radius: 12px;
        position: relative;
    }

    .product-img-fixed {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-img-fixed {
        transform: scale(1.05);
    }

    .topbr {
        margin-top: 80px;
    }

    /* Disabled button styles */
    .add-to-cart:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .add-to-cart:disabled:hover {
        background: #ccc;
    }

    /* Quantity input disabled state */
    .qty-input:disabled {
        background: #f5f5f5;
        cursor: not-allowed;
    }

    .qty-btn:disabled {
        background: #f5f5f5;
        cursor: not-allowed;
        color: #ccc;
    }

    .qty-btn:disabled:hover {
        background: #f5f5f5;
    }

    /* Stock status styles */
    .stock-status {
        margin-top: 8px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .stock-in {
        color: #28a745;
        /* Green for good stock */
    }

    .stock-low {
        color: #ffc107;
        /* Amber/Yellow for low stock */
    }

    .stock-out {
        color: #dc3545;
        /* Red for out of stock */
    }
    .product-card-details a {
    color: #212529; /* Bootstrap's "text-dark" */
    text-decoration: none; /* optional: remove underline */
}

.product-card-details a:hover {
    color: #000; /* even darker on hover */
    text-decoration: underline;
}
</style>

<div class="topbr">
    <div class="container">
        <!-- Breadcrumb -->
        <a href="{{ route('user#products') }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
            <span style="margin-left: 10px;">Back to Products</span>
        </a>

        <!-- Product Detail Section -->
        <div class="product-section">
            <div class="product-gallery">
                @php
                $images = [];
                if (!empty($pizza->images)) {
                $images = is_array($pizza->images) ? $pizza->images : json_decode($pizza->images, true);
                }
                @endphp

                @if(count($images) > 1)
                <!-- Enhanced Carousel for multiple images -->
                <div class="carousel-container">
                    <div class="carousel-slides">
                        @foreach($images as $index => $image)
                        <div class="carousel-slide {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/products/' . $image) }}"
                                alt="Product Image {{ $index + 1 }}"
                                class="carousel-image"
                                onerror="this.onerror=null; this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22400%22%20height%3D%22400%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20400%20400%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_18d15b4b74b%20text%20%7B%20fill%3A%23999%3Bfont-weight%3Anormal%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A14pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_18d15b4b74b%22%3E%3Crect%20width%3D%22400%22%20height%3D%22400%22%20fill%3D%22%23f5f5f5%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%22135%22%20y%3D%22220%22%3ENo%20Image%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E';">
                        </div>
                        @endforeach
                    </div>

                    <!-- Navigation arrows -->
                    <button class="carousel-btn carousel-prev">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="carousel-btn carousel-next">
                        <i class="fas fa-chevron-right"></i>
                    </button>

                    <!-- Indicators -->
                    <div class="carousel-indicators">
                        @foreach($images as $index => $image)
                        <button class="indicator {{ $index === 0 ? 'active' : '' }}" data-slide-to="{{ $index }}"></button>
                        @endforeach
                    </div>
                </div>
                @elseif(count($images) === 1)
                <!-- Single image display -->
                <img src="{{ asset('storage/products/' . $images[0]) }}"
                    alt="{{ $pizza->name }}"
                    class="product-image"
                    onerror="this.onerror=null; this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22400%22%20height%3D%22400%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20400%20400%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_18d15b4b74b%20text%20%7B%20fill%3A%23999%3Bfont-weight%3Anormal%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A14pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_18d15b4b74b%22%3E%3Crect%20width%3D%22400%22%20height%3D%22400%22%20fill%3D%22%23f5f5f5%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%22135%22%20y%3D%22220%22%3ENo%20Image%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E';">
                @else
                <!-- No image available -->
                <div class="product-image" style="background: #f5f5f5; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-image" style="color: #999; font-size: 3rem;"></i>
                </div>
                @endif
            </div>

            <div class="product-info">
                <h2 class="product-title">{{ $pizza->name }}</h2>
                <input type="hidden" value="{{ $pizza->id }}" id="pizzaId">

                <div class="product-rating">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span>4.8 (124 reviews)</span>
                </div>

                <div class="product-interests">
                    <small class="text-muted">Interest: {{ $pizza->view_count }}</small>
                </div>

                <div class="product-price">{{ $pizza->price }} kyats</div>

                <div class="description-container">
                    <p class="product-description collapsed" id="productDescription">
                        {{ $pizza->description }}
                    </p>
                    <button class="read-more-btn" id="readMoreBtn" style="display: none;">
                        <span>Read More</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>

<div class="quantity-controls">
    <div class="quantity-selector">
        <button type="button" class="qty-btn" id="decrementBtn" {{ $pizza->quantity <= 0 ? 'disabled' : '' }}>
            <i class="fas fa-minus"></i>
        </button>
        <input type="number" id="quantity" class="qty-input" name="quantity" value="1" min="1" max="{{ $pizza->quantity }}" 
               {{ $pizza->quantity <= 0 ? 'disabled' : '' }} onkeypress="return event.charCode >= 48 && event.charCode <= 57">
        <button type="button" class="qty-btn" id="incrementBtn" {{ $pizza->quantity <= 0 ? 'disabled' : '' }}>
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <button type="button" class="add-to-cart" id="addCartBtn" data-product-id="{{ $pizza->id }}"
        {{ $pizza->quantity <= 0 ? 'disabled' : '' }}>
        <i class="fas fa-shopping-cart"></i>
        {{ $pizza->quantity > 0 ? 'Add To Cart' : 'Out of Stock' }}
    </button>
</div>

                <div id="stockStatus"
                    class="stock-status {{ $pizza->quantity > 5 ? 'stock-in' : ($pizza->quantity > 0 ? 'stock-low' : 'stock-out') }}">
                    @if($pizza->quantity > 2)
                    <i class="fas fa-check-circle"></i>
                    <span>{{ $pizza->quantity }} in stock</span>
                    @elseif($pizza->quantity <= 2 && $pizza->quantity > 0)
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Only {{ $pizza->quantity }} left in stock!</span>
                        @else
                        <i class="fas fa-times-circle"></i>
                        <span>Out of stock</span>
                        @endif
                </div>

                <div class="social-sharing">
                    <p>Share this product:</p>
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-pinterest"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        <h2 class="section-title"><span>You May Also Like</span></h2>

        <div class="products-grid">
            @foreach ($pizzaList as $p)
            @if($p->id != $pizza->id) {{-- Exclude current product --}}
            <div class="product-card">
                @php
                $relatedImages = !empty($p->images)
                ? (is_array($p->images) ? $p->images : json_decode($p->images, true))
                : [];
                @endphp

                <div class="product-img-container">
                    @if (!empty($relatedImages) && isset($relatedImages[0]))
                    <img src="{{ asset('storage/products/' . $relatedImages[0]) }}"
                        class="product-img-fixed"
                        alt="{{ $p->name }}"
                        onerror="this.onerror=null; this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22250%22%20height%3D%22250%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20250%20250%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_18d15b4b74b%20text%20%7B%20fill%3A%23999%3Bfont-weight%3Anormal%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A14pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_18d15b4b74b%22%3E%3Crect%20width%3D%22250%22%20height%3D%22250%22%20fill%3D%22%23f5f5f5%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2295%22%20y%3D%22130%22%3ENo%20Image%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E';">
                    @else
                    <div class="product-img-fixed" style="background: #f5f5f5; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-image" style="color: #999; font-size: 2rem;"></i>
                    </div>
                    @endif
                </div>
                <div class="product-card-details">
                    <a href="{{ route('user#pizzaDetails', $p->id) }}" class="product-card-name">{{ $p->name }}</a>
                    <div class="product-card-price">{{ $p->price }} kyats</div>
                    <div class="product-card-rating">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span>(99)</span>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>

        <div class="view-all">
            <a href="{{ route('user#products') }}" class="view-all-btn">View All Products</a>
        </div>
    </div>
</div>

<!-- Toast notification --> 
<div class="toast" id="toast"></div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        // Toast notification function
        function showToast(message) {
            const toast = $('#toast');
            toast.text(message).addClass('show');
            setTimeout(() => {
                toast.removeClass('show');
            }, 3000);
        }

        // Description expand/collapse
        const description = document.getElementById('productDescription');
        const readMoreBtn = document.getElementById('readMoreBtn');

        // Show "Read More" button only if content is longer than collapsed height
        if (description && readMoreBtn && description.scrollHeight > description.clientHeight) {
            readMoreBtn.style.display = 'inline-flex';
        }

        if (readMoreBtn) {
            readMoreBtn.addEventListener('click', function() {
                if (description.classList.contains('collapsed')) {
                    description.classList.remove('collapsed');
                    description.classList.add('expanded');
                    readMoreBtn.innerHTML = '<span>Read Less</span> <i class="fas fa-chevron-up"></i>';
                } else {
                    description.classList.remove('expanded');
                    description.classList.add('collapsed');
                    readMoreBtn.innerHTML = '<span>Read More</span> <i class="fas fa-chevron-down"></i>';
                }
            });
        }

        // Quantity input validation - only allow numbers
        const quantityInput = document.getElementById('quantity');
        const decrementBtn = document.getElementById('decrementBtn');
        const incrementBtn = document.getElementById('incrementBtn');
        
        if (quantityInput) {
            // Prevent non-numeric input
            quantityInput.addEventListener('keydown', function(e) {
                // Allow: backspace, delete, tab, escape, enter, decimal point
                if ([46, 8, 9, 27, 13, 110, 190].includes(e.keyCode) || 
                    // Allow: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
                    (e.keyCode === 65 && e.ctrlKey === true) || 
                    (e.keyCode === 67 && e.ctrlKey === true) ||
                    (e.keyCode === 86 && e.ctrlKey === true) ||
                    (e.keyCode === 88 && e.ctrlKey === true) ||
                    // Allow: home, end, left, right
                    (e.keyCode >= 35 && e.keyCode <= 39)) {
                    return;
                }
                
                // Ensure it's a number and stop the keypress if not
                if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                    e.preventDefault();
                    showToast('Only numbers are allowed');
                }
            });
            
            // Handle paste event to prevent non-numeric input
            quantityInput.addEventListener('paste', function(e) {
                const pastedData = e.clipboardData.getData('text');
                if (!/^\d+$/.test(pastedData)) {
                    e.preventDefault();
                    showToast('Only numbers are allowed');
                }
            });
            
            // Validate on input change
            quantityInput.addEventListener('input', function() {
                // Remove any non-numeric characters
                this.value = this.value.replace(/[^0-9]/g, '');
                
                // Ensure value is at least 1
                if (this.value === '' || parseInt(this.value) < 1) {
                    this.value = 1;
                }
                
                // Check if value exceeds maximum
                const maxValue = parseInt(this.getAttribute('max'));
                if (parseInt(this.value) > maxValue) {
                    this.value = maxValue;
                    showToast(`Only ${maxValue} products available`);
                }
            });
            
            // Validate on blur (when user leaves the field)
            quantityInput.addEventListener('blur', function() {
                const maxValue = parseInt(this.getAttribute('max'));
                if (this.value === '' || parseInt(this.value) < 1) {
                    this.value = 1;
                } else if (parseInt(this.value) > maxValue) {
                    this.value = maxValue;
                    showToast(`Only ${maxValue} products available`);
                }
            });
        }

        // Quantity buttons functionality
        if (incrementBtn) {
            incrementBtn.addEventListener('click', function() {
                let currentValue = parseInt(quantityInput.value);
                let maxValue = parseInt(quantityInput.getAttribute('max'));

                if (currentValue < maxValue) {
                    quantityInput.value = currentValue + 1;

                    // If it reaches the max after increment
                    if (parseInt(quantityInput.value) === maxValue) {
                        showToast(`Only ${maxValue} products available`);
                    }
                } else {
                    // Prevent going beyond max and show message
                    showToast(`Only ${maxValue} products available`);
                }
            });
        }

        if (decrementBtn) {
            decrementBtn.addEventListener('click', function() {
                let currentValue = parseInt(quantityInput.value);
                if (currentValue > 1) {
                    quantityInput.value = currentValue - 1;
                }
            });
        }

        // Add to cart functionality
        $('#addCartBtn').click(function(e) {
            e.preventDefault();

            const maxQuantity = parseInt($('#quantity').attr('max'));

            // Check if product is out of stock
            if (maxQuantity <= 0) {
                showToast('This product is currently out of stock');
                return;
            }

            const productId = $(this).data('product-id');
            const quantity = parseInt($('#quantity').val());
            const button = $(this);

            // Validate quantity
            if (quantity < 1 || quantity > maxQuantity) {
                showToast('Please select a valid quantity');
                return;
            }

            // Disable button to prevent multiple clicks
            button.prop('disabled', true).addClass('btn-loading');

            // AJAX request to add to cart
            $.ajax({
                type: 'GET',
                url: '{{ route("ajax#addToCart") }}',
                data: {
                    'userId': '{{ Auth::id() }}',
                    'pizzaId': productId,
                    'count': quantity
                },
                success: function(response) {
                    button.prop('disabled', false).removeClass('btn-loading');

                    if (response.status === 'success') {
                        showToast(response.message || 'Product added to cart successfully!');
                        updateCartBadge(response.cartCount);

                        // Update stock display with remaining stock
                        if (response.remainingStock !== undefined) {
                            updateStockDisplay(response.remainingStock);
                        }
                    } else if (response.status === 'exists') {
                        // ✅ Product already in cart
                        showToast('Item already added to cart');
                    } else {
                        showToast((response.message || 'Unknown error occurred'));
                    }
                },
                error: function(xhr) {
                    button.prop('disabled', false).removeClass('btn-loading');

                    if (xhr.status === 401) {
                        showToast('Please login to add items to cart');
                    } else if (xhr.status === 400 || xhr.status === 404) {
                        // Handle insufficient stock or product not found errors
                        try {
                            const response = JSON.parse(xhr.responseText);
                            showToast(response.message || 'Error adding product to cart');
                        } catch (e) {
                            showToast('Error adding product to cart. Please try again.');
                        }
                    } else {
                        showToast('Error adding product to cart. Please try again.');
                    }
                }
            });
        });

        // Function to update stock display
        function updateStockDisplay(remainingStock) {
            const stockElement = document.getElementById('stockStatus');
            const addCartBtn = document.getElementById('addCartBtn');
            const quantityInput = document.getElementById('quantity');
            const decrementBtn = document.getElementById('decrementBtn');
            const incrementBtn = document.getElementById('incrementBtn');

            if (remainingStock > 0) {
                stockElement.innerHTML = `<span style="color: #28a745;">
                    <i class="fas fa-check-circle"></i> 
                    ${remainingStock} in stock
                </span>`;

                // Update max attribute and enable controls
                quantityInput.setAttribute('max', remainingStock);
                quantityInput.disabled = false;
                if (decrementBtn) decrementBtn.disabled = false;
                if (incrementBtn) incrementBtn.disabled = false;
                addCartBtn.disabled = false;
                addCartBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> Add To Cart';

                // Adjust quantity if it exceeds new stock
                if (parseInt(quantityInput.value) > remainingStock) {
                    quantityInput.value = remainingStock;
                    showToast('Quantity adjusted to available stock');
                }
            } else {
                stockElement.innerHTML = `<span style="color: #dc3545;">
                    <i class="fas fa-times-circle"></i> 
                    Out of stock
                </span>`;

                // Disable all controls
                quantityInput.setAttribute('max', 0);
                quantityInput.value = 0;
                quantityInput.disabled = true;
                if (decrementBtn) decrementBtn.disabled = true;
                if (incrementBtn) incrementBtn.disabled = true;
                addCartBtn.disabled = true;
                addCartBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> Out of Stock';
            }
        }

        // Update cart badge function
        function updateCartBadge(count) {
            const cartBadge = $('.cart-badge');
            if (cartBadge.length) {
                cartBadge.text(count);
            }

            // Alternatively, if you have a cart count element elsewhere
            const cartCountElements = $('.cart-count');
            if (cartCountElements.length) {
                cartCountElements.text(count);
            }
        }

        // Simple carousel functionality
        const slides = document.querySelectorAll('.carousel-slide');
        const indicators = document.querySelectorAll('.indicator');
        const prevBtn = document.querySelector('.carousel-prev');
        const nextBtn = document.querySelector('.carousel-next');
        let currentIndex = 0;

        // Show slide function
        function showSlide(index) {
            if (slides.length > 0) {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });
                indicators.forEach((ind, i) => {
                    ind.classList.toggle('active', i === index);
                });
                currentIndex = index;
            }
        }

        // Next & Prev button handlers
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                let newIndex = (currentIndex + 1) % slides.length;
                showSlide(newIndex);
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                let newIndex = (currentIndex - 1 + slides.length) % slides.length;
                showSlide(newIndex);
            });
        }

        // Indicator click handler
        if (indicators.length > 0) {
            indicators.forEach((indicator, i) => {
                indicator.addEventListener('click', () => {
                    showSlide(i);
                });
            });
        }

        // Auto-play every 5s (optional)
        if (slides.length > 1) {
            setInterval(() => {
                let newIndex = (currentIndex + 1) % slides.length;
                showSlide(newIndex);
            }, 5000);
        }
    });
</script>
@endsection