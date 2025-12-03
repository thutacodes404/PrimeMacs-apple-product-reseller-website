@extends('user.layouts.master')

@section('content')

<!-- Hero Section -->
<section class="apple-hero">
    <div class="hero-background">
        <div class="hero-video">
            <!-- Fallback image if video doesn't load -->
            <img src="https://images.pexels.com/photos/5054213/pexels-photo-5054213.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080" alt="Apple Products">
            <div class="video-overlay"></div>
        </div>
    </div>

    <div class="container">
        <div class="hero-content">
            <div class="authorized-badge">
                <div class="badge-glow"></div>
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM8 15L3 10L4.41 8.59L8 12.17L15.59 4.58L17 6L8 15Z" fill="#0071E3" />
                </svg>
                <span class="badge-text">Apple Authorized Reseller</span>
            </div>
            <h1 class="hero-title">
                <span class="hero-title-line">Welcome to the</span>
                <span class="hero-title-line hero-title-bold">PrimeMacs</span>
            </h1>
            <p class="hero-subtitle">Discover the full ecosystem of Apple products with expert guidance and certified support.</p>
            <div class="hero-actions">
                <a href="{{route('user#products')}}" class="btn btn-primary">
                    <span>Shop Now</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12,5 19,12 12,19"></polyline>
                    </svg>
                </a>
                <a href="{{route('user#about')}}" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
    </div>

    <div class="scroll-indicator">
        <div class="scroll-mouse">
            <div class="scroll-wheel"></div>
        </div>
        <span class="scroll-text">Scroll to explore</span>
    </div>
</section>

<!-- Featured Categories -->
<section class="apple-categories">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Explore the Ecosystem</h2>
            <p class="section-subtitle">Devices designed to work together seamlessly</p>
        </div>

        <div class="categories-grid">
            <div class="category-item">
                <div class="category-image">
                    <img src="{{ asset('image/iphone.jpg') }}" alt="iPhone">
                </div>
                <h3>iPhone</h3>
                <a href="{{route('user#products')}}" class="category-link">Learn more <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12,5 19,12 12,19"></polyline>
                    </svg></a>
            </div>

            <div class="category-item">
                <div class="category-image">
                    <img src="{{ asset('image/ipad.jpg') }}" alt="iPad">
                </div>
                <h3>iPad</h3>
                <a href="{{route('user#products')}}" class="category-link">Learn more <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12,5 19,12 12,19"></polyline>
                    </svg></a>
            </div>

            <div class="category-item">
                <div class="category-image">
                    <img src="{{ asset('image/mac.jpg') }}" alt="Mac">
                </div>
                <h3>Mac</h3>
                <a href="{{route('user#products')}}" class="category-link">Learn more <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12,5 19,12 12,19"></polyline>
                    </svg></a>
            </div>

            <div class="category-item">
                <div class="category-image">
                    <img src="{{ asset('image/watch.jpg') }}" alt="Apple Watch">
                </div>
                <h3>Apple Watch</h3>
                <a href="{{route('user#products')}}" class="category-link">Learn more <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12,5 19,12 12,19"></polyline>
                    </svg></a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="featured-products">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Handpicked Apple products that embody innovation and quality</p>
        </div>

        <!-- Display First Three Products - MODIFIED WITH STOCK STATUS -->
        <div class="products-grid" id="productsGrid">
            @foreach($pizza as $product)
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ asset('storage/products/'.$product->images[0]) }}" alt="{{ $product->name }}">

                    <!-- Out of Stock Overlay -->
                    @if($product->quantity <= 0)
                        <div class="out-of-stock-overlay">
                        <div class="out-of-stock-badge">OUT OF STOCK</div>
                </div>
                @endif

                <div class="product-badges">
                    @if($product->is_new)
                    <span class="badge badge-new">NEW</span>
                    @endif
                    @if($product->on_sale)
                    <span class="badge badge-sale">SALE</span>
                    @endif
                </div>
                <div class="product-actions">
                    <a href="{{route('user#pizzaDetails',$product->id) }}" class="action-btn quick-view-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="product-info">
                <div class="product-rating">
                    <div class="stars">
                        @for($i = 1; $i <= 5; $i++)
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ $i <= 4 ? 'currentColor' : 'none' }}" stroke="currentColor">
                            <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                            </svg>
                            @endfor
                            <span>4.8</span>
                    </div>
                    <span class="reviews">(124)</span>
                </div>
                <h3 class="product-name">{{ $product->name }}</h3>
                <div class="product-price">
                    <span class="current-price">${{ number_format($product->price, 2) }}</span>
                    @if($product->original_price)
                    <span class="original-price">${{ number_format($product->original_price, 2) }}</span>
                    @endif
                </div>
                <div class="product-footer">
                    <a href="{{route('user#pizzaDetails',$product->id) }}" class="btn btn-outline">View Details</a>
                    <button class="btn-cart add-to-cart-btn"
                        data-product-id="{{ $product->id }}"
                        data-product-stock="{{ $product->quantity }}"
                        @if($product->quantity <= 0) disabled @endif>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="section-cta">
        <a href="{{ route('user#products') }}" class="btn btn-dark">View All Products</a>
    </div>
    </div>
