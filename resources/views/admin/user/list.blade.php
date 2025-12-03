@extends('admin.layouts.master')
@section('title','User Management')
@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <!-- Page Header -->
                <div class="mb-4">
                    <h2 class="title-1 fw-light">User Management</h2>
                    <p class="text-muted small">Manage system users</p>
                </div>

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
                                        <h4 class="mb-0 fw-bold">{{$users->total()}}</h4>
                                        <p class="text-muted small mb-0">Total Users</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <!-- Search and Filters -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="title-3 mb-0">User List</h3>
                            <div class="d-flex gap-2">
                                <div class="input-group" style="max-width: 300px;">
                                    <span class="input-group-text bg-transparent border-end-0">
                                        <i class="fa-solid fa-magnifying-glass text-muted"></i>
                                    </span>
                                    <input type="text" id="searchInput" class="form-control border-start-0 rounded-end" placeholder="Search users...">
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="py-3">Profile</th>
                                        <th class="py-3">User Details</th>
                                        <th class="py-3">Contact</th>
                                        <th class="py-3 text-center">Role</th>
                                        <th class="py-3 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="dataList">
                                    @foreach ($users as $u)
                                    <tr class="border-top">
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="ratio ratio-1x1" style="width: 60px;">
                                                    @if ($u->image == null)
                                                        @if ($u->gender == 'female')
                                                            <img src="{{asset('image/girl_default_user.jpg')}}" class="img-fluid rounded-3 object-fit-cover">
                                                        @else
                                                            <img src="{{asset('image/default_user.png')}}" class="img-fluid rounded-3 object-fit-cover shadow-sm">
                                                        @endif
                                                    @else
                                                        <img src="{{asset('storage/user/'.$u->image)}}" class="img-fluid rounded-3 object-fit-cover">
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <input type="hidden" id='userId' value="{{$u->id}}">
                                        <td class="py-3">
                                            <div class="d-flex flex-column">
                                                <span class="fw-medium text-dark">{{$u->name}}</span>
                                                <span class="text-muted small">{{$u->email}}</span>
                                            </div>
                                        </td>
                                        <td class="py-3">
                                            <div class="d-flex flex-column">
                                                <span class="text-muted small"><i class="fa-solid fa-phone me-1"></i> {{$u->phone ?? 'N/A'}}</span>
                                                <span class="text-muted small"><i class="fa-solid fa-location-dot me-1"></i> {{$u->address ?? 'N/A'}}</span>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill mt-1">{{ucfirst($u->gender)}}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 text-center">
                                            <select class="form-select statusChange rounded-3" style="width: 120px; margin: 0 auto;" disabled>
                                                <option value="user" @if($u->role=="user") selected @endif>User</option>
                                                <option value="admin" @if($u->role=="admin") selected @endif>Admin</option>
                                            </select>
                                        </td>
                                        <td class="py-3 text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{route('admin#userDetail',$u->id)}}" class="btn btn-sm btn-outline-primary rounded-circle" data-bs-toggle="tooltip" title="View">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="{{route('admin#userDelete',$u->id)}}" class="btn btn-sm btn-outline-danger rounded-circle" data-bs-toggle="tooltip" title="Delete" >
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{$users->links()}}
                        </div>
                    </div>
                </div>
                <!-- END DATA TABLE -->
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

        // Role change functionality
        $('.statusChange').change(function(){
            $currentStatus = $(this).val();
            $parentNode = $(this).parents('tr');
            $orderId = $parentNode.find('#userId').val();
            
            $data = {
                'userId' : $orderId,
                'role' : $currentStatus,
            };
            
            $.ajax({
                type : 'get',
                url : '/user/change/role',
                data : $data,
                dataType : 'json',
                success: function(response) {
                    // Show success notification
                    showNotification('Role updated successfully', 'success');
                },
                error: function() {
                    showNotification('Error updating role', 'error');
                }
            });
        });

        // Search functionality
        $('#searchInput').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#dataList tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Notification function
        function showNotification(message, type) {
            // Remove any existing notifications
            $('.alert-notification').remove();
            
            var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            var notification = $(
                '<div class="alert alert-notification ' + alertClass + ' alert-dismissible fade show position-fixed top-0 end-0 m-3" style="z-index: 9999; min-width: 300px;">' +
                '<i class="fa-solid ' + icon + ' me-2"></i>' + message +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                '</div>'
            );
            
            $('body').append(notification);
            
            // Auto dismiss after 3 seconds
            setTimeout(function() {
                notification.alert('close');
            }, 3000);
        }
    });
</script>

<style>
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .form-select {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .btn-outline-primary, .btn-outline-danger {
        border-width: 1.5px;
        transition: all 0.2s ease;
    }
    
    .btn-outline-primary:hover {
        background-color: #3b82f6;
        transform: translateY(-1px);
    }
    
    .btn-outline-danger:hover {
        background-color: #ef4444;
        transform: translateY(-1px);
    }
    
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
</style>
@endsection