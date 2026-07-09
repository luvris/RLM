<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HelloController extends Controller
{

    public function index()
    {
        $name = 'Aing';
        $age  = 25;
        $city = 'Chiang Mai';

        return view('hello', [
            'name' => $name,
            'age' => $age,
            'city' => $city
        ]);
    }

    public function about()
    {
        return view('about');
    }
}
