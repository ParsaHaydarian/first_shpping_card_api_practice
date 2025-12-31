<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShoperController extends Controller
{
    public function register(Request $request){
        $user = $request->user();
        $validatedData = $request->validate([
            "shop_name" => "required",
            "shop_description" => "required",
            "shop_logo" => "image|mimes:jpeg,png,jpg,gif,svg|max:2048",
        ]);

        $shop_account = $user->shop()->create($validatedData);
        $token = $user->createToken('shopper_token' , ['user' , 'seller'])->plainTextToken;

        return response()->json(["shop_account" => $shop_account, "token" => $token]);
    }
}
