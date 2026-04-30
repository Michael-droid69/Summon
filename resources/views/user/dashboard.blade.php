@extends('layouts.app')
@section('title', 'Field Dossier')

@section('content')

<div class="page-eyebrow">Form 1a // Operative Standing</div>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px">
    <div>
        <div class="page-title">Field Dossier &amp;</div>
        <div class="page-subtitle">Active Burdens</div>
    </div>
    <div class="stamp"><span class="stamp-text">Active</span></div>
</div>

<div class="notice-block">
    <div class="notice-text">OPERATIVE NOTICE: All requisitioned items remain Department property. Failure to return by stated date initiates spectral collection protocol. Extensions are PRE-DETERMINED and non-negotiable; all requests require senior archivist approval.</div>
</div>

<div class="canvas-divider"></div>

@if($borrows->isEmpty())
    <div style="font-family:'Special Elite',serif;font-size:13px;color:#6a5030;padding:20px 0">
        No active requisitions. Visit the <a href="{{ route('items.index') }}" style="color:#8b1a1a">Requisition Index</a> to borrow items.
    </div>
@else
    <table class="archive-table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Category</th>
                <th>Borrowed</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($borrows as $borrow)
            <tr>
                <td>
                    <div style="font-family:'Cinzel',serif;font-size:11px;font-weight:700;color:#2a1a08">{{ $borrow->item->name }}</div>
                </td>
                <td>{{ $borrow->item->category }}</td>
                <td>{{ $borrow->borrowed_at->format('d M Y') }}</td>
                <td>
                    <span style="{{ $borrow->due_date->isPast() ? 'color:#8b1a1a;font-weight:700' : '' }}">
                        {{ $borrow->due_date->format('d M Y') }}
                    </span>
                </td>
                <td>
                    @if($borrow->status === 'active' && $borrow->due_date->isPast())
                        <span class="badge-overdue">Overdue</span>
                    @elseif($borrow->status === 'active')
                        <span class="badge-available">Active</span>
                    @else
                        <span class="badge-borrowed">Returned</span>
                    @endif
                </td>
                <td style="display:flex;gap:8px;flex-wrap:wrap">
                    @if($borrow->status === 'active')
                        <form method="POST" action="{{ route('borrow.return', $borrow) }}">
                            @csrf
                            <button type="submit" class="btn-ghost">Return</button>
                        </form>
                        @if(!$borrow->extensionRequests->where('status','pending')->count())
                       <a href="{{ route('extension.show', $borrow) }}" class="btn-ghost">Request Extension</a>
                        @else
                        <span class="badge-pending">Extension Pending</span>
                        @endif
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

@endsection