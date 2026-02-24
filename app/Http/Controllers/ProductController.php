<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function show($category)
    {
        $data = [
            'food-beverage' => ['Tea', 'Pasta', 'Indomie', 'Cimory'],
            'beauty-health' => ['Facial Wash', 'Toner', 'Sunscreen', 'Moisturizer'],
            'home-care' => ['Dish Soap', 'Floor Cleaners', 'Detergents'],
            'baby-kid' => ['Diapers', 'Breast Pumps', 'Strollers']
        ];

        if (!array_key_exists($category, $data)) {
            abort(404);
        }

        $products = $data[$category];

        return view('products', compact('products', 'category'));
    }
}