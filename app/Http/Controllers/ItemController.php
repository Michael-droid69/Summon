<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
class ItemController extends Controller
{
public function index(Request $request)
{
    $category = $request->query('category');

    $items = Item::when($category, function ($query) use ($category) {
            return $query->where('category', $category);
        })
        ->orderBy('name')
        ->get();

    $categories = Item::select('category')->distinct()->pluck('category');

    return view('user.catalog', compact('items', 'categories', 'category'));
}

// Show a single item detail page
public function show(Item $item)
{
    return view('user.item-detail', compact('item'));
}
}
