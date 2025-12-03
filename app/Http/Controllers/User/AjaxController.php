<?php

namespace App\Http\Controllers\User;

use Carbon\Carbon;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderList;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Expr\FuncCall;

class AjaxController extends Controller
{
    //
    public function pizzaList(Request $request)
    {
        if ($request->status == 'desc') {
            $data = Product::orderBy('created_at', 'desc')->paginate(9);
        } else {
            $data = Product::orderBy('created_at', 'asc')->paginate(9);
        }

        return response()->json($data, 200);
    }


    public function checkCart(Request $request)
{
    $userId = $request->userId;
    $productId = $request->pizzaId;

    // Check if the item already exists in the user's cart
    $existingCart = Cart::where('user_id', $userId)
                        ->where('product_id', $productId)
                        ->first();

    return response()->json([
        'exists' => $existingCart ? true : false,
        'quantity' => $existingCart ? $existingCart->qty : 0
    ], 200);
}

public function addToCart(Request $request)
{
    $userId = $request->userId;
    $productId = $request->pizzaId;
    $qty = $request->count ?? 1;

    // Get the product with stock validation
    $product = Product::find($productId);
    
    if (!$product) {
        return response()->json([
            'status' => 'error',
            'message' => 'Product not found'
        ], 404);
    }

    // Check stock availability
    if (!$product->isInStock()) {
        return response()->json([
            'status' => 'error',
            'message' => 'This product is out of stock'
        ], 400);
    }

    if (!$product->hasStock($qty)) {
        return response()->json([
            'status' => 'error',
            'message' => 'Insufficient stock. Only ' . $product->quantity . ' available'
        ], 400);
    }

    // Check if the item already exists in the user's cart
    $existingCart = Cart::where('user_id', $userId)
                        ->where('product_id', $productId)
                        ->first();

    if ($existingCart) {
        // ✅ Instead of updating qty, return "exists"
        return response()->json([
            'status' => 'exists',
            'message' => 'Item already added to cart'
        ], 200);
    } else {
        Cart::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'qty' => $qty,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        
        // Calculate remaining stock for new item
        $remainingStock = $product->quantity - $qty;
    }

    // Get total quantity for badge update
    $totalQty = Cart::where('user_id', $userId)->sum('qty');

    return response()->json([
        'status' => 'success',
        'message' => 'Add to Cart Complete',
        'cartCount' => $totalQty,
        'remainingStock' => $remainingStock
    ], 200);
}

public function order(Request $request)
{
    $total = 0;

    if (!$request->has('orders') || !is_array($request->orders)) {
        return response()->json(['status' => 'false', 'message' => 'Invalid order data.'], 400);
    }

    // Validate stock first
    foreach ($request->orders as $item) {
        $product = Product::find($item['product_id']);
        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found'
            ], 400);
        }

        if ($product->quantity < $item['qty']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Insufficient stock for ' . $product->name . '. Only ' . $product->quantity . ' available'
            ], 400);
        }
    }

    $orderCode = 'POS' . date('YmdHis') . rand(100, 999);

    // Process the order
    foreach ($request->orders as $item) {
        $product = Product::find($item['product_id']);
        
        $data = OrderList::create([
            'user_id'    => $item['user_id'],
            'product_id' => $item['product_id'],
            'qty'        => $item['qty'],
            'unit_price' => $product->price, // Store current price
            'total'      => $item['total'],
            'order_code' => $orderCode,
            'status'     => 'pending'
        ]);
        
        // Deduct from product stock
        $product->quantity -= $item['qty'];
        $product->save();
        
        $total += $data->total;
    }

    // Create the summary order
    Order::create([
        'user_id'     => Auth::id(),
        'order_code'  => $orderCode,
        'total_price' => $total + 3000,
        'status'      => 0
    ]);

    // Clear the cart
    Cart::where('user_id', Auth::id())->delete();

    return response()->json([
        'status' => 'true', 
        'message' => 'Order placed successfully',
        'order_code' => $orderCode
    ], 200);
}

public function updateCart(Request $request)
{
    $productId = $request->productId;
    $orderId = $request->orderId;
    $qty = $request->qty;

    // Get the product to check stock
    $product = Product::find($productId);
    
    if (!$product) {
        return response()->json([
            'status' => 'error',
            'message' => 'Product not found'
        ], 404);
    }

    // Check if requested quantity exceeds available stock
    if ($qty > $product->quantity) {
        return response()->json([
            'status' => 'error',
            'message' => 'Cannot update quantity. Only ' . $product->quantity . ' available'
        ], 400);
    }

    $cartItem = Cart::find($orderId);
    
    if ($cartItem) {
        $cartItem->qty = $qty;
        $cartItem->save();

        return response()->json(['status' => 'success', 'message' => 'Cart updated']);
    } else {
        return response()->json(['status' => 'error', 'message' => 'Cart item not found'], 404);
    }
}

    public function clearCart()
    {
        Cart::where('user_id', Auth::user()->id)->delete();
    }
    public function clearCurrentProduct(Request $request)
    {
        Cart::where('user_id', Auth::user()->id)
            ->where('product_id', $request->productId)
            ->where('id', $request->orderId)
            ->delete();
    }
}
