@extends('layouts.app')
@section('title', 'Request Extension')

@section('content')

<div class="page-eyebrow">Form 3b // Extension Petition</div>
<div class="page-title">Duration &amp;</div>
<div class="page-subtitle" style="margin-bottom:20px">Extension Request</div>

<div class="notice-block">
    <div class="notice-text">NOTICE: Extension periods are PRE-DETERMINED. You may not negotiate duration. All requests are subject to senior archivist approval and may be denied without explanation.</div>
</div>

<div class="canvas-divider"></div>

<div style="max-width:480px">
    <div style="font-family:'Special Elite',serif;font-size:11px;color:#4a3020;margin-bottom:16px">
        Item: <strong style="color:#2a1a08">{{ $borrow->item->name }}</strong> —
        Due: <strong style="color:#8b1a1a">{{ $borrow->due_date->format('d M Y') }}</strong>
    </div>

    <form method="POST" action="{{ route('extension.store', $borrow) }}">
        @csrf

        <div style="margin-bottom:16px">
            <div style="font-family:'Special Elite',serif;font-size:9px;color:#6a5030;letter-spacing:.12em;text-transform:uppercase;margin-bottom:8px">Select Extension Period</div>
            @foreach(\App\Models\ExtensionRequest::ALLOWED_DAYS as $days)
            <label style="display:flex;align-items:center;gap:10px;padding:10px 14px;border:.5px solid #8a6a40;margin-bottom:6px;cursor:pointer;font-family:'Special Elite',serif;font-size:12px;color:#2a1a08;background:rgba(0,0,0,.03)">
                <input type="radio" name="requested_days" value="{{ $days }}" {{ old('requested_days') == $days ? 'checked' : '' }}>
                {{ $days }} days — new due date would be {{ $borrow->due_date->addDays($days)->format('d M Y') }}
            </label>
            @endforeach
        </div>

        <div style="margin-bottom:16px">
            <div style="font-family:'Special Elite',serif;font-size:9px;color:#6a5030;letter-spacing:.12em;text-transform:uppercase;margin-bottom:6px">Reason (optional)</div>
            <textarea name="reason" rows="3" style="width:100%;background:rgba(0,0,0,.06);border:.5px solid #8a6a40;padding:8px 12px;font-family:'Special Elite',serif;font-size:12px;color:#2a1a08;resize:vertical">{{ old('reason') }}</textarea>
        </div>

        <button type="submit" class="btn-req" style="width:auto;padding:10px 32px">Submit Petition</button>
        <a href="{{ route('dashboard') }}" class="btn-ghost" style="margin-left:10px">Cancel</a>
    </form>
</div>

@endsection