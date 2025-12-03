@extends('admin.layouts.master')
@section('title','Product Create Page')

@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <!-- Page Header -->
                <div class="mb-4">
                    <h2 class="title-1 fw-light">Product Management</h2>
                    <p class="text-muted small">Add new items to your shop</p>
                </div>

                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4 p-md-5">
                                <!-- Header with back button -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h3 class="title-3 mb-0">Create New Product</h3>
                                    <a href="{{ route('product#list') }}" class="btn btn-outline-secondary rounded-pill">
                                        <i class="fa-solid fa-arrow-left me-2"></i>Back to List
                                    </a>
                                </div>

                                <hr class="my-4">

                                <form action="{{ route('product#create') }}" method="post" enctype="multipart/form-data" novalidate>
                                    @csrf

                                    <div class="row">
                                        <!-- Product Name -->
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label class="form-label mb-1 fw-medium">Product Name</label>
                                                <input name="pizzaName" type="text" 
                                                    value="{{ old('pizzaName') }}" 
                                                    class="form-control rounded-3 @error('pizzaName') is-invalid @enderror" 
                                                    placeholder="Enter product name">
                                                @error('pizzaName')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Category -->
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label class="form-label mb-1 fw-medium">Category</label>
                                                <select name="pizzaCategory" 
                                                        class="form-select rounded-3 @error('pizzaCategory') is-invalid @enderror">
                                                    <option value="">Choose category</option>
                                                    @foreach ($categories as $c)
                                                        <option value="{{ $c->id }}" {{ old('pizzaCategory') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('pizzaCategory')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class="form-group mb-4">
                                        <label class="form-label mb-1 fw-medium">Description</label>
                                        <textarea name="pizzaDesc" 
                                                class="form-control rounded-3 @error('pizzaDesc') is-invalid @enderror" 
                                                rows="4" 
                                                placeholder="Describe the product...">{{ old('pizzaDesc') }}</textarea>
                                        @error('pizzaDesc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <!-- Waiting Time -->
                                        <div class="col-md-4">
                                            <div class="form-group mb-4">
                                                <label class="form-label mb-1 fw-medium">Waiting Time (days)</label>
                                                <input type="number" name="pizzaWaitingTime" min="0"
                                                    value="{{ old('pizzaWaitingTime') }}" 
                                                    class="form-control rounded-3 @error('pizzaWaitingTime') is-invalid @enderror" 
                                                    placeholder="Estimated waiting time">
                                                @error('pizzaWaitingTime')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Price -->
                                        <div class="col-md-4">
                                            <div class="form-group mb-4">
                                                <label class="form-label mb-1 fw-medium">Price (kyats)</label>
                                                <input name="pizzaPrice" type="number" step="0.01" min="0"
                                                    value="{{ old('pizzaPrice') }}" 
                                                    class="form-control rounded-3 @error('pizzaPrice') is-invalid @enderror" 
                                                    placeholder="Enter price">
                                                @error('pizzaPrice')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Quantity -->
                                        <div class="col-md-4">
                                            <div class="form-group mb-4">
                                                <label class="form-label mb-1 fw-medium">Quantity</label>
                                                <input name="pizzaQuantity" type="number" min="0"
                                                    value="{{ old('pizzaQuantity') }}" 
                                                    class="form-control rounded-3 @error('pizzaQuantity') is-invalid @enderror" 
                                                    placeholder="Stock quantity">
                                                @error('pizzaQuantity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Multiple Images Upload -->
                                    <div class="form-group mb-4">
                                        <label class="form-label mb-1 fw-medium">Upload Images</label>
                                        <p class="text-muted small mb-3">You can upload multiple images for your product</p>
                                        
                                        <div id="imageInputs" class="mb-3">
                                            <div class="mb-2 d-flex gap-2">
                                                <input type="file" name="pizzaImages[]" class="form-control rounded-3" accept="image/*">
                                                <button type="button" class="btn btn-outline-danger rounded-3 removeInput">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <button type="button" class="btn btn-outline-secondary rounded-pill" id="addImage">
                                            <i class="fa-solid fa-plus me-2"></i>Add Another Image
                                        </button>
                                        
                                        @error('pizzaImages')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="mt-5 pt-3">
                                        <button type="submit" class="btn btn-primary rounded-pill w-100 py-3">
                                            <i class="fa-solid fa-circle-plus me-2"></i>Create Product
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

{{-- Script to Add/Remove Inputs --}}
<script>
    document.getElementById('addImage').addEventListener('click', function () {
        const div = document.createElement('div');
        div.classList.add('mb-2', 'd-flex', 'gap-2');
        div.innerHTML = `
            <input type="file" name="pizzaImages[]" class="form-control rounded-3" accept="image/*">
            <button type="button" class="btn btn-outline-danger rounded-3 removeInput">
                <i class="fa-solid fa-xmark"></i>
            </button>
        `;
        document.getElementById('imageInputs').appendChild(div);
    });

    document.addEventListener('click', function(e) {
        if(e.target && (e.target.classList.contains('removeInput') || 
           e.target.parentElement.classList.contains('removeInput'))){
            const btn = e.target.classList.contains('removeInput') ? e.target : e.target.parentElement;
            btn.closest('.mb-2').remove();
        }
    });
</script>
@endsection
