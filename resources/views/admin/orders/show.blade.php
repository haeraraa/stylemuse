<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Pesanan: #' . $order->order_number) }}
            </h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">&larr; Kembali ke Daftar Pesanan</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Kolom Kiri: Informasi Barang & Pengiriman --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Daftar Item Pesanan --}}
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-3 mb-4">Item Pesanan</h3>
                        <div class="divide-y divide-gray-200">
                            @foreach ($order->items as $item)
                                <div class="py-3 flex justify-between items-center">
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $item->product_name }}</div>
                                        <div class="text-sm text-gray-500">Ukuran: <span class="font-semibold">{{ $item->size }}</span> | Warna: <span class="font-semibold">{{ $item->color }}</span></div>
                                        <div class="text-xs text-gray-400">SKU: {{ $item->sku_snapshot ?? '-' }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm text-gray-600">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</div>
                                        <div class="font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Ringkasan Biaya --}}
                        <div class="border-t border-gray-200 mt-4 pt-4 space-y-2">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Ongkos Kirim ({{ $order->shipping_provider ?? 'Standar' }})</span>
                                <span>Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</span>
                            </div>
                            @if ($order->discount_amount > 0)
                                <div class="flex justify-between text-sm text-green-600">
                                    <span>Diskon</span>
                                    <span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-base font-bold text-gray-900 border-t pt-2">
                                <span>Total Pembayaran</span>
                                <span class="text-indigo-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Informasi Pengiriman & Penerima --}}
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-3 mb-4">Informasi Pengiriman</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="block text-gray-500">Nama Penerima:</span>
                                <span class="font-semibold text-gray-800">{{ $order->recipient_name }}</span>
                            </div>
                            <div>
                                <span class="block text-gray-500">Nomor Telepon:</span>
                                <span class="font-semibold text-gray-800">{{ $order->phone }}</span>
                            </div>
                            <div class="md:col-span-2">
                                <span class="block text-gray-500">Alamat Lengkap:</span>
                                <span class="text-gray-800">{{ $order->full_address }}</span>
                                <div class="text-gray-500 text-xs mt-1">
                                    {{ $order->district }}, {{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}
                                </div>
                            </div>
                            @if ($order->delivery_notes)
                                <div class="md:col-span-2">
                                    <span class="block text-gray-500">Catatan Pengiriman:</span>
                                    <span class="italic text-gray-700">{{ $order->delivery_notes }}</span>
                                </div>
                            @endif
                            @if ($order->notes)
                                <div class="md:col-span-2">
                                    <span class="block text-gray-500">Catatan Pelanggan:</span>
                                    <span class="italic text-gray-700">{{ $order->notes }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- Status Resi / Ekspedisi --}}
                        <div class="mt-4 p-4 bg-gray-50 rounded-md border border-gray-200 space-y-2">
                            <h4 class="font-semibold text-gray-800 text-sm">Informasi Ekspedisi &amp; Lokasi Pengiriman</h4>
                            <div class="text-sm space-y-1">
                                <div>Kurir Pilihan: <span class="font-semibold">{{ $order->shipment->courier ?? $order->shipping_provider ?? 'JNE' }} ({{ $order->shipment->service ?? $order->shipping_service ?? 'REG' }})</span></div>
                                <div>No. Resi: <span class="font-mono font-bold text-indigo-600">{{ $order->shipment->tracking_number ?? 'Belum diterbitkan' }}</span></div>
                                <div>Status Ekspedisi: <span class="capitalize font-medium">{{ str_replace('_', ' ', $order->shipment->status ?? 'pending') }}</span></div>
                                <div>Lokasi Terkini (Dummy Tracking): <span class="font-semibold text-emerald-700">{{ $trackingDetails['current_location'] ?? 'Belum dikirim' }}</span></div>
                            </div>

                            @if ($order->order_status === 'shipped')
                                <p class="text-[11px] text-gray-500 pt-1">
                                    Status Delivered berubah otomatis: dari tracking kurir (resi asli), konfirmasi pembeli, atau setelah {{ config('shipping.auto_complete_days') }} hari sejak dikirim.
                                </p>
                            @endif

                            @if ($order->order_status === 'shipped' && !empty($order->shipment?->tracking_number))
                                <form action="{{ route('admin.orders.sync-tracking', $order) }}" method="POST" class="pt-2">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded transition">
                                        Sinkronkan Tracking dari Kurir (RajaOngkir) &rarr;
                                    </button>
                                    <p class="text-[11px] text-gray-500 mt-1">Isi nomor resi asli di form status, lalu sinkronkan. Status otomatis menjadi Delivered saat paket diterima.</p>
                                </form>
                            @endif

                            @if (in_array($order->order_status, ['processing', 'shipped']))
                                <form action="{{ route('admin.orders.advance-shipment', $order) }}" method="POST" class="pt-2">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded transition">
                                        Majukan Lokasi Pengiriman (+1 Tahap) &rarr;
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Update Status & Pembayaran --}}
                <div class="space-y-6">
                    {{-- Form Update Status --}}
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-3 mb-4">Ubah Status Pesanan</h3>
                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="order_status" class="block text-sm font-medium text-gray-700">Status Pesanan</label>
                                <select name="order_status" id="order_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                    <option value="pending_payment" {{ $order->order_status === 'pending_payment' ? 'selected' : '' }}>Pending Payment</option>
                                    <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Shipped (Dikirim)</option>
                                    <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered (Selesai)</option>
                                    <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled (Batal)</option>
                                </select>
                            </div>

                            <div>
                                <label for="payment_status" class="block text-sm font-medium text-gray-700">Status Pembayaran</label>
                                <select name="payment_status" id="payment_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                    <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid (Lunas)</option>
                                    <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                                    <option value="expired" {{ $order->payment_status === 'expired' ? 'selected' : '' }}>Expired</option>
                                    <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                                </select>
                            </div>

                            <div>
                                <label for="tracking_number" class="block text-sm font-medium text-gray-700">No. Resi Pelacakan (Opsional — Otomatis jika kosong)</label>
                                <input type="text" name="tracking_number" id="tracking_number" value="{{ $order->shipment->tracking_number ?? '' }}" placeholder="Contoh: JNE123456789"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                            </div>

                            <div>
                                <label for="current_location" class="block text-sm font-medium text-gray-700">Update Lokasi Dummy Pengiriman</label>
                                <input type="text" name="current_location" id="current_location" list="dummy-location-presets"
                                    value="{{ $order->shipment->current_location ?? '' }}"
                                    placeholder="Contoh: Sorting Center Jakarta Pusat"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                <datalist id="dummy-location-presets">
                                    @foreach ($routeMilestones as $milestone)
                                        <option value="{{ $milestone['location'] }}">
                                    @endforeach
                                </datalist>
                                <p class="text-[11px] text-gray-400 mt-1">Pilih rute atau ketik lokasi kota saat status diubah ke Shipped/Delivered.</p>
                            </div>

                            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                Perbarui Status
                            </button>
                        </form>
                    </div>

                    {{-- Data Transaksi Pembayaran --}}
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-3 mb-4">Data Pembayaran</h3>
                        @if ($order->payments->isNotEmpty())
                            @foreach ($order->payments as $payment)
                                <div class="text-sm space-y-2 p-3 bg-gray-50 rounded mb-2">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Metode:</span>
                                        <span class="font-semibold uppercase">{{ $payment->payment_method }} ({{ $payment->payment_channel }})</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Ref:</span>
                                        <span class="font-mono text-xs">{{ $payment->payment_reference ?? '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Status:</span>
                                        <span class="font-bold {{ $payment->status === 'paid' ? 'text-green-600' : 'text-yellow-600' }}">{{ strtoupper($payment->status) }}</span>
                                    </div>
                                    @if ($payment->paid_at)
                                        <div class="flex justify-between text-xs text-gray-500">
                                            <span>Dibayar pada:</span>
                                            <span>{{ $payment->paid_at->format('d M Y H:i') }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <p class="text-sm text-gray-500 italic">Belum ada catatan pembayaran yang tercatat.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
