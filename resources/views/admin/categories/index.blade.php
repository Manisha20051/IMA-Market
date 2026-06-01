@extends('admin.layout')
@section('title', 'Categories')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-white">Categories</h1>
    <a href="{{ route('super-admin.categories.create') }}" class="btn-admin">+ Add Category</a>
</div>
<div class="glass-card overflow-hidden">
    <table class="admin-table">
        <thead><tr><th>Name</th><th>Slug</th><th>Parent</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($categories as $cat)
        <tr>
            <td class="text-white">{{ $cat->name }}</td>
            <td class="text-gray-400">{{ $cat->slug }}</td>
            <td class="text-gray-400">{{ $cat->parent?->name ?? '—' }}</td>
            <td><span class="badge {{ $cat->is_active ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">{{ $cat->is_active ? 'Active' : 'Inactive' }}</span></td>
            <td><a href="{{ route('super-admin.categories.edit', $cat) }}" class="text-cyan-400 text-xs">Edit</a></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection
