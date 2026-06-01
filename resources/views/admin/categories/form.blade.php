@extends('admin.layout')
@section('title', $category->exists ? 'Edit Category' : 'Add Category')

@section('content')
<h1 class="text-2xl font-bold text-white mb-6">{{ $category->exists ? 'Edit' : 'Add' }} Category</h1>
<form method="POST" action="{{ $category->exists ? route('super-admin.categories.update', $category) : route('super-admin.categories.store') }}" class="glass-card p-6 max-w-lg space-y-4">
    @csrf
    @if($category->exists) @method('PUT') @endif
    <div>
        <label class="text-gray-400 text-sm">Name</label>
        <input name="name" value="{{ old('name', $category->name) }}" required class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white">
    </div>
    <div>
        <label class="text-gray-400 text-sm">Parent</label>
        <select name="parent_id" class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white">
            <option value="">None (top level)</option>
            @foreach($parents as $p)
            <option value="{{ $p->id }}" @selected(old('parent_id', $category->parent_id) == $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-gray-400 text-sm">Description</label>
        <textarea name="description" class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white" rows="3">{{ old('description', $category->description) }}</textarea>
    </div>
    <label class="flex items-center gap-2 text-sm text-gray-300"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> Active</label>
    <label class="flex items-center gap-2 text-sm text-gray-300"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $category->is_featured))> Featured</label>
    <button type="submit" class="btn-admin">Save</button>
</form>
@endsection
