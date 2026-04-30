@extends('layouts.app')
@section('title', 'Active Borrows')

@section('content')

<div class="page-eyebrow">Restricted // Active Field Records</div>
<div class="page-title">Active &amp;</div>
<div class="page-subtitle" style="margin-bottom:20px">Field Records</div>

<div class="canvas-divider"></div>

@if($borrows->isEmpty())
    <div style="font-family:'Special Elite',serif;font-size:13px;color:#6a5030;padding:20px 0">No active borrows on record.</div>
@else
<table class="archive-table">
    <thead>
        <tr>
            <th>Operative</th>
            <th>Item</th>
            <th>Category</th>
            <th>Borrowed</th>
            <th>Due Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @foreach($borrows as $borrow)
        <tr>
            <td>{{ $borrow->user->name }}</td>
            <td><span style="font-family:'Cinzel',serif;font-size:11px;font-weight:700">{{ $borrow->item->name }}</span></td>
            <td>{{ $borrow->item->category }}</td>
            <td>{{ $borrow->borrowed_at->format('d M Y') }}</td>
            <td style="{{ $borrow->due_date->isPast() ? 'color:#8b1a1a;font-weight:700' : '' }}">
                {{ $borrow->due_date->format('d M Y') }}
            </td>
            <td>
                @if($borrow->due_date->isPast())
                    <span class="badge-overdue">Overdue</span>
                @else
                    <span class="badge-available">Active</span>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif

@endsection