<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExtensionRequest;

class ApprovalController extends Controller
{
public function index()
{
    $requests = ExtensionRequest::with(['borrow.user', 'borrow.item'])
        ->where('status', 'pending')
        ->latest()
        ->get();

    return view('admin.approvals', compact('requests'));
}

// Approve a request — extends the due date
public function approve(ExtensionRequest $extensionRequest)
{
    $borrow = $extensionRequest->borrow;

    // Push the due date forward by the requested days
    $borrow->update([
        'due_date' => \Carbon\Carbon::parse($borrow->getRawOriginal('due_date'))->addDays((int) $extensionRequest->requested_days),
    ]);

    $extensionRequest->update(['status' => 'approved']);

    return back()->with('success', 'Request approved. Due date extended.');
}

// Reject a request
public function reject(Request $request, ExtensionRequest $extensionRequest)
{
    $extensionRequest->update([
        'status'     => 'rejected',
        'admin_note' => $request->admin_note,
    ]);

    return back()->with('success', 'Request rejected.');
}}
