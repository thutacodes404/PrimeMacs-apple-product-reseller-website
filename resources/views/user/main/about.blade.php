@extends('user.layouts.master')

@section('title', 'About Us - Apple Authorized Reseller')

@section('content')

    <style>
        /* Minimal Hero Section */
        .minimal-hero {
            padding: 180px 0 100px;
            background: #f5f5f7;
            position: relative;
            overflow: hidden;
        }
        
        .hero-content {
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: clamp(42px, 6vw, 72px);
            font-weight: 600;
            line-height: 1.1;
            margin-bottom: 24px;
            color: #1d1d1f;
            letter-spacing: -0.02em;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #1d1d1f 0%, #424245 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-subtitle {
            font-size: 21px;
            line-height: 1.47059;
            color: #86868b;
            margin-bottom: 60px;
            font-weight: 400;
        }
        
        /* Mouse Scroll Indicator */
        .mouse-scroll {
            display: flex;
            justify-content: center;
            margin-top: 60px;
        }
        
        .mouse {
            width: 30px;
            height: 50px;
            border: 2px solid #1d1d1f;
            border-radius: 15px;
            position: relative;
            overflow: hidden;
        }
        
        .mouse-wheel {
            width: 4px;
            height: 10px;
            background: #1d1d1f;
            border-radius: 2px;
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            animation: scroll-wheel 2s infinite;
        }
        
        @keyframes scroll-wheel {
            0% {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
            100% {
                opacity: 0;
                transform: translateX(-50%) translateY(20px);
            }
        }
        
        /* Section Styles */
        .section-header {
            margin-bottom: 60px;
        }
        
        .section-header.center {
            text-align: center;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .section-label {
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #86868b;
            margin-bottom: 16px;
            display: block;
        }
        
        .section-title {
            font-size: clamp(32px, 5vw, 42px);
            font-weight: 600;
            line-height: 1.2;
            color: #1d1d1f;
            letter-spacing: -0.015em;
        }
        
        /* Philosophy Section */
        .philosophy-section {
            padding: 100px 0;
            background: #fff;
        }
        
        .philosophy-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
        }
        
        .philosophy-item {
            padding: 30px 0;
            border-bottom: 1px solid #f0f0f0;
            transition: border-color 0.3s ease;
        }
        
        .philosophy-item:hover {
            border-color: #1d1d1f;
        }
        
        .philosophy-number {
            font-size: 14px;
            color: #86868b;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .philosophy-item h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #1d1d1f;
        }
        
        .philosophy-item p {
            font-size: 17px;
            line-height: 1.47059;
            color: #86868b;
        }
        
        /* Full-width Image */
        .fullwidth-image {
            padding: 0;
        }
        
        .image-container {
            width: 100%;
            height: 70vh;
            overflow: hidden;
        }
        
        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Story Section */
        .story-section {
            padding: 100px 0;
            background: #f5f5f7;
        }
        
        .story-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 80px;
            align-items: start;
        }
        
        .story-text p {
            font-size: 17px;
            line-height: 1.47059;
            color: #515154;
            margin-bottom: 24px;
        }
        
        .story-stats {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat-number {
            font-size: clamp(40px, 5vw, 56px);
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }
        
        .stat-label {
            font-size: 14px;
            color: #86868b;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        
        /* Team Section */
        .team-section {
            padding: 100px 0;
            background: #fff;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 40px;
        }
        
        .team-member {
            text-align: center;
        }
        
        .member-image {
            position: relative;
            width: 200px;
            height: 200px;
            margin: 0 auto 24px;
            border-radius: 50%;
            overflow: hidden;
        }
        
        .member-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s ease;
        }
        
        .member-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .member-image:hover .member-overlay {
            opacity: 1;
        }
        
        .member-image:hover img {
            transform: scale(1.1);
        }
        
        .social-links {
            display: flex;
            gap: 16px;
        }
        
        .social-links a {
            width: 40px;
            height: 40px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1d1d1f;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: #0071e3;
            color: #fff;
        }
        
        .team-member h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1d1d1f;
        }
        
        .team-member p {
            font-size: 14px;
            color: #86868b;
        }
        
        /* CTA Section */
        .cta-section {
            padding: 100px 0;
            background: #1d1d1f;
            color: #fff;
        }
        
        .cta-content {
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }
        
        .cta-content h2 {
            font-size: clamp(32px, 5vw, 42px);
            font-weight: 600;
            margin-bottom: 20px;
            letter-spacing: -0.015em;
        }
        
        .cta-content p {
            font-size: 21px;
            line-height: 1.47059;
            color: #86868b;
            margin-bottom: 40px;
        }
        
        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 32px;
            background: #0071e3;
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            border-radius: 980px;
            transition: all 0.3s ease;
        }
        
        .cta-button:hover {
            background: #0077ed;
            transform: translateY(-2px);
        }
        
        /* Authorized Badge */
        .authorized-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #f5f5f7;
            border-radius: 20px;
            margin-bottom: 24px;
        }
        
        .badge-text {
            font-size: 14px;
            font-weight: 500;
            color: #1d1d1f;
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .story-content {
                grid-template-columns: 1fr;
                gap: 60px;
            }
            
            .story-stats {
                flex-direction: row;
                justify-content: space-around;
            }
        }
        
        @media (max-width: 768px) {
            .minimal-hero {
                padding: 140px 0 80px;
            }
            
            .philosophy-grid,
            .team-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .image-container {
                height: 50vh;
            }
            
            .story-stats {
                flex-direction: column;
                gap: 30px;
            }
            
            .member-image {
                width: 160px;
                height: 160px;
            }
        }
        
        @media (max-width: 480px) {
            .hero-title {
                font-size: clamp(36px, 8vw, 42px);
            }
            
            .philosophy-item {
                padding: 20px 0;
            }
        }
    </style>


    <!-- Minimal Hero Section -->
    <section class="minimal-hero">
        <div class="container">
            <div class="hero-content">
                <div class="authorized-badge">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM8 15L3 10L4.41 8.59L8 12.17L15.59 4.58L17 6L8 15Z" fill="#0071E3"/>
                    </svg>
                    <span class="badge-text">Apple Authorized Reseller</span>
                </div>
                <h1 class="hero-title">Experience the <span class="gradient-text">Apple Ecosystem</span></h1>
                <p class="hero-subtitle">
                    As an Apple Authorized Reseller, we bring you genuine Apple products with expert advice, certified support, and the full Apple experience.
                </p>
                <div class="mouse-scroll">
                    <div class="mouse">
                        <div class="mouse-wheel"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Philosophy Section -->
    <section class="philosophy-section">
        <div class="container">
            <div class="section-header center">
                <div class="section-label">OUR COMMITMENT</div>
                <h2 class="section-title">Why choose an Apple Authorized Reseller</h2>
            </div>
            
            <div class="philosophy-grid">
                <div class="philosophy-item">
                    <div class="philosophy-number">01</div>
                    <h3>Genuine Apple Products</h3>
                    <p>Every product we sell is 100% authentic, sourced directly from Apple, with full manufacturer warranty and support.</p>
                </div>
                <div class="philosophy-item">
                    <div class="philosophy-number">02</div>
                    <h3>Expert Guidance</h3>
                    <p>Our Apple-certified specialists provide knowledgeable advice to help you choose the perfect Apple products for your needs.</p>
                </div>
                <div class="philosophy-item">
                    <div class="philosophy-number">03</div>
                    <h3>Certified Support</h3>
                    <p>Get technical support, repairs, and service from Apple-certified technicians using genuine Apple parts.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Full-width Image -->
    <section class="fullwidth-image">
        <div class="image-container">
            <img src="https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Apple Store Experience">
        </div>
    </section>

    <!-- Story Section -->
    <section class="story-section">
        <div class="container">
            <div class="story-content">
                <div class="story-text">
                    <div class="section-label">OUR STORY</div>
                    <h2 class="section-title">Bringing Apple to our community</h2>
                    <p>Founded in 2010, we became an Apple Authorized Reseller to bring the magic of Apple products to our community. Our journey began with a simple belief: everyone deserves access to technology that empowers creativity and simplifies life.</p>
                    <p>Over the years, we've grown to become the premier destination for Apple products in our region, maintaining Apple's high standards while providing personalized service that big-box retailers can't match. Our team undergoes continuous training at Apple to ensure we deliver the authentic Apple experience.</p>
                </div>
                <div class="story-stats">
                    <div class="stat">
                        <div class="stat-number" data-count="13">0</div>
                        <div class="stat-label">Years serving customers</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number" data-count="25000">0</div>
                        <div class="stat-label">Apple devices sold</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number" data-count="98">0</div>
                        <div class="stat-label">Customer satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="section-header center">
                <div class="section-label">OUR TEAM</div>
                <h2 class="section-title">Apple-certified experts</h2>
            </div>
            
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" alt="James Wilson">
                        <div class="member-overlay">
                            <div class="social-links">
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                    <h3>James Wilson</h3>
                    <p>Store Manager</p>
                    <p class="certification">Apple Certified</p>
                </div>
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" alt="Sophia Martinez">
                        <div class="member-overlay">
                            <div class="social-links">
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                    <h3>Sophia Martinez</h3>
                    <p>Creative Pro</p>
                    <p class="certification">Apple Certified</p>
                </div>
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" alt="Michael Johnson">
                        <div class="member-overlay">
                            <div class="social-links">
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                    <h3>Michael Johnson</h3>
                    <p>Technical Specialist</p>
                    <p class="certification">Apple Certified</p>
                </div>
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=761&q=80" alt="Emma Thompson">
                        <div class="member-overlay">
                            <div class="social-links">
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                    <h3>Emma Thompson</h3>
                    <p>Business Specialist</p>
                    <p class="certification">Apple Certified</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Experience the Apple difference</h2>
                <p>Visit our store to explore the latest Apple products and get expert advice from our certified team.</p>
                <a href="{{route('user#products')}}" class="cta-button">
                    <span>Shop Apple Products</span>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.75 12H20.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13.5 5.25L20.25 12L13.5 18.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>


    <script>
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            this.classList.toggle('active');
            document.getElementById('nav').classList.toggle('active');
        });

        // Number counting animation
        document.addEventListener('DOMContentLoaded', function() {
            const statNumbers = document.querySelectorAll('.stat-number');
            
            statNumbers.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-count'));
                const duration = 2000; // 2 seconds
                const steps = 60;
                const stepValue = target / steps;
                let current = 0;
                let step = 0;
                
                const timer = setInterval(() => {
                    current += stepValue;
                    step++;
                    
                    if (step >= steps) {
                        stat.textContent = target;
                        clearInterval(timer);
                    } else {
                        if (target > 1000) {
                            // Format larger numbers with commas
                            stat.textContent = Math.round(current).toLocaleString();
                        } else {
                            stat.textContent = Math.round(current);
                        }
                    }
                }, duration / steps);
            });
        });
    </script>
@endsection