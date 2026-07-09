<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {

        $products = Product::all();

        return view('products', [
            'products' => $products
        ]);
    }

    public function create()
    {
        return view('create-product');
    }
    //บันทึกข้อมูล
    public function store(Request $request)
    {
        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect('/products');
    }
}
