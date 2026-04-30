<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrow;
use App\Models\ExtensionRequest;
use App\Models\Item;
class DashboardController extends Controller
{
public function index()
{
    $totalItems      = Item::count();
    $borrowedItems   = Item::where('status', 'borrowed')->count();
    $availableItems  = Item::where('status', 'available')->count();
    $pendingApprovals = ExtensionRequest::where('status', 'pending')->count();
    $activeBorrows   = Borrow::where('status', 'active')->count();

    return view('admin.dashboard', compact(
        'totalItems',
        'borrowedItems',
        'availableItems',
        'pendingApprovals',
        'activeBorrows'
    ));
}}
