<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    //product list
    public function list(){
        $pizzas = Product::select('products.*','categories.name as category_name')
        ->when(request('key'),function($query){
            $query->where('products.name','like','%'.request('key').'%');
        })
        ->leftJoin('categories','products.category_id','categories.id')
        ->orderBy('products.created_at','desc')
        ->paginate(3);

        $pizzas->appends(request()->all());

        return view('admin.product.pizzaList',compact('pizzas'));
    }

    //direct create page
    public function createPage(){
        $categories = Category::select('id','name')->get();
        return view('admin.product.create',compact('categories'));
    }

    //delete product
    public function delete($id){
        Product::where('id',$id)->delete();
        return redirect()->route('product#list')->with(['deleteSuccess'=>'Product deleted successfully!']);
    }

    //edit product
    public function edit($id){
        $pizza = Product::select('products.*','categories.name as category_name')
        ->leftJoin('categories','products.category_id','categories.id')
        ->where('products.id',$id)->first();

        return view('admin.product.edit',compact('pizza'));
    }

    //update product page
    public function updatePage($id){
        $pizza = Product::where('id',$id)->first();
        $category=Category::get();
        return view('admin.product.update',compact('pizza','category'));
    }

    //direct update
    public function update(Request $request){
        $this->productValidationCheck($request, "update");

        $product = Product::findOrFail($request->pizzaId);

        $currentImages = $product->images ?? [];
        if (is_string($currentImages)) $currentImages = json_decode($currentImages, true);
        if (!is_array($currentImages)) $currentImages = [];

        // Delete marked images
        if($request->has('deletedImages')){
            foreach($request->deletedImages as $deleted){
                if(Storage::exists('public/products/' . $deleted)){
                    Storage::delete('public/products/' . $deleted);
                }
                $currentImages = array_values(array_filter($currentImages, fn($img) => $img !== $deleted));
            }
        }

        // Add new uploads
        if($request->hasFile('pizzaImages')){
            foreach($request->file('pizzaImages') as $image){
                if($image->isValid()){
                    $fileName = uniqid().'_'.$image->getClientOriginalName();
                    $image->storeAs('public/products', $fileName);
                    $currentImages[] = $fileName;
                }
            }
        }

        $product->update([
            'category_id'  => $request->pizzaCategory,
            'name'         => $request->pizzaName,
            'description'  => $request->pizzaDesc,
            'price'        => $request->pizzaPrice,
            'waiting_time' => $request->pizzaWaitingTime,
            'quantity'     => $request->pizzaQuantity, // ✅ added
            'images'       => $currentImages
        ]);

        return redirect()->route('product#list')->with('success','Product updated successfully!');
    }

    //create product
    public function create(Request $request)
    {
        $this->productValidationCheck($request, "create");

        $data = $this->requestProductInfo($request);

        if ($request->hasFile('pizzaImages')) {
            $imageNames = [];
            foreach ($request->file('pizzaImages') as $image) {
                $fileName = uniqid().'_'.$image->getClientOriginalName();
                $image->storeAs('public/products', $fileName);
                $imageNames[] = $fileName;
            }
            $data['images'] = $imageNames;
        }

        Product::create($data);

        return redirect()->route('product#list')->with('success', 'Product created successfully!');
    }

    //extract request data
    private function requestProductInfo($request){
        return [
            'category_id'  => $request->pizzaCategory,
            'name'         => $request->pizzaName,
            'description'  => $request->pizzaDesc,
            'price'        => $request->pizzaPrice,
            'waiting_time' => $request->pizzaWaitingTime,
            'quantity'     => $request->pizzaQuantity, // ✅ added
        ];
    }

    //validation
    private function productValidationCheck($request, $action){
        $validationRules = [
            'pizzaName'        => 'required|min:4|unique:products,name,'.$request->pizzaId,
            'pizzaCategory'    => 'required',
            'pizzaDesc'        => 'required|min:6',
            'pizzaPrice'       => 'required|numeric',
            'pizzaWaitingTime' => 'required|integer|min:0',
            'pizzaQuantity'    => 'required|integer|min:0', // ✅ quantity validation
        ];

        if ($action == "create") {
            $validationRules['pizzaImages']   = 'required|array';
            $validationRules['pizzaImages.*'] = 'mimes:jpg,jpeg,png,webp|max:2048';
        } else {
            $validationRules['pizzaImages']   = 'nullable|array';
            $validationRules['pizzaImages.*'] = 'mimes:jpg,jpeg,png,webp|max:2048';
        }

        Validator::make($request->all(), $validationRules)->validate();
    }
}
