@extends('user.layouts.master')

@section('content')
<style>
    :root {
        --luxe-black: #000000;
        --luxe-white: #ffffff;
        --luxe-light: #f8f9fa;
        --luxe-border: #eaeaea;
        --luxe-text: #333333;
        --luxe-text-light: #777777;
        --luxe-accent: #ff6b6b;
        --luxe-success: #28a745;
    }

    .luxe-page {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: var(--luxe-text);
        background-color: var(--luxe-white);
        line-height: 1.6;
        padding: 2rem 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }

.luxe-container {
    max-width: 600px; /* increased from 500px */
    margin: 0 auto;
    padding: 0 1rem;
}

.luxe-card {
    background: var(--luxe-white);
    border: 1px solid var(--luxe-border);
    padding: 2.5rem;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
    width: 100%; /* Optional: ensures card uses full width of container */
}

    .luxe-header {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--luxe-border);
    }

    .luxe-header h3 {
        font-weight: 400;
        font-size: 1.8rem;
        letter-spacing: 1px;
        color: var(--luxe-black);
        margin: 0;
    }

    .luxe-alert {
        padding: 1rem;
        margin-bottom: 1.5rem;
        border: 1px solid transparent;
        border-radius: 0;
        display: flex;
        align-items: center;
    }

    .luxe-alert-info {
        color: #055160;
        background-color: #cff4fc;
        border-color: #b6effb;
    }

    .luxe-alert-success {
        color: #0f5132;
        background-color: #d1e7dd;
        border-color: #badbcc;
    }

    .luxe-form-group {
        margin-bottom: 1.5rem;
        position: relative;
    }

    .luxe-form-label {
        display: block;
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: var(--luxe-black);
    }

    .luxe-form-input {
        width: 100%;
        padding: 0.9rem 3rem 0.9rem 1rem;
        border: 1px solid var(--luxe-border);
        background: var(--luxe-white);
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .luxe-form-input:focus {
        outline: none;
        border-color: var(--luxe-black);
    }

    .luxe-form-input.is-invalid {
        border-color: var(--luxe-accent);
    }

    .luxe-invalid-feedback {
        display: block;
        margin-top: 0.5rem;
        color: var(--luxe-accent);
        font-size: 0.85rem;
    }

    .luxe-btn {
        display: block;
        width: 100%;
        padding: 1rem;
        background-color: var(--luxe-black);
        color: var(--luxe-white);
        border: 1px solid var(--luxe-black);
        font-weight: 500;
        text-align: center;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .luxe-btn:hover {
        background-color: var(--luxe-white);
        color: var(--luxe-black);
    }

    .luxe-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    /* Password toggle button */
    .password-toggle {
        position: absolute;
        right: 12px;
        top: 58px;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--luxe-text-light);
        cursor: pointer;
        padding: 0.25rem;
        transition: color 0.2s ease;
    }

    .password-toggle:hover {
        color: var(--luxe-black);
    }

    /* Animation for alerts */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .luxe-alert {
        animation: fadeIn 0.3s ease;
    }

    /* Responsive adjustments */
    @media (max-width: 576px) {
        .luxe-card {
            padding: 1.5rem;
        }
        
        .luxe-header h3 {
            font-size: 1.5rem;
        }
        
        .password-toggle {
            right: 10px;
            top: 36px;
        }
    }
</style>

<div class="luxe-page">
    <div class="luxe-container">
        <div class="luxe-card">
            <div class="luxe-header">
                <h3>Change Password</h3>
            </div>
            
            @if (session('changeSuccess'))
                <div class="luxe-alert luxe-alert-info">
                    <i class="fa-solid fa-thumbs-up me-2"></i>{{ session('changeSuccess') }}
                    <button type="button" class="ms-auto bg-transparent border-0" onclick="this.parentElement.style.display='none'">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            @endif
            
            @if (session('notMatch'))
                <div class="luxe-alert luxe-alert-success">
                    <i class="fa-solid fa-bug me-2"></i>{{ session('notMatch') }}
                    <button type="button" class="ms-auto bg-transparent border-0" onclick="this.parentElement.style.display='none'">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            @endif

            <form action="{{ route('user#changePassword') }}" method="post" novalidate="novalidate">
                @csrf
                <div class="luxe-form-group">
                    <label class="luxe-form-label">Old Password</label>
                    <input name="oldPassword" type="password" class="luxe-form-input @error('oldPassword') is-invalid @enderror" placeholder="Enter your current password" required id="oldPassword">
                    <button type="button" class="password-toggle" onclick="togglePassword('oldPassword', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    @error('oldPassword')
                        <div class="luxe-invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="luxe-form-group">
                    <label class="luxe-form-label">New Password</label>
                    <input name="newPassword" type="password" class="luxe-form-input @error('newPassword') is-invalid @enderror" placeholder="Enter your new password" required id="newPassword">
                    <button type="button" class="password-toggle" onclick="togglePassword('newPassword', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    @error('newPassword')
                        <div class="luxe-invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="luxe-form-group">
                    <label class="luxe-form-label">Confirm Password</label>
                    <input name="confirmPassword" type="password" class="luxe-form-input @error('confirmPassword') is-invalid @enderror" placeholder="Confirm your new password" required id="confirmPassword">
                    <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    @error('confirmPassword')
                        <div class="luxe-invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="luxe-btn">
                    <i class="fa-solid fa-key me-2"></i> Change Password
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
    // Toggle password visibility
    function togglePassword(inputId, button) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = button.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Add animation to form elements
        const formInputs = document.querySelectorAll('.luxe-form-input');
        formInputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });
        
        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.luxe-alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 300);
            }, 5000);
        });
    });
</script>
@endsection