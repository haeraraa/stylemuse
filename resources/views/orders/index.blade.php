<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-serif-luxury text-2xl font-bold text-[#231D1A]">
                    My Orders
                </h2>
                <p class="text-xs text-[#8A7E77] mt-0.5">
                    Track shipments and view your purchase history
                </p>
            </div>
            <a href="{{ route('shop.index') }}" class="text-xs text-[#8C6D58] hover:text-[#332A26] font-semibold underline underline-offset-4 flex items-center gap-1">
                &larr; Continue shopping
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#FBF9F6]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-[#F7F2EE] border border-[#E8E1D9] text-[#332A26] px-5 py-3 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($orders->isEmpty())
                <div class="bg-white border border-[#E8E1D9] p-16 text-center space-y-4">
                    <span class="font-serif-luxury text-4xl text-[#8A7E77] block">✦</span>
                    <h3 class="font-serif-luxury text-xl font-bold text-[#231D1A]">No Orders Yet</h3>
                    <p class="text-xs text-[#8A7E77] max-w-sm mx-auto leading-relaxed">
                        You have not placed any orders yet. Discover timeless pieces tailored to your personal silhouette.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('shop.index') }}" class="inline-block px-7 py-3 bg-[#332A26] hover:bg-[#241D1A] text-white text-xs uppercase tracking-[0.2em] font-medium transition">
                            Explore Collection &rarr;
                        </a>
                    </div>
                </div>
            @else
                <div class="space-y-6">
                    @foreach ($orders as $order)
                        <div class="bg-white border border-[#E8E1D9] shadow-subtle p-6 sm:p-7 space-y-4">
                            <!-- Order Header -->
                            <div class="flex flex-wrap justify-between items-center gap-4 pb-4 border-b border-[#F0EBE5]">
                                <div class="flex items-center gap-6 sm:gap-10">
                                    <div>
                                        <span class="text-[9px] uppercase tracking-[0.2em] font-semibold text-[#8A7E77] block">Order</span>
                                        <span class="font-sans font-bold text-sm text-[#332A26]">#{{ $order->order_number }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[9px] uppercase tracking-[0.2em] font-semibold text-[#8A7E77] block">Placed</span>
                                        <span class="font-sans text-xs text-[#423A36]">{{ $order->created_at->format('d M Y') }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[9px] uppercase tracking-[0.2em] font-semibold text-[#8A7E77] block">Courier</span>
                                        <span class="font-sans text-xs text-[#423A36]">{{ $order->shipping_provider ?? 'JNE' }} {{ $order->shipping_service ?? '' }}</span>
                                    </div>
                                </div>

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
                                <span class="inline-flex px-3 py-1 text-[10px] uppercase tracking-[0.15em] font-semibold {{ $statusStyle }}">
                                    {{ strtoupper(str_replace('_', ' ', $order->order_status)) }}
                                </span>
                            </div>

                            <!-- Items Summary -->
                            <div class="divide-y divide-[#F0EBE5]">
                                @foreach ($order->items as $item)
                                    <div class="py-3 flex justify-between items-center text-xs">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-14 bg-[#F7F2EE] border border-[#E8E1D9] flex items-center justify-center shrink-0">
                                                @if ($item->variant && $item->variant->product && $item->variant->product->image)
                                                    <img src="{{ asset('storage/' . $item->variant->product->image) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="font-serif-luxury font-bold text-sm text-[#8C6D58]">{{ substr($item->product_name, 0, 1) }}</span>
                                                @endif
                                            </div>
                                            <div>
                                                <h4 class="font-serif-luxury text-base text-[#231D1A]">{{ $item->product_name }}</h4>
                                                <span class="text-[#8A7E77] text-[11px]">{{ $item->color }} &bull; {{ $item->size }} &bull; Qty {{ $item->quantity }}</span>
                                            </div>
                                        </div>
                                        <div class="font-sans font-bold text-xs text-[#332A26]">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Footer Row: Total & Action -->
                            <div class="flex flex-wrap justify-between items-center gap-3 pt-3 border-t border-[#F0EBE5]">
                                <div class="space-y-1">
                                    <span class="text-[10px] uppercase tracking-wider text-[#8A7E77] block">Total Amount</span>
                                    <span class="font-sans font-bold text-base text-[#332A26]">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </span>
                                    @if ($order->shipment?->current_location)
                                        <span class="text-[11px] text-[#4A6B53] block">
                                            📍 {{ $order->shipment->current_location }}
                                        </span>
                                    @endif
                                </div>
                                <a href="{{ route('orders.show', $order) }}"
                                   class="border border-[#332A26] text-[#332A26] hover:bg-[#332A26] hover:text-white px-5 py-2 text-xs font-semibold tracking-wide transition">
                                    View Details &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
