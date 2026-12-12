<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700">Products</a>
                <span class="text-gray-400">/</span>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $product->name }}
                </h2>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50 transition">
                    Back
                </a>
                <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                    Edit Product
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Product Info --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-col md:flex-row gap-6">
                    {{-- Image --}}
                    <div class="flex-shrink-0">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-48 w-48 rounded-lg object-cover">
                        @else
                            <div class="h-48 w-48 rounded-lg bg-gray-200 flex items-center justify-center">
                                <svg class="h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>

                    {{-- Details --}}
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h3>
                            @php
                                $statusColors = [
                                    'active' => 'bg-green-100 text-green-800',
                                    'draft' => 'bg-yellow-100 text-yellow-800',
                                    'inactive' => 'bg-red-100 text-red-800',
                                ];
                                $color = $statusColors[$product->status] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </div>

                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                            <div>
                                <dt class="font-medium text-gray-500">Category</dt>
                                <dd class="text-gray-900">{{ $product->category->name ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">Price</dt>
                                <dd class="text-gray-900 font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</dd>
                            </div>
                            @if ($product->cost_price)
                                <div>
                                    <dt class="font-medium text-gray-500">Cost Price</dt>
                                    <dd class="text-gray-900">Rp {{ number_format($product->cost_price, 0, ',', '.') }}</dd>
                                </div>
                            @endif
                            <div>
                                <dt class="font-medium text-gray-500">Total Stock</dt>
                                <dd class="text-gray-900">{{ $product->variants->sum('stock') }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">Created</dt>
                                <dd class="text-gray-900">{{ $product->created_at->format('d M Y H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">Updated</dt>
                                <dd class="text-gray-900">{{ $product->updated_at->format('d M Y H:i') }}</dd>
                            </div>
                        </dl>

                        @if ($product->description)
                            <div class="mt-4">
                                <h4 class="text-sm font-medium text-gray-500 mb-1">Description</h4>
                                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $product->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Tags --}}
            @if ($product->tags->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>

                    @php
                        $groupedTags = $product->tags->groupBy('attribute_type');
                    @endphp

                    <div class="space-y-3">
                        @foreach ($groupedTags as $type => $tags)
                            <div>
                                <span class="text-sm font-medium text-gray-500">{{ ucwords(str_replace('_', ' ', $type)) }}:</span>
                                <div class="mt-1 flex flex-wrap gap-2">
                                    @foreach ($tags as $tag)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            {{ ucwords(str_replace('_', ' ', $tag->attribute_value)) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Variants --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Variants</h3>

                @if ($product->variants->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Color</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Min Stock</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($product->variants as $variant)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $variant->size ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $variant->color ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-700">{{ $variant->sku ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $variant->stock }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $variant->min_stock }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($variant->stock <= 0)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Out of Stock</span>
                                            @elseif ($variant->isLowStock())
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Low Stock</span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">OK</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-sm text-gray-500">No variants defined for this product.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
