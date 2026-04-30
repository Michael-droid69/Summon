<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrow;
use App\Models\Item;
class BorrowController extends Controller
{
    public function store(Item $item)
{
    // Block if item is already borrowed
    if ($item->status === 'borrowed') {
        return back()->with('error', 'This item is already borrowed.');
    }

    // Create the borrow record (default 7-day loan)
    Borrow::create([
        'user_id'     => auth()->id(),
        'item_id'     => $item->id,
        'borrowed_at' => now(),
        'due_date'    => now()->addDays(7),
        'status'      => 'active',
    ]);

    // Mark item as borrowed
    $item->update(['status' => 'borrowed']);

    return redirect()->route('user.dashboard')
        ->with('success', 'Item borrowed successfully.');
}

// Mark a borrow as returned
public function return(Borrow $borrow)
{
    // Only the owner can return it
    if ($borrow->user_id !== auth()->id()) {
        abort(403);
    }

    $borrow->update([
        'status'      => 'returned',
        'returned_at' => now(),
    ]);

    $borrow->item->update(['status' => 'available']);

    return redirect()->route('user.dashboard')
        ->with('success', 'Item returned.');
}
}
