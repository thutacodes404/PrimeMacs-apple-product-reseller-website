@extends('admin.layouts.master')
@section('title','Edit Profile')
@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4 p-md-5">
                                <div class="d-flex justify-content-start mb-4">
                                    <a href="{{ URL::previous() }}" class="btn btn-outline-secondary rounded-pill">
                                        <i class="fa-solid fa-arrow-left me-2"></i>Back
                                        </a>
                                </div>
                                <!-- Header -->
                                <div class="text-center mb-5">
                                    <h3 class="title-3 mb-0">Edit Profile</h3>
                                    <p class="text-muted">Update your account information</p>
                                </div>

                                <form action="{{route('admin#update',Auth::user()->id)}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <!-- Profile Image Section -->
                                        <div class="col-md-4 text-center mb-4 mb-md-0">
                                            <div class="position-relative d-inline-block mb-4">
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
                                                    <i class="fa-solid fa-camera text-white"></i>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label small text-muted mb-2">Profile Image</label>
                                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                                                @error('image')
                                                <div class="invalid-feedback">{{$message}}</div>
                                                @enderror
                                            </div>
                                            
                                            <button class="btn btn-primary w-100 py-2 rounded-2" type="submit">
                                                <i class="fa-solid fa-floppy-disk me-2"></i>Update Profile
                                            </button>
                                        </div>

                                        <!-- Form Fields -->
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="col-md-6 mb-4">
                                                    <label class="form-label small text-muted mb-2">Full Name</label>
                                                    <input name="name" type="text" value="{{old('name',Auth::user()->name)}}" 
                                                           class="form-control @error('name') is-invalid @enderror" 
                                                           placeholder="Enter your name">
                                                    @error('name')
                                                    <div class="invalid-feedback">{{$message}}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <label class="form-label small text-muted mb-2">Email Address</label>
                                                    <input name="email" type="email" value="{{old('email',Auth::user()->email)}}" 
                                                           class="form-control @error('email') is-invalid @enderror" 
                                                           placeholder="Enter your email">
                                                    @error('email')
                                                    <div class="invalid-feedback">{{$message}}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <label class="form-label small text-muted mb-2">Phone Number</label>
                                                    <input name="phone" type="tel" value="{{old('phone',Auth::user()->phone)}}" 
                                                           class="form-control @error('phone') is-invalid @enderror" 
                                                           placeholder="Enter your phone number">
                                                    @error('phone')
                                                    <div class="invalid-feedback">{{$message}}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <label class="form-label small text-muted mb-2">Gender</label>
                                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" >
                                                        <option value="">Select your gender</option>
                                                        <option value="male" @if(Auth::user()->gender == 'male') selected @endif>Male</option>
                                                        <option value="female" @if(Auth::user()->gender == 'female') selected @endif>Female</option>
                                                    </select>
                                                    @error('gender')
                                                    <div class="invalid-feedback">{{$message}}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-12 mb-4">
                                                    <label class="form-label small text-muted mb-2">Address</label>
                                                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                                                              rows="4" placeholder="Enter your address">{{old('address',Auth::user()->address)}}</textarea>
                                                    @error('address')
                                                    <div class="invalid-feedback">{{$message}}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <label class="form-label small text-muted mb-2">Role</label>
                                                    <input type="text" value="{{Auth::user()->role}}" class="form-control bg-light" disabled>
                                                    <small class="text-muted">Role cannot be changed</small>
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
    </div>
</div>
<!-- END MAIN CONTENT-->
@endsection

<style>
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    }
    
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
        padding: 0.75rem 1rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-control.bg-light {
        background-color: #f8f9fa !important;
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
    
    .invalid-feedback {
        font-size: 0.85rem;
    }
    
    .ratio {
        overflow: hidden;
    }
    
    .object-fit-cover {
        object-fit: cover;
    }
    
    .rounded-3 {
        border-radius: 12px;
    }
    
    .rounded-4 {
        border-radius: 16px;
    }
    
    .rounded-2 {
        border-radius: 8px;
    }
    
    .text-muted {
        font-size: 0.9rem;
    }
</style>