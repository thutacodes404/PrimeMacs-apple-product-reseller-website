<?php

namespace App\Http\Controllers\User;

use Carbon\Carbon;
use App\Models\Cart;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\OrderList;

class UserController extends Controller
{
    //
public function product()
{
    $pizza = Product::when(request('key'), function($query){
                    $query->where('products.name','like','%'.request('key').'%');
                })
                ->orderBy('created_at','desc')
                ->get();
                
    // Fetch categories with the product count
    $category = Category::withCount('products')->get();

    $cart = null;
    $history = null;
    if(Auth::check()){
        $cart     = Cart::where('user_id', Auth::user()->id)->get();
        $history  = Order::where('user_id', Auth::user()->id)->get();
    }

    return view('user.main.products', compact('pizza','category','cart','history'));
}

    public function changePasswordPage(){
        return view ('user.password.change');
    }
    public function changePassword(Request $request){
        $this->passwordValidationCheck($request);
        $currentUserId=Auth::user()->id;
        $user=User::select('password')->where('id',$currentUserId)->first();
        $dbPassword=$user->password;
        if(Hash::check($request->oldPassword,$dbPassword)){
         User::where('id',Auth::user()->id)->update([
         'password'=>Hash::make($request->newPassword)]);
        //  Auth::logout();
         return back()->with(['changeSuccess'=>'Password Changed....']);
        }
        return back()->with(['notMatch'=>'Fking Wrong Password!']);
    }
    public function accountChangePage(){
        return view('user.profile.account');
    }
public function filter($categoryId)
{
    // Fetch products of the selected category
    $pizza = Product::where('category_id', $categoryId)
                    ->orderBy('created_at', 'desc')
                    ->get();

    // Fetch all categories with product count
    $category = Category::withCount('products')->get();

    // Fetch cart and history data
    $cart = null;
    $history = null;
    if (Auth::check()) {
        $cart = Cart::where('user_id', Auth::user()->id)->get();
        $history = Order::where('user_id', Auth::user()->id)->get();
    }

    // Pass data to the view
    return view('user.main.products', compact('pizza', 'category', 'cart', 'history'));
}


public function history(){
    $sort = request('sort', 'newest');
    
    $order = Order::where('user_id', Auth::user()->id)
                ->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc')
                ->paginate(4);
                
    return view('user.main.history', compact('order'));
}


    public function listInfo($orderCode) {
    $order = Order::where('order_code', $orderCode)->first();
    $orderList = OrderList::select('order_lists.*', 
        "users.name as user_name", 
        "products.images as product_image", 
        "products.name as product_name")
        ->leftJoin('users', 'users.id', '=', 'order_lists.user_id') // Fix join condition
        ->leftJoin('products', 'products.id', '=', 'order_lists.product_id')
        ->where("order_lists.order_code", $orderCode)
        ->get();

    return view("user.main.order_details", compact("orderList", "order"));
}


public function home()
{
    // Fetch the latest 3 products (or modify the condition based on your need)
    $pizza = Product::orderBy('created_at', 'desc')->take(3)->get(); // Get the latest 3 products

    // Fetch categories with product count (optional, if needed for the page)
    $category = Category::withCount('products')->get();

    $history = null;
    $cart = null;
    if (Auth::check()) {
        $history = Order::where('user_id', Auth::id())->get();

    // Fetch cart and history data (if needed for the page)
    $cart = Cart::where('user_id', Auth::user()->id)->get();
    }

    // Pass the data to the view
    return view('user.main.home', compact('pizza', 'category', 'cart', 'history'));
}

    public function about(){
        return view('user.main.about');
    }

    public function accountChange($id, Request $request)
{
    $this->accValidationCheck($request);

    $data = $this->getUserData($request);

    if ($request->hasFile('image')) {
        $user = User::findOrFail($id);

        // Delete old image if exists
        if ($user->image) {
            Storage::delete('public/user/' . $user->image);
        }

        // Generate unique file name and store
        $fileName = uniqid() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->storeAs('public/user', $fileName);

        // Update image field
        $data['image'] = $fileName;
    }

    User::where('id', $id)->update($data);

    return back()->with(['updateSuccess' => 'Account updated successfully.']);
}

    public function userList(){
        $users=User::where('role','user')
        ->paginate(3);
        return view("admin.user.list",compact('users'));
    }

    public function pizzaDetails($pizzaId){
        $pizza=Product::where('id',$pizzaId)->first();
        $pizzaList=Product::get();
        return view('user.main.details',compact('pizza','pizzaList'));
    }


    public function cartList(){
    $cartList = Cart::with('product') // Eager load the product relationship
        ->where('user_id', Auth::user()->id)
        ->get();
    
    $totalPrice = 0;
    foreach($cartList as $c){
        $totalPrice += $c->product->price * $c->qty;
    }
    
    return view('user.main.cart', compact('cartList', 'totalPrice'));
}



    public function userChangeRole(Request $request){
        $updateSource=[
            'role' => $request->role
        ];
            User::where('id',$request->userId)->update($updateSource);
    }
    private function passwordValidationCheck($request){
        Validator::make($request->all(),[
            'oldPassword'=>'required|max:12',
            'newPassword'=>'required|min:6|max:12',
            'confirmPassword'=>'required|min:6|same:newPassword'
        ],[
            'oldPassword.required'=> 'so stupid'
        ])->validate();
    }
    private function getUserData($request){
        return [
            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'address' => $request->address,
            'updated_at' => Carbon::now(),
        ];
    }
    private function accValidationCheck($request){
        Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required',
            'gender' => 'required',
            'image' => 'mimes:png,jpg,jpeg,webp|file',
            'phone' => 'required',
            'address' => 'required',
        ])->validate();
    }

    public function userDelete($id){
        User::where('id',$id)->delete();
        return redirect()->route('admin#userList')->with(['deleteSuccess'=>'Subject Destroyed Successfully...']);
    }

    public function userDetail($id){
        $users = User::select('users.*')->where("users.id",$id)->first();
        return view('admin.user.detail',compact('users'));
    }

}
