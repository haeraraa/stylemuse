<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductTag;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category', 'variants');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:5120',
            'status' => 'required|in:draft,active,inactive',
            'tags' => 'nullable|array',
            'tags.*.*' => 'string|max:100',
            'variants' => 'required|array|min:1',
            'variants.*.size' => 'required|string|max:100',
            'variants.*.color' => 'required|string|max:100',
            'variants.*.sku' => 'required|string|max:255|unique:product_variants,sku',
            'variants.*.stock' => 'required|integer|min:0',
            'variants.*.min_stock' => 'required|integer|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', config('filesystems.product_disk'));
        }

        try {
            DB::transaction(function () use ($validated, $imagePath) {
                $product = Product::create([
                    'category_id' => $validated['category_id'],
                    'name' => $validated['name'],
                    'description' => $validated['description'] ?? null,
                    'price' => $validated['price'],
                    'cost_price' => $validated['cost_price'] ?? null,
                    'image' => $imagePath,
                    'status' => $validated['status'],
                ]);

                foreach ($validated['tags'] ?? [] as $type => $values) {
                    foreach (array_unique($values) as $value) {
                        if (trim($value) === '') continue;
                        ProductTag::create([
                            'product_id' => $product->id,
                            'attribute_type' => $type,
                            'attribute_value' => $value,
                        ]);
                    }
                }

                foreach ($validated['variants'] as $variant) {
                    $pv = $product->variants()->create([
                        'size' => $variant['size'],
                        'color' => $variant['color'],
                        'sku' => $variant['sku'],
                        'stock' => $variant['stock'],
                        'min_stock' => $variant['min_stock'],
                    ]);

                    if ($variant['stock'] > 0) {
                        InventoryMovement::create([
                            'variant_id' => $pv->id,
                            'quantity_change' => $variant['stock'],
                            'movement_type' => 'initial_stock',
                            'note' => 'Stok awal saat pembuatan produk',
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            if ($imagePath) {
                Storage::disk(config('filesystems.product_disk'))->delete($imagePath);
            }
            throw $e;
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'variants.inventoryMovements', 'tags']);
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['variants', 'tags']);
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:5120',
            'status' => 'required|in:draft,active,inactive',
            'tags' => 'nullable|array',
            'tags.*.*' => 'string|max:100',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk(config('filesystems.product_disk'))->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', config('filesystems.product_disk'));
        }

        DB::transaction(function () use ($product, $validated, $imagePath) {
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'cost_price' => $validated['cost_price'] ?? null,
                'image' => $imagePath,
                'status' => $validated['status'],
            ]);

            // Update tags
            $product->tags()->delete();
            foreach ($validated['tags'] ?? [] as $type => $values) {
                foreach (array_unique($values) as $value) {
                    if (trim($value) === '') continue;
                    ProductTag::create([
                        'product_id' => $product->id,
                        'attribute_type' => $type,
                        'attribute_value' => $value,
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.show', $product)->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if ($product->variants()->whereHas('cartItems')->exists()) {
            return back()->with('error', 'Produk ini masih ada di keranjang pelanggan dan tidak bisa dihapus.');
        }

        // order_items keeps a foreign key to the variant (order history), so a sold product cannot be deleted.
        if ($product->variants()->whereHas('orderItems')->exists()) {
            return back()->with('error', 'Produk ini sudah pernah dipesan dan tidak bisa dihapus. Ubah statusnya menjadi "inactive" agar tidak tampil di toko.');
        }

        DB::transaction(function () use ($product) {
            if ($product->image) {
                Storage::disk(config('filesystems.product_disk'))->delete($product->image);
            }
            $product->tags()->delete();
            $product->variants()->each(function ($variant) {
                $variant->inventoryMovements()->delete();
                $variant->delete();
            });
            $product->delete();
        });

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
