@extends('user.layouts.master')

@section('content')

<style>
    .orders-container {
        margin-top: 30px;
        padding: 40px 20px;
        display: flex;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .orders-table-wrapper {
        width: 100%;
        max-width: 900px;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        padding: 30px;
        overflow-x: auto;
    }

    table.orders-table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        font-size: 0.95rem;
    }

    .orders-table thead {
        background-color: #f9f9f9;
    }

    .orders-table th,
    .orders-table td {
        padding: 16px 12px;
    }

    .orders-table tbody tr {
        border-bottom: 1px solid #eee;
        transition: background-color 0.2s ease;
    }

    .orders-table tbody tr:hover {
        background-color: #f5f5f5;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        font-size: 0.85rem;
        border-radius: 20px;
        font-weight: 500;
        border: none;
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

    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 20px;
        font-size: 0.9rem;
    }

    .pagination a,
    .pagination span {
        padding: 8px 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        text-decoration: none;
        color: #333;
        transition: all 0.2s;
    }

    .pagination .active {
        background-color: #333;
        color: #fff;
        border-color: #333;
    }

    .pagination a:hover {
        background-color: #f0f0f0;
    }

    .btn-back {
        background-color: #6c757d;
        color: #fff;
        padding: 8px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        display: inline-flex;
        align-items: center;
    }

    .btn-back:hover {
        background-color: #5a6268;
    }
    
    .empty-state {
        text-align: center;
        padding: 40px 0;
        color: #6c757d;
    }
    
    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        color: #dee2e6;
    }
    
    .sort-controls {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
        gap: 10px;
    }
    
    .sort-btn {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        padding: 8px 15px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s;
        text-decoration: none;
        color: inherit;
    }
    
    .sort-btn:hover {
        background: #e9ecef;
        text-decoration: none;
        color: inherit;
    }
    
    .sort-btn.active {
        background: #495057;
        color: white;
        border-color: #495057;
    }
</style>

<div class="orders-container">
    <div class="orders-table-wrapper">
        <h2 style="text-align: center; margin-bottom: 20px;">Order History</h2>
        
        <!-- Sort Controls -->
        <div class="sort-controls">
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" 
               class="sort-btn {{ request('sort', 'newest') === 'newest' ? 'active' : '' }}">
                <i class="fa-solid fa-arrow-down-wide-short"></i> Newest First
            </a>
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}" 
               class="sort-btn {{ request('sort') === 'oldest' ? 'active' : '' }}">
                <i class="fa-solid fa-arrow-up-wide-short"></i> Oldest First
            </a>
        </div>

        @if(count($order) > 0)
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Order ID</th>
                    <th>Total Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order as $o)
                <tr>
                    <td>{{ $o->created_at->format("F j, Y g:i A") }}</td>
                    <td>
                        <a href="{{ route('user#orderDetails', $o->order_code) }}"
                            style="color: #007bff; text-decoration: underline;">
                            {{ $o->order_code }}
                        </a>
                    </td>
                    <td>${{ number_format($o->total_price, 2) }}</td>
                    <td>
                        @if ($o->status == 0)
                        <span class="status-badge status-pending">
                            <i class="fa-solid fa-spinner"></i> Pending
                        </span>
                        @elseif ($o->status == 1)
                        <span class="status-badge status-success">
                            <i class="fa-solid fa-check"></i> Success
                        </span>
                        @elseif ($o->status == 2)
                        <span class="status-badge status-rejected">
                            <i class="fa-solid fa-xmark"></i> Rejected
                        </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $order->appends(['sort' => request('sort', 'newest')])->links('pagination::simple-bootstrap-4') }}
        </div>
        @else
        <div class="empty-state">
            <i class="fa-solid fa-box-open"></i>
            <h3>No orders yet</h3>
            <p>Your order history will appear here once you make a purchase.</p>
        </div>
        @endif
    </div>
</div>

@endsection