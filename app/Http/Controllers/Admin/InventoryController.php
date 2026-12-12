<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductVariant::with('product.category');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('sku', 'like', '%' . $request->search . '%')
                  ->orWhereHas('product', fn($q2) => $q2->where('name', 'like', '%' . $request->search . '%'));
            });
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('stock', '<=', 'min_stock');
        }

        $variants = $query->orderBy('stock', 'asc')->paginate(20)->withQueryString();

        return view('admin.inventory.index', compact('variants'));
    }

    public function adjust(Request $request, ProductVariant $variant)
    {
        $validated = $request->validate([
            'quantity_change' => 'required|integer',
            'movement_type' => 'required|in:restock,adjustment,return',
            'note' => 'nullable|string|max:500',
        ]);

        $newStock = $variant->stock + $validated['quantity_change'];
        if ($newStock < 0) {
            return back()->with('error', 'Stok tidak boleh menjadi negatif.');
        }

        $variant->update(['stock' => $newStock]);

        InventoryMovement::create([
            'variant_id' => $variant->id,
            'quantity_change' => $validated['quantity_change'],
            'movement_type' => $validated['movement_type'],
            'note' => $validated['note'],
        ]);

        return back()->with('success', 'Stok berhasil diperbarui!');
    }
}