</section>>

<!-- Services Section -->
<section class="apple-services">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Why Choose an Apple Authorized Reseller</h2>
            <p class="section-subtitle">Genuine products, expert advice, and certified support</p>
        </div>

        <div class="services-grid">
            <div class="service-item">
                <div class="service-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 1L3 5V11C3 16.55 6.84 21.74 12 23C17.16 21.74 21 16.55 21 11V5L12 1ZM12 11.99H19C18.47 16.11 15.72 19.78 12 20.93V12H5V6.3L12 3.19V11.99Z" fill="#0071E3" />
                    </svg>
                </div>
                <h3>Genuine Products</h3>
                <p>All products are 100% authentic Apple devices with full manufacturer warranty.</p>
            </div>

            <div class="service-item">
                <div class="service-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM11 7H13V9H11V7ZM11 11H13V17H11V11Z" fill="#0071E3" />
                    </svg>
                </div>
                <h3>Expert Advice</h3>
                <p>Our Apple-certified specialists help you choose the perfect products.</p>
            </div>

            <div class="service-item">
                <div class="service-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 8H17V6C17 4.34 15.66 3 14 3H10C8.34 3 7 4.34 7 6V8H4C2.9 8 2 8.9 2 10V20C2 21.1 2.9 22 4 22H20C21.1 22 22 21.1 22 20V10C22 8.9 21.1 8 20 8ZM10 6H14V8H10V6ZM20 20H4V10H20V20Z" fill="#0071E3" />
                    </svg>
                </div>
                <h3>Certified Support</h3>
                <p>Get technical support and repairs from Apple-certified technicians.</p>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="newsletter">
    <div class="container">
        <div class="newsletter-content">
            <h2 class="newsletter-title">Stay Updated</h2>
            <p class="newsletter-subtitle">
                Subscribe to our newsletter for the latest Apple product news, exclusive offers,
                and expert tips.
            </p>

            <form class="newsletter-form" id="newsletterForm">
                <div class="form-group">
                    <input type="email" id="email" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-dark">
                        <span class="btn-text">Subscribe</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22,4 12,14.01 9,11.01"></polyline>
                        </svg>
                    </button>
                </div>
            </form>

            <p class="newsletter-privacy">We respect your privacy. Unsubscribe at any time.</p>
        </div>
    </div>
</section>
<!-- Toast Notifications -->
<div class="toast-notification" id="cartToast">
    <i class="fas fa-check-circle"></i>
    <span id="cartToastMessage">Product added to cart successfully!</span>
</div>

<div class="toast-notification" id="authToast">
    <i class="fas fa-exclamation-circle"></i>
    <span id="authToastMessage">Please login to access this feature</span>
</div>

<div class="toast-notification" id="duplicateToast">
    <i class="fas fa-info-circle"></i>
    <span id="duplicateToastMessage">Product is already in your cart</span>
</div>

<div class="toast-notification" id="stockToast">
    <i class="fas fa-exclamation-triangle"></i>
    <span id="stockToastMessage">Product is out of stock</span>
