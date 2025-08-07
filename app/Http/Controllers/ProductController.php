<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function create(){
        $categories = Category::all();
        return view('product.create', compact('categories'));
    }

    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'price'=>$request->price,
            'quantity'=>$request->quantity,
            'image'=>$imagePath,
            'category_id'=>$request->category_id,
        ]);
        return redirect()->back()->with('success','Product has beed created successfully');
    }

    public function showall(){
        $products=Product::all();
        return view('product.showall', compact('products'));
    }

    public function delete($id){
        $product=Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success','Product has been deleted successfully');
    }

    public function edit($id){
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id){
        
        $product=Product::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name'=>$request->input('name'),
            'description'=>$request->input('description'),
            'price'=>$request->input('price'),
            'quantity'=>$request->input('quantity'),
            'image'=>$request->input('image'),
            'category_id'=>$request->input('category_id'),
        ]);

         return redirect()->route('product.showall')->with('message','category has been updated successfully.');
    }
}
