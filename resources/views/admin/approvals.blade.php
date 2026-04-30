@extends('layouts.app')
@section('title', 'Approvals')

@section('content')

<div class="page-eyebrow">Restricted // Extension Petitions</div>
<div class="page-title">Pending &amp;</div>
<div class="page-subtitle" style="margin-bottom:20px">Extension Petitions</div>

<div class="canvas-divider"></div>

@if($requests->isEmpty())
    <div style="font-family:'Special Elite',serif;font-size:13px;color:#6a5030;padding:20px 0">No pending petitions. The archive is quiet.</div>
@else
@foreach($requests as $req)
<div style="border:.5px solid #8a6a40;padding:16px;margin-bottom:14px;background:rgba(0,0,0,.04)">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
        <div>
            <div style="font-family:'Cinzel',serif;font-size:13px;font-weight:700;color:#2a1a08">{{ $req->borrow->item->name }}</div>
            <div style="font-family:'Special Elite',serif;font-size:11px;color:#6a5030;margin-top:2px">
                Operative: {{ $req->borrow->user->name }} —
                Current due: {{ $req->borrow->due_date->format('d M Y') }} —
                Requesting: +{{ $req->requested_days }} days
            </div>
        </div>
        <span class="badge-pending">Pending</span>
    </div>

    @if($req->reason)
    <div class="notice-block" style="margin-bottom:12px">
        <div class="notice-text">"{{ $req->reason }}"</div>
    </div>
    @endif

    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
        <form method="POST" action="{{ route('admin.approvals.approve', $req) }}">
            @csrf
            <button type="submit" class="btn-req" style="width:auto;padding:7px 20px">Approve</button>
        </form>

        <form method="POST" action="{{ route('admin.approvals.reject', $req) }}" style="display:flex;gap:8px;align-items:center">
            @csrf
            <input type="text" name="admin_note" placeholder="Rejection note (optional)"
                style="background:rgba(0,0,0,.06);border:.5px solid #8a6a40;padding:6px 10px;font-family:'Special Elite',serif;font-size:11px;color:#2a1a08;width:220px">
            <button type="submit" class="btn-ghost">Reject</button>
        </form>
    </div>
</div>
@endforeach
@endif

@endsection