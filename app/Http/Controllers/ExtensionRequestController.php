<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrow;
use App\Models\ExtensionRequest;

class ExtensionRequestController extends Controller
{
    public function show(Borrow $borrow)
{
    if ($borrow->user_id !== auth()->id()) abort(403);
    return view('user.extension-form', compact('borrow'));
}
public function store(Request $request, Borrow $borrow)
{
    // Only the borrow owner can request extension
    if ($borrow->user_id !== auth()->id()) {
        abort(403);
    }

    // Only allow the fixed day options
    $request->validate([
        'requested_days' => 'required|in:3,7,14',
        'reason'         => 'nullable|string|max:500',
    ]);

    // Block if there's already a pending request
    $alreadyPending = $borrow->extensionRequests()
        ->where('status', 'pending')
        ->exists();

    if ($alreadyPending) {
        return back()->with('error', 'You already have a pending request for this borrow.');
    }

    ExtensionRequest::create([
        'borrow_id'      => $borrow->id,
        'requested_days' => $request->requested_days,
        'reason'         => $request->reason,
        'status'         => 'pending',
    ]);

    return back()->with('success', 'Extension request submitted.');
}
}
