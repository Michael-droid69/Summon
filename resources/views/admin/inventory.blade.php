@extends('layouts.app')
@section('title', 'Inventory')

@section('content')

<div class="page-eyebrow">Restricted // Archive Inventory</div>
<div class="page-title">Archive &amp;</div>
<div class="page-subtitle" style="margin-bottom:20px">Item Inventory</div>

<div style="border:.5px solid #8a6a40;padding:16px;margin-bottom:24px;background:rgba(0,0,0,.05)">
    <div style="font-family:'Special Elite',serif;font-size:9px;color:#6a5030;letter-spacing:.12em;text-transform:uppercase;margin-bottom:12px">Add New Item to Archive</div>
    <form method="POST" action="{{ route('admin.inventory.store') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
        @csrf
        <div>
            <div style="font-family:'Special Elite',serif;font-size:9px;color:#6a5030;letter-spacing:.1em;text-transform:uppercase;margin-bottom:4px">Item Name</div>
            <input type="text" name="name" required placeholder="e.g. Kampilan of the Black Tide"
                style="background:rgba(0,0,0,.06);border:.5px solid #8a6a40;padding:7px 10px;font-family:'Special Elite',serif;font-size:12px;color:#2a1a08;width:220px">
        </div>
        <div>
            <div style="font-family:'Special Elite',serif;font-size:9px;color:#6a5030;letter-spacing:.1em;text-transform:uppercase;margin-bottom:4px">Category</div>
            <select name="category" required style="background:rgba(0,0,0,.06);border:.5px solid #8a6a40;padding:7px 10px;font-family:'Special Elite',serif;font-size:12px;color:#2a1a08">
                @foreach(['Blades','Projectiles','Scrolls','Armor','Trinkets','Spirit Walkers','Grafts','Kakusa'] as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1">
            <div style="font-family:'Special Elite',serif;font-size:9px;color:#6a5030;letter-spacing:.1em;text-transform:uppercase;margin-bottom:4px">Description</div>
            <input type="text" name="description" placeholder="Brief field notes"
                style="background:rgba(0,0,0,.06);border:.5px solid #8a6a40;padding:7px 10px;font-family:'Special Elite',serif;font-size:12px;color:#2a1a08;width:100%">
        </div>
        <button type="submit" class="btn-req" style="width:auto;padding:8px 20px;white-space:nowrap">Add to Archive</button>
    </form>
</div>

<div class="canvas-divider"></div>

<table class="archive-table">
    <thead>
        <tr><th>#</th><th>Name</th><th>Category</th><th>Status</th><th>Action</th></tr>
    </thead>
    <tbody>
    @foreach($items as $item)
        <tr>
            <td style="color:#6a5030;font-size:10px">{{ str_pad($item->id, 2, '0', STR_PAD_LEFT) }}</td>
            <td><span style="font-family:'Cinzel',serif;font-size:11px;font-weight:700;color:#2a1a08">{{ $item->name }}</span></td>
            <td>{{ $item->category }}</td>
            <td>
                @if($item->status === 'available')
                    <span class="badge-available">Available</span>
                @else
                    <span class="badge-borrowed">Borrowed</span>
                @endif
            </td>
            <td>
                @if($item->status === 'available')
                <form method="POST" action="{{ route('admin.inventory.destroy', $item) }}"
                    onsubmit="return confirm('Remove {{ $item->name }} from the archive?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-ghost" style="font-size:10px;padding:4px 10px">Remove</button>
                </form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection