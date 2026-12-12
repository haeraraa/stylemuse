<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Inventaris & Stok') }}
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-900">&larr; Kembali ke Dashboard</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Filter & Search --}}
            <div class="bg-white p-4 rounded-lg shadow">
                <form action="{{ route('admin.inventory.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="w-full md:w-1/2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan SKU atau Nama Produk..."
                            class="block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex items-center gap-4 w-full md:w-auto">
                        <label class="inline-flex items-center text-sm text-gray-700 cursor-pointer">
                            <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} onchange="this.form.submit()"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 font-medium text-red-600">Hanya Stok Menipis (<= Min Stok)</span>
                        </label>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-xs font-semibold uppercase hover:bg-indigo-700">
                            Cari
                        </button>
                        @if(request()->hasAny(['search', 'low_stock']))
                            <a href="{{ route('admin.inventory.index') }}" class="text-xs text-gray-500 hover:underline">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Varian & Stok --}}
            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ukuran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Warna</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Min. Stok</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi Penyesuaian</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($variants as $variant)
                            <tr x-data="{ adjustModal: false }">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $variant->product->name ?? '-' }}
                                    <div class="text-xs text-gray-500">{{ $variant->product->category->name ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-600">
                                    {{ $variant->sku }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $variant->size }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $variant->color }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold {{ $variant->stock <= $variant->min_stock ? 'text-red-600' : 'text-gray-900' }}">
                                    {{ $variant->stock }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                    {{ $variant->min_stock }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if ($variant->stock <= 0)
                                        <span class="inline-flex px-2 py-0.5 text-xs font-bold rounded-full bg-red-100 text-red-800">Habis</span>
                                    @elseif ($variant->stock <= $variant->min_stock)
                                        <span class="inline-flex px-2 py-0.5 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">Menipis</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 text-xs font-bold rounded-full bg-green-100 text-green-800">Aman</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button @click="adjustModal = true" class="inline-flex items-center px-3 py-1 bg-indigo-50 text-indigo-700 rounded-md hover:bg-indigo-100 text-xs font-medium">
                                        Sesuaikan Stok &plusmn;
                                    </button>

                                    {{-- Modal Penyesuaian Stok --}}
                                    <div x-show="adjustModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                            <div @click="adjustModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                                            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full p-6">
                                                <h3 class="text-lg font-bold text-gray-900 mb-2">Penyesuaian Stok: {{ $variant->sku }}</h3>
                                                <p class="text-sm text-gray-500 mb-4">{{ $variant->product->name }} ({{ $variant->size }} / {{ $variant->color }}) - Stok Saat Ini: <span class="font-bold text-gray-800">{{ $variant->stock }}</span></p>

                                                <form action="{{ route('admin.inventory.adjust', $variant) }}" method="POST" class="space-y-4">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700">Jenis Pergerakan</label>
                                                        <select name="movement_type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                            <option value="restock">Restock (Tambah Stok)</option>
                                                            <option value="adjustment">Adjustment (Penyesuaian Stok)</option>
                                                            <option value="return">Return (Retur Barang)</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700">Jumlah Perubahan (+ atau -)</label>
                                                        <input type="number" name="quantity_change" required placeholder="Contoh: 10 untuk tambah, -2 untuk kurang"
                                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700">Catatan / Alasan</label>
                                                        <textarea name="note" rows="2" placeholder="Catatan penyesuaian..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm"></textarea>
                                                    </div>
                                                    <div class="flex justify-end gap-2 pt-2">
                                                        <button type="button" @click="adjustModal = false" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm hover:bg-gray-200">
                                                            Batal
                                                        </button>
                                                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                                            Simpan Penyesuaian
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-sm text-gray-500">
                                    Tidak ada data varian produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-200">
                    {{ $variants->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
