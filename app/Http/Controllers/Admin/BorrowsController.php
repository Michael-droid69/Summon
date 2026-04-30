<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrow;

class BorrowsController extends Controller
{
public function index()
{
    $borrows = Borrow::with(['user', 'item'])
        ->where('status', 'active')
        ->orderBy('due_date')
        ->get();

    return view('admin.borrows', compact('borrows'));
}}
