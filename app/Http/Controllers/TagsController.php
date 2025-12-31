<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;
class TagsController extends Controller
{
    public function add_tag_product(Request $request , $id){
        //shopper can add tags to its products for better searching
        $validate = $request->validate([
            'name' => 'required',
        ]);
        $user = $request->user();
        $product = $user->shop->products()->findOrFail($id);

        //if tag exists it attach its id and if not it make tag and than attach its id
        $exists = Tag::query()->where('name', $request->tag)->first();
        if($exists){
            $product->tags()->attach($exists->id);
        }else{
            $new_tag = Tag::query()->create($validate);
            $product->tags()->attach($new_tag->id);
        }

        return response()->json(['success' => 'Product Tag added successfully']);
    }
    public function search(Request $request , $tag){
        //user can search using this function based on the tag name
        $tag = Tag::query()->where('name', $tag)->first()->products();
        return response()->json($tag->get());
    }
}
