@extends('layouts.app')
@section('title', $category ?? 'Requisition Index')

@section('content')

<div class="page-eyebrow">Form 7a // {{ $category ?? 'Full Archive' }} Requisition</div>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px">
    <div>
        <div class="page-title">{{ $category ?? 'Full Archive' }} &amp;</div>
        <div class="page-subtitle">
            @php $subtitles = ['Blades'=>'Cursed Steel','Projectiles'=>'Thrown Malice','Scrolls'=>'Bound Whispers','Armor'=>'Woven Protection','Trinkets'=>'Small Horrors','Spirit Walkers'=>'Bound Entities','Grafts'=>'Flesh Additions','Kakusa'=>'Hidden Things']; @endphp
            {{ $subtitles[$category] ?? 'All Requisitions' }}
        </div>
    </div>
    <div class="stamp"><span class="stamp-text">{{ $category ? 'Restricted' : 'Open Index' }}</span></div>
</div>

<div class="notice-block">
    <div class="notice-text">WARNING: Authorization required for extraction of listed instruments. Improper handling or failure to return prior to the stated date will result in immediate termination.</div>
</div>

<div class="canvas-divider"></div>

@if($items->isEmpty())
    <div style="font-family:'Special Elite',serif;font-size:13px;color:#6a5030;padding:20px 0">No items found in this category.</div>
@else
<div class="item-grid">
    @foreach($items as $item)
    <div class="item-card">
        <div class="card-stamp">
            @if($item->status === 'available')
                <span class="badge-available">Available</span>
            @else
                <span class="badge-borrowed">Borrowed</span>
            @endif
        </div>

        <a href="{{ route('items.show', $item) }}" style="text-decoration:none">
            <div class="polaroid">
                <div class="polaroid-img">
                    @if($item->image_path)
                        <img src="{{ asset($item->image_path) }}" alt="{{ $item->name }}">
                    @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;opacity:.3">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none"><rect x="4" y="4" width="24" height="24" stroke="#c8b090" stroke-width="1.5"/><line x1="4" y1="4" x2="28" y2="28" stroke="#c8b090" stroke-width="1"/></svg>
                        </div>
                    @endif
                </div>
                <div class="polaroid-label">Exh. {{ str_pad($item->id, 2, '0', STR_PAD_LEFT) }} — {{ Str::limit($item->name, 18) }}</div>
            </div>
        </a>

        <div class="item-name">{{ $item->name }}</div>
        <div class="item-origin">{{ $item->category }}</div>
        <div class="item-desc">{{ $item->description }}</div>

        @if($item->status === 'available')
            <form method="POST" action="{{ route('borrow.store', $item) }}">
                @csrf
                <button type="submit" class="btn-req">Requisition</button>
            </form>
        @else
            <div class="btn-req disabled">Currently Requisitioned</div>
        @endif
    </div>
    @endforeach
</div>
@endif

@endsection