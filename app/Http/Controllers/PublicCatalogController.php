<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class PublicCatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'subCategory']);

        // Filter berdasarkan pencarian nama atau brand
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $items = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::withCount('items')->get();

        return view('public.catalog.index', compact('items', 'categories'));
    }

    public function show(Item $item)
    {
        $item->load(['category', 'subCategory', 'photos']);
        return view('public.catalog.show', compact('item'));
    }
}