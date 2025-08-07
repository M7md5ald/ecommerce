<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function showfrontend(){
        $userproducts = Product::all();
        return view('frontend.index', compact('userproducts'));
    }
}
