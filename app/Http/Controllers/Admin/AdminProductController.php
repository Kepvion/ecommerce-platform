<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Brand;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'primaryImage']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($catId = $request->input('category_id')) {
            $query->where('category_id', $catId);
        }

        if ($brandId = $request->input('brand_id')) {
            $query->where('brand_id', $brandId);
        }

        if ($status = $request->input('status')) {
            if ($status === 'active') $query->where('is_active', true);
            if ($status === 'inactive') $query->where('is_active', false);
            if ($status === 'low_stock') $query->where('stock', '>', 0)->where('stock', '<=', 5);
            if ($status === 'out_of_stock') $query->where('stock', '<=', 0);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|lt:price',
            'stock' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:1',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'tags' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_new_arrival' => 'nullable|boolean',
            'is_bestseller' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'images.*' => 'nullable|image|max:4096',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . strtolower(Str::random(4));
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');

        if (!empty($validated['sale_price']) && $validated['price'] > 0) {
            $validated['discount_percent'] = (int) round((($validated['price'] - $validated['sale_price']) / $validated['price']) * 100);
        }

        $product = Product::create($validated);

        if ($request->hasFile('images')) {
            $first = true;
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $first,
                ]);
                $first = false;
            }
        }

        if ($request->has('variants') && is_array($request->variants)) {
            foreach ($request->variants as $var) {
                if (!empty($var['size']) || !empty($var['color'])) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size' => $var['size'] ?? null,
                        'color' => $var['color'] ?? null,
                        'sku' => $var['sku'] ?? ($product->sku . '-' . strtoupper(Str::random(3))),
                        'price' => $var['price'] ?? $product->price,
                        'stock' => (int) ($var['stock'] ?? 0),
                        'is_active' => true,
                    ]);
                }
            }
        }

        AuditLog::record('create', 'product', $product->id, ['name' => $product->name]);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function edit(int $id)
    {
        $product = Product::with(['images', 'variants'])->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|lt:price',
            'stock' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:1',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'tags' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_new_arrival' => 'nullable|boolean',
            'is_bestseller' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'images.*' => 'nullable|image|max:4096',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');

        if (!empty($validated['sale_price']) && $validated['price'] > 0) {
            $validated['discount_percent'] = (int) round((($validated['price'] - $validated['sale_price']) / $validated['price']) * 100);
        } else {
            $validated['discount_percent'] = 0;
            $validated['sale_price'] = null;
        }

        $product->update($validated);

        if ($request->hasFile('images')) {
            $hasPrimary = $product->images()->where('is_primary', true)->exists();
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => !$hasPrimary,
                ]);
                $hasPrimary = true;
            }
        }

        if ($request->has('variants') && is_array($request->variants)) {
            $product->variants()->delete();
            foreach ($request->variants as $var) {
                if (!empty($var['size']) || !empty($var['color'])) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size' => $var['size'] ?? null,
                        'color' => $var['color'] ?? null,
                        'sku' => $var['sku'] ?? ($product->sku . '-' . strtoupper(Str::random(3))),
                        'price' => $var['price'] ?? $product->price,
                        'stock' => (int) ($var['stock'] ?? 0),
                        'is_active' => true,
                    ]);
                }
            }
        }

        AuditLog::record('update', 'product', $product->id, ['name' => $product->name]);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        AuditLog::record('delete', 'product', $id, ['name' => $name]);

        return back()->with('success', "Product '{$name}' deleted successfully.");
    }

    public function toggleStatus(int $id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = !$product->is_active;
        $product->save();

        AuditLog::record('toggle_status', 'product', $product->id, ['status' => $product->is_active]);

        return back()->with('success', 'Product status updated.');
    }
}
