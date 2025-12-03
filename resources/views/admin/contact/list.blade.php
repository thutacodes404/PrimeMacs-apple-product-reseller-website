@extends('admin.layouts.master')

@section('title','Contact Messages')

@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <!-- Page Header -->
                <div class="mb-4">
                    <h2 class="title-1 fw-light">Contact Messages</h2>
                    <p class="text-muted small">Manage customer inquiries and messages</p>
                </div>

                <!-- Search Box -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">
                        <form action="{{route('admin#contactPage')}}" method="get" class="d-flex gap-2">
                            <div class="input-group flex-grow-1">
                                <span class="input-group-text bg-transparent border-end-0">
                                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                                </span>
                                <input type="text" name="searchKey" value="{{request('searchKey')}}" 
                                       class="form-control border-start-0 rounded-end" 
                                       placeholder="Search by customer name...">
                            </div>
                            <button class="btn btn-dark rounded-2 px-4" type="submit">
                                Search
                            </button>
                        </form>
                    </div>
                </div>

                @if (count($message) != null)
                <!-- Messages Table -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="py-3">ID</th>
                                        <th class="py-3">Customer</th>
                                        <th class="py-3">Email</th>
                                        <th class="py-3">Message Preview</th>
                                        <th class="py-3 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($message as $m)
                                    <tr class="border-top">
                                        <td class="py-3 fw-medium">#{{$m->id}}</td>
                                        <td class="py-3">{{$m->name}}</td>
                                        <td class="py-3">
                                            <a href="mailto:{{$m->email}}" class="text-decoration-none text-dark">
                                                {{$m->email}}
                                            </a>
                                        </td>
                                        <td class="py-3 text-muted">
                                            {{Str::words($m->message, 5, '...')}}
                                        </td>
                                        <td class="py-3 text-center">
                                            <a href="{{route('admin#contactView',$m->id)}}" 
                                               class="btn btn-sm btn-outline-dark rounded-circle"
                                               data-bs-toggle="tooltip" title="View Message">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <input type="hidden" class="message-id" value="{{$m->id}}">
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="py-5">
                        <i class="fa-solid fa-envelope-open-text display-1 text-muted opacity-25"></i>
                        <h4 class="mt-4 text-muted">No messages yet</h4>
                        <p class="text-muted">Customer messages will appear here</p>
                    </div>
                </div>
                @endif

                <!-- Pagination -->
                @if(count($message) > 0)
                <div class="d-flex justify-content-center mt-4">
                    {{$message->appends(request()->query())->links()}}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- END MAIN CONTENT-->
@endsection

@section('scriptSource')
<script>
    $(document).ready(function(){
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>

<style>
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e9ecef;
    }
    
    .table td {
        vertical-align: middle;
        padding: 1rem 0.75rem;
    }
    
    .table-dark {
        background: #2c2c2c;
    }
    
    .table-dark th {
        border-bottom: none;
    }
    
    .btn-outline-dark {
        border-width: 1.5px;
        transition: all 0.2s ease;
    }
    
    .btn-outline-dark:hover {
        background-color: #2c2c2c;
        transform: translateY(-1px);
    }
    
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    }
    
    .form-control:focus {
        border-color: #2c2c2c;
        box-shadow: 0 0 0 2px rgba(44, 44, 44, 0.1);
    }
    
    .btn-dark {
        background: #2c2c2c;
        border: none;
        transition: all 0.2s ease;
    }
    
    .btn-dark:hover {
        background: #3c3c3c;
        transform: translateY(-1px);
    }
</style>
@endsection