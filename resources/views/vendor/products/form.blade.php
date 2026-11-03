@extends('vendor.layout')
@php $editing = $product->exists; @endphp
@section('title', $editing ? 'Edit product' : 'Add product')
@section('heading', $editing ? $product->name : 'Add product')

@section('content')
<form method="POST" action="{{ $editing ? route('vendor.products.update', $product) : route('vendor.products.store') }}" enctype="multipart/form-data" class="row row-cards">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="mb-3"><label class="form-label required" for="name">Product name</label><input class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="200"></div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label required" for="category_id">Category</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Choose a category</option>
                            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected((int) old('category_id', $product->category_id) === $c->id)>{{ $c->parent_id ? '- ' : '' }}{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-sm-3"><label class="form-label" for="brand">Brand</label><input class="form-control" id="brand" name="brand" value="{{ old('brand', $product->brand) }}" maxlength="80"></div>
                    <div class="col-sm-3"><label class="form-label" for="sku">SKU</label><input class="form-control" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" maxlength="60"></div>
                </div>
                <div class="mb-3"><label class="form-label" for="short_description">Short description</label><textarea class="form-control" id="short_description" name="short_description" rows="2" maxlength="500">{{ old('short_description', $product->short_description) }}</textarea></div>
                <div class="mb-0"><label class="form-label" for="description">Full description</label><textarea class="form-control" id="description" name="description" rows="8" maxlength="20000">{{ old('description', html_entity_decode(strip_tags(str_replace(['<br />', '<br>'], '', (string) $product->description)))) }}</textarea><small class="form-hint">Plain text. Line breaks are kept.</small></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h2 class="card-title">Price and stock</h2></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6"><label class="form-label required" for="price">Regular price</label><input class="form-control" id="price" name="price" type="number" min="1" step="0.01" value="{{ old('price', $product->price) }}" required></div>
                    <div class="col-6"><label class="form-label" for="sale_price">Offer price</label><input class="form-control" id="sale_price" name="sale_price" type="number" min="1" step="0.01" value="{{ old('sale_price', $product->sale_price) }}"></div>
                    <div class="col-6"><label class="form-label" for="wholesale_price">Wholesale price</label><input class="form-control" id="wholesale_price" name="wholesale_price" type="number" min="1" step="0.01" value="{{ old('wholesale_price', $product->wholesale_price) }}"></div>
                    <div class="col-6"><label class="form-label" for="wholesale_min">Wholesale min qty</label><input class="form-control" id="wholesale_min" name="wholesale_min" type="number" min="2" step="1" value="{{ old('wholesale_min', $product->wholesale_min) }}"></div>
                    <div class="col-12"><label class="form-label required" for="stock">Stock</label><input class="form-control" id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock) }}" required></div>
                </div>
                <small class="form-hint mt-2">Leave both wholesale fields empty if you do not sell this at wholesale.</small>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-header"><h2 class="card-title">Image</h2></div>
            <div class="card-body">
                @if ($product->image)<img src="{{ media($product->image) }}" alt="" class="mb-3 w-100" style="aspect-ratio:1;object-fit:cover">@endif
                <input class="form-control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" @unless ($editing) required @endunless>
                <small class="form-hint">Square photo, at least 1000 x 1000 px, light background. JPG, PNG or WebP, up to 4 MB.</small>
            </div>
        </div>
        @if ($editing)
            <label class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))><span class="form-check-label">Show in the shop</span></label>
        @endif
        <button class="btn btn-primary w-100">{{ $editing ? 'Save product' : 'Send for review' }}</button>
        @if (setting('vendor_auto_approve_products', '0') !== '1')<p class="small text-secondary mt-2">New products, and changes to the name, description, category or photo, go live after our review.</p>@endif
    </div>
</form>
@endsection
