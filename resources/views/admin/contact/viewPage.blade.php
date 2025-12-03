@extends('admin.layouts.master')

@section('title', 'Message Details')

@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-lg-8 offset-lg-2">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="title-1 fw-light">Message Details</h2>
                    <a href="{{route('admin#contactPage')}}" class="btn btn-outline-secondary rounded-pill">
                        <i class="fa-solid fa-arrow-left me-2"></i>Back to Messages
                    </a>
                </div>

                <!-- Message Card -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <!-- Header -->
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fa-solid fa-envelope-open-text text-primary fs-4"></i>
                            </div>
                            <h3 class="mb-0">Message Information</h3>
                            <p class="text-muted">Customer inquiry details</p>
                        </div>

                        <hr class="my-4">

                        <!-- Message Details -->
                        <div class="row">
                            <!-- Customer Info -->
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                                        <i class="fa-solid fa-user text-primary"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted small mb-0">Customer Name</p>
                                        <h6 class="mb-0 fw-medium">{{$message->name}}</h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                    <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3">
                                        <i class="fa-solid fa-envelope text-success"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted small mb-0">Email Address</p>
                                        <h6 class="mb-0 fw-medium">{{$message->email}}</h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                    <div class="bg-info bg-opacity-10 p-3 rounded-3 me-3">
                                        <i class="fa-solid fa-calendar-days text-info"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted small mb-0">Sent Date</p>
                                        <h6 class="mb-0 fw-medium">{{$message->created_at->timezone('Asia/Yangon')->format('F j, Y \\a\\t g:i A')}}</h6>
                                    </div>
                                </div>
                            </div>

                            @if($message->subject)
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                    <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3">
                                        <i class="fa-solid fa-tag text-warning"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted small mb-0">Subject</p>
                                        <h6 class="mb-0 fw-medium">{{$message->subject}}</h6>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Message Content -->
                        <div class="mb-4">
                            <label class="form-label text-muted small mb-2">Message Content</label>
                            <div class="bg-light p-4 rounded-3">
                                <p class="mb-0" style="white-space: pre-wrap; line-height: 1.6;">{{$message->message}}</p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Actions -->
                        <!-- <div class="d-flex gap-2">
                            <a href="{{route('admin#contactPage')}}" class="btn btn-outline-secondary rounded-pill">
                                <i class="fa-solid fa-arrow-left me-2"></i>Back to List
                            </a>
                            <a href="mailto:{{$message->email}}" class="btn btn-primary rounded-pill">
                                <i class="fa-solid fa-reply me-2"></i>Reply
                            </a>
                        </div> -->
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
    
    .bg-light {
        background-color: #f8f9fa !important;
        transition: all 0.2s ease;
    }
    
    .bg-light:hover {
        background-color: #e9ecef !important;
    }
    
    .btn-outline-secondary {
        border-width: 1.5px;
        transition: all 0.2s ease;
    }
    
    .btn-outline-secondary:hover {
        transform: translateY(-1px);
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
    
    .rounded-pill {
        border-radius: 50px;
    }
</style>