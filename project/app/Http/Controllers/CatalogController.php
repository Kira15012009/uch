<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'subcategory', 'manufacturer', 'variants.size']);
        $canFilter = auth()->check();

        if ($canFilter) {
            if ($search = trim((string) $request->input('search'))) {
                $query->where(function ($q) use ($search) {
                    // Используем ilike для PostgreSQL
                    $q->where('name', 'ilike', "%{$search}%")
                      ->orWhere('description', 'ilike', "%{$search}%")
                      ->orWhere('composition', 'ilike', "%{$search}%");
                });
            }

            if ($categoryId = $request->input('category_id')) {
                $query->where('category_id', $categoryId);
            }

            if ($subcategoryId = $request->input('subcategory_id')) {
                $query->where('subcategory_id', $subcategoryId);
            }

            if ($manufacturerId = $request->input('manufacturer_id')) {
                $query->where('manufacturer_id', $manufacturerId);
            }

            if ($request->filled('price_from')) {
                $query->where('price', '>=', (float) $request->input('price_from'));
            }
            if ($request->filled('price_to')) {
                $query->where('price', '<=', (float) $request->input('price_to'));
            }

            $sort = $request->input('sort', 'name_asc');
            match ($sort) {
                'price_asc'  => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'name_desc'  => $query->orderBy('name', 'desc'),
                default      => $query->orderBy('name', 'asc'),
            };
        } else {
            $query->orderBy('name');
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();
        $manufacturers = Manufacturer::orderBy('name')->get();

        return view('catalog.index', compact(
            'products', 'categories', 'subcategories', 'manufacturers', 'canFilter'
        ));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'subcategory', 'manufacturer', 'variants.size']);
        return view('catalog.show', compact('product'));
    }
}