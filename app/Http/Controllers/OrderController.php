<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderList;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function orderList(){
        $order=Order::select('orders.*','users.name as user_name')
        ->leftJoin('users','users.id','orders.user_id')
        ->get();
        return view('admin.order.list',compact("order"));
    }

    public function changeStatus(Request $request){
        $order=Order::select('orders.*','users.name as user_name')
        ->leftJoin('users','users.id','orders.user_id')
        ->orderBy('created_at','desc');

       if($request ->orderStatus ==null){
       $order=$order->get();
       }
       else{
        $order=$order->where("orders.status",$request->orderStatus)->get();
       }

        return view('admin.order.list',compact("order"));
    }
    
    public function listInfo($orderCode) {
        $order = Order::where('order_code', $orderCode)->first();
        $orderList = OrderList::select('order_lists.*', 
            "users.name as user_name", 
            "products.images as product_image", 
            "products.name as product_name",
            "products.quantity as product_stock") // Add product stock info
            ->leftJoin('users', 'users.id', '=', 'order_lists.user_id')
            ->leftJoin('products', 'products.id', '=', 'order_lists.product_id')
            ->where("order_lists.order_code", $orderCode)
            ->get();

        return view("admin.order.productList", compact("orderList", "order"));
    }

    public function ajaxChangeStatus(Request $request){
        $order = Order::find($request->orderId);
        $oldStatus = $order->status;
        $newStatus = $request->status;

        // Handle stock adjustments based on status changes
        if ($oldStatus !== $newStatus) {
            $this->handleStockAdjustment($order, $oldStatus, $newStatus);
        }

        $order->update(['status' => $newStatus]);

        // Update all order list items status
        OrderList::where('order_code', $order->order_code)
                 ->update(['status' => $newStatus]);

        $orders = Order::select('orders.*','users.name as user_name')
            ->leftJoin('users','users.id','orders.user_id')
            ->get();
            
        return response()->json($orders, 200);
    }

    /**
     * Change status for individual order item
     */
    public function ajaxChangeItemStatus(Request $request)
    {
        $orderItem = OrderList::find($request->orderItemId);
        
        if (!$orderItem) {
            return response()->json(['status' => 'error', 'message' => 'Order item not found'], 404);
        }

        $oldStatus = $orderItem->status;
        $newStatus = $request->status;

        // Handle stock adjustments for individual item
        if ($oldStatus !== $newStatus) {
            $this->handleItemStockAdjustment($orderItem, $oldStatus, $newStatus);
        }

        $orderItem->update(['status' => $newStatus]);

        return response()->json([
            'status' => 'success', 
            'message' => 'Order item status updated'
        ], 200);
    }

    /**
     * Handle stock adjustments when order status changes
     */
    private function handleStockAdjustment($order, $oldStatus, $newStatus)
    {
        $orderLists = OrderList::where('order_code', $order->order_code)->get();

        foreach ($orderLists as $orderItem) {
            $this->handleItemStockAdjustment($orderItem, $oldStatus, $newStatus);
        }
    }

    /**
     * Handle stock adjustment for individual order item
     */
    private function handleItemStockAdjustment($orderItem, $oldStatus, $newStatus)
    {
        $product = Product::find($orderItem->product_id);
        
        if (!$product) return;

        // If order is being cancelled or rejected, restore stock
        if (($oldStatus !== 'cancelled' && $oldStatus !== 'refunded') && 
            ($newStatus === 'cancelled' || $newStatus === 'refunded')) {
            $product->quantity += $orderItem->qty;
            $product->save();
        }
        // If order was previously cancelled/refunded and is now being processed, deduct stock
        elseif (($oldStatus === 'cancelled' || $oldStatus === 'refunded') && 
               ($newStatus === 'processing' || $newStatus === 'completed')) {
            // Only deduct if there's sufficient stock
            if ($product->quantity >= $orderItem->qty) {
                $product->quantity -= $orderItem->qty;
                $product->save();
            }
        }
        // If changing from pending to processing/completed, deduct stock
        elseif ($oldStatus === 'pending' && 
               ($newStatus === 'processing' || $newStatus === 'completed')) {
            // Only deduct if there's sufficient stock
            if ($product->quantity >= $orderItem->qty) {
                $product->quantity -= $orderItem->qty;
                $product->save();
            }
        }
    }

    /**
     * Get order statistics for dashboard
     */
    public function getOrderStatistics()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        return response()->json([
            'total' => $totalOrders,
            'pending' => $pendingOrders,
            'completed' => $completedOrders,
            'cancelled' => $cancelledOrders
        ]);
    }
}