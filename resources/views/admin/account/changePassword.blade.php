@extends('admin.layouts.master')
@section('title','Change Password')
@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-xl-5">
                        <!-- Page Header -->
                        <div class="text-center mb-5">
                            <h2 class="title-1 fw-light">Security Settings</h2>
                            <p class="text-muted">Update your account password</p>
                        </div>

                        <!-- Password Change Card -->
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4 p-md-5">
                                <!-- Header -->
                                <div class="text-center mb-4">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="fa-solid fa-lock text-primary fs-4"></i>
                                    </div>
                                    <h3 class="mb-0">Change Password</h3>
                                </div>

                                <!-- Success Messages -->
                                @if (session('changeSuccess'))
                                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                                    <i class="fa-solid fa-circle-check me-2"></i>{{session('changeSuccess')}}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                @endif

                                @if (session('notMatch'))
                                <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
                                    <i class="fa-solid fa-circle-exclamation me-2"></i>{{session('notMatch')}}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                @endif

                                <hr class="my-4">

                                <!-- Password Form -->
                                <form action="{{route('admin#changePassword')}}" method="post">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="form-label small text-muted mb-2">Current Password</label>
                                        <input name="oldPassword" type="password" 
                                               class="form-control form-control-lg @error('oldPassword') is-invalid @enderror" 
                                               placeholder="Enter your current password">
                                        @error('oldPassword')
                                        <div class="invalid-feedback">{{$message}}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label small text-muted mb-2">New Password</label>
                                        <input name="newPassword" type="password" 
                                               class="form-control form-control-lg @error('newPassword') is-invalid @enderror" 
                                               placeholder="Enter new password">
                                        @error('newPassword')
                                        <div class="invalid-feedback">{{$message}}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label small text-muted mb-2">Confirm New Password</label>
                                        <input name="confirmPassword" type="password" 
                                               class="form-control form-control-lg @error('confirmPassword') is-invalid @enderror" 
                                               placeholder="Confirm your new password">
                                        @error('confirmPassword')
                                        <div class="invalid-feedback">{{$message}}</div>
                                        @enderror
                                    </div>

                                    <div class="text-center mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg w-100 py-2 rounded-2">
                                            <i class="fa-solid fa-key me-2"></i>Change Password
                                        </button>
                                    </div>
                                </form>

                                <!-- Back Button -->
                                <div class="text-center mt-4">
                                    <a href="{{ URL::previous() }}" class="btn btn-outline-secondary rounded-pill">
                                        <i class="fa-solid fa-arrow-left me-2"></i>Back to Dashboard
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END MAIN CONTENT-->
@endsection

<style>
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
    
    .form-control {
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
        padding: 0.75rem 1rem;
    }
    
    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .btn-primary {
        background: #3b82f6;
        border: none;
        transition: all 0.2s ease;
    }
    
    .btn-primary:hover {
        background: #2563eb;
        transform: translateY(-1px);
    }
    
    .btn-outline-secondary {
        border-width: 1.5px;
        transition: all 0.2s ease;
    }
    
    .btn-outline-secondary:hover {
        transform: translateY(-1px);
    }
    
    .invalid-feedback {
        font-size: 0.85rem;
    }
    
    .alert {
        border: none;
        border-radius: 12px;
    }
    
    .rounded-3 {
        border-radius: 12px;
    }
    
    .rounded-2 {
        border-radius: 8px;
    }
</style>