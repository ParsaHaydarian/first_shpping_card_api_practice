<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellController extends Controller
{
    public function index(Request $request){
        return $request->user()->sells;
    }
    public function store(Request $request , $orders){
        $request->user()->sells()->create($orders->toJson());
    }
}
