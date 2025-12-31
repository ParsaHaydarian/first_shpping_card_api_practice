<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Product;

class OrderController extends Controller
{
    public function order(Request $request , $id){
        $product = Product::query()->find($id);

        if($product->quantity < $request->quantity){
            return response()->json(["message" => "To Match"], 400);
        }

        Order::query()->create([
            "quantity" => $request->quantity,
            "product_id" => $product->id,
            "user_id" => $request->user()->id
        ]);

        return response()->json(['message' => "add to orders"]);
    }
    public function update_order(Request $request , $id){
        $validatedData = $request->validate([
            "quantity" => "required|integer",
        ]);
        $user = $request->user();
        $order = $user->orders()->find($id);
        if($validatedData->quantity > $order->quantity){
            return response()->json(["message" => "To Match"], 400);
        }
        $user->orders()->find($id)->update($validatedData);
        return response()->json(['message' => "update order"]);
    }

    public function delete_order(Request $request , $id){
        $user = $request->user();
        $user->orders()->find($id)->delete();
        return response()->json(['message' => "delete order"]);
    }

    public function show_order(Request $request){
        return response()->json([
            $request->user()->orders()->get()
        ]);
    }
}
