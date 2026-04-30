@extends('layouts.app')
@section('title', $item->name)

@section('content')

<div class="page-eyebrow">Form 7a // {{ $item->category }} Requisition</div>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px">
    <div>
        <div class="page-title">{{ $item->category }} &amp;</div>
        <div class="page-subtitle">{{ $item->name }}</div>
    </div>
    <div class="stamp {{ $item->status === 'available' ? 'approved' : '' }}">
        <span class="stamp-text">{{ $item->status === 'available' ? 'Available' : 'Requisitioned' }}</span>
    </div>
</div>

<div style="display:grid;grid-template-columns:240px 1fr;gap:32px;align-items:start">
    <div class="polaroid" style="transform:rotate(-2deg)">
        <div class="polaroid-img" style="height:200px">
            @if($item->image_path)
                <img src="{{ asset($item->image_path) }}" alt="{{ $item->name }}">
            @else
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;opacity:.3">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><rect x="4" y="4" width="40" height="40" stroke="#c8b090" stroke-width="1.5"/><line x1="4" y1="4" x2="44" y2="44" stroke="#c8b090" stroke-width="1"/></svg>
                </div>
            @endif
        </div>
        <div class="polaroid-label">Exh. {{ str_pad($item->id, 2, '0', STR_PAD_LEFT) }} — {{ $item->name }}</div>
    </div>

    <div>
        <div style="font-family:'Special Elite',serif;font-size:10px;color:#6a5030;letter-spacing:.1em;text-transform:uppercase;margin-bottom:6px">
            Category: {{ $item->category }}
        </div>
        <div style="font-family:'IM Fell English',serif;font-size:14px;color:#3a2810;line-height:1.7;margin-bottom:20px">
            {{ $item->description ?? 'No field notes on record.' }}
        </div>

        <div class="canvas-divider"></div>

        <div style="display:flex;gap:24px;margin:14px 0;font-family:'Special Elite',serif">
            <div><div style="font-size:9px;color:#6a5030;letter-spacing:.1em;text-transform:uppercase">Status</div>
                <div style="font-size:13px;color:#2a1a08;margin-top:2px">{{ ucfirst($item->status) }}</div></div>
        </div>

        <div class="canvas-divider"></div>

        @if($item->status === 'available')
            <form method="POST" action="{{ route('borrow.store', $item) }}" style="margin-top:16px">
                @csrf
                <button type="submit" class="btn-req" style="width:auto;padding:10px 32px;font-size:13px">
                    Requisition This Item
                </button>
            </form>
        @else
            <div style="font-family:'Special Elite',serif;font-size:12px;color:#8b1a1a;margin-top:16px;border:1px solid #8b1a1a;padding:10px 16px;display:inline-block">
                This item is currently requisitioned by another operative.
            </div>
        @endif
    </div>
</div>

@endsection