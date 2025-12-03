@extends('admin.layouts.master')
@section('title','Order Management')
@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <!-- Page Header -->
                <div class="mb-4">
                    <h2 class="title-1 fw-light">Order Management</h2>
                    <p class="text-muted small">Track and manage customer orders</p>
                </div>

                @if (session('deleteSuccess'))
                <div class="col-lg-4 offset-lg-8">
                    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>{{session('deleteSuccess')}}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif

                <!-- Stats and Filters -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                                        <i class="fa-solid fa-database text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="mb-0 fw-bold">{{count($order)}}</h3>
                                        <p class="text-muted small mb-0">Total Orders</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <form action="{{route('admin#changeStatus')}}" method="get" class="d-flex align-items-center">
                                    @csrf
                                    <div class="flex-grow-1 me-2">
                                        <select name="orderStatus" class='form-select rounded-3'>
                                            <option value="">All Orders</option>
                                            <option value="0" @if(request('orderStatus')=="0") selected @endif>Pending</option>
                                            <option value="1" @if(request('orderStatus')=="1") selected @endif>Success</option>
                                            <option value="2" @if(request('orderStatus')=="2") selected @endif>Reject</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary rounded-3 px-4">
                                        <i class="fa-solid fa-filter me-2"></i>Filter
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="py-3">User ID</th>
                                        <th class="py-3">Customer</th>
                                        <th class="py-3">Order Date</th>
                                        <th class="py-3">Order Code</th>
                                        <th class="py-3 text-end">Amount</th>
                                        <th class="py-3 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="dataList">
                                    @foreach ($order as $o )
                                    <tr class="border-top">
                                        <input type="hidden" class="orderId" value="{{$o->id}}">
                                        <td class="py-3 fw-medium">#{{$o->user_id}}</td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-secondary bg-opacity-10 rounded-circle p-2 me-2">
                                                    <i class="fa-solid fa-user text-secondary"></i>
                                                </div>
                                                <span>{{$o->user_name}}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 text-muted">{{$o->created_at->timezone('Asia/Yangon')->format('F j, Y \\a\\t g:i A')}}</td>
                                        <td class="py-3">
                                            <a href="{{route('admin#listInfo',$o->order_code)}}" class="text-primary text-decoration-none fw-medium">
                                                {{$o->order_code}}
                                                <i class="fa-solid fa-arrow-up-right-from-square ms-1 fs-12"></i>
                                            </a>
                                        </td>
                                        <td class="py-3 text-end fw-bold">{{number_format($o->total_price)}} Kyats</td>
                                        <td class="py-3 text-center">
                                            <select name="status" class='form-select statusChange rounded-3' style="min-width: 120px;">
                                                <option value="0" @if($o->status==0) selected @endif>
                                                    <span class="text-warning">Pending</span>
                                                </option>
                                                <option value="1" @if($o->status==1) selected @endif>
                                                    <span class="text-success">Success</span>
                                                </option>
                                                <option value="2" @if($o->status==2) selected @endif>
                                                    <span class="text-danger">Reject</span>
                                                </option>
                                            </select>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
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
        // Status change functionality
        $('.statusChange').change(function(){
            $currentStatus = $(this).val();
            $parentNode = $(this).parents('tr');
            $orderId = $parentNode.find('.orderId').val();
            
            $data = {
                'status' : $currentStatus,
                'orderId' : $orderId
            };
            
            $.ajax({
                type : 'get',
                url : '/order/ajax/change/status',
                data : $data,
                dataType : 'json',
                success: function(response) {
                    // Show success notification
                    showNotification('Order status updated successfully', 'success');
                },
                error: function() {
                    showNotification('Error updating status', 'error');
                }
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

        // Add styling to status options
        $('.statusChange').each(function() {
            var value = $(this).val();
            updateSelectStyle($(this), value);
        });

        $('.statusChange').change(function() {
            updateSelectStyle($(this), $(this).val());
        });

        function updateSelectStyle(select, value) {
            select.removeClass('border-warning border-success border-danger text-warning text-success text-danger');
            
            if (value == '0') {
                select.addClass('border-warning text-warning');
            } else if (value == '1') {
                select.addClass('border-success text-success');
            } else if (value == '2') {
                select.addClass('border-danger text-danger');
            }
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
        border-bottom: 2px solid #e9ecef;
    }
    
    .table td {
        vertical-align: middle;
        padding: 1rem 0.75rem;
    }
    
    .form-select {
        border: 2px solid #e2e8f0;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .border-warning {
        border-color: #f59e0b !important;
    }
    
    .border-success {
        border-color: #10b981 !important;
    }
    
    .border-danger {
        border-color: #ef4444 !important;
    }
    
    .text-warning {
        color: #f59e0b !important;
    }
    
    .text-success {
        color: #10b981 !important;
    }
    
    .text-danger {
        color: #ef4444 !important;
    }
    
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    }
    
    .fs-12 {
        font-size: 12px;
    }
</style>
@endsection