</div>
<style>
    /* Hero Section */
    .apple-hero {
        position: relative;
        height: 100vh;
        min-height: 700px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        color: #fff;
        text-align: center;
    }

    .hero-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -2;
    }

    .hero-video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .hero-video img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1;
    }

    .hero-content {
        max-width: 800px;
        padding: 0 20px;
        z-index: 2;
    }

    /* Modern Glowing Badge with Neon Effect */
    .authorized-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 30px;
        margin-bottom: 30px;
        position: relative;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        box-shadow: 0 0 15px rgba(0, 113, 227, 0.7);
        animation: neonPulse 2.5s ease-in-out infinite alternate;
    }

    .authorized-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 25px rgba(0, 113, 227, 0.9);
    }

    .badge-glow {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(0, 113, 227, 0.3), rgba(0, 113, 227, 0.1), rgba(0, 113, 227, 0.3));
        border-radius: 30px;
        z-index: -1;
        animation: glowPulse 2.5s ease-in-out infinite alternate;
    }

    .badge-text {
        font-size: 14px;
        font-weight: 600;
        color: #1d1d1f;
        letter-spacing: 0.5px;
    }

    @keyframes neonPulse {
        0% {
            box-shadow: 0 0 10px rgba(0, 113, 227, 0.5);
        }

        100% {
            box-shadow: 0 0 20px rgba(0, 113, 227, 0.9),
                0 0 30px rgba(0, 113, 227, 0.6);
        }
    }

    @keyframes glowPulse {
        0% {
            opacity: 0.3;
        }

        100% {
            opacity: 0.7;
        }
    }

    .hero-title {
        font-size: clamp(2.5rem, 5vw, 4.5rem);
        font-weight: 400;
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }

    .hero-title-line {
        display: block;
    }

    .hero-title-bold {
        font-weight: 600;
        color: #fff;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        margin-bottom: 2.5rem;
        opacity: 0.9;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .hero-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.875rem 1.5rem;
        border-radius: 980px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #0071e3;
        color: #fff;
    }

    .btn-primary:hover {
        background: #0077ed;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: transparent;
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .btn-secondary:hover {
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.3));
        transform: translateY(-2px);
    }

    .btn-dark {
        background: #1d1d1f;
        color: #fff;
    }

    .btn-dark:hover {
        background: #2c2c2e;
        transform: translateY(-2px);
    }

    .scroll-indicator {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }

    .scroll-mouse {
        width: 24px;
        height: 40px;
        border: 2px solid #fff;
        border-radius: 12px;
        position: relative;
    }

    .scroll-wheel {
        width: 4px;
        height: 8px;
        background: #fff;
        border-radius: 2px;
        position: absolute;
        top: 8px;
        left: 50%;
        transform: translateX(-50%);
        animation: scroll 2s infinite;
    }

    .scroll-text {
        font-size: 14px;
        color: #fff;
        opacity: 0.8;
    }

    @keyframes scroll {
        0% {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        100% {
            opacity: 0;
            transform: translateX(-50%) translateY(16px);
        }
    }

    /* Sections */
    section {
        padding: 5rem 0;
    }

    .section-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-title {
        font-size: 2.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #1d1d1f;
    }

    .section-subtitle {
        font-size: 1.125rem;
        color: #86868b;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Categories */
    .apple-categories {
        background: #f5f5f7;
    }

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .category-item {
        text-align: center;
        padding: 2rem;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
    }

    .category-item:hover {
        transform: translateY(-5px);
    }

    .category-image {
        margin-bottom: 1rem;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .category-image img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
    }

    .category-item h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #1d1d1f;
    }

    .category-link {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        color: #0071e3;
        text-decoration: none;
        font-weight: 500;
    }

    .category-link:hover {
        text-decoration: underline;
    }

    /* Products Grid - Enhanced UI */
    .featured-products {
        background: #fff;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .product-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    }

    .product-image {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.05);
    }

    .product-badges {
        position: absolute;
        top: 12px;
        right: 12px;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .badge {
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-new {
        background: #0071e3;
        color: #fff;
    }

    .badge-sale {
        background: #ff3b30;
        color: #fff;
    }

    .product-actions {
        position: absolute;
        bottom: -50px;
        left: 0;
        right: 0;
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.9);
        transition: bottom 0.3s ease;
    }

    .product-card:hover .product-actions {
        bottom: 0;
    }

    .action-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 1px solid #e5e5e7;
        color: #1d1d1f;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .action-btn:hover {
        background: #0071e3;
        color: #fff;
        border-color: #0071e3;
    }

    .product-info {
        padding: 1.5rem;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }

    .stars {
        display: flex;
        align-items: center;
        gap: 0.1rem;
        color: #ff9500;
    }

    .reviews {
        font-size: 0.875rem;
        color: #86868b;
    }

    .product-name {
        font-size: 1.125rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #1d1d1f;
    }

    .product-price {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .current-price {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1d1d1f;
    }

    .original-price {
        font-size: 0.875rem;
        color: #86868b;
        text-decoration: line-through;
    }

    .product-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .btn-outline {
        display: inline-block;
        padding: 0.5rem 1rem;
        border: 1px solid #1d1d1f;
        border-radius: 980px;
        color: #1d1d1f;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-outline:hover {
        background: #1d1d1f;
        color: #fff;
    }

    .btn-cart {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #0071e3;
        color: #fff;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-cart:hover {
        background: #0077ed;
        transform: scale(1.1);
    }

    .section-cta {
        text-align: center;
    }

    /* Services */
    .apple-services {
        background: #f5f5f7;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }

    .service-item {
        text-align: center;
        padding: 2rem;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
    }

    .service-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .service-icon {
        margin-bottom: 1rem;
        display: flex;
        justify-content: center;
        transition: transform 0.3s ease;
    }

    .service-item:hover .service-icon {
        transform: scale(1.1);
    }

    .service-item h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #1d1d1f;
    }

    .service-item p {
        color: #86868b;
        line-height: 1.6;
    }

    /* Newsletter */
    .newsletter {
        background: #1d1d1f;
        color: #fff;
    }

    .newsletter-content {
        max-width: 600px;
        margin: 0 auto;
        text-align: center;
    }

    .newsletter-title {
        font-size: 2.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .newsletter-subtitle {
        font-size: 1.125rem;
        color: #86868b;
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .newsletter-form {
        margin-bottom: 1rem;
    }

    .form-group {
        display: flex;
        max-width: 400px;
        margin: 0 auto;
    }

    .form-group input {
        flex: 1;
        padding: 0.875rem 1rem;
        border: none;
        border-radius: 980px 0 0 980px;
        font-size: 1rem;
    }

    .form-group button {
        border-radius: 0 980px 980px 0;
        white-space: nowrap;
    }

    .newsletter-privacy {
        font-size: 0.875rem;
        color: #86868b;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-actions {
            flex-direction: column;
            align-items: center;
        }

        .categories-grid,
        .products-grid,
        .services-grid {
            grid-template-columns: 1fr;
        }

        .form-group {
            flex-direction: column;
            gap: 1rem;
        }

        .form-group input,
        .form-group button {
            border-radius: 980px;
            width: 100%;
        }

        .product-actions {
            bottom: 0;
            opacity: 1;
        }

        .product-footer {
            flex-direction: column;
            gap: 1rem;
        }

        .btn-outline,
        .btn-cart {
            width: 100%;
            justify-content: center;
        }

        .authorized-badge {
            padding: 10px 16px;
        }

        .badge-text {
            font-size: 12px;
        }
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
    .btn-cart:disabled {
        background: #86868b;
        cursor: not-allowed;
    }

    .btn-cart:disabled:hover {
        background: #86868b;
        transform: none;
    }

    /* Toast notifications */
    .toast-notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        background: #1d1d1f;
        color: white;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.3s ease;
        z-index: 1000;
        max-width: 350px;
        cursor: pointer;
    }

    .toast-notification.show {
        transform: translateY(0);
        opacity: 1;
    }

    .toast-notification i {
        font-size: 18px;
        flex-shrink: 0;
    }

    #cartToast i {
        color: #34c759;
    }

    #authToast i {
        color: #ffcc00;
    }

    #duplicateToast i {
        color: #007aff;
    }

    #stockToast i {
        color: #ff9500;
    }

    /* Loading state for buttons */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }

    .btn-loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin: -8px 0 0 -8px;
        border: 2px solid transparent;
        border-top-color: currentColor;
        border-radius: 50%;
        animation: button-spinner 0.8s linear infinite;
    }

    @keyframes button-spinner {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }
