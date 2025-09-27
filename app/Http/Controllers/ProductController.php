<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');

        $products = Product::where('name', 'LIKE', "%{$query}%")
                          ->orWhere('description', 'LIKE', "%{$query}%")
                          ->get();

            // Static categories for demo
            $categories = [
                'Women Clothing',
                'Men Clothing',
                'Kids',
                'Shoes',
                'Jewelry & Accessories',
                'Bags',
            ];

            // Find matching categories
            $matchedCategories = collect($categories)->filter(function($cat) use ($query) {
                return stripos($cat, $query) !== false;
            });

            // Find matching products
            $products = Product::where('name', 'LIKE', "%{$query}%")
                              ->orWhere('description', 'LIKE', "%{$query}%")
                              ->get();

            return view('search-results', [
                'products' => $products,
                'categories' => $matchedCategories,
                'query' => $query,
            ]);
    }
}
