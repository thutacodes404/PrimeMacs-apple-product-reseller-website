@extends('user.layouts.master')

@section('content')
<div class="cont ">
    <div class="container mt-3 py-5">
    <div class="row justify-content-center">
        <!-- Back Button -->
        <div class="col-12 text-start mb-4">
            <a href="javascript:history.back()" class="btn-back">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
        </div>

        <!-- Heading Section -->
        <div class="col-12 mt-3 text-center mb-5">
            <h1 class="heading">Profile Settings</h1>
            <p class="subheading">Manage your account details and preferences</p>
        </div>

        <!-- Success Alert -->
        @if (session('updateSuccess'))
        <div class="col-lg-10">
            <div class="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('updateSuccess') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        @endif

        <div class="col-lg-10">
            <div class="card">
                <div class="card-body p-0">
                    <form action="{{ route('user#accountChange', Auth::user()->id) }}" method="POST" enctype="multipart/form-data">

                        <div class="row">
                            <!-- Left Sidebar - Profile Info -->
                            <div class="col-md-4 profile-info mb-4 mb-md-0">
                                <div class="text-center mb-4">
                                    @if (Auth::user()->image == null)
                                    @if (Auth::user()->gender == 'female')
                                    <img src="{{ asset('image/girl_default_user.jpg') }}" class="profile-img" alt="Profile">
                                    @else
                                    <img src="{{ asset('image/default_user.png') }}" class="profile-img" alt="Profile">
                                    @endif
                                    @else
                                    <img src="{{ asset('storage/user/' . Auth::user()->image) }}" class="profile-img" alt="Profile">
                                    @endif

                                    <div class="mb-3">
                                        <input type="file" hidden id="imageUpload" name="image" class="d-none" accept="image/*">
                                        @error('image')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
<br>
                                    <div class="mb-3">
                                        <label for="imageUpload" class="btn-upload mt-3">
                                            <i class="fas fa-camera me-2"></i>Change Photo
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Side - Form -->
                            <div class="col-md-8 form-section">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" placeholder="Enter your name">
                                        @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" placeholder="Enter your email">
                                        @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="tel" class="form-input @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', Auth::user()->phone) }}" placeholder="Enter your phone">
                                        @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="gender" class="form-label">Gender</label>
                                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                                            <option value="">Choose gender</option>
                                            <option value="male" @if(Auth::user()->gender == 'male') selected @endif>Male</option>
                                            <option value="female" @if(Auth::user()->gender == 'female') selected @endif>Female</option>
                                        </select>
                                        @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="address" class="form-label">Address</label>
                                        <textarea class="form-input @error('address') is-invalid @enderror" id="address" name="address" rows="3" placeholder="Enter your address">{{ old('address', Auth::user()->address) }}</textarea>
                                        @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
<!-- 
                                    <div class="col-md-6 mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <input type="text" class="form-input" id="role" value="{{ Auth::user()->role }}" disabled>
                                    </div> -->

                                    <div class="col-12 mt-4 pt-3 border-top">
                                        <button type="submit" class="btn-save">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<style>
    body {
        background-color: #f8f9fa;
    }


    .cont{
        margin-top: 100px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .btn-back {
        background-color: transparent;
        border: 1px solid #6c757d;
        padding: 10px 20px;
        border-radius: 30px;
        color: #6c757d;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-back:hover {
        background-color: #6c757d;
        color: white;
    }

    .heading {
        font-size: 2.5rem;
        font-weight: 300;

        margin-top: 1rem;
        margin-bottom: 1rem;
    }

    .subheading {
        font-size: 1.2rem;
        color: #6c757d;
    }

    .alert {
        background-color: #d4edda;
        border-color: #c3e6cb;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
    }

    .card {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        padding: 2rem;
    }

    .profile-info {
        background-color: #f8f9fa;
        padding: 2rem;
        text-align: center;
        border-radius: 12px;
    }

    .profile-img {
        border-radius: 50%;
        width: 120px;
        height: 120px;
        object-fit: cover;
        margin-bottom: 1rem;
    }

    .btn-upload {
        background-color: #000;
        color: white;
        padding: 6px 20px;
        border-radius: 20px;
        font-size: 0.9rem;
        cursor: pointer;
        display: inline-block;
    }

    .btn-upload:hover {
        background-color: #333;
    }

    .fw-bold {
        font-weight: 600;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 1rem;
        font-size: 1rem;
    }

    .form-input:focus {
        border-color: #000;
        outline: none;
        box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.1);
    }

    .form-select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    .btn-save {
        background-color: #000;
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
    }

    .btn-save:hover {
        background-color: #333;
    }

    .invalid-feedback {
        font-size: 0.875rem;
        color: red;
    }

    .badge {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
        background-color: #6c757d;
        color: white;
        border-radius: 15px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Image preview functionality
        const imageUpload = document.getElementById('imageUpload');
        if (imageUpload) {
            imageUpload.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        document.querySelector('.profile-img').src = event.target.result;
                    }
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
        }
    });
</script>

@endsection
