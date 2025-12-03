@extends('admin.layouts.master')
@section('title','Edit Category')
@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-xl-5">
                        <!-- Page Header -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="title-1 fw-light">Edit Category</h2>
                            <a href="{{route('category#list')}}" class="btn btn-outline-secondary rounded-pill">
                                <i class="fa-solid fa-arrow-left me-2"></i>Back to List
                            </a>
                        </div>

                        <!-- Edit Category Card -->
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4 p-md-5">
                                <!-- Header -->
                                <div class="text-center mb-4">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="fa-solid fa-tags text-primary fs-4"></i>
                                    </div>
                                    <h3 class="mb-0">Edit Category</h3>
                                    <p class="text-muted">Update your category information</p>
                                </div>

                                <hr class="my-4">

                                <!-- Edit Form -->
                                <form action="{{route('category#update')}}" method="post">
                                    @csrf
                                    <input type="hidden" name="categoryId" value="{{$category->id}}">
                                    
                                    <div class="mb-4">
                                        <label class="form-label small text-muted mb-2">Category Name</label>
                                        <input name="categoryName" type="text" 
                                               value="{{old('categoryName',$category->name)}}" 
                                               class="form-control form-control-lg @error('categoryName') is-invalid @enderror" 
                                               placeholder="Enter category name">
                                        @error('categoryName')
                                        <div class="invalid-feedback">{{$message}}</div>
                                        @enderror
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary btn-lg w-100 py-2 rounded-2">
                                            <i class="fa-solid fa-pen-to-square me-2"></i>Update Category
                                        </button>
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
    
    .rounded-3 {
        border-radius: 12px;
    }
    
    .rounded-2 {
        border-radius: 8px;
    }
</style>