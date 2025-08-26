<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\products;

class ProductController extends Controller
{
    
     public function index(){
        $products = products::with('user')->get();
        return view("products.index");
    }

    public function submit(Request $request){
        $validated = $request->validate([
            'name' => 'required|min:3',
            'description' => 'required|min:10',
            'price' => 'required|numeric',
        ]);
        products::create($validated);
    }

    public function fakest(){
        $faker = Faker\Factory::create();
        echo $faker->name();
    }
    
    public function sort($category){
        $category = strtolower($category);
       $products = products::where('category',$category )->get();
       return view('productsort', compact('products'));
    }

}
