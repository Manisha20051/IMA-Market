@extends('seller.layout')
@section('title', $product->exists ? 'Edit Product' : 'Add Product')

@section('content')
<div class="mb-6">
    <a href="{{ route('seller.products.index') }}" class="text-gray-400 hover:text-white text-sm">← Products</a>
    <h1 class="text-2xl font-bold text-white mt-2">{{ $product->exists ? 'Edit Product' : 'Add Product' }}</h1>
</div>

<form action="{{ $product->exists ? route('seller.products.update', $product) : route('seller.products.store') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl space-y-6">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="glass-card p-6 space-y-4">
        <h2 class="text-white font-semibold">Basic Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="text-gray-400 text-sm">Product Name *</label>
                <input type="text" id="product-name" name="name" value="{{ old('name', $product->name) }}" class="form-input-seller mt-1" required>
            </div>
            <div>
                <label class="text-gray-400 text-sm">SKU *</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-input-seller mt-1" required>
            </div>
            <div>
                <label class="text-gray-400 text-sm">Gender *</label>
                <select name="gender" class="form-input-seller mt-1" required>
                    @foreach(['men','women','unisex','kids'] as $g)
                    <option value="{{ $g }}" @selected(old('gender', $product->gender) === $g)>{{ ucfirst($g) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-gray-400 text-sm">Category *</label>
                <select name="category_id" class="form-input-seller mt-1" required>
                    <option value="">Select</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-gray-400 text-sm">Brand</label>
                <select name="brand_id" class="form-input-seller mt-1">
                    <option value="">None</option>
                    @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-gray-400 text-sm">Short Description</label>
                <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="form-input-seller mt-1">
            </div>
            <div class="md:col-span-2">
                <label class="text-gray-400 text-sm">Description *</label>
                <textarea name="description" rows="4" class="form-input-seller mt-1" required>{{ old('description', $product->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="glass-card p-6 space-y-4">
        <h2 class="text-white font-semibold">Pricing, GST & Stock</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <label class="text-gray-400 text-sm">MRP (₹) *</label>
                <input type="number" id="product-price" name="price" step="0.01" value="{{ old('price', $product->price) }}" class="form-input-seller mt-1" required>
            </div>
            <div>
                <label class="text-gray-400 text-sm">Sale Price / Discounted Price</label>
                <input type="number" id="product-sale-price" name="sale_price" step="0.01" value="{{ old('sale_price', $product->sale_price) }}" class="form-input-seller mt-1">
            </div>
            <div>
                <label class="text-gray-400 text-sm">GST %</label>
                <input type="number" name="gst_percentage" step="0.01" value="{{ old('gst_percentage', $product->gst_percentage ?? 12) }}" class="form-input-seller mt-1" placeholder="5, 12, or 18">
                <p class="text-[10px] text-gray-500 mt-1">Fashion: 5–12% · Electronics: 18%</p>
            </div>
            <div>
                <label class="text-gray-400 text-sm">Stock *</label>
                <input type="number" id="product-stock" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 50) }}" class="form-input-seller mt-1" required>
            </div>
        </div>
    </div>

    <div class="glass-card p-6 space-y-4">
        <h2 class="text-white font-semibold">Images</h2>
        <div>
            <label class="text-gray-400 text-sm">Main Image (upload)</label>
            <input type="file" id="product-image-file" name="thumbnail_file" accept="image/*" class="form-input-seller mt-1 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-amber-500/20 file:text-amber-200">
            <p class="text-[10px] text-gray-500 mt-1">Or paste image URL below</p>
            <input type="url" id="product-image-url" name="thumbnail" value="{{ old('thumbnail', $product->thumbnail) }}" class="form-input-seller mt-2" placeholder="https://...">
        </div>
        <div>
            <label class="text-gray-400 text-sm">Hover Image</label>
            <input type="file" name="hover_image_file" accept="image/*" class="form-input-seller mt-1">
            <input type="url" name="hover_image" value="{{ old('hover_image', $product->hover_image) }}" class="form-input-seller mt-2" placeholder="https://...">
        </div>
        <div>
            <label class="text-gray-400 text-sm">Gallery uploads</label>
            <input type="file" name="gallery_files[]" accept="image/*" multiple class="form-input-seller mt-1">
        </div>
        <div>
            <label class="text-gray-400 text-sm">Gallery (one URL per line)</label>
            <textarea name="images_text" rows="3" class="form-input-seller mt-1">{{ old('images_text', is_array($product->images) ? implode("\n", $product->images) : '') }}</textarea>
        </div>
    </div>

    <div class="glass-card p-6 space-y-4">
        <h2 class="text-white font-semibold">Variants & Search Tags</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-gray-400 text-sm">Sizes (comma separated)</label>
                <input type="text" name="sizes_text" value="{{ old('sizes_text', is_array($product->sizes) ? implode(', ', $product->sizes) : '') }}" class="form-input-seller mt-1">
            </div>
            <div>
                <label class="text-gray-400 text-sm">Colors (comma separated)</label>
                <input type="text" name="colors_text" value="{{ old('colors_text', is_array($product->colors) ? implode(', ', $product->colors) : '') }}" class="form-input-seller mt-1">
            </div>
            <div class="md:col-span-2">
                <label class="text-gray-400 text-sm">Tags *</label>
                <input type="text" name="tags_text" value="{{ old('tags_text', is_array($product->tags) ? implode(', ', $product->tags) : '') }}" class="form-input-seller mt-1" placeholder="kurta, ethnic, women, embroidered">
            </div>
            <div>
                <label class="text-gray-400 text-sm">Product Type</label>
                <input type="text" name="product_type" value="{{ old('product_type', $product->product_type) }}" class="form-input-seller mt-1">
            </div>
            <div>
                <label class="text-gray-400 text-sm">Subcategory</label>
                <input type="text" name="subcategory" value="{{ old('subcategory', $product->subcategory) }}" class="form-input-seller mt-1">
            </div>
            <div>
                <label class="text-gray-400 text-sm">Style</label>
                <input type="text" name="style" value="{{ old('style', $product->style) }}" class="form-input-seller mt-1">
            </div>
            <div>
                <label class="text-gray-400 text-sm">Color</label>
                <input type="text" name="dominant_color" value="{{ old('dominant_color', $product->dominant_color) }}" class="form-input-seller mt-1">
            </div>
        </div>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} class="rounded">
            <span class="text-gray-300 text-sm">Active on storefront</span>
        </label>
    </div>

    <div class="glass-card p-6">
        <h2 class="text-white font-semibold mb-4">Product Preview</h2>
        <div class="flex gap-4 items-start">
            <div class="w-24 h-28 rounded-lg bg-white/5 overflow-hidden flex items-center justify-center flex-shrink-0">
                <img id="product-preview-image" src="{{ old('thumbnail', $product->thumbnail) }}" alt="Product preview" class="w-full h-full object-cover {{ old('thumbnail', $product->thumbnail) ? '' : 'hidden' }}">
                <span id="product-preview-placeholder" class="text-gray-500 text-xs text-center px-2 {{ old('thumbnail', $product->thumbnail) ? 'hidden' : '' }}">Image preview</span>
            </div>
            <div class="min-w-0">
                <p id="product-preview-name" class="text-white font-medium">{{ old('name', $product->name) ?: 'Product name' }}</p>
                <p class="text-amber-300 font-bold mt-2">
                    <span id="product-preview-sale">{{ old('sale_price', $product->sale_price) ?: old('price', $product->price) ?: '0.00' }}</span>
                    <span id="product-preview-mrp" class="text-gray-500 text-xs line-through ml-2 {{ old('sale_price', $product->sale_price) ? '' : 'hidden' }}">{{ old('price', $product->price) }}</span>
                    <span id="product-preview-discount" class="text-emerald-400 text-xs ml-2"></span>
                </p>
                <p class="text-gray-400 text-xs mt-2">Stock: <span id="product-preview-stock">{{ old('stock_quantity', $product->stock_quantity ?? 50) }}</span></p>
            </div>
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="btn-seller py-3 px-8">{{ $product->exists ? 'Save Changes' : 'Publish Product' }}</button>
        <a href="{{ route('seller.products.index') }}" class="text-gray-400 hover:text-white py-3 px-4">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const image = document.getElementById('product-preview-image');
    const placeholder = document.getElementById('product-preview-placeholder');
    const imageFile = document.getElementById('product-image-file');
    const imageUrl = document.getElementById('product-image-url');
    const name = document.getElementById('product-name');
    const price = document.getElementById('product-price');
    const salePrice = document.getElementById('product-sale-price');
    const stock = document.getElementById('product-stock');

    const setImage = (source) => {
        image.src = source;
        image.classList.toggle('hidden', !source);
        placeholder.classList.toggle('hidden', !!source);
    };

    const updatePreview = () => {
        const mrp = Number(price.value || 0);
        const sale = Number(salePrice.value || 0);
        const discounted = sale > 0 && sale < mrp;

        document.getElementById('product-preview-name').textContent = name.value || 'Product name';
        document.getElementById('product-preview-sale').textContent = (discounted ? sale : mrp).toFixed(2);
        document.getElementById('product-preview-mrp').textContent = mrp.toFixed(2);
        document.getElementById('product-preview-mrp').classList.toggle('hidden', !discounted);
        document.getElementById('product-preview-discount').textContent = discounted
            ? Math.round(((mrp - sale) / mrp) * 100) + '% OFF'
            : '';
        document.getElementById('product-preview-stock').textContent = stock.value || '0';
    };

    imageFile.addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (file) {
            setImage(URL.createObjectURL(file));
        } else {
            setImage(imageUrl.value);
        }
    });
    imageUrl.addEventListener('input', () => {
        if (!imageFile.files.length) {
            setImage(imageUrl.value);
        }
    });
    [name, price, salePrice, stock].forEach((input) => input.addEventListener('input', updatePreview));
    updatePreview();
});
</script>
@endpush
