<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail Page</title>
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
        h2, h3, h4 {
            font-weight: 600;
            color: #1a1a1a;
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
            position: relative;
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
            max-height: 120px; /* Approximately 5 lines */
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
        }
        
        .qty-btn {
            width: 40px;
            height: 40px;
            background: #f0f0f0;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .qty-btn:hover {
            background: #e0e0e0;
        }
        
        .qty-input {
            width: 60px;
            height: 40px;
            text-align: center;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin: 0 10px;
            font-size: 16px;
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
            
            .product-image {
                height: 300px;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .product-description.collapsed {
                max-height: 100px;
            }
            
            .product-gallery.fixed {
                position: relative !important;
                width: 100% !important;
                top: 0 !important;
                margin-bottom: 20px;
            }
            
            .additional-images {
                margin-top: 20px !important;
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
            width: 100%;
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
        
        /* Additional images section */
        .additional-images {
            margin-top: 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        
        .additional-image {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .additional-image:hover {
            transform: scale(1.05);
        }
        
        /* Fixed gallery styles */
        .product-gallery.fixed {
            position: fixed;
            width: calc((100% - 1200px) / 2 + 300px); /* Match container width */
            top: 100px;
            z-index: 100;
            max-width: 400px;
            transition: all 0.3s ease;
        }
        
        /* Spacer to prevent content jump when gallery becomes fixed */
        .gallery-spacer {
            display: none;
            height: 0;
        }
        
        .gallery-spacer.visible {
            display: block;
            height: 450px; /* Height of gallery + additional images */
        }
    </style>
</head>
<body>
<div class="topbr">
    <div class="container">
    <!-- Breadcrumb -->
    <a href="#" class="back-link">
        <i class="fas fa-arrow-left"></i>
        <span style="margin-left: 10px;">Back to Products</span>
    </a>
    
    <!-- Product Detail Section -->
    <div class="product-section">
        <div class="product-gallery" id="productGallery">
            <!-- Gallery content will be added by JavaScript -->
        </div>
        
        <!-- Spacer to prevent content jump -->
        <div class="gallery-spacer" id="gallerySpacer"></div>
        
        <div class="product-info">
            <h2 class="product-title">Premium Wooden Dining Table</h2>
            <input type="hidden" value="123" id="pizzaId">
            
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
                <small class="text-muted">Interest: 256</small>
            </div>
            
            <div class="product-price">$899.99</div>
            
            <div class="description-container">
                <p class="product-description collapsed" id="productDescription">
                    This exquisite dining table is crafted from solid oak wood, providing both durability and timeless elegance to your dining space. The table features a beautiful natural wood grain pattern that adds warmth and character to any room. With its sturdy construction and expert craftsmanship, this table is built to last for generations.
                    <br><br>
                    The spacious tabletop provides ample room for family gatherings and dinner parties, comfortably seating up to 8 people. The smooth surface is finished with a protective coating that resists stains, scratches, and heat, ensuring your table remains beautiful even with daily use.
                    <br><br>
                    The table's legs are thoughtfully designed with a tapered profile, creating a visually appealing silhouette while maintaining stability. This design choice allows for easy seating without obstructions, making mealtime more comfortable for everyone.
                    <br><br>
                    Measuring 72 inches long, 38 inches wide, and 30 inches high, this table fits perfectly in most dining spaces. The neutral tone of the oak wood complements various interior styles, from traditional to contemporary, making it a versatile addition to your home.
                    <br><br>
                    Each table is meticulously sanded and finished by hand, ensuring the highest quality result. The natural variations in the wood grain mean that each piece is unique, adding to its charm and character.
                    <br><br>
                    Assembly is straightforward with clear instructions and all necessary hardware included. With proper care, this dining table will remain a centerpiece of your home for years to come, creating a warm and inviting atmosphere for meals, conversations, and cherished memories.
                </p>
                <button class="read-more-btn" id="readMoreBtn" style="display: none;">
                    <span>Read More</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
            
            <div class="quantity-controls"> 
                <button type="button" class="add-to-cart" id="addCartBtn" data-product-id="123">
                    <i class="fas fa-shopping-cart"></i> Add To Cart
                </button>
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
        <!-- Related products will be added by JavaScript -->
    </div>
    
    <div class="view-all">
        <a href="#" class="view-all-btn">View All Products</a>
    </div>
</div>
</div>

<!-- Toast notification -->
<div class="toast" id="toast"></div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

<script>
    // Generate sample product images
    function generateProductGallery() {
        const gallery = document.getElementById('productGallery');
        const images = [
            'https://images.unsplash.com/photo-1538688525198-9b88f6f53126?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1505843490537-8de44d869c18?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80'
        ];
        
        if (images.length > 1) {
            // Create carousel for multiple images
            let carouselHTML = `
                <div class="carousel-container">
                    <div class="carousel-slides">
            `;
            
            images.forEach((image, index) => {
                carouselHTML += `
                    <div class="carousel-slide ${index === 0 ? 'active' : ''}">
                        <img src="${image}" alt="Product Image ${index + 1}" class="carousel-image">
                    </div>
                `;
            });
            
            carouselHTML += `
                    </div>
                    <button class="carousel-btn carousel-prev">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="carousel-btn carousel-next">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="carousel-indicators">
            `;
            
            images.forEach((image, index) => {
                carouselHTML += `<button class="indicator ${index === 0 ? 'active' : ''}" data-slide-to="${index}"></button>`;
            });
            
            carouselHTML += `
                    </div>
                </div>
            `;
            
            gallery.innerHTML = carouselHTML;
            
            // Add additional images below the carousel
            if (images.length > 1) {
                let additionalHTML = `<div class="additional-images">`;
                
                // Show all images as thumbnails
                images.forEach((image, index) => {
                    additionalHTML += `<img src="${image}" alt="Thumbnail ${index + 1}" class="additional-image" data-index="${index}">`;
                });
                
                additionalHTML += `</div>`;
                gallery.innerHTML += additionalHTML;
            }
        } else if (images.length === 1) {
            // Single image display
            gallery.innerHTML = `<img src="${images[0]}" alt="Product Image" class="product-image">`;
        } else {
            // No image available
            gallery.innerHTML = `
                <div class="product-image" style="background: #f5f5f5; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-image" style="color: #999; font-size: 3rem;"></i>
                </div>
            `;
        }
    }
    
    // Generate sample related products
    function generateRelatedProducts() {
        const productsGrid = document.querySelector('.products-grid');
        const products = [
            {
                name: 'Modern Dining Chair',
                price: '$199.99',
                image: 'https://images.unsplash.com/photo-1592078615290-033ee584e267?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80'
            },
            {
                name: 'Wooden Coffee Table',
                price: '$349.99',
                image: 'https://images.unsplash.com/photo-1539990095344-cf9d5e9c29b8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80'
            },
            {
                name: 'Bookshelf Storage Unit',
                price: '$459.99',
                image: 'https://images.unsplash.com/photo-1594026112284-02bb6f3352fe?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80'
            },
            {
                name: 'Leather Sofa',
                price: '$1299.99',
                image: 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80'
            }
        ];
        
        let productsHTML = '';
        
        products.forEach(product => {
            productsHTML += `
                <div class="product-card">
                    <div class="product-img-container">
                        <img src="${product.image}" class="product-img-fixed" alt="${product.name}">
                    </div>
                    <div class="product-card-details">
                        <a href="#" class="product-card-name">${product.name}</a>
                        <div class="product-card-price">${product.price}</div>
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
            `;
        });
        
        productsGrid.innerHTML = productsHTML;
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Generate content
        generateProductGallery();
        generateRelatedProducts();
        
        // Initialize carousel if multiple images exist
        const carouselSlides = document.querySelector('.carousel-slides');
        if (carouselSlides) {
            const slides = document.querySelectorAll('.carousel-slide');
            const indicators = document.querySelectorAll('.indicator');
            const prevBtn = document.querySelector('.carousel-prev');
            const nextBtn = document.querySelector('.carousel-next');
            const additionalImages = document.querySelectorAll('.additional-image');
            
            let currentSlide = 0;
            
            function showSlide(index) {
                // Hide all slides
                slides.forEach(slide => slide.classList.remove('active'));
                indicators.forEach(indicator => indicator.classList.remove('active'));
                
                // Show the selected slide
                slides[index].classList.add('active');
                indicators[index].classList.add('active');
                
                currentSlide = index;
            }
            
            // Next slide
            nextBtn.addEventListener('click', function() {
                let nextIndex = (currentSlide + 1) % slides.length;
                showSlide(nextIndex);
            });
            
            // Previous slide
            prevBtn.addEventListener('click', function() {
                let prevIndex = (currentSlide - 1 + slides.length) % slides.length;
                showSlide(prevIndex);
            });
            
            // Indicator clicks
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', function() {
                    showSlide(index);
                });
            });
            
            // Additional image clicks
            additionalImages.forEach(image => {
                image.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    showSlide(index);
                });
            });
            
            // Auto-advance slides (optional)
            setInterval(() => {
                let nextIndex = (currentSlide + 1) % slides.length;
                showSlide(nextIndex);
            }, 5000);
        }
        
        // Read More/Less functionality
        const description = document.getElementById('productDescription');
        const readMoreBtn = document.getElementById('readMoreBtn');
        const productGallery = document.getElementById('productGallery');
        const gallerySpacer = document.getElementById('gallerySpacer');
        
        // Check if description needs truncation
        function checkDescriptionHeight() {
            // Reset to expanded state first to get actual height
            description.classList.remove('collapsed');
            
            if (description.scrollHeight > 120) { // More than 5 lines
                description.classList.add('collapsed');
                readMoreBtn.style.display = 'flex';
            } else {
                readMoreBtn.style.display = 'none';
            }
        }
        
        // Initial check
        checkDescriptionHeight();
        
        // Read more/less toggle
        readMoreBtn.addEventListener('click', function() {
            if (description.classList.contains('collapsed')) {
                description.classList.remove('collapsed');
                description.classList.add('expanded');
                readMoreBtn.innerHTML = '<span>Read Less</span> <i class="fas fa-chevron-up"></i>';
                
                // Make gallery fixed when expanded
                productGallery.classList.add('fixed');
                gallerySpacer.classList.add('visible');
            } else {
                description.classList.remove('expanded');
                description.classList.add('collapsed');
                readMoreBtn.innerHTML = '<span>Read More</span> <i class="fas fa-chevron-down"></i>';
                
                // Make gallery normal when collapsed
                productGallery.classList.remove('fixed');
                gallerySpacer.classList.remove('visible');
            }
        });
        
        // Handle scroll to make gallery fixed when description is expanded
        window.addEventListener('scroll', function() {
            if (description.classList.contains('expanded')) {
                const descriptionRect = description.getBoundingClientRect();
                const descriptionBottom = descriptionRect.bottom + window.scrollY;
                
                // If we've scrolled past the description, make gallery normal again
                if (window.scrollY + window.innerHeight >= descriptionBottom) {
                    productGallery.classList.remove('fixed');
                } else {
                    productGallery.classList.add('fixed');
                }
            }
        });
    });

    // jQuery for add to cart functionality
    $(document).ready(function(){
        $('#addCartBtn').click(function(e) {
            e.preventDefault();

            const productId = $(this).data('product-id');
            const quantity = 1; // Fixed quantity since there's no quantity input
            const button = $(this);

            // Disable button to prevent multiple clicks
            button.prop('disabled', true).addClass('btn-loading');

            // Simulate AJAX request
            setTimeout(function() {
                button.prop('disabled', false).removeClass('btn-loading');
                showToast('Product added to cart successfully!');
            }, 1000);
        });

        // Toast notification function
        function showToast(message) {
            const toast = $('#toast');
            toast.text(message).addClass('show');
            setTimeout(() => {
                toast.removeClass('show');
            }, 3000);
        }
    });
</script>
</body>
</html>