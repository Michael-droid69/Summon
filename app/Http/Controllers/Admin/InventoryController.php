<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
class InventoryController extends Controller
{
public function index()
{
    $items = Item::orderBy('category')->orderBy('name')->get();
    return view('admin.inventory', compact('items'));
}

// Add a new item to inventory
public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'category'    => 'required|in:Blades,Projectiles,Scrolls,Armor,Trinkets,Spirit Walkers,Grafts,Kakusa',
        'description' => 'nullable|string',
    ]);

    Item::create($request->only('name', 'category', 'description'));

    return back()->with('success', 'Item added to inventory.');
}

// Remove an item (only if not currently borrowed)
public function destroy(Item $item)
{
    if ($item->status === 'borrowed') {
        return back()->with('error', 'Cannot remove a currently borrowed item.');
    }

    $item->delete();
    return back()->with('success', 'Item removed.');
}
}
