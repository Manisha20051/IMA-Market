<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductTaggingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $stallId = auth('seller')->user()->stall_id;

        $products = Product::where('stall_id', $stallId)
            ->with('category')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('seller.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();

        return view('seller.products.form', ['product' => new Product, 'categories' => $categories, 'brands' => $brands]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['stall_id'] = auth('seller')->user()->stall_id;
        $data['seller_id'] = auth('seller')->id();
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
        $data = $this->parseArrays($request, $data);
        $data = $this->handleUploads($request, $data);

        $product = Product::create($data);
        app(ProductTaggingService::class)->enrichProduct($product);

        return redirect()->route('seller.products.index')->with('success', 'Product added to your stall.');
    }

    public function edit(Product $product)
    {
        if (request()->user('seller')->cannot('update', $product)) {
            return redirect()->route('seller.products.index')->with('error', 'You are not authorized to edit this product.');
        }

        if (is_null($product->seller_id)) {
            $product->update(['seller_id' => auth('seller')->id()]);
        }

        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();

        return view('seller.products.form', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        if ($request->user('seller')->cannot('update', $product)) {
            return redirect()->route('seller.products.index')->with('error', 'You are not authorized to edit this product.');
        }

        $data = $this->validated($request, $product);
        $data['seller_id'] = auth('seller')->id(); // Auto assign on update
        $data = $this->parseArrays($request, $data);
        $data = $this->handleUploads($request, $data);
        $product->update($data);
        app(ProductTaggingService::class)->enrichProduct($product->fresh());

        return redirect()->route('seller.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        if (request()->user('seller')->cannot('delete', $product)) {
            return redirect()->route('seller.products.index')->with('error', 'You are not authorized to delete this product.');
        }
        $product->update(['is_active' => false]);

        return back()->with('success', 'Product removed from stall.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $rules = [
            'name'              => 'required|string|max:200',
            'description'       => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'category_id'       => 'required|exists:categories,id',
            'brand_id'          => 'nullable|exists:brands,id',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0|lt:price',
            'gst_percentage'    => 'nullable|numeric|min:0|max:28',
            'stock_quantity'    => 'required|integer|min:0',
            'sku'               => 'required|string|unique:products,sku,' . ($product?->id ?? 'NULL'),
            'thumbnail'         => 'nullable|string|url',
            'thumbnail_file'    => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'hover_image'       => 'nullable|string|url',
            'hover_image_file'  => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'gallery_files.*'   => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'images_text'       => 'nullable|string',
            'sizes_text'        => 'nullable|string',
            'colors_text'       => 'nullable|string',
            'tags_text'         => 'nullable|string',
            'product_type'      => 'nullable|string|max:50',
            'subcategory'       => 'nullable|string|max:50',
            'style'             => 'nullable|string|max:50',
            'dominant_color'    => 'nullable|string|max:30',
            'gender'            => 'required|in:men,women,unisex,kids',
            'is_active'         => 'boolean',
            'is_featured'       => 'boolean',
        ];

        if (! $product && ! $request->hasFile('thumbnail_file') && ! $request->filled('thumbnail')) {
            $rules['thumbnail_file'] = 'required|image|mimes:jpeg,jpg,png,webp|max:5120';
        }

        return $request->validate($rules) + [
            'is_active'   => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    private function handleUploads(Request $request, array $data): array
    {
        $stallId = auth('seller')->user()->stall_id;
        $dir = "products/{$stallId}";

        if ($request->hasFile('thumbnail_file')) {
            $data['thumbnail'] = asset('storage/' . $request->file('thumbnail_file')->store($dir, 'public'));
        }

        if ($request->hasFile('hover_image_file')) {
            $data['hover_image'] = asset('storage/' . $request->file('hover_image_file')->store($dir, 'public'));
        }

        if ($request->hasFile('gallery_files')) {
            $uploaded = [];
            foreach ($request->file('gallery_files') as $file) {
                $uploaded[] = asset('storage/' . $file->store($dir, 'public'));
            }
            $data['images'] = array_values(array_unique(array_merge($data['images'] ?? [], $uploaded)));
        }

        unset($data['thumbnail_file'], $data['hover_image_file'], $data['gallery_files']);

        return $data;
    }

    private function parseArrays(Request $request, array $data): array
    {
        $split = fn ($str) => array_values(array_filter(array_map('trim', explode(',', $str ?? ''))));
        $data['sizes'] = $split($request->sizes_text);
        $data['colors'] = $split($request->colors_text);
        $data['tags'] = $split($request->tags_text);
        $data['images'] = array_values(array_filter(array_map('trim', explode("\n", $request->images_text ?? ''))));

        if ($request->sale_price && $request->price) {
            $data['discount_percent'] = (int) round((($request->price - $request->sale_price) / $request->price) * 100);
        }

        unset($data['sizes_text'], $data['colors_text'], $data['tags_text'], $data['images_text']);

        return $data;
    }
}
