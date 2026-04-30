<!DOCTYPE html>
<html lang="en">
<head>
    <title>The Gutter Shaman Ledger</title>
    <style>
        body { background: #0d0d0d; color: #e5d3b3; font-family: serif; padding: 50px; }
        .card { border: 1px solid #8e7618; padding: 20px; margin: 10px; background: #1a1a1a; }
    </style>
</head>
<body>
    <h1>Spirit Ledger: {{ $category ?? 'All Realms' }}</h1>

    @forelse($items as $item)
        <div class="card">
            <h3>{{ $item->name }}</h3>
            <p>{{ $item->description }}</p>
            <small>Category: {{ $item->category }}</small>
        </div>
    @empty
        <p>The spirit realm is quiet... (No items found in database)</p>
    @endforelse
</body>
</html>