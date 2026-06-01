@extends('seller.layout')
@section('title', 'My Products')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <h1 class="text-2xl font-bold text-white">My Products</h1>
    <a href="{{ route('seller.products.create') }}" class="btn-seller">+ Add Product</a>
</div>

<form method="GET" class="mb-6 flex gap-2">
    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search products..." class="form-input-seller max-w-xs">
    <button type="submit" class="btn-seller">Search</button>
</form>

<div class="glass-card overflow-x-auto">
    <table class="seller-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Price</th>
                <th>Stock</th>
                <th>GST %</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    <div class="flex gap-3 items-center">
                        <img src="{{ $product->display_image }}" class="w-10 h-12 object-cover rounded" alt="">
                        <span class="text-white font-medium">{{ Str::limit($product->name, 40) }}</span>
                    </div>
                </td>
                <td class="text-gray-400 text-xs">{{ $product->sku }}</td>
                <td class="text-amber-300">₹{{ number_format($product->sale_price ?? $product->price) }}</td>
                <td>{{ $product->stock_quantity }}</td>
                <td>{{ $product->gst_percentage ?? '—' }}%</td>
                <td>
                    <span class="text-xs px-2 py-1 rounded {{ $product->is_active ? 'bg-emerald-500/20 text-emerald-300' : 'bg-gray-500/20 text-gray-400' }}">
                        {{ $product->is_active ? 'Active' : 'Hidden' }}
                    </span>
                </td>
                <td class="space-x-2 whitespace-nowrap">
                    <a href="{{ route('seller.products.edit', $product) }}" class="text-cyan-400 text-sm">Edit</a>
                    <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Remove this product from your stall?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-400 text-sm">Remove</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-gray-500 py-8">No products yet. Add your first listing!</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $products->links() }}</div>
@endsection
