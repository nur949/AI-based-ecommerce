<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\Sanitizer;
use App\Support\Uploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * A vendor's own products. Vendors never see or touch other sellers' products, and new or
 * re-worded listings wait for admin review unless the shop publishes vendor products directly.
 */
class ProductController extends Controller
{
    public function index(Request $request)
    {
        $vendor = $request->user('vendor');
        $q = trim((string) $request->query('q'));
        $products = $vendor->products()->with('category:id,name')
            ->when($q !== '', fn ($query) => $query->where('name', 'like', '%'.addcslashes($q, '%_\\').'%'))
            ->latest()->paginate(20)->withQueryString();

        return view('vendor.products.index', ['products' => $products, 'q' => $q]);
    }

    public function create()
    {
        return view('vendor.products.form', ['product' => new Product(['stock' => 0]), 'categories' => $this->categories()]);
    }

    public function store(Request $request)
    {
        $vendor = $request->user('vendor');
        $data = $this->validated($request, true);
        $data['image'] = Uploader::store($request->file('image'), 'products');

        $product = new Product($data);
        $product->vendor_id = $vendor->id;
        $product->slug = $this->slug($data['name']);
        $product->is_active = true;
        $product->is_approved = setting('vendor_auto_approve_products', '0') === '1';
        $product->save();

        return redirect()->route('vendor.products.index')->with('success', $product->is_approved ? 'Product published.' : 'Product sent for review. It goes live once approved.');
    }

    public function edit(Request $request, Product $product)
    {
        $this->own($request, $product);

        return view('vendor.products.form', ['product' => $product, 'categories' => $this->categories()]);
    }

    public function update(Request $request, Product $product)
    {
        $this->own($request, $product);
        $data = $this->validated($request, false);
        if ($request->hasFile('image')) {
            $old = $product->image;
            $data['image'] = Uploader::store($request->file('image'), 'products');
            Uploader::delete($old);
        }

        $product->fill($data);
        // Changing what shoppers read or see needs a fresh review; price and stock do not.
        if (setting('vendor_auto_approve_products', '0') !== '1' && $product->isDirty(['name', 'description', 'short_description', 'image', 'category_id'])) {
            $product->is_approved = false;
        }
        $product->is_active = $request->boolean('is_active');
        $product->save();

        return redirect()->route('vendor.products.index')->with('success', $product->is_approved ? 'Product saved.' : 'Saved. The changes go live after review.');
    }

    protected function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'nullable|string|max:80',
            'sku' => 'nullable|string|max:60',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:20000',
            'price' => 'required|numeric|min:1|max:1000000',
            'sale_price' => 'nullable|numeric|min:1|lt:price',
            'wholesale_price' => 'nullable|numeric|min:1|lt:price|required_with:wholesale_min',
            'wholesale_min' => 'nullable|integer|min:2|max:100000|required_with:wholesale_price',
            'stock' => 'required|integer|min:0|max:1000000',
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:min_width=400,min_height=400,max_width=6000,max_height=6000'],
        ]);
        unset($data['image']);
        $data['name'] = clean_dashes($data['name']);
        // Vendor text is untrusted: the overview is stored as sanitised HTML, the rest as plain text.
        $data['description'] = isset($data['description']) ? Sanitizer::html(nl2br(e($data['description']))) : null;

        return $data;
    }

    protected function own(Request $request, Product $product): void
    {
        abort_unless($product->vendor_id === $request->user('vendor')->id, 404);
    }

    protected function slug(string $name): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        for ($i = 2; Product::where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }

    protected function categories()
    {
        return Category::active()->orderBy('parent_id')->orderBy('sort_order')->get(['id', 'name', 'parent_id']);
    }
}
