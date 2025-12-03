@extends('admin.layouts.master')
@section('title','Admin Management')
@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <!-- Page Header -->
                <div class="mb-4">
                    <h2 class="title-1 fw-light">Admin Management</h2>
                    <p class="text-muted small">Manage system administrators</p>
                </div>

                @if (session('deleteSuccess'))
                <div class="col-lg-4 offset-lg-8">
                    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>{{session('deleteSuccess')}}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif

                <!-- Stats Card -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 bg-primary bg-opacity-10 rounded-3">
                            <div class="card-body py-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-25 p-3 rounded-3 me-3">
                                        <i class="fa-solid fa-users text-primary"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0 fw-bold">{{$admin->total()}}</h4>
                                        <p class="text-muted small mb-0">Total Admins</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admins Table -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="py-3">Profile</th>
                                        <th class="py-3">Admin Details</th>
                                        <th class="py-3">Contact Info</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($admin as $a)
                                    <tr class="border-top">
                                        <td class="py-3">
                                            <div class="ratio ratio-1x1" style="width: 60px;">
                                                @if ($a->image == null)
                                                    @if ($a->gender == 'female')
                                                        <img src="{{asset('image/girl_default_user.jpg')}}" class="img-fluid rounded-3 object-fit-cover">
                                                    @else
                                                        <img src="{{asset('image/default_user.png')}}" class="img-fluid rounded-3 object-fit-cover shadow-sm">
                                                    @endif
                                                @else
                                                    <img src="{{asset('storage/'.$a->image)}}" class="img-fluid rounded-3 object-fit-cover">
                                                @endif
                                            </div>
                                        </td>
                                        <td class="py-3">
                                            <div class="d-flex flex-column">
                                                <span class="fw-medium text-dark">{{$a->name}}</span>
                                                <span class="text-muted small">{{$a->email}}</span>
                                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill mt-2">
                                                    {{ucfirst($a->role)}}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3">
                                            <div class="d-flex flex-column">
                                                <span class="text-muted small"><i class="fa-solid fa-phone me-1"></i> {{$a->phone ?? 'N/A'}}</span>
                                                <span class="text-muted small"><i class="fa-solid fa-location-dot me-1"></i> {{$a->address ?? 'N/A'}}</span>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill mt-2">{{ucfirst($a->gender)}}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{$admin->links()}}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END MAIN CONTENT-->
@endsection

<style>
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-bottom: 2px solid #e9ecef;
    }
    
    .table td {
        vertical-align: middle;
        padding: 1rem 0.75rem;
    }
    
    .badge {
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    }
    
    .ratio {
        overflow: hidden;
    }
    
    .object-fit-cover {
        object-fit: cover;
    }
</style>