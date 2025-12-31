<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Product;
class ProductController extends Controller
{
    public function getProducts(Request $request){
        return $request->user()->shop->products;
    }

    public function addProduct(Request $request){
        $user = $request->user();
        $validated = $request->validate([
            'name' => 'required',
            'price' => 'required',
            'quantity' => 'required',
            'images' => 'required|array|image',
            'description' => 'required',
            'discount' => 'required',
        ]);

        $validated['price_after_discount'] = $validated['price'] * ($validated['discount'] / 100);
        $user->shop->products()->create($validated);

        return response()->json(['message' => 'Product added successfully']);
    }

    public function removeProduct(Request $request , int $id){
        $user = $request->user();
        $user->shop->products()->where('id', $id)->delete();
        return response()->json(['message' => 'Product removed successfully']);
    }
    public function updateProduct(Request $request , $id){
        $user = $request->user();
        $validated = $request->validate([
            'name' => 'required',
            'price' => 'required',
            'quantity' => 'required',
            'images' => 'required',
            'description' => 'required',
            'discount' => 'required',
        ]);

        $validated['price_after_discount'] = $validated['price'] * ($validated['discount'] / 100);
        $user->shop->products()->where('id', $id)->update($validated);
        return response()->json(['message' => 'Product updated successfully']);
    }

    public function buy_product(Request $request , $id){

        $user = $request->user();

        $address = $user->addresses()->find($id);
//        $orders = $user->orders;
        $orders = Order::query()
            ->where('user_id', $user->id)
            ->with(['product'])
            ->get();
        foreach ($orders as $order){
            //take the number and product of the order
            $quantity = $order->quantity;
            $product = $order->product;
            //removes the amounth from the bar
            $product->quantity -= $quantity;
            $product->save();
        }
        $user->sells()->create([
            "address" => $address,
            "shopping_cart" => $user->orders->toJson(),
        ]);
        $user->orders()->delete();

        return response()->json(['message' => 'Product buy successfully']);
    }

    public function addImage(Request $request , $id){
        $user = $request->user();
        $validated = $request->validate([
            'image' => 'required|image',
        ]);
    }
}
