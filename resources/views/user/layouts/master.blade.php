<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PrimeMacs - Modern E-commerce</title>
    <link rel="stylesheet" href="{{ asset('user/css/style.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* Additional styles for the dropdown */
        .user-dropdown {
            position: relative;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: none;
            background: transparent;
            color: inherit;
            cursor: pointer;
            transition: all 0.2s ease;
            border-radius: 50%;
        }

        .dropdown-toggle:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            width: 200px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 8px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1001;
            margin-top: 8px;
        }

        .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #1a1a1a;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #000000;
        }

        .dropdown-item i {
            width: 16px;
            text-align: center;
        }

        .dropdown-divider {
            height: 1px;
            background-color: #e5e5e5;
            margin: 8px 0;
        }

        /* Toast notification */
        .toast-notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #000;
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

        /* Mobile responsive for dropdown */
        @media (max-width: 768px) {
            .dropdown-menu {
                position: fixed;
                top: auto;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100%;
                border-radius: 16px 16px 0 0;
                transform: translateY(100%);
                margin-top: 0;
                z-index: 1002;
                /* Higher than backdrop */
            }

            .dropdown-menu.show {
                transform: translateY(0);
            }

            .dropdown-item {
                padding: 16px 20px;
                font-size: 16px;
            }

            /* Mobile nav styles */
            .nav {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: white;
                flex-direction: column;
                padding: 20px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                gap: 16px;
                z-index: 999;
                /* Lower than dropdown */
            }

            .nav.active {
                display: flex;
            }

            .mobile-menu-btn.active span:nth-child(1) {
                transform: rotate(45deg) translate(5px, 5px);
            }

            .mobile-menu-btn.active span:nth-child(2) {
                opacity: 0;
            }

            .mobile-menu-btn.active span:nth-child(3) {
                transform: rotate(-45deg) translate(7px, -6px);
            }
        }

        /* Backdrop for mobile dropdown */
        .dropdown-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            /* Higher than nav but lower than dropdown menu */
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        /* When dropdown is active */
        .dropdown-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
        }

        .form-control:focus {
            border-color: #000;
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.1);
        }

        .input-group-text {
            transition: background-color 0.3s ease;
        }

        .input-group:focus-within .input-group-text {
            background-color: #e9ecef;
        }

        .btn-dark {
            background: #000;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-dark:hover {
            background: #333;
            transform: translateY(-2px);
        }

        .rounded-4 {
            border-radius: 1rem !important;
        }

        .card-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Mobile menu button styles */
        .mobile-menu-btn {
            display: none;
            flex-direction: column;
            gap: 4px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
        }

        .mobile-menu-btn span {
            width: 20px;
            height: 2px;
            background-color: currentColor;
            transition: all 0.3s ease;
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: flex;
            }

            .nav {
                display: none;
            }
        }


        /* Login button styles */
        .login-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background-color: #000;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .login-btn:hover {
            background-color: #333;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>
    <!-- Toast Notification -->
    <div class="toast-notification" id="authToast">
        <i class="fas fa-exclamation-circle"></i>
        <span id="toastMessage">Please login to access this feature</span>
    </div>

    <!-- Header -->
    <header class="header" id="header">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <!-- <img src="{{ asset('image/PrimeMacs.png') }}" alt=""> -->
                    <h1>PrimeMacs</h1>
                </div>

                <nav class="nav" id="nav">
                    <a href="{{route('user#home')}}" class="nav-link text-dark">Home</a>
                    <a href="{{route('user#products')}}" class="nav-link text-dark">Products</a>
                    <a href="{{route('user#about')}}" class="nav-link text-dark">About</a>
                    <a href="{{ route('user#contactPage') }}" class="nav-link text-dark">Contact</a>

                    <!-- Only show Cart and History links when user is authenticated -->
                    @auth
                    <a href="{{ route('user#cartList') }}" class="nav-link text-dark">Cart</a>
                    <a href="{{ route('user#history') }}" class="nav-link text-dark">History</a>
                    @endauth
                </nav>
                <div class="nav-actions">
                    <!-- User dropdown -->
                    <!-- Conditional Login/Logout -->
                    @auth
                    <!-- User dropdown - shown when logged in -->
                    <div class="user-dropdown">
                        <button class="icon-btn dropdown-toggle" aria-label="Account" id="userDropdownBtn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </button>

                        <div class="dropdown-menu" id="userDropdown">
                            <a href="{{route('user#accountChangePage')}}" class="dropdown-item">
                                <i class="fa-regular fa-user"></i>
                                Profile
                            </a>
                            <a href="{{route('user#changePasswordPage')}}" class="dropdown-item">
                                <i class="fa-solid fa-lock"></i>
                                Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{route('logout')}}" method="POST" class="dropdown-item-form">
                                @csrf
                                <button type="submit" class="dropdown-item logout-btn">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <!-- Login button - shown when not logged in -->
                    <a href="{{ route('auth#loginPage') }}" class="login-btn">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Login
                    </a>
                    @endauth
                    <!-- End Conditional Login/Logout -->
                    <!-- End User dropdown -->

                    <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Backdrop for mobile dropdown -->
        <div class="dropdown-backdrop" id="dropdownBackdrop"></div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <!-- Footer content remains the same -->
        <footer class="footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-brand">
                        <h3 class="footer-logo">PrimeMacs</h3>
                        <p class="footer-description">
                            Discover luxury fashion and lifestyle products that define modern elegance.
                            Crafted with passion, designed for perfection.
                        </p>
                        <div class="social-links">
                            <a href="#" class="social-link" aria-label="Instagram">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg>
                            </a>
                            <a href="#" class="social-link" aria-label="Facebook">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                                </svg>
                            </a>
                            <a href="#" class="social-link" aria-label="Twitter">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                                </svg>
                            </a>
                            <a href="#" class="social-link" aria-label="YouTube">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path>
                                    <polygon points="9.75,15.02 15.5,11.75 9.75,8.48"></polygon>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="footer-links">
                        <div class="footer-section">
                            <h4 class="footer-section-title">Shop</h4>
                            <ul class="footer-list">
                                <li><a href="{{ route('user#products') }}" class="footer-link">All Products</a></li>
                                <li><a href="{{ route('user#products') }}?filter=new" class="footer-link">New Arrivals</a></li>
                                <li><a href="{{ route('user#products') }}?filter=sale" class="footer-link">Sale</a></li>
                                <li><a href="{{ route('user#products') }}" class="footer-link">Collections</a></li>
                            </ul>
                        </div>

                        <div class="footer-section">
                            <h4 class="footer-section-title">Support</h4>
                            <ul class="footer-list">
                                <li><a href="{{ route('user#contactPage') }}" class="footer-link">Contact Us</a></li>
                                <li><a href="{{ route('user#home') }}#faq" class="footer-link">FAQ</a></li>
                                <li><a href="{{ route('user#home') }}#shipping" class="footer-link">Shipping</a></li>
                                <li><a href="{{ route('user#home') }}#returns" class="footer-link">Returns</a></li>
                            </ul>
                        </div>

                        <div class="footer-section">
                            <h4 class="footer-section-title">Company</h4>
                            <ul class="footer-list">
                                <li><a href="{{ route('user#about') }}" class="footer-link">About Us</a></li>
                                <li><a href="{{ route('user#home') }}#careers" class="footer-link">Careers</a></li>
                                <li><a href="{{ route('user#home') }}#privacy" class="footer-link">Privacy Policy</a></li>
                                <li><a href="{{ route('user#home') }}#terms" class="footer-link">Terms of Service</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="footer-bottom">
                    <p class="footer-copyright">© 2025 PrimeMacs. All rights reserved.</p>
                    <div class="footer-legal">
                        <a href="{{ route('user#home') }}#terms" class="footer-legal-link">Terms of Service</a>
                        <a href="{{ route('user#home') }}#privacy" class="footer-legal-link">Privacy Policy</a>
                        <a href="{{ route('user#home') }}#cookies" class="footer-legal-link">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </footer>
    </footer>

 <script src=" https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js "></script>

    <script src="{{ asset('user/js/home.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Since we're now completely hiding the cart and history links for non-logged in users,
            // we don't need the click handlers for #cartLink and #historyLink anymore
            
            // Show toast notification function (if needed elsewhere)
            function showToast(message) {
                $('#toastMessage').text(message);
                $('#authToast').addClass('show');

                // Hide after 3 seconds
                setTimeout(function() {
                    $('#authToast').removeClass('show');
                }, 3000);
            }

            // Close toast on click
            $('#authToast').click(function() {
                $(this).removeClass('show');
            });
        });
    </script>
</body>

</html>