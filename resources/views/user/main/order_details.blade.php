@extends('user.layouts.master')

@section('content')
<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
    .order-details-container {
        padding: 40px 20px;
        display: flex;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 70vh;
    }

    .order-details-wrapper {
        width: 100%;
        max-width: 1000px;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        padding: 30px;
        overflow-x: auto;
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }

    .order-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 8px;
    }

    .info-item {
        display: flex;
        flex-direction: column;
    }

    .info-label {
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 1rem;
        font-weight: 500;
        color: #333;
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }

    .products-table thead {
        background-color: #f9f9f9;
    }

    .products-table th {
        text-align: left;
        padding: 16px 12px;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #eee;
    }

    .products-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #eee;
        vertical-align: top;
    }

    .products-table tbody tr:hover {
        background-color: #f5f5f5;
    }

    .product-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        margin-right: 15px;
    }

    .product-info {
        display: flex;
        align-items: center;
    }

    .product-name {
        font-weight: 500;
        color: #333;
    }

    .text-right {
        text-align: right;
    }

    .text-center {
        text-align: center;
    }

    .order-summary {
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 8px;
        margin-top: 20px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
    }

    .summary-label {
        color: #666;
    }

    .summary-value {
        font-weight: 500;
    }

    .summary-total {
        border-top: 1px solid #ddd;
        margin-top: 10px;
        padding-top: 10px;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        font-size: 0.85rem;
        border-radius: 20px;
        font-weight: 500;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .status-success {
        background-color: #d4edda;
        color: #155724;
    }

    .status-rejected {
        background-color: #f8d7da;
        color: #721c24;
    }

    .btn-back {
        background-color: #6c757d;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        margin-bottom: 10px;
    }

    .btn-back:hover {
        background-color: #5a6268;
        color: #fff;
        text-decoration: none;
    }

    .empty-state {
        text-align: center;
        padding: 40px 0;
        color: #666;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        color: #ccc;
    }

    @media (max-width: 768px) {
        .order-info {
            grid-template-columns: 1fr;
        }

        .products-table {
            font-size: 0.9rem;
        }

        .product-info {
            flex-direction: column;
            align-items: flex-start;
        }

        .product-image {
            margin-bottom: 10px;
        }

        .products-table th.text-left,
        .products-table td.text-left {
            text-align: left;
        }

        .products-table th.text-center,
        .products-table td.text-center {
            text-align: center;
        }

        .products-table th.text-right,
        .products-table td.text-right {
            text-align: right;
        }

    }
</style>

<div class="order-details-container">
    <div class="order-details-wrapper">

        <!-- Back Button Section -->
        <div class="header-actions mb-4">
            <button class="btn-back" onclick="window.history.back()">
                <i class="fa-solid fa-arrow-left me-2"></i>Back to Orders
            </button>
        </div>

        <!-- Order Header Section -->
        <div class="order-header mb-4">
            <h2>Order Details</h2>
            <div>
                @if ($order->status == 0)
                <span class="status-badge status-pending">
                    <i class="fa-solid fa-spinner"></i> Pending
                </span>
                @elseif ($order->status == 1)
                <span class="status-badge status-success">
                    <i class="fa-solid fa-check"></i> Success
                </span>
                @elseif ($order->status == 2)
                <span class="status-badge status-rejected">
                    <i class="fa-solid fa-xmark"></i> Rejected
                </span>
                @endif
            </div>
        </div>

        <!-- Order Info Section -->
        <div class="order-info mb-4">
            <div class="info-item">
                <span class="info-label">Order Code</span>
                <span class="info-value">{{ $order->order_code }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Order Date</span>
                <span class="info-value">{{ $order->created_at->format('F j, Y \a\t g:i A') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Total Amount</span>
                <span class="info-value">{{ number_format($order->total_price) }} Kyats</span>
            </div>
        </div>

        <h3>Products</h3>

        <!-- Order List Section -->
        @if($orderList->count() > 0)
        <table class="products-table">
            <thead>
                <tr>
                    <th class="text-left">Product</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orderList as $item)
                <tr>
                    <td class="text-left">
                        <div class="product-info">
                            <span class="product-name">{{ $item->product_name }}</span>
                        </div>
                    </td>
                    <td class="text-left">{{ $item->qty }}</td>
                    <td class="text-left">{{ number_format($item->total / $item->qty) }} Kyats</td>
                    <td class="text-left">{{ number_format($item->total) }} Kyats</td>
                </tr>
                @endforeach
            </tbody>
        </table>


        @php
        // Subtotal = total of all product amounts
        $subtotal = $order->total_price;
        // Total = same as subtotal (no tax, no delivery fee)
        $finalTotal = $subtotal;
        @endphp

        <!-- Order Summary Section -->
        <div class="order-summary">
            <div class="summary-row">
                <span class="summary-label">Subtotal</span>
                <span class="summary-value">{{ number_format($subtotal) }} Kyats</span>
            </div>

            <div class="summary-row summary-total">
                <span class="summary-label">Total</span>
                <span class="summary-value">{{ number_format($finalTotal) }} Kyats</span>
            </div>
        </div>
        @else
        <!-- Empty State Section -->
        <div class="empty-state">
            <i class="fa-solid fa-box-open"></i>
            <h3>No products found</h3>
            <p>There are no products in this order.</p>
        </div>
        @endif
    </div>
</div>

@endsection