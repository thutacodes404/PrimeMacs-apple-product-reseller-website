@extends('user.layouts.master')

@section('content')
<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
    :root {
        --luxe-primary: #000000;
        --luxe-accent: #ff6b6b;
        --luxe-light: #f8f9fa;
        --luxe-border: #eaeaea;
        --luxe-text: #333333;
        --luxe-text-light: #777777;
    }

    .cart-container {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background-color: #ffffff;
        margin-top: 20px;
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
        padding: 0 15px;
    }

    .cart-header {
        padding: 2rem 0;
        border-bottom: 1px solid var(--luxe-border);
        margin-bottom: 2rem;
    }

    .cart-title {
        font-weight: 400;
        font-size: 1.8rem;
        color: var(--luxe-primary);
        margin: 0;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cart-table th {
        background-color: var(--luxe-primary);
        color: white;
        padding: 1rem;
        text-align: left;
        font-weight: 500;
    }

    .cart-table td {
        padding: 1.5rem 1rem;
        border-bottom: 1px solid var(--luxe-border);
        vertical-align: middle;
    }

    .cart-item-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 4px;
    }

    .cart-item-image.bg-light {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        width: 80px;
        height: 80px;
    }

    .product-name {
        font-weight: 500;
        color: var(--luxe-primary);
    }

    .price {
        font-weight: 500;
        color: var(--luxe-primary);
    }

    .quantity-controls {
        display: flex;
        align-items: center;
    }

    .qty-btn {
        width: 30px;
        height: 30px;
        background: var(--luxe-primary);
        color: white;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .qty-input {
        width: 40px;
        height: 30px;
        text-align: center;
        border: 1px solid var(--luxe-border);
        margin: 0 5px;
    }

    .total-price {
        font-weight: 600;
        color: var(--luxe-primary);
    }

    .remove-btn {
        background: transparent;
        border: none;
        color: #dc3545;
        cursor: pointer;
        font-size: 1.2rem;
    }

    .remove-btn:hover {
        color: #c82333;
    }

    .summary-card {
        background: var(--luxe-light);
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 20px;
    }

    .summary-title {
        font-weight: 500;
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid var(--luxe-border);
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .summary-label {
        color: var(--luxe-text-light);
    }

    .summary-value {
        font-weight: 500;
        color: var(--luxe-primary);
    }

    .final-total {
        font-size: 1.3rem;
        font-weight: 600;
        margin: 1.5rem 0;
        padding-top: 1rem;
        border-top: 2px solid var(--luxe-border);
    }

    .action-btn {
        width: 100%;
        padding: 1rem;
        border: none;
        border-radius: 4px;
        font-weight: 500;
        margin-bottom: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: var(--luxe-primary);
        color: white;
    }

    .btn-primary:hover {
        background: #333;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
    }

    .empty-cart {
        text-align: center;
        padding: 3rem;
        color: var(--luxe-text-light);
    }

    .empty-cart i {
        font-size: 4rem;
        margin-bottom: 1rem;
        color: #ddd;
    }

    /* Toast notification styles */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
    }

    .toast {
        background: #333;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-width: 300px;
        max-width: 400px;
        opacity: 0;
        transform: translateX(100%);
        transition: all 0.3s ease;
    }

    .toast.show {
        opacity: 1;
        transform: translateX(0);
    }

    .toast.success {
        background: #000000;
    }

    .toast.error {
        background: #dc3545;
    }

    .toast.warning {
        background: #ffc107;
        color: #333;
    }

    .toast.info {
        background: #17a2b8;
    }

    .toast-content {
        flex: 1;
        padding-right: 10px;
    }

    .toast-close {
        background: none;
        border: none;
        color: inherit;
        cursor: pointer;
        font-size: 16px;
        opacity: 0.7;
    }

    .toast-close:hover {
        opacity: 1;
    }

    /* Responsive adjustments */
    @media (min-width: 1400px) {
        .cart-container {
            max-width: 1320px;
        }
    }

    @media (max-width: 1200px) {
        .cart-container {
            max-width: 960px;
        }
    }

    @media (max-width: 992px) {
        .cart-container {
            max-width: 720px;
        }
        
        .cart-table th:nth-child(2),
        .cart-table td:nth-child(2) {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .cart-container {
            max-width: 540px;
            padding: 0 10px;
        }
        
        .cart-table {
            display: block;
            overflow-x: auto;
        }

        .cart-table th,
        .cart-table td {
            padding: 0.8rem;
        }

        .cart-item-image {
            width: 60px;
            height: 60px;
        }
        
        .cart-table th:nth-child(2),
        .cart-table td:nth-child(2),
        .cart-table th:nth-child(4),
        .cart-table td:nth-child(4) {
            display: none;
        }
    }

    @media (max-width: 576px) {
        .cart-container {
            max-width: 100%;
        }
        
        .summary-card {
            position: relative;
            top: 0;
            margin-top: 2rem;
        }
    }
</style>

<div class="cart-container">
    <div class="cart-header">
     
    </div>

    <div class="container-fluid px-0">
        <div class="row mx-0">
            @if(count($cartList) > 0)
            <div class="col-lg-8 pe-lg-4">
                <div class="table-responsive">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartList as $c)
                            <tr class="cart-item" data-product-id="{{$c->product_id}}" data-order-id="{{$c->id}}" data-max-quantity="{{$c->product->quantity}}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($c->product->images)
                                        @php
                                        $firstImage = !empty($c->product->images) ? $c->product->images[0] : null;
                                        @endphp
                                        @if($firstImage)
                                        <img src="{{ asset('storage/products/' . $firstImage) }}" class="cart-item-image" alt="{{$c->product->name}}">
                                        @else
                                        <div class="cart-item-image bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                        @endif
                                        @else
                                        <div class="cart-item-image bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                        @endif
                                        <div class="ms-3">
                                            <div class="product-name">{{$c->product->name}}</div>
                                            <input type="hidden" class="orderId" value="{{$c->id}}">
                                            <input type="hidden" class="productId" value="{{$c->product_id}}">
                                            <input type="hidden" class="userId" value="{{$c->user_id}}">
                                        </div>
                                    </div>
                                </td>
                                <td class="price">{{number_format($c->product->price)}} Kyats</td>
                                <td>
                                    <div class="quantity-controls">
                                        <button class="qty-btn btn-minus">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="text" class="qty-input" value="{{$c->qty}}" readonly>
                                        <button class="qty-btn btn-plus">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </td>
                                <td class="total-price">{{number_format($c->product->price * $c->qty)}} Kyats</td>
                                <td>
                                    <button class="remove-btn btn-remove">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-card">
                    <h3 class="summary-title">Cart Summary</h3>

                    <div class="summary-item">
                        <span class="summary-label">Subtotal:</span>
                        <span class="summary-value" id="subTotalPrice">{{number_format($totalPrice)}} Kyats</span>
                    </div>

                    <div class="summary-item final-total">
                        <span class="summary-label">Total:</span>
                        <span class="summary-value" id="finalPrice">{{number_format($totalPrice)}} Kyats</span>
                    </div>

                    <button class="action-btn btn-primary" id="orderBtn">
                        Proceed To Checkout
                    </button>

                    <button class="action-btn btn-secondary" id="clearBtn">
                        Clear Cart
                    </button>
                </div>
            </div>
            @else
            <div class="col-12">
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Your cart is empty</h3>
                    <p>Looks like you haven't added any items to your cart yet.</p>
                    <a href="{{ route('user#products') }}" class="btn btn-primary mt-3">Continue Shopping</a>
                </div>
            </div>
            @endif
        </div>
    </div>
    <!-- Toast notifications container -->
    <div class="toast-container" id="toastContainer"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        // Enhanced Toast notification function
        function showToast(message, type = 'info', duration = 3000) {
            const toastContainer = $('#toastContainer');
            const toastId = 'toast-' + Date.now();

            const toast = $(`
                <div class="toast ${type}" id="${toastId}">
                    <div class="toast-content">${message}</div>
                    <button class="toast-close">&times;</button>
                </div>
            `);

            // Add click event to close button
            toast.find('.toast-close').click(function() {
                $(this).closest('.toast').remove();
            });

            // Add to container
            toastContainer.append(toast);

            // Show toast with animation
            setTimeout(() => {
                $('#' + toastId).addClass('show');
            }, 100);

            // Auto remove after duration
            if (duration > 0) {
                setTimeout(() => {
                    $('#' + toastId).removeClass('show');
                    setTimeout(() => {
                        $('#' + toastId).remove();
                    }, 300);
                }, duration);
            }

            return toastId;
        }

        // Update totals function
        function updateTotals() {
            let subTotal = 0;

            $('.cart-item').each(function() {
                const price = parseInt($(this).find('.price').text().replace(/[^0-9]/g, ''));
                const qty = parseInt($(this).find('.qty-input').val());
                const total = price * qty;

                $(this).find('.total-price').text(total.toLocaleString() + ' Kyats');
                subTotal += total;
            });

            // Since no tax or delivery fee, total = subtotal
            $('#subTotalPrice').text(subTotal.toLocaleString() + ' Kyats');
            $('#finalPrice').text(subTotal.toLocaleString() + ' Kyats');
        }

        // Update cart quantity via AJAX
        function updateCartQuantity(item, previousQty) {
            const productId = item.find('.productId').val();
            const orderId = item.find('.orderId').val();
            const qty = item.find('.qty-input').val();

            $.ajax({
                type: 'POST',
                url: '/user/ajax/update-cart',
                data: {
                    _token: '{{ csrf_token() }}',
                    productId: productId,
                    orderId: orderId,
                    qty: qty
                },
                success: function(response) {
                    if (response.status === 'error') {
                        showToast(response.message, 'error');
                        // Revert to previous value
                        item.find('.qty-input').val(previousQty);
                        updateTotals();
                    }
                    // No success toast for quantity updates
                },
                error: function(xhr) {
                    showToast('Error updating cart quantity', 'error');
                    // Revert to previous value
                    item.find('.qty-input').val(previousQty);
                    updateTotals();
                }
            });
        }

        // Plus button click with stock validation
        $('.btn-plus').click(function() {
            const item = $(this).closest('.cart-item');
            const input = $(this).siblings('.qty-input');
            const maxQuantity = parseInt(item.data('max-quantity'));
            let value = parseInt(input.val());
            const previousQty = value;
            const productName = item.find('.product-name').text();

            // Check if we can increase quantity
            if (value < maxQuantity) {
                input.val(value + 1);
                updateTotals();
                updateCartQuantity(item, previousQty);
            } else {
                showToast(`Only ${maxQuantity} units available`, 'success');
            }
        });

        // Minus button click
        $('.btn-minus').click(function() {
            const item = $(this).closest('.cart-item');
            const input = $(this).siblings('.qty-input');
            let value = parseInt(input.val());
            const previousQty = value;

            if (value > 1) {
                input.val(value - 1);
                updateTotals();
                updateCartQuantity(item, previousQty);
            }
        });

        // Remove item
        $('.btn-remove').click(function() {
            const item = $(this).closest('.cart-item');
            const productId = item.find('.productId').val();
            const orderId = item.find('.orderId').val();

            $.ajax({
                type: 'GET',
                url: '/user/ajax/clear/current/product',
                data: {
                    productId: productId,
                    orderId: orderId
                },
                success: function(response) {
                    item.remove();
                    updateTotals();

                    // If cart is empty, reload page to show empty state
                    if ($('.cart-item').length === 0) {
                        setTimeout(() => {
                            location.reload();
                        }, 500);
                    }
                },
                error: function(xhr) {
                    showToast('Error removing item from cart', 'error');
                }
            });
        });

        // Clear cart
        $('#clearBtn').click(function() {
            $.ajax({
                type: 'GET',
                url: '/user/ajax/clear/cart',
                success: function(response) {
                    // Remove all cart items from view
                    $('.cart-item').remove();
                    updateTotals();

                    // Reload to show empty state
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                },
                error: function(xhr) {
                    showToast('Error clearing cart', 'error');
                }
            });
        });

        // Place order with stock validation
        $('#orderBtn').click(function() {
            // First check all items for stock availability
            let outOfStockItems = [];

            $('.cart-item').each(function() {
                const item = $(this);
                const productName = item.find('.product-name').text();
                const quantity = parseInt(item.find('.qty-input').val());
                const maxQuantity = parseInt(item.data('max-quantity'));

                if (quantity > maxQuantity) {
                    outOfStockItems.push({
                        name: productName,
                        requested: quantity,
                        available: maxQuantity
                    });
                }
            });

            // If any items are out of stock, show error and don't proceed
            if (outOfStockItems.length > 0) {
                let errorMessage = 'Some items exceed available stock:<br>';
                outOfStockItems.forEach(item => {
                    errorMessage += `• ${item.name}: ${item.requested} requested, ${item.available} available<br>`;
                });
                errorMessage += '<br>Please adjust quantities before proceeding.';

                showToast(errorMessage, 'error', 5000);
                return;
            }

            // If all items are in stock, proceed with order
            let orderList = [];
            let randomCode = Math.floor(Math.random() * 10000000001);

            $('.cart-item').each(function() {
                orderList.push({
                    'user_id': $(this).find('.userId').val(),
                    'product_id': $(this).find('.productId').val(),
                    'qty': $(this).find('.qty-input').val(),
                    'total': parseInt($(this).find('.total-price').text().replace(/[^0-9]/g, '')),
                    'order_code': 'POS' + randomCode
                });
            });

            // Show loading toast
            const loadingToast = showToast('Processing your order...', 'info', 0);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: 'POST',
                url: '/user/ajax/order',
                data: {
                    orders: orderList
                },
                success: function(response) {
                    // Remove loading toast
                    $('#' + loadingToast).remove();

                    if (response.status === "true") {
                        showToast('Order placed successfully!', 'success', 2000);
                        setTimeout(() => {
                            // Redirect to history page instead of product page
                            window.location.href = '/user/history';
                        }, 2000);
                    } else {
                        showToast('Error placing order: ' + response.message, 'error');
                    }
                },
                error: function(xhr) {
                    // Remove loading toast
                    $('#' + loadingToast).remove();

                    let errorMessage = 'Error placing order. Please try again.';
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.message) {
                            errorMessage = response.message;
                        }
                    } catch (e) {
                        // Use default error message
                    }
                    showToast(errorMessage, 'error');
                }
            });
        });

        // Initial totals calculation
        updateTotals();
    });
</script>
@endsection