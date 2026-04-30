<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
{
    $borrows = auth()->user()->borrows()
        ->with('item')
        ->latest()
        ->get();

    return view('user.dashboard', compact('borrows'));
}
}