</style>

<!-- Add this script section to your page -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        // Add to cart functionality
        $('.add-to-cart-btn').click(function(e) {
            e.preventDefault();
            e.stopPropagation();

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
            // Check if product is already in cart
            $.ajax({
                type: 'GET',
                url: '{{ route("ajax#checkCart") }}',
                data: {
                    'userId': '{{ Auth::id() }}',
                    'pizzaId': productId
                },
                success: function(response) {
                    if (response.exists) {
                        // Product already in cart
                        showDuplicateToast('Product is already in your cart');
                    } else {
                        // Product not in cart - proceed with adding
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
                    }
                },
                error: function() {
                    showCartToast('Error checking cart status');
                }
            });
            @else
            // User is not logged in - show auth message
            showAuthToast('Please login to add items to cart');

            // Redirect to login page after a delay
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

        // Toast notification functions
        function showCartToast(message) {
            $('#cartToastMessage').text(message);
            $('#cartToast').addClass('show');
            setTimeout(() => $('#cartToast').removeClass('show'), 3000);
        }

        function showAuthToast(message) {
            $('#authToastMessage').text(message);
            $('#authToast').addClass('show');
            setTimeout(() => $('#authToast').removeClass('show'), 3000);
        }

        function showDuplicateToast(message) {
            $('#duplicateToastMessage').text(message);
            $('#duplicateToast').addClass('show');
            setTimeout(() => $('#duplicateToast').removeClass('show'), 3000);
        }

        function showStockToast(message) {
            $('#stockToastMessage').text(message);
            $('#stockToast').addClass('show');
            setTimeout(() => $('#stockToast').removeClass('show'), 3000);
        }

        // Close toasts on click
        $('.toast-notification').click(function() {
            $(this).removeClass('show');
        });

        // Cart link click handler for non-logged in users
        $('#cartLink').click(function(e) {
            @if(!Auth::check())
            e.preventDefault();
            showAuthToast('Please login to view your cart');

            // Redirect to login page after a delay
            @endif
        });

        // Order Now link click handler for non-logged in users
        $('#orderNowLink').click(function(e) {
            @if(!Auth::check())
            e.preventDefault();
            showAuthToast('Please login to place an order');

            // Redirect to login page after a delay
            setTimeout(function() {
                window.location.href = '{{ route("auth#loginPage") }}';
            }, 2000);
            @endif
        });
    });
</script>
@endsection