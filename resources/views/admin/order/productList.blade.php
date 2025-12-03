@extends('admin.layouts.master')
@section('title','Order Details')
@section('content')
<!-- MAIN CONTENT-->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="col-md-12">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="title-1 fw-light">Order Management</h2>
                        <p class="text-muted small">Order details and information</p>
                    </div>
                    <a href="{{route('admin#orderList')}}" class="btn btn-outline-secondary rounded-pill">
                        <i class="fa-solid fa-arrow-left me-2"></i>Back to Orders
                    </a>
                </div>

                <!-- Order Information Card -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-transparent py-3">
                        <h3 class="mb-0">Order Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                                        <i class="fa-solid fa-user text-primary"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted small mb-0">Customer Name</p>
                                        <h6 class="mb-0 fw-medium">{{$orderList[0]->user_name}}</h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3">
                                        <i class="fa-solid fa-barcode text-success"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted small mb-0">Order Code</p>
                                        <h6 class="mb-0 fw-medium">{{$orderList[0]->order_code}}</h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-info bg-opacity-10 p-3 rounded-3 me-3">
                                        <i class="fa-solid fa-calendar-days text-info"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted small mb-0">Order Date</p>
                                        <h6 class="mb-0 fw-medium">{{$orderList[0]->created_at->format('F j, Y')}}</h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3">
                                        <i class="fa-solid fa-receipt text-warning"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted small mb-0">Total Amount(Deli Fee Included)</p>
                                        <h6 class="mb-0 fw-medium">{{number_format($order->total_price)}} kyats</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items Table -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-transparent py-3">
                        <h3 class="mb-0">Order Items</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="py-3">Product Image</th>
                                        <th class="py-3">Product Name</th>
                                        <th class="py-3 text-center">Quantity</th>
                                        <th class="py-3 text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orderList as $o )
                                    <tr class="border-top">
                                        <td class="py-3">
                                            @php
                                            $images = [];
                                            // Check if the product has images and decode them
                                            if (!empty($o->product_image)) {
                                            // Assume product_image is a JSON array of images (if applicable)
                                            $images = is_array($o->product_image) ? $o->product_image : json_decode($o->product_image, true);
                                            }
                                            @endphp

                                            @if (!empty($images) && isset($images[0]))
                                            <div class="ratio ratio-1x1" style="width: 80px;">
                                                <img src="{{ asset('storage/products/' . $images[0]) }}"
                                                    class="img-fluid rounded-3 object-fit-cover"
                                                    alt="{{ $o->product_name }}">
                                            </div>
                                            @else
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                                <span class="text-muted small">No Image</span>
                                            </div>
                                            @endif
                                        </td>

                                        <td class="py-3 fw-medium">{{$o->product_name}}</td>
                                        <td class="py-3 text-center">
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                                                {{$o->qty}}
                                            </span>
                                        </td>
                                        <td class="py-3 text-end fw-bold">{{number_format($o->total)}} Kyats</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END MAIN CONTENT-->
@endsection

@section('scriptSource')
<script>
    $(document).ready(function() {
        // Status change functionality (if needed on this page)
        $('.statusChange').change(function() {
            $currentStatus = $(this).val();
            $parentNode = $(this).parents('tr');
            $orderId = $parentNode.find('.orderId').val();

            $data = {
                'status': $currentStatus,
                'orderId': $orderId
            };

            $.ajax({
                type: 'get',
                url: '/order/ajax/change/status',
                data: $data,
                dataType: 'json',
                success: function(response) {
                    showNotification('Status updated successfully', 'success');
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

    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
    }

    .ratio {
        overflow: hidden;
    }

    .object-fit-cover {
        object-fit: cover;
    }

    .badge {
        font-size: 0.85rem;
        font-weight: 600;
    }
</style>
@endsection