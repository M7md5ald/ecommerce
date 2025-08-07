<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function create(){
        return view('category.create');
    }

    public function addcategory(Request $request){
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Category::create([
            'name'=>$request->name,
        ]);
        return redirect()->back()->with('message','Category has been created successfully.');
    }

    public function showall(){
        $categories=Category::all();
        return view('category.showall', compact('categories'));
    }

    public function deletecategory($id){
        $category=Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('message','category has been deleted successfully.');
    }

    public function editcategory($id){
        $category=Category::findOrFail($id);
        return view('category.edit', compact('category'));
        
    }

    public function updatecategory(Request $request, $id){
        $category=Category::findOrFail($id);
        $category->update([
            'name'=>$request->input('name'),
        ]);
        return redirect()->route('category.showall')->with('message','category has been updated successfully.');
    }

}
