<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-serif-luxury text-2xl font-bold text-[#2D2729]">
                    Admin Intelligence Dashboard
                </h2>
                <p class="text-xs text-[#8C8586] mt-0.5">
                    Ringkasan performa penjualan, katalog busana, dan inventaris StyleMuse
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#F7EBEF] text-[#8C4755] border border-[#F3DDE1]">
                    Status: Operasional Aktif
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#FAF7F5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Navigasi Cepat Admin --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-white hover:bg-[#FAF7F5] text-[#2D2729] hover:text-[#8C4755] border border-[#EFE8E3] rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm transition">
                    <span class="mr-2">👗</span> Kelola Produk
                </a>
                <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-4 py-2 bg-white hover:bg-[#FAF7F5] text-[#2D2729] hover:text-[#8C4755] border border-[#EFE8E3] rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm transition">
                    <span class="mr-2">🏷️</span> Kategori
                </a>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 bg-white hover:bg-[#FAF7F5] text-[#2D2729] hover:text-[#8C4755] border border-[#EFE8E3] rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm transition">
                    <span class="mr-2">📦</span> Daftar Pesanan
                </a>
                <a href="{{ route('admin.inventory.index') }}" class="inline-flex items-center px-4 py-2 bg-white hover:bg-[#FAF7F5] text-[#2D2729] hover:text-[#8C4755] border border-[#EFE8E3] rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm transition">
                    <span class="mr-2">📊</span> Inventaris & Stok
                </a>
                <a href="{{ route('shop.index') }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-[#8C4755] hover:bg-[#723744] text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm transition ml-auto">
                    <span>Lihat Toko Publik &rarr;</span>
                </a>
            </div>

            {{-- Stat Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Total Omset --}}
                <div class="bg-white rounded-3xl p-6 border border-[#EFE8E3] shadow-sm space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#8C8586]">Total Pendapatan (Lunas)</span>
                    <div class="font-serif-luxury text-2xl font-bold text-[#8C4755]">
                        Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}
                    </div>
                    <span class="text-[11px] text-stone-400 block">Dari akumulasi pesanan terbayar</span>
                </div>

                {{-- Total Pesanan --}}
                <div class="bg-white rounded-3xl p-6 border border-[#EFE8E3] shadow-sm space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#8C8586]">Total Pesanan</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 font-bold">
                            {{ $stats['processing_orders'] ?? 0 }} proses
                        </span>
                    </div>
                    <div class="font-serif-luxury text-2xl font-bold text-[#2D2729]">
                        {{ number_format($stats['total_orders'] ?? 0) }}
                    </div>
                    <span class="text-[11px] text-amber-700 font-medium block">
                        {{ $stats['pending_orders'] ?? 0 }} pesanan menunggu pembayaran
                    </span>
                </div>

                {{-- Total Produk Aktif --}}
                <div class="bg-white rounded-3xl p-6 border border-[#EFE8E3] shadow-sm space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#8C8586]">Katalog Produk</span>
                    <div class="font-serif-luxury text-2xl font-bold text-[#2D2729]">
                        {{ number_format($stats['active_products'] ?? 0) }} <span class="text-xs font-sans text-stone-400 font-normal">/ {{ $stats['total_products'] ?? 0 }} total</span>
                    </div>
                    <span class="text-[11px] text-emerald-700 font-medium block">Siap dipasarkan di etalase</span>
                </div>

                {{-- Stok Menipis --}}
                <div class="bg-white rounded-3xl p-6 border border-[#EFE8E3] shadow-sm space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#8C8586]">Peringatan Inventaris</span>
                        @if (($stats['low_stock_variants'] ?? 0) > 0)
                            <span class="text-xs px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 font-bold">Perlu Restock</span>
                        @endif
                    </div>
                    <div class="font-serif-luxury text-2xl font-bold {{ ($stats['low_stock_variants'] ?? 0) > 0 ? 'text-rose-600' : 'text-[#2D2729]' }}">
                        {{ number_format($stats['low_stock_variants'] ?? 0) }}
                    </div>
                    <span class="text-[11px] text-stone-400 block">Varian dengan stok &le; batas minimum</span>
                </div>
            </div>

            {{-- Recent Orders Table --}}
            <div class="bg-white rounded-3xl border border-[#EFE8E3] shadow-sm overflow-hidden">
                <div class="p-6 border-b border-[#EFE8E3] flex justify-between items-center">
                    <div>
                        <h3 class="font-serif-luxury font-bold text-lg text-[#2D2729]">Pesanan Masuk Terbaru</h3>
                        <p class="text-xs text-[#8C8586]">Daftar transaksi pelanggan terakhir yang membutuhkan perhatian</p>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#8C4755] hover:underline uppercase tracking-wider">
                        Lihat Semua Pesanan &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-100 text-xs">
                        <thead class="bg-[#FAF7F5] text-[#8C8586] uppercase tracking-wider text-[10px]">
                            <tr>
                                <th class="px-6 py-3.5 text-left font-bold">No. Pesanan</th>
                                <th class="px-6 py-3.5 text-left font-bold">Pelanggan</th>
                                <th class="px-6 py-3.5 text-left font-bold">Waktu</th>
                                <th class="px-6 py-3.5 text-left font-bold">Total Pembayaran</th>
                                <th class="px-6 py-3.5 text-left font-bold">Status Pesanan</th>
                                <th class="px-6 py-3.5 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-stone-700">
                            @forelse ($recentOrders ?? [] as $order)
                                <tr class="hover:bg-[#FAF7F5]/50 transition">
                                    <td class="px-6 py-4 font-mono font-bold text-[#8C4755]">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">
                                            {{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-[#2D2729]">{{ $order->recipient_name }}</div>
                                        <div class="text-[11px] text-stone-400">{{ $order->phone }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-stone-500">
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-6 py-4 font-serif-luxury font-bold text-sm text-[#2D2729]">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $orderBadges = [
                                                'pending_payment' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                'processing' => 'bg-blue-50 text-blue-800 border-blue-200',
                                                'shipped' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                                                'delivered' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                                'cancelled' => 'bg-rose-50 text-rose-800 border-rose-200',
                                            ];
                                        @endphp
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold border capitalize {{ $orderBadges[$order->order_status] ?? 'bg-stone-50' }}">
                                            {{ str_replace('_', ' ', $order->order_status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center px-3 py-1 bg-[#FAF7F5] hover:bg-[#8C4755] text-[#8C4755] hover:text-white rounded-lg text-xs font-semibold transition">
                                            Rincian &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-stone-400">Belum ada pesanan terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
