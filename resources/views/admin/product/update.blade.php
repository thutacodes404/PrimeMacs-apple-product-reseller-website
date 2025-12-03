@extends('admin.layouts.master')
@section('title','Update Page')

@section('content')
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <!-- Page Header -->
                <div class="mb-4">
                    <h2 class="title-1 fw-light">Product Management</h2>
                    <p class="text-muted small">Update your product item</p>
                </div>

                <div class="row">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4 p-md-5">
                                <!-- Header with back button -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h3 class="title-3 mb-0">{{$pizza->name}} </h3>
                                    <button onclick="history.back()" class="btn btn-outline-secondary rounded-pill">
                                        <i class="fa-solid fa-arrow-left me-2"></i>Back
                                    </button>
                                </div>

                                <hr class="my-4">

                                <form id="pizzaUpdateForm" action="{{route('product#update')}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="pizzaId" value="{{$pizza->id}}">

                                    <div class="row">
                                        <!-- Image Section -->
                                        <div class="col-md-4 mb-4 mb-md-0">
                                            <!-- Existing Images -->
                                            <div class="mb-4">
                                                <label class="form-label fw-medium mb-3">Current Images</label>
                                                <div id="existingImages" class="d-flex flex-wrap gap-3 mb-3">
                                                    @php
                                                    $images = $pizza->images ?? [];
                                                    if (is_string($images)) $images = json_decode($images, true) ?? [];
                                                    @endphp

                                                    @if(!empty($images))
                                                    @foreach($images as $index => $image)
                                                    <div class="position-relative" style="width:100px; height:100px;">
                                                        <img src="{{ asset('storage/products/' . $image) }}" class="img-fluid rounded-3 w-100 h-100 object-fit-cover" alt="Pizza image {{ $index + 1 }}">
                                                        <button type="button" class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 image-delete-btn" data-image="{{ $image }}">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>
                                                    @endforeach
                                                    @else
                                                    <p class="text-muted small">No images available</p>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- New Images Upload -->
                                            <div class="mb-4">
                                                <label class="form-label fw-medium">Add New Images</label>
                                                <p class="text-muted small mb-3">You can upload multiple images</p>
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

                                            <button class="btn btn-primary rounded-pill w-100 py-2" type="submit">
                                                <i class="fa-solid fa-floppy-disk me-2"></i>Update
                                            </button>
                                        </div>

                                        <!-- Form Fields -->
                                        <div class="col-md-8">
                                            <div class="row">
                                                <!-- Pizza Name -->
                                                <div class="col-md-6">
                                                    <div class="form-group mb-4">
                                                        <label class="form-label mb-1 fw-medium">Product Name</label>
                                                        <input name="pizzaName" type="text" value="{{old('pizzaName',$pizza->name)}}" class="form-control rounded-3 @error('pizzaName') is-invalid @enderror" placeholder="Enter product name">
                                                        @error('pizzaName')
                                                        <div class="invalid-feedback">{{$message}}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Category -->
                                                <div class="col-md-6">
                                                    <div class="form-group mb-4">
                                                        <label class="form-label mb-1 fw-medium">Category</label>
                                                        <select name="pizzaCategory" class="form-select rounded-3 @error('pizzaCategory') is-invalid @enderror">
                                                            <option value="">Choose category</option>
                                                            @foreach ($category as $c)
                                                            <option value="{{$c->id}}" {{ $pizza->category_id == $c->id ? 'selected' : '' }}>
                                                                {{$c->name}}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                        @error('pizzaCategory')
                                                        <div class="invalid-feedback">{{$message}}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Description -->
                                            <div class="form-group mb-4">
                                                <label class="form-label mb-1 fw-medium">Description</label>
                                                <textarea name="pizzaDesc" class="form-control rounded-3 @error('pizzaDesc') is-invalid @enderror" rows="3" placeholder="Describe the pizza...">{{old('pizzaDesc',$pizza->description)}}</textarea>
                                                @error('pizzaDesc')
                                                <div class="invalid-feedback">{{$message}}</div>
                                                @enderror
                                            </div>

                                            <div class="row">
                                                <!-- Price -->
                                                <div class="col-md-6">
                                                    <div class="form-group mb-4">
                                                        <label class="form-label mb-1 fw-medium">Price ($)</label>
                                                        <input name="pizzaPrice" min="0" type="number" step="0.01" value="{{old('pizzaPrice',$pizza->price)}}" class="form-control rounded-3 @error('pizzaPrice') is-invalid @enderror" placeholder="Enter price">
                                                        @error('pizzaPrice')
                                                        <div class="invalid-feedback">{{$message}}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Waiting Time -->
                                                <div class="col-md-6">
                                                    <div class="form-group mb-4">
                                                        <label class="form-label mb-1 fw-medium">Waiting Time (days)</label>
                                                        <input name="pizzaWaitingTime" min="0" type="number" value="{{old('pizzaWaitingTime',$pizza->waiting_time)}}" class="form-control rounded-3 @error('pizzaWaitingTime') is-invalid @enderror" placeholder="Estimated waiting time">
                                                        @error('pizzaWaitingTime')
                                                        <div class="invalid-feedback">{{$message}}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <!-- Quantity -->
                                                <div class="col-md-6">
                                                    <div class="form-group mb-4">
                                                        <label class="form-label mb-1 fw-medium">Quantity</label>
                                                        <input name="pizzaQuantity" min="0" type="number" value="{{old('pizzaQuantity',$pizza->quantity)}}" class="form-control rounded-3 @error('pizzaQuantity') is-invalid @enderror" placeholder="Enter quantity available">
                                                        @error('pizzaQuantity')
                                                        <div class="invalid-feedback">{{$message}}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- View Count -->
                                                <!-- <div class="col-md-6">
                                                    <div class="form-group mb-4">
                                                        <label class="form-label mb-1 fw-medium">View Count</label>
                                                        <input type="number" value="{{$pizza->view_count}}" class="form-control rounded-3 bg-light" disabled>
                                                    </div>
                                                </div> -->
                                            </div>

                                            <!-- Created Date -->
                                            <div class="form-group mb-4">
                                                <label class="form-label mb-1 fw-medium">Created Date</label>
                                                <input type="text" value="{{$pizza->created_at->timezone('Asia/Yangon')->format('F j, Y \\a\\t g:i A')}}" class="form-control rounded-3 bg-light" disabled>
                                                <label class="form-label mb-1 fw-medium">Updated Date</label>
                                                <input type="text" value="{{$pizza->updated_at->timezone('Asia/Yangon')->format('F j, Y \\a\\t g:i A')}}" class="form-control rounded-3 bg-light" disabled>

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

<script>
    const form = document.getElementById('pizzaUpdateForm');

    // Add new image input
    document.getElementById('addImage').addEventListener('click', function() {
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

    // Remove inputs or existing images
    document.addEventListener('click', function(e) {
        // Remove new file input
        const removeBtn = e.target.closest('.removeInput');
        if (removeBtn) {
            removeBtn.closest('.mb-2').remove();
        }

        // Delete existing image
        const delBtn = e.target.closest('.image-delete-btn');
        if (delBtn) {
            const container = delBtn.closest('.position-relative');
            const imageName = delBtn.dataset.image;

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'deletedImages[]';
            input.value = imageName;
            form.appendChild(input);

            container.remove();
        }
    });
</script>
@endsection