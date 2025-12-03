@extends('admin.layouts.master')
@section('title','Pizza List Page')
@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <!-- Page Header -->
                <div class="mb-4">
                    <h2 class="title-1 fw-light">Product Management</h2>
                    <p class="text-muted small">Manage your shop items</p>
                </div>

                <!-- DATA TABLE -->
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="card-body p-4">
                        <div class="table-data__tool mb-4">
                            <div class="table-data__tool-left">
                                <div class="overview-wrap">
                                    <h3 class="title-3 mb-0">List of products</h3>
                                </div>
                            </div>
                            <div class="table-data__tool-right">
                                <a href="{{route('product#createPage')}}" class="btn btn-primary rounded-pill px-4">
                                    <i class="fa-solid fa-plus me-2"></i>Add New Products
                                </a>
                            </div>
                        </div>

                        <!-- Alerts -->
                        @if (session('deleteSuccess'))
                        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                            <i class="fa-regular fa-circle-check me-2"></i>{{session('deleteSuccess')}}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <!-- Search and Stats -->
                        <div class="row align-items-center mb-4">
                            <div class="col-md-4">
                                <h4 class="text-secondary small mb-0">Search Key: <span class="text-dark fw-medium">{{request('key')}}</span></h4>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="bg-light rounded-3 p-3 text-center">
                                    <h4 class="mb-0"><i class="fa-solid fa-barcode text-primary me-2"></i>{{$pizzas->total()}} <span class="text-muted small"> Total Items</span></h4>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <form action="{{route('product#list')}}" method="GET">
                                    @csrf
                                    <div class="input-group">
                                        <input type="text" name="key" class="form-control rounded-pill rounded-end" placeholder="Search products..." value="{{request('key')}}">
                                        <button class="btn btn-outline-primary rounded-pill rounded-start" type="submit">
                                            <i class="fa-solid fa-magnifying-glass"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        @if (count($pizzas) != 0) 
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="py-3">Image</th>
                                        <th class="py-3">Name</th>
                                        <th class="py-3">Price(kyats)</th>
                                        <th class="py-3">Category</th>
                                        <th class="py-3 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pizzas as $p)
                                    <tr class="border-top">
                                        <td class="py-3">
                                            @php
                                                $images = [];
                                                if (!empty($p->images)) {
                                                    $images = is_array($p->images) ? $p->images : json_decode($p->images, true);
                                                }
                                            @endphp

                                            @if (!empty($images) && isset($images[0]))
                                                <div class="ratio ratio-1x1" style="width: 80px;">
                                                    <img src="{{ asset('storage/products/' . $images[0]) }}" 
                                                        class="img-fluid rounded-3 object-fit-cover" 
                                                        alt="{{ $p->name }}">
                                                </div>
                                            @else
                                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                                    <span class="text-muted small">No Image</span>
                                                </div>
                                            @endif
                                        </td>

                                        <td class="py-3 fw-medium">{{$p->name}}</td>
                                        <td class="py-3">{{number_format($p->price, 2)}}</td>
                                        <td class="py-3"><span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">{{$p->category_name}}</span></td>
                                        <td class="py-3 text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{route('product#edit',$p->id)}}" class="btn btn-sm btn-outline-primary rounded-circle" data-bs-toggle="tooltip" title="View">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="{{route('product#updatePage',$p->id)}}" class="btn btn-sm btn-outline-secondary rounded-circle" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <a href="{{route('product#delete',$p->id)}}" class="btn btn-sm btn-outline-danger rounded-circle" data-bs-toggle="tooltip" title="Delete">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-4">
                                {{$pizzas->links()}}
                            </div>
                        </div>
                        @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <div class="py-5">
                                <i class="fa-solid fa-pizza-slice display-1 text-muted opacity-25"></i>
                                <h4 class="mt-4 text-muted">No Products found</h4>
                                <p class="text-muted">Get started by adding your first product</p>
                                <a href="{{route('product#createPage')}}" class="btn btn-primary rounded-pill px-4 mt-2">
                                    <i class="fa-solid fa-plus me-2"></i>Add Products
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <!-- END DATA TABLE -->
            </div>
        </div>
    </div>
</div>
<!-- END MAIN CONTENT-->
@endsection

@section('scripts')
<script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
@endsection