@extends('user.layouts.master')

@section('content')
<div class="container-fluid px-0">
    <!-- Minimal Hero Section -->
    <section class="minimal-hero contact-hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Get in <span class="gradient-text">Touch</span></h1>
                <div class="typing-container">
                    <span class="typed-text"></span>
                    <span class="cursor">&nbsp;</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Toast Notification -->
    <div class="toast-notification" id="toastNotification">
        <i class="fas fa-check-circle"></i>
        <span class="toast-message">Mail sent successfully</span>
    </div>

    <!-- Contact Form Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-form-container">
                <!-- Contact Form -->
                <div class="form-card">
                    <div class="form-header">
                        <div class="header-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 6C22 4.9 21.1 4 20 4H4C2.9 4 2 4.9 2 6V18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <h2>Send us a message</h2>
                        <p>We'll get back to you as soon as possible</p>
                    </div>

                    @if(Auth::check())
                    <form id="contactForm" action="{{route('user#contact')}}" method="post" class="contact-form">
                        @csrf

                        <!-- Hidden fields for name and email -->
                        <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                        <input type="hidden" name="email" value="{{ Auth::user()->email }}">

                        <!-- Display only fields for name and email -->
                        <div class="form-row">
                            <div class="form-group" style="max-width: 500px; margin: 20px auto;">
                                <label for="nameDisplay" style="font-size: 1rem; font-weight: 600; color: #333;">Your Name</label>
                                <div class="input-with-icon" style="position: relative; width: 100%;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                        style="position: absolute; top: 50%; left: 16px; transform: translateY(-50%); color: #6c757d;">
                                        <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <input type="text" id="nameDisplay" value="{{ Auth::user()->name }}" 
                                        placeholder="Enter your name" readonly
                                        style="padding: 12px 20px 12px 40px; width: 100%; border: 1px solid #ccc; border-radius: 8px; font-size: 1rem; color: #666; background-color: #f8f9fa; transition: border-color 0.3s ease; cursor: not-allowed;">
                                </div>
                            </div>

                            <div class="form-group" style="max-width: 500px; margin: 20px auto;">
                                <label for="emailDisplay" style="font-size: 1rem; font-weight: 600; color: #333;">Email Address</label>
                                <div class="input-with-icon" style="position: relative; width: 100%;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                        style="position: absolute; top: 50%; left: 16px; transform: translateY(-50%); color: #6c757d;">
                                        <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <input type="email" id="emailDisplay" value="{{ Auth::user()->email }}" 
                                        placeholder="your.email@example.com" readonly
                                        style="padding: 12px 20px 12px 40px; width: 100%; border: 1px solid #ccc; border-radius: 8px; font-size: 1rem; color: #666; background-color: #f8f9fa; transition: border-color 0.3s ease; cursor: not-allowed;">
                                </div>
                            </div>
                        </div>

                        <!-- Message Field -->
                        <div class="form-group" style="max-width: 500px; margin: 20px auto;">
                            <label for="message" style="font-size: 1rem; font-weight: 600; color: #333;">Your Message</label>
                            <div class="input-with-icon" style="position: relative; width: 100%;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                    style="position: absolute; top: 50%; left: 16px; transform: translateY(-50%); color: #6c757d;">
                                    <path d="M21 15C21 15.5304 20.7893 16.0391 20.4142 16.4142C20.0391 16.7893 19.5304 17 19 17H7L3 21V5C3 3.9 3.9 3 5 3H19C19.5304 3 20.0391 3.21071 20.4142 3.58579C20.7893 3.96086 21 4.46957 21 5V15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <textarea name="message" id="message" placeholder="How can we help you?" rows="5" required
                                    style="padding: 12px 20px 12px 40px; width: 100%; border: 1px solid #ccc; border-radius: 8px; font-size: 1rem; color: #333; background-color: #fff; resize: vertical; transition: border-color 0.3s ease;"></textarea>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-submit">
                            <button type="submit" class="submit-btn">
                                <span>Send Message</span>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M22 2L11 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M22 2L15 22L11 13L2 9L22 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                    </form>
                    @else
                    <!-- User not logged in message -->
                    <div class="alert alert-danger">
                        You need to be logged in to send a message. <a href="{{ route('auth#loginPage') }}">Login here</a>.
                    </div>
                    @endif
                </div>
            </div>

            <!-- Contact Info -->
            <div class="contact-info">
                <div class="info-item">
                    <div class="info-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22 16.92V19.92C22 20.52 21.53 20.99 20.94 21.02C20.56 21.04 20.18 20.99 19.83 20.88C17.7 20.18 15.68 19.06 13.89 17.61C12.33 16.36 11 14.77 10 13C9.06 11.35 8.24 9.42 7.64 7.33C7.47 6.73 7.63 6.08 8.06 5.64C8.68 5.02 9.55 4.88 10.31 5.17L13.26 6.29C13.75 6.5 14.13 6.88 14.33 7.35C14.54 7.82 14.55 8.36 14.37 8.84L13.45 11.2C13.3 11.59 13.42 12.03 13.74 12.3C14.06 12.57 14.52 12.62 14.9 12.43C15.96 11.88 17.15 11.57 18.37 11.54C18.89 11.52 19.38 11.76 19.68 12.18C19.98 12.6 20.05 13.14 19.88 13.62L18.96 16.08C18.76 16.6 18.88 17.19 19.27 17.58C19.83 18.15 20.61 18.26 21.3 17.94C21.72 17.75 22 17.36 22 16.92Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="info-content">
                        <h4>Phone</h4>
                        <p>+1 (555) 123-4567</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p>support@primemacs.com</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 22C12 22 4 16 4 10C4 5.58172 7.58172 2 12 2C16.4183 2 20 5.58172 20 10C20 16 12 22 12 22Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12 13C13.6569 13 15 11.6569 15 10C15 8.34315 13.6569 7 12 7C10.3431 7 9 8.34315 9 10C9 11.6569 10.3431 13 12 13Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="info-content">
                        <h4>Hours</h4>
                        <p>Mon-Fri: 9AM-5PM</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    /* Toast Notification Styles */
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

    /* Minimal Hero Section */
    .contact-hero {
        padding: 140px 0 80px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        text-align: center;
    }

    .hero-title {
        font-size: clamp(42px, 6vw, 64px);
        font-weight: 300;
        line-height: 1.1;
        margin-bottom: 24px;
        color: #1a1a1a;
        letter-spacing: -0.02em;
    }

    .gradient-text {
        background: linear-gradient(135deg, #1a1a1a 0%, #444 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Typing Animation */
    .typing-container {
        font-size: 20px;
        color: #666;
        min-height: 32px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .typed-text {
        font-weight: 400;
    }

    .cursor {
        display: inline-block;
        width: 3px;
        height: 1em;
        background: #1a1a1a;
        margin-left: 2px;
        animation: blink 1s infinite;
    }

    @keyframes blink {

        0%,
        50% {
            opacity: 1;
        }

        51%,
        100% {
            opacity: 0;
        }
    }

    /* Contact Section */
    .contact-section {
        padding: 80px 0;
        background: #fff;
    }

    .contact-form-container {
        max-width: 800px;
        margin: 0 auto;
    }

    /* Form Card */
    .form-card {
        background: #fff;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        margin-bottom: 40px;
    }

    .form-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .header-icon {
        width: 60px;
        height: 60px;
        background: #f8f9fa;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .header-icon svg {
        color: #1a1a1a;
    }

    .form-header h2 {
        font-size: 28px;
        font-weight: 400;
        margin-bottom: 8px;
        color: #1a1a1a;
    }

    .form-header p {
        color: #666;
        font-size: 16px;
    }

    /* Form Elements */
    .contact-form {
        max-width: 600px;
        margin: 0 auto;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #1a1a1a;
        font-size: 14px;
    }

    .input-with-icon {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-with-icon svg {
        position: absolute;
        left: 16px;
        color: #666;
        z-index: 1;
    }

    .input-with-icon input,
    .input-with-icon textarea {
        width: 100%;
        padding: 16px 16px 16px 48px;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #fff;
    }

    .input-with-icon input:focus,
    .input-with-icon textarea:focus {
        outline: none;
        border-color: #1a1a1a;
        box-shadow: 0 0 0 3px rgba(26, 26, 26, 0.1);
    }

    .textarea-input svg {
        align-self: flex-start;
        margin-top: 16px;
    }

    .input-with-icon textarea {
        resize: vertical;
        min-height: 120px;
    }

    /* Submit Button */
    .form-submit {
        text-align: center;
        margin-top: 32px;
    }

    .submit-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 16px 32px;
        background: #1a1a1a;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        background: #000;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    /* Contact Info */
    .contact-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 24px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 24px;
        background: #f8f9fa;
        border-radius: 12px;
        transition: transform 0.3s ease;
    }

    .info-item:hover {
        transform: translateY(-4px);
    }

    .info-icon {
        width: 48px;
        height: 48px;
        background: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .info-icon svg {
        color: #1a1a1a;
    }

    .info-content h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 4px;
        color: #1a1a1a;
    }

    .info-content p {
        color: #666;
        font-size: 14px;
        margin: 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .contact-hero {
            padding: 120px 0 60px;
        }

        .form-card {
            padding: 30px 24px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .contact-info {
            grid-template-columns: 1fr;
        }

        .info-item {
            flex-direction: column;
            text-align: center;
        }
        
        .toast-notification {
            bottom: 10px;
            right: 10px;
            left: 10px;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: clamp(32px, 8vw, 42px);
        }

        .typing-container {
            font-size: 16px;
        }
    }
</style>

<script>
    // Typing animation
    document.addEventListener('DOMContentLoaded', function() {
        const typedText = document.querySelector('.typed-text');
        const cursor = document.querySelector('.cursor');

        const texts = [
            "Let's start a conversation...",
            "We're here to help you...",
            "Your message matters to us...",
            "Ready to assist you..."
        ];

        let textIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typingSpeed = 100;
        let deleteSpeed = 50;
        let pauseTime = 2000;

        function type() {
            const currentText = texts[textIndex];

            if (isDeleting) {
                // Delete text
                typedText.textContent = currentText.substring(0, charIndex - 1);
                charIndex--;
                typingSpeed = deleteSpeed;
            } else {
                // Type text
                typedText.textContent = currentText.substring(0, charIndex + 1);
                charIndex++;
                typingSpeed = 100;
            }

            // Check if complete
            if (!isDeleting && charIndex === currentText.length) {
                isDeleting = true;
                typingSpeed = pauseTime;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                textIndex = (textIndex + 1) % texts.length;
                typingSpeed = 500;
            }

            setTimeout(type, typingSpeed);
        }

        // Start typing animation
        setTimeout(type, 1000);

        // Form submission handling
        const contactForm = document.getElementById('contactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Show loading state on button
                const submitBtn = this.querySelector('.submit-btn');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span>Sending...</span>';
                submitBtn.disabled = true;
                
                // Simulate form submission (replace with actual AJAX call)
                setTimeout(() => {
                    // Show success toast
                    showToast('Mail sent successfully');
                    
                    // Reset form
                    document.getElementById('message').value = '';
                    
                    // Restore button
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 1500);
            });
        }

        // Toast notification function
        function showToast(message) {
            const toast = document.getElementById('toastNotification');
            const toastMessage = toast.querySelector('.toast-message');
            
            toastMessage.textContent = message;
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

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
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', function() {
                this.classList.toggle('active');
                document.getElementById('nav').classList.toggle('active');
            });
        }
    });
</script>
@endsection