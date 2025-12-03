<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Details | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #7B61FF;
            --secondary: #FF9F43;
            --light-bg: #F8FAFC;
            --dark-text: #334155;
            --light-text: #64748B;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        body {
            background-color: var(--light-bg);
            color: var(--dark-text);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            padding-top: 2rem;
        }
        
        .back-btn {
            transition: all 0.3s ease;
            color: var(--light-text);
        }
        
        .back-btn:hover {
            color: var(--primary);
            transform: translateX(-3px);
        }
        
        .detail-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .detail-card:hover {
            transform: translateY(-5px);
        }
        
        .carousel-item {
            height: 280px;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .carousel-control-prev, .carousel-control-next {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.2);
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.8;
        }
        
        .carousel-control-prev {
            left: 10px;
        }
        
        .carousel-control-next {
            right: 10px;
        }
        
        .carousel-control-prev:hover, .carousel-control-next:hover {
            opacity: 1;
            background: rgba(0, 0, 0, 0.4);
        }
        
        .pizza-name {
            color: var(--dark-text);
            font-weight: 700;
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        
        .pizza-name:after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50%;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }
        
        .info-badge {
            background: rgba(123, 97, 255, 0.1);
            color: var(--primary);
            border-radius: 50px;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-right: 10px;
            margin-bottom: 12px;
            display: inline-flex;
            align-items: center;
            transition: all 0.2s ease;
        }
        
        .info-badge:hover {
            background: rgba(123, 97, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .info-badge i {
            margin-right: 6px;
            font-size: 0.9rem;
        }
        
        .detail-section {
            margin-top: 2rem;
        }
        
        .detail-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        
        .detail-content {
            color: var(--light-text);
            line-height: 1.6;
        }
        
        @media (max-width: 768px) {
            .carousel-item {
                height: 220px;
            }
            
            .info-badge {
                width: 100%;
                margin-right: 0;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    @extends('admin.layouts.master')
    @section('title','Category List Page')
    @section('content')
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">
                <div class="col-lg-10 offset-1">
                    <div class="detail-card">
                        <div class="card-body p-4 p-md-5">
                            <div class="mb-4">
                                <a href="#" onclick="history.back()" class="back-btn text-decoration-none">
                                    <i class="fas fa-arrow-left me-2"></i> Back to list
                                </a>
                            </div>
                            
                            <div class="row align-items-start">
                                <!-- Image Carousel -->
                                <div class="col-12 col-md-5">
                                    @php
                                        $images = [];
                                        if (!empty($pizza->images)) {
                                            $images = is_array($pizza->images) ? $pizza->images : json_decode($pizza->images, true);
                                        }
                                    @endphp

                                    @if(count($images) > 0)
                                    <div id="pizzaCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2500">
                                        <div class="carousel-inner rounded-3">
                                            @foreach($images as $index => $image)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <img src="{{ asset('storage/products/' . $image) }}" class="d-block w-100 h-100" style="object-fit: cover;" alt="Pizza Image">
                                            </div>
                                            @endforeach
                                        </div>
                                        @if(count($images) > 1)
                                        <button class="carousel-control-prev" type="button" data-bs-target="#pizzaCarousel" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#pizzaCarousel" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Next</span>
                                        </button>
                                        @endif
                                    </div>
                                    @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 280px;">
                                        <div class="text-center text-muted">
                                            <i class="fas fa-image fa-3x mb-3"></i>
                                            <p>No images available</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                
                                <!-- Pizza Details -->
                                <div class="col-12 col-md-7 ps-md-4 mt-4 mt-md-0">
                                    <h2 class="pizza-name">{{ $pizza->name }}</h2>
                                    
                                    <div class="mb-4">
                                        <span class="info-badge">
                                            <i class="fas fa-tag"></i> {{ $pizza->price }} kyats
                                        </span>
                                        <span class="info-badge">
                                            <i class="fas fa-clock"></i> {{ $pizza->waiting_time }} days
                                        </span>
                                        <span class="info-badge">
                                            <i class="fas fa-list-ol"></i> {{ $pizza->quantity }} units
                                        </span>
                                        <span class="info-badge">
                                            <i class="fas fa-layer-group"></i> {{ $pizza->category_name }}
                                        </span>
                                        <span class="info-badge">
                                            <i class="fas fa-calendar"></i> {{ $pizza->created_at->timezone('Asia/Yangon')->format('F j, Y \\a\\t g:i A')}}
                                        </span>
                                    </div>
                                    
                                    <div class="detail-section">
                                        <div class="detail-label">Description</div>
                                        <p class="detail-content">{{ $pizza->description }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>