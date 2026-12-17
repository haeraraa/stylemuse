<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 text-xs text-[#8A7E77]">
                <a href="{{ route('orders.index') }}" class="hover:text-[#332A26] transition">Orders</a>
                <span class="text-stone-300">/</span>
                <span class="text-[#332A26] font-semibold">#{{ $order->order_number }}</span>
            </div>
            <a href="{{ route('orders.index') }}" class="text-xs text-[#8C6D58] hover:text-[#332A26] font-semibold underline underline-offset-4 flex items-center gap-1">
                &larr; Back to all orders
            </a>
        </div>
    </x-slot>

    @if (!empty($midtransConfig['has_live_keys']))
        <script src="{{ $midtransConfig['snap_js_url'] }}" data-client-key="{{ $midtransConfig['client_key'] }}"></script>
    @endif

    <div class="py-10 bg-[#FBF9F6]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if (session('success'))
                <div class="bg-[#F7F2EE] border border-[#E8E1D9] text-[#332A26] px-5 py-3.5 text-xs font-medium flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3.5 text-xs">
                    {{ session('error') }}
                </div>
            @endif

            <!-- MAIN ORDER CARD -->
            <div class="bg-white border border-[#E8E1D9] shadow-subtle overflow-hidden">
                <!-- Order Header -->
                <div class="p-6 sm:p-8 border-b border-[#F0EBE5] flex flex-wrap justify-between items-center gap-4">
                    <div class="flex flex-wrap items-center gap-8 sm:gap-14">
                        <div>
                            <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8A7E77] block mb-0.5">
                                Order
                            </span>
                            <span class="font-sans font-bold text-sm sm:text-base text-[#332A26]">
                                #{{ $order->order_number }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8A7E77] block mb-0.5">
                                Placed
                            </span>
                            <span class="font-sans font-semibold text-sm sm:text-base text-[#332A26]">
                                {{ $order->placed_at ? $order->placed_at->format('d F Y') : $order->created_at->format('d F Y') }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8A7E77] block mb-0.5">
                                Courier
                            </span>
                            <span class="font-sans font-semibold text-sm text-[#332A26]">
                                {{ $order->shipping_provider ?? 'JNE' }} {{ $order->shipping_service ?? '' }}
                            </span>
                        </div>
                    </div>

                    <!-- Status Pill -->
                    <div>
                        @php
                            $statusStyle = match($order->order_status) {
                                'delivered' => 'bg-[#EAF0E8] text-[#4A6B53]',
                                'shipped' => 'bg-[#EAF0E8] text-[#4A6B53]',
                                'processing' => 'bg-[#F2ECE4] text-[#8C6D58]',
                                'pending_payment' => 'bg-[#FAF0E6] text-[#A67C52]',
                                'cancelled' => 'bg-rose-50 text-rose-700',
                                default => 'bg-stone-100 text-stone-700',
                            };
                        @endphp
                        <span class="inline-flex px-3.5 py-1 text-[11px] uppercase tracking-[0.15em] font-semibold rounded-none {{ $statusStyle }}">
                            {{ strtoupper(str_replace('_', ' ', $order->order_status)) }}
                        </span>
                    </div>
                </div>

                <!-- Product Items List -->
                <div class="p-6 sm:p-8 space-y-6">
                    @foreach ($order->items as $item)
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-5 pb-6 border-b border-[#F0EBE5] last:border-b-0 last:pb-0">
                            <div class="flex items-center gap-5">
                                <div class="w-20 h-24 bg-[#F7F2EE] border border-[#E8E1D9] flex items-center justify-center overflow-hidden shrink-0">
                                    @if ($item->variant && $item->variant->product && $item->variant->product->image)
                                        <img src="{{ asset('storage/' . $item->variant->product->image) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-serif-luxury font-bold text-2xl text-[#8C6D58]">{{ substr($item->product_name, 0, 1) }}</span>
                                    @endif
                                </div>

                                <div class="space-y-1">
                                    <h3 class="font-serif-luxury text-xl sm:text-2xl font-normal text-[#231D1A]">
                                        {{ $item->product_name }}
                                    </h3>
                                    <div class="text-xs text-[#8A7E77]">
                                        {{ $item->color }} &bull; {{ $item->size }} &bull; Qty {{ $item->quantity }}
                                    </div>
                                    <div class="font-sans font-bold text-sm text-[#332A26] pt-1">
                                        Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>

                            <div class="self-stretch sm:self-center flex sm:block justify-end">
                                @if ($item->variant && $item->variant->product)
                                    <a href="{{ route('shop.show', $item->variant->product) }}"
                                       class="inline-block border border-[#332A26] text-[#332A26] hover:bg-[#332A26] hover:text-white px-6 py-2.5 text-xs font-semibold tracking-wide transition text-center">
                                        View details
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- ORDER TRACKING & LIVE DUMMY LOCATION BLOCK -->
                @php
                    $stages = [
                        'pending_payment' => 1,
                        'processing' => 3,
                        'shipped' => 4,
                        'delivered' => 5,
                        'cancelled' => 0,
                    ];
                    $currentStage = $stages[$order->order_status] ?? 2;
                    if ($order->payment_status === 'paid' && $currentStage < 2) {
                        $currentStage = 2;
                    }
                    $trackingNumber = $order->shipment?->tracking_number ?? ($order->order_status === 'shipped' || $order->order_status === 'delivered' ? 'TRK-' . $order->order_number : 'Belum diterbitkan');
                @endphp

                <div class="m-6 sm:m-8 mt-2 bg-[#F7F2EE] border border-[#E8E1D9] p-6 sm:p-8 space-y-6">
                    <!-- Heading: Status & Live Location Badge -->
                    <div class="flex flex-wrap justify-between items-start gap-4">
                        <div class="flex items-start gap-3">
                            <div class="text-xl text-[#332A26] pt-0.5">
                                <svg class="w-5 h-5 text-[#332A26]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 17a2 2 0 100 4 2 2 0 000-4zm10 0a2 2 0 100 4 2 2 0 000-4zM3 4h11v11H3V4zm11 3h4l3 4v4h-7V7z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-sans font-bold text-sm sm:text-base text-[#231D1A]">
                                    @if ($order->order_status === 'delivered')
                                        Delivered to your address
                                    @elseif ($order->order_status === 'shipped')
                                        On the way to you
                                    @elseif ($order->order_status === 'processing')
                                        In preparation at our atelier
                                    @elseif ($order->order_status === 'cancelled')
                                        Order Cancelled
                                    @else
                                        Awaiting Payment Confirmation
                                    @endif
                                </h4>
                                <p class="text-xs text-[#8A7E77] mt-0.5">
                                    @if ($order->order_status === 'delivered' && $order->shipment?->delivered_at)
                                        Diterima pada {{ $order->shipment->delivered_at->format('d F Y, H:i') }} WIB
                                    @else
                                        Estimated arrival {{ ($order->shipment?->estimated_delivery_at ?? now()->addDays(2))->format('d') }}–{{ ($order->shipment?->estimated_delivery_at ?? now()->addDays(3))->format('d F') }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col items-end gap-2">
                            @if ($order->order_status === 'shipped')
                                <form action="{{ route('orders.confirm-received', $order) }}" method="POST" onsubmit="return confirm('Pastikan paket sudah Anda terima. Lanjutkan?');">
                                    @csrf
                                    <button type="submit" class="text-[10px] uppercase tracking-wider font-bold px-3 py-1.5 bg-[#332A26] text-white hover:bg-[#241D1A] transition">
                                        Pesanan Diterima &#10003;
                                    </button>
                                </form>
                                <p class="text-[10px] text-[#8A7E77] text-right max-w-[220px]">
                                    Otomatis dianggap diterima {{ config('shipping.auto_complete_days') }} hari setelah dikirim.
                                </p>
                            @endif
                            @if ($order->order_status === 'shipped' && empty($midtransConfig['is_production']))
                                <form action="{{ route('orders.simulate-shipment', $order) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[10px] uppercase tracking-wider font-bold px-3 py-1.5 border border-[#332A26] text-[#332A26] hover:bg-[#332A26] hover:text-white transition">
                                        Simulasikan Update Lokasi Kurir &rarr;
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- Highlighted Current Dummy Location Banner when Shipped / Delivered -->
                    @if (!empty($trackingDetails['current_location']))
                        <div class="bg-white border border-[#E8E1D9] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="text-base mt-0.5">📍</span>
                                <div>
                                    <span class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#8C6D58] block">
                                        Lokasi Pengiriman Saat Ini
                                    </span>
                                    <span class="text-xs sm:text-sm font-bold text-[#231D1A]">
                                        {{ $trackingDetails['current_location'] }}
                                    </span>
                                </div>
                            </div>
                            <span class="text-[10px] uppercase tracking-wider px-2.5 py-1 bg-[#EAF0E8] text-[#4A6B53] font-semibold self-start sm:self-center">
                                {{ $order->order_status === 'delivered' ? 'Paket Diterima' : 'Sedang Transit' }}
                            </span>
                        </div>
                    @endif

                    <!-- Timeline Progress Bar with Dots -->
                    <div class="py-2">
                        <div class="relative flex items-center justify-between">
                            <div class="absolute left-0 right-0 top-1/2 -translate-y-1/2 h-[2px] bg-[#DDD5CC] z-0"></div>

                            @php
                                $percent = match($currentStage) {
                                    1 => '12%',
                                    2 => '37%',
                                    3 => '62%',
                                    4 => '87%',
                                    5 => '100%',
                                    default => '0%',
                                };
                            @endphp
                            <div class="absolute left-0 top-1/2 -translate-y-1/2 h-[2px] bg-[#332A26] z-0 transition-all duration-500" style="width: {{ $percent }};"></div>

                            @foreach ([1, 2, 3, 4, 5] as $stepId)
                                <div class="relative z-10 flex flex-col items-center">
                                    <div class="w-3 h-3 rounded-full border-2 {{ $currentStage >= $stepId ? 'bg-[#332A26] border-[#332A26]' : 'bg-[#F7F2EE] border-[#DDD5CC]' }}"></div>
                                </div>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-5 text-center mt-3 gap-1">
                            @foreach ([
                                ['id' => 1, 'label' => 'ORDER PLACED'],
                                ['id' => 2, 'label' => 'PAYMENT CONFIRMED'],
                                ['id' => 3, 'label' => 'PROCESSING'],
                                ['id' => 4, 'label' => 'SHIPPED'],
                                ['id' => 5, 'label' => 'DELIVERED'],
                            ] as $step)
                                <span class="text-[9px] uppercase tracking-wider font-semibold {{ $currentStage >= $step['id'] ? 'text-[#332A26]' : 'text-[#A89E97]' }}">
                                    {{ $step['label'] }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Detailed Dummy Location Checkpoint History -->
                    @if (!empty($trackingDetails['logs']))
                        <div class="pt-4 border-t border-[#E8E1D9]/80 space-y-3">
                            <span class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#8A7E77] block">
                                Riwayat Pelacakan Ekspedisi
                            </span>
                            <div class="space-y-3 pl-2 border-l border-[#DDD5CC]">
                                @foreach ($trackingDetails['logs'] as $idx => $log)
                                    <div class="relative pl-4 text-xs">
                                        <span class="absolute -left-[5px] top-1.5 w-2 h-2 rounded-full {{ $idx === 0 ? 'bg-[#332A26]' : 'bg-[#C2B8AE]' }}"></span>
                                        <div class="flex flex-wrap justify-between items-baseline gap-2">
                                            <span class="font-bold {{ $idx === 0 ? 'text-[#231D1A]' : 'text-[#575253]' }}">
                                                {{ $log['location'] }}
                                            </span>
                                            <span class="text-[10px] text-[#8A7E77]">
                                                {{ \Carbon\Carbon::parse($log['timestamp'])->format('d M Y, H:i') }} WIB
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-[#8A7E77] mt-0.5">{{ $log['description'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Footer of tracking card: Courier info & Tracking No with Copy -->
                    <div class="flex flex-wrap justify-between items-center text-xs text-[#8A7E77] pt-2 border-t border-[#E8E1D9]/70"
                         x-data="{ copied: false, copyTracking() { navigator.clipboard.writeText('{{ $trackingNumber }}'); this.copied = true; setTimeout(() => this.copied = false, 2000); } }">
                        <div>
                            <span>{{ $order->shipment->courier ?? $order->shipping_provider ?? 'JNE' }} &bull; {{ $order->shipment->service ?? $order->shipping_service ?? 'Reguler' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span>Tracking no. <strong class="text-[#332A26] font-mono">{{ $trackingNumber }}</strong></span>
                            @if ($trackingNumber !== 'Belum diterbitkan')
                                <button type="button" @click="copyTracking()" class="text-[#8C6D58] hover:text-[#332A26] underline font-semibold text-xs ml-1">
                                    <span x-show="!copied">Copy</span>
                                    <span x-show="copied" class="text-emerald-700">Copied!</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Delivery Address & Payment Summary -->
                <div class="p-6 sm:p-8 border-t border-[#F0EBE5] grid grid-cols-1 md:grid-cols-2 gap-8 text-xs text-[#423A36]">
                    <!-- Shipping Address -->
                    <div class="space-y-2">
                        <span class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#8A7E77] block">Shipping Details</span>
                        <div class="font-bold text-sm text-[#231D1A]">{{ $order->recipient_name }} &bull; {{ $order->phone }}</div>
                        <p class="leading-relaxed text-[#575253]">{{ $order->full_address }}</p>
                        <div class="text-[#8A7E77]">{{ $order->district }}, {{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</div>
                        <div class="text-[11px] text-[#332A26] pt-1">
                            Ekspedisi: <strong>{{ $order->shipping_provider ?? 'JNE' }} — {{ $order->shipping_service ?? 'REG' }}</strong>
                        </div>
                        @if ($order->delivery_notes)
                            <div class="text-[11px] italic bg-[#F7F2EE] p-2.5 border border-[#E8E1D9] text-[#8C6D58] mt-2">
                                Note: {{ $order->delivery_notes }}
                            </div>
                        @endif
                    </div>

                    <!-- Payment Summary & Midtrans Snap Integration -->
                    <div class="space-y-2.5">
                        <span class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#8A7E77] block">Payment Summary</span>
                        <div class="space-y-1.5">
                            <div class="flex justify-between">
                                <span class="text-[#8A7E77]">Items Subtotal</span>
                                <span class="font-semibold text-[#231D1A]">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#8A7E77]">Shipping Fee ({{ $order->shipping_provider ?? 'Standard' }})</span>
                                <span class="font-semibold text-[#231D1A]">
                                    {{ $order->shipping_fee > 0 ? 'Rp ' . number_format($order->shipping_fee, 0, ',', '.') : 'Free Shipping' }}
                                </span>
                            </div>
                            <div class="flex justify-between text-sm font-bold text-[#231D1A] pt-2 border-t border-[#F0EBE5]">
                                <span>Total Amount</span>
                                <span class="text-[#332A26]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Midtrans Payment Status & Actions -->
                        @php
                            $shouldPoll = !empty($midtransConfig['has_live_keys'])
                                && $order->payment_status === 'pending'
                                && $order->order_status !== 'cancelled';
                        @endphp
                        <div class="pt-4 border-t border-[#F0EBE5] space-y-3"
                             x-data="{
                                 loading: false,
                                 errorMsg: '',
                                 shouldPoll: {{ $shouldPoll ? 'true' : 'false' }},
                                 polling: false,
                                 pollTimer: null,
                                 pollCount: 0,
                                 statusMsg: '',
                                 init() {
                                     if (this.shouldPoll) { this.startPolling(); }
                                 },
                                 startPolling() {
                                     if (this.pollTimer) { return; }
                                     this.polling = true;
                                     this.pollTimer = setInterval(() => this.checkNow(), 4000);
                                 },
                                 stopPolling() {
                                     clearInterval(this.pollTimer);
                                     this.pollTimer = null;
                                     this.polling = false;
                                 },
                                 async checkNow() {
                                     if (document.hidden) { return; }
                                     this.pollCount++;
                                     if (this.pollCount > 450) { this.stopPolling(); return; }
                                     try {
                                         const res = await fetch('{{ route('payment.status', $order) }}', { headers: { 'Accept': 'application/json' } });
                                         if (!res.ok) { return; }
                                         const data = await res.json();
                                         if (data.payment_status === 'paid') {
                                             this.stopPolling();
                                             this.statusMsg = 'Pembayaran terdeteksi! Memuat ulang halaman...';
                                             if (window.snap) { try { window.snap.hide(); } catch (e) {} }
                                             setTimeout(() => window.location.reload(), 800);
                                         } else if (data.payment_status !== 'pending' || data.order_status === 'cancelled') {
                                             this.stopPolling();
                                             window.location.reload();
                                         }
                                     } catch (e) {}
                                 },
                                 async payWithMidtrans() {
                                     this.loading = true;
                                     this.errorMsg = '';
                                     try {
                                         const res = await fetch('{{ route('payment.pay', $order) }}', {
                                             method: 'POST',
                                             headers: {
                                                 'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                 'Accept': 'application/json',
                                                 'Content-Type': 'application/json'
                                             }
                                         });
                                         const data = await res.json();
                                         if (!data.success) {
                                             this.errorMsg = data.message || 'Gagal memproses Midtrans Snap.';
                                             this.loading = false;
                                             return;
                                         }
                                         if (!data.is_mock && window.snap && data.snap_token) {
                                             window.snap.pay(data.snap_token, {
                                                 onSuccess: () => { this.stopPolling(); window.location.href = '{{ route('payment.finish', $order) }}'; },
                                                 onPending: () => { this.statusMsg = 'Menunggu pembayaran... status akan terdeteksi otomatis.'; this.startPolling(); },
                                                 onError: () => { this.errorMsg = 'Pembayaran Midtrans gagal atau dibatalkan.'; this.loading = false; },
                                                 onClose: () => { this.loading = false; }
                                             });
                                         } else if (data.redirect_url) {
                                             window.location.href = data.redirect_url;
                                         }
                                     } catch (e) {
                                         this.errorMsg = 'Terjadi kesalahan jaringan saat menghubungi Midtrans.';
                                         this.loading = false;
                                     }
                                 }
                             }">
                            @if ($order->payment_status === 'paid')
                                @php
                                    $paidPayment = $order->payments->where('status', 'paid')->sortByDesc('id')->first();
                                @endphp
                                <div class="p-3.5 bg-[#EAF0E8] border border-[#D5E2D2] text-[#4A6B53] text-xs space-y-1">
                                    <div class="font-bold flex items-center gap-1.5">
                                        <span>✓</span> Pembayaran Lunas via {{ $paidPayment?->payment_channel ?? 'Midtrans' }}
                                    </div>
                                    @if ($paidPayment?->va_number)
                                        <div class="text-[11px] font-mono">VA: {{ $paidPayment->va_number }}</div>
                                    @endif
                                    <div class="text-[11px] opacity-90">
                                        Dikonfirmasi pada {{ $order->paid_at ? $order->paid_at->format('d M Y, H:i') : $order->created_at->format('d M Y, H:i') }} WIB
                                    </div>
                                </div>
                            @elseif ($order->order_status === 'cancelled')
                                <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                                    Pesanan telah dibatalkan.
                                </div>
                            @else
                                <template x-if="errorMsg">
                                    <div class="p-2.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs" x-text="errorMsg"></div>
                                </template>

                                <!-- Pay with Midtrans Snap -->
                                <button type="button" @click="payWithMidtrans()" :disabled="loading"
                                        class="w-full py-3.5 px-4 bg-[#332A26] hover:bg-[#241D1A] disabled:opacity-60 text-white text-xs uppercase tracking-[0.2em] font-medium transition flex items-center justify-center gap-2 shadow-sm">
                                    <span x-show="!loading">Bayar dengan Midtrans Snap &rarr;</span>
                                    <span x-show="loading">Membuka Midtrans Snap...</span>
                                </button>

                                <!-- Midtrans Sandbox Controls & Status Check -->
                                <div class="bg-[#F7F2EE] border border-[#E8E1D9] p-3.5 space-y-2.5">
                                    <div class="flex justify-between items-center">
                                        <span class="text-[9px] uppercase tracking-[0.15em] font-bold text-[#8C6D58]">
                                            Midtrans Sandbox Testing
                                        </span>
                                        <span class="text-[10px] px-2 py-0.5 bg-white border border-[#E8E1D9] text-[#332A26] font-semibold">
                                            {{ !empty($midtransConfig['has_live_keys']) ? 'Live Snap API' : 'Local Simulator' }}
                                        </span>
                                    </div>

                                    @if (!empty($midtransConfig['has_live_keys']))
                                        <div x-show="polling || statusMsg" x-cloak class="flex items-center gap-2 text-[11px] text-[#4A6B53] bg-[#EAF0E8] border border-[#D5E2D2] px-3 py-2">
                                            <span class="relative flex h-2 w-2">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#4A6B53] opacity-60"></span>
                                                <span class="relative inline-flex rounded-full h-2 w-2 bg-[#4A6B53]"></span>
                                            </span>
                                            <span x-text="statusMsg || 'Menunggu pembayaran — status dicek otomatis, tidak perlu klik apa pun.'"></span>
                                        </div>
                                    @endif

                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs pt-1">
                                        @if (!empty($midtransConfig['has_live_keys']))
                                            <form action="{{ route('payment.check-status', $order) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-[#8A7E77] hover:text-[#332A26] underline text-[11px]">
                                                    Cek manual
                                                </button>
                                            </form>
                                            <a href="https://simulator.sandbox.midtrans.com/" target="_blank" class="text-[#8C6D58] hover:text-[#332A26] underline text-[11px] font-semibold">
                                                Buka Simulator Midtrans &rarr;
                                            </a>
                                        @else
                                            <a href="{{ route('payment.sandbox-checkout', $order) }}" class="text-[#332A26] hover:text-[#8C6D58] underline font-semibold text-[11px]">
                                                Buka Halaman Midtrans Sandbox Simulator &rarr;
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="pt-2 text-center">
                                    <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?');">
                                        @csrf
                                        <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 underline">
                                            Batalkan Pesanan Ini
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
