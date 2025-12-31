<?php

namespace App\Http\Controllers;

use http\Env\Response;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $request->user()->addresses;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'country' => 'required',
            'city' => 'required',
            'street' => 'required',
            'house_number' => 'required',
            'postal_code' => 'required',
        ]);
        $request->user()->addresses()->create($validatedData);
        return response()->json(["message" => "address saved succesfully"], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request ,string $id)
    {
        return $request->user()->addresses->find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'country' => 'required',
            'city' => 'required',
            'street' => 'required',
            'house_number' => 'required',
            'postal_code' => 'required',
        ]);
        $request->user()->addresses->find($id)->update($validatedData);
        return response()->json(["message" => "address updated succesfully"], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request , string $id)
    {
        $request->user()->addresses->find($id)->delete();
        return response()->json(["message" => "address deleted succesfully"], 201);
    }
}
