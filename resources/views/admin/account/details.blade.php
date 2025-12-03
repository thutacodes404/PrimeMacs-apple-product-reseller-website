@extends('admin.layouts.master')
@section('title','Account Information')
@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <!-- Success Alert -->
                @if (session('updateSuccess'))
                <div class="col-lg-4 offset-lg-8">
                    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>{{session('updateSuccess')}}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif

                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4 p-md-5">
                                <!-- Header -->
                                <div class="text-center mb-5">
                                    <h3 class="title-3 mb-0">Account Information</h3>
                                    <p class="text-muted">Your profile details and account information</p>
                                </div>

                                <div class="row align-items-center">
                                    <!-- Profile Image -->
                                    <div class="col-md-4 text-center mb-4 mb-md-0">
                                        <div class="position-relative d-inline-block">
                                            <div class="ratio ratio-1x1" style="width: 200px;">
                                                @if (Auth::user()->image == null)
                                                    @if (Auth::user()->gender == 'female')
                                                        <img src="{{asset('image/girl_default_user.jpg')}}" class="img-fluid rounded-4 object-fit-cover shadow">
                                                    @else
                                                        <img src="{{asset('image/default_user.png')}}" class="img-fluid rounded-4 object-fit-cover shadow">
                                                    @endif
                                                @else
                                                    <img src="{{asset('storage/'.Auth::user()->image)}}" class="img-fluid rounded-4 object-fit-cover shadow">
                                                @endif
                                            </div>
                                            <div class="position-absolute bottom-0 end-0 bg-primary rounded-circle p-2">
                                                <i class="fa-solid fa-user-check text-white"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- User Details -->
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3">
                                                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                                                        <i class="fa-regular fa-user text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-muted small mb-0">Full Name</p>
                                                        <h6 class="mb-0 fw-medium">{{Auth::user()->name}}</h6>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3">
                                                    <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3">
                                                        <i class="fa-solid fa-envelope text-success"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-muted small mb-0">Email Address</p>
                                                        <h6 class="mb-0 fw-medium">{{Auth::user()->email}}</h6>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3">
                                                    <div class="bg-info bg-opacity-10 p-3 rounded-3 me-3">
                                                        <i class="fa-solid fa-phone text-info"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-muted small mb-0">Phone Number</p>
                                                        <h6 class="mb-0 fw-medium">{{Auth::user()->phone ?? 'Not provided'}}</h6>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3">
                                                    <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3">
                                                        <i class="fa-solid fa-location-dot text-warning"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-muted small mb-0">Address</p>
                                                        <h6 class="mb-0 fw-medium">{{Auth::user()->address ?? 'Not provided'}}</h6>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3">
                                                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3">
                                                        <i class="fa-solid fa-venus-mars text-danger"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-muted small mb-0">Gender</p>
                                                        <h6 class="mb-0 fw-medium">{{ucfirst(Auth::user()->gender)}}</h6>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3">
                                                    <div class="bg-secondary bg-opacity-10 p-3 rounded-3 me-3">
                                                        <i class="fa-solid fa-calendar-days text-secondary"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-muted small mb-0">Member Since</p>
                                                        <h6 class="mb-0 fw-medium">{{Auth::user()-> created_at->timezone('Asia/Yangon')->format('F j, Y \\a\\t g:i A')}}</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Edit Button -->
                                        <div class="text-center mt-4 pt-3">
                                            <a href="{{route('admin#edit')}}" class="btn btn-primary rounded-pill px-4 py-2">
                                                <i class="fa-solid fa-pen-to-square me-2"></i>Edit Profile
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
    
    .bg-light {
        background-color: #f8f9fa !important;
        transition: all 0.2s ease;
    }
    
    .bg-light:hover {
        background-color: #e9ecef !important;
        transform: translateY(-1px);
    }
    
    .ratio {
        overflow: hidden;
    }
    
    .object-fit-cover {
        object-fit: cover;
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
    
    .rounded-3 {
        border-radius: 12px;
    }
    
    .rounded-4 {
        border-radius: 16px;
    }
    
    .rounded-pill {
        border-radius: 50px;
    }
</style>