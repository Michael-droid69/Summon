@extends('layouts.app')
@section('title', 'Archivist Panel')

@section('content')

<div class="page-eyebrow">Restricted Access // Archivist Level</div>
<div class="page-title">Archive &amp;</div>
<div class="page-subtitle" style="margin-bottom:24px">Control Ledger</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px">
    @foreach([
        ['Total Items', $totalItems, 'In the archive'],
        ['Available', $availableItems, 'Ready to requisition'],
        ['Borrowed', $borrowedItems, 'Currently in the field'],
        ['Active Borrows', $activeBorrows, 'Operatives holding items'],
        ['Pending Approvals', $pendingApprovals, 'Awaiting archivist decision'],
    ] as [$label, $val, $sub])
    <div style="background:rgba(0,0,0,.08);border:.5px solid #8a6a40;padding:14px 16px">
        <div style="font-family:'Special Elite',serif;font-size:9px;color:#6a5030;letter-spacing:.12em;text-transform:uppercase;margin-bottom:6px">{{ $label }}</div>
        <div style="font-family:'Cinzel',serif;font-size:28px;font-weight:700;color:#2a1a08">{{ $val }}</div>
        <div style="font-family:'Special Elite',serif;font-size:10px;color:#8a7050;margin-top:2px">{{ $sub }}</div>
    </div>
    @endforeach
</div>

<div class="canvas-divider"></div>

<div style="display:flex;gap:12px;margin-top:16px">
    <a href="{{ route('admin.borrows') }}" class="btn-req" style="width:auto;padding:10px 24px">View Active Borrows</a>
    <a href="{{ route('admin.approvals') }}" class="btn-req" style="width:auto;padding:10px 24px">Review Approvals @if($pendingApprovals) ({{ $pendingApprovals }}) @endif</a>
    <a href="{{ route('admin.inventory') }}" class="btn-req" style="width:auto;padding:10px 24px">Manage Inventory</a>
</div>

@endsection