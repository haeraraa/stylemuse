<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
            <div>
                <span class="text-[10px] uppercase tracking-[0.25em] font-semibold text-[#8C6D58] block">
                    Your Selection
                </span>
                <h2 class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#231D1A] mt-0.5">
                    Shopping Cart
                </h2>
            </div>
            <a href="{{ route('shop.index') }}" class="text-xs text-[#8C6D58] hover:text-[#332A26] font-semibold underline underline-offset-4 flex items-center gap-1.5">
                &larr; Continue shopping
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#FBF9F6]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if (session('success'))
                <div class="bg-[#F7F2EE] border border-[#E8E1D9] text-[#332A26] px-5 py-3.5 text-xs">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3.5 text-xs">
                    {{ session('error') }}
                </div>
            @endif

            @if ($cart->items->isEmpty())
                <div class="bg-white border border-[#E8E1D9] p-16 text-center space-y-4">
                    <span class="font-serif-luxury text-4xl text-[#8A7E77] block">✦</span>
                    <h3 class="font-serif-luxury text-2xl font-bold text-[#231D1A]">Your Cart is Empty</h3>
                    <p class="text-xs text-[#8A7E77] max-w-sm mx-auto leading-relaxed">
                        Discover timeless garments tailored to your silhouette from our wardrobe collection.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('shop.index') }}" class="inline-block px-8 py-3.5 bg-[#332A26] hover:bg-[#241D1A] text-white text-xs uppercase tracking-[0.2em] font-medium transition">
                            Explore Collection &rarr;
                        </a>
                    </div>
                </div>
            @else
                @php
                    $initialAddress = auth()->user()->addresses->firstWhere('is_default', true) ?? auth()->user()->addresses->first();
                    $initialAddressId = $initialAddress?->id ?? '';
                @endphp
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8"
                     x-data="{
                         subtotal: {{ (int) round($cart->subtotal) }},
                         usesRajaOngkir: {{ $usesRajaOngkir ? 'true' : 'false' }},
                         addressId: '{{ $initialAddressId }}',
                         options: @js($shippingOptions),
                         selectedShipping: '{{ old('shipping_option', '') }}',
                         loadingShipping: false,
                         shippingNote: '',
                         get selectedOption() {
                             return this.options.find(o => o.code === this.selectedShipping) || null;
                         },
                         get shippingFee() {
                             return this.selectedOption ? this.selectedOption.fee : 0;
                         },
                         get grandTotal() {
                             return this.subtotal + this.shippingFee;
                         },
                         formatRupiah(amount) {
                             return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
                         },
                         async loadShipping() {
                             if (!this.addressId) { return; }
                             this.loadingShipping = true;
                             this.shippingNote = '';
                             try {
                                 const res = await fetch('{{ route('shipping.options') }}?address_id=' + encodeURIComponent(this.addressId), { headers: { 'Accept': 'application/json' } });
                                 if (!res.ok) { throw new Error('bad status'); }
                                 const data = await res.json();
                                 this.options = data.options || [];
                                 this.shippingNote = data.message || '';
                             } catch (e) {
                                 this.shippingNote = 'Gagal memuat tarif pengiriman. Muat ulang halaman.';
                             }
                             if (!this.options.some(o => o.code === this.selectedShipping)) {
                                 this.selectedShipping = this.options.length ? this.options[0].code : '';
                             }
                             this.loadingShipping = false;
                         },
                         init() {
                             if (this.usesRajaOngkir) {
                                 this.loadShipping();
                             } else if (!this.selectedShipping && this.options.length) {
                                 this.selectedShipping = this.options[0].code;
                             }
                         }
                     }">
                    <!-- Items Column -->
                    <div class="lg:col-span-7 space-y-4">
                        <div class="bg-white border border-[#E8E1D9]">
                            <div class="p-5 border-b border-[#F0EBE5] flex justify-between items-center bg-[#F7F2EE]">
                                <span class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#332A26]">
                                    Selected Pieces ({{ $cart->items->count() }})
                                </span>
                                <span class="text-xs text-[#8A7E77]">Total Qty: {{ $cart->items->sum('quantity') }}</span>
                            </div>

                            <div class="divide-y divide-[#F0EBE5]">
                                @foreach ($cart->items as $item)
                                    <div class="p-6 flex flex-col sm:flex-row gap-5 items-start sm:items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-20 bg-[#F7F2EE] border border-[#E8E1D9] flex items-center justify-center overflow-hidden shrink-0">
                                                @if ($item->variant->product->image)
                                                    <img src="{{ asset('storage/' . $item->variant->product->image) }}" alt="{{ $item->variant->product->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="font-serif-luxury font-bold text-xl text-[#8C6D58]">{{ substr($item->variant->product->name, 0, 1) }}</span>
                                                @endif
                                            </div>
                                            <div class="space-y-1">
                                                <a href="{{ route('shop.show', $item->variant->product) }}" class="font-serif-luxury font-normal text-lg text-[#231D1A] hover:text-[#8C6D58] transition">
                                                    {{ $item->variant->product->name }}
                                                </a>
                                                <div class="text-xs text-[#8A7E77]">
                                                    {{ $item->variant->color }} &bull; {{ $item->variant->size }}
                                                </div>
                                                <div class="font-sans font-bold text-xs text-[#332A26]">
                                                    Rp {{ number_format($item->variant->product->price, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between w-full sm:w-auto gap-6 pt-3 sm:pt-0 border-t sm:border-0 border-stone-100">
                                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->variant->stock }}"
                                                       class="w-16 border-[#E8E1D9] text-xs py-1.5 px-2 text-center focus:border-[#332A26] focus:ring-[#332A26]" onchange="this.form.submit()">
                                            </form>

                                            <div class="text-right">
                                                <div class="font-sans font-bold text-sm text-[#332A26]">
                                                    Rp {{ number_format($item->line_total, 0, ',', '.') }}
                                                </div>
                                                <form action="{{ route('cart.remove', $item) }}" method="POST" class="mt-1">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-[11px] text-[#8A7E77] hover:text-rose-600 underline">
                                                        Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Summary & Checkout Column -->
                    <div class="lg:col-span-5 space-y-6">
                        <div class="bg-white border border-[#E8E1D9] p-6 space-y-6 sticky top-28">
                            <h3 class="font-serif-luxury font-bold text-[#231D1A] text-lg border-b border-[#F0EBE5] pb-3">
                                Order Summary
                            </h3>

                            <div class="space-y-3 text-xs text-[#575253] border-b border-[#F0EBE5] pb-4">
                                <div class="flex justify-between">
                                    <span class="text-[#8A7E77]">Items Subtotal</span>
                                    <span class="font-semibold text-[#231D1A]">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-[#8A7E77]">Shipping Fee</span>
                                    <span class="font-semibold text-[#332A26]" x-text="formatRupiah(shippingFee)"></span>
                                </div>
                            </div>

                            <div class="flex justify-between items-baseline font-sans font-bold text-base text-[#231D1A]">
                                <span>Total Amount</span>
                                <span class="text-lg text-[#332A26]" x-text="formatRupiah(grandTotal)"></span>
                            </div>

                            <!-- Checkout Form -->
                            <form action="{{ route('orders.checkout') }}" method="POST" class="space-y-5 pt-2">
                                @csrf
                                <div>
                                    <div class="flex justify-between items-center mb-1.5">
                                        <label for="address_id" class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36]">Shipping Address</label>
                                        <a href="{{ route('addresses.create') }}" class="text-[11px] text-[#8C6D58] hover:text-[#332A26] underline">+ New</a>
                                    </div>

                                    @if (auth()->user()->addresses->isEmpty())
                                        <div class="p-3 bg-[#F7F2EE] border border-[#E8E1D9] text-xs text-[#8C6D58] mb-2">
                                            Please add a shipping address before checkout.
                                        </div>
                                        <a href="{{ route('addresses.create') }}" class="block text-center w-full py-2.5 border border-[#332A26] text-[#332A26] hover:bg-[#332A26] hover:text-white text-xs uppercase tracking-wider font-medium">
                                            + Add Shipping Address
                                        </a>
                                    @else
                                        <select name="address_id" id="address_id" required x-model="addressId" @change="loadShipping()" class="block w-full border-[#E8E1D9] text-xs py-2.5 focus:border-[#332A26] focus:ring-[#332A26]">
                                            @foreach (auth()->user()->addresses as $addr)
                                                <option value="{{ $addr->id }}" {{ $addr->is_default ? 'selected' : '' }}>
                                                    {{ $addr->recipient_name }} &bull; {{ $addr->city }} ({{ $addr->phone }})
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>

                                <!-- Expedition / Courier Options -->
                                <div>
                                    <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-2">
                                        Pilih Ekspedisi Pengiriman
                                    </label>
                                    <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
                                        <div x-show="loadingShipping" class="text-[11px] text-[#8A7E77] p-3 border border-dashed border-[#E8E1D9]">
                                            Menghitung ongkos kirim...
                                        </div>
                                        <div x-show="shippingNote && !loadingShipping" class="text-[11px] text-[#8C6D58] bg-[#F7F2EE] border border-[#E8E1D9] p-2.5" x-text="shippingNote"></div>
                                        <div x-show="!loadingShipping && options.length === 0" class="text-[11px] text-[#8A7E77] p-3 border border-dashed border-[#E8E1D9]">
                                            Pilih alamat pengiriman untuk melihat ongkos kirim.
                                        </div>
                                        <template x-for="opt in options" :key="opt.code">
                                            <label class="cursor-pointer block" x-show="!loadingShipping">
                                                <input type="radio" name="shipping_option" :value="opt.code"
                                                       x-model="selectedShipping" class="sr-only">
                                                <div :class="selectedShipping === opt.code ? 'border-[#332A26] bg-[#F7F2EE] ring-1 ring-[#332A26]' : 'border-[#E8E1D9] bg-white hover:border-[#8C6D58]'"
                                                     class="border p-3 transition flex items-center justify-between gap-3">
                                                    <div class="space-y-0.5">
                                                        <div class="flex items-center gap-2">
                                                            <span class="font-bold text-xs text-[#231D1A]" x-text="opt.courier"></span>
                                                            <span class="text-[11px] text-[#423A36]" x-text="opt.service"></span>
                                                            <span x-show="opt.badge" class="text-[9px] uppercase tracking-wider px-1.5 py-0.5 bg-[#EAF0E8] text-[#4A6B53] font-semibold" x-text="opt.badge"></span>
                                                        </div>
                                                        <span class="text-[10px] text-[#8A7E77] block" x-text="'Estimasi tiba ' + opt.eta + ' • Asal: Jakarta Selatan'"></span>
                                                    </div>
                                                    <div class="text-right shrink-0">
                                                        <span class="font-bold text-xs text-[#332A26]" x-text="formatRupiah(opt.fee)"></span>
                                                    </div>
                                                </div>
                                            </label>
                                        </template>
                                    </div>
                                </div>

                                <div>
                                    <label for="notes" class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-1">Order Notes (Optional)</label>
                                    <textarea name="notes" id="notes" rows="2" placeholder="Packaging or delivery instructions..."
                                              class="block w-full border-[#E8E1D9] text-xs focus:border-[#332A26] focus:ring-[#332A26]"></textarea>
                                </div>

                                <button type="submit" :disabled="{{ auth()->user()->addresses->isEmpty() ? 'true' : 'false' }} || loadingShipping || !selectedShipping"
                                        class="w-full py-3.5 bg-[#332A26] hover:bg-[#241D1A] disabled:opacity-40 disabled:cursor-not-allowed text-white text-xs uppercase tracking-[0.2em] font-medium transition">
                                    Place Order &rarr;
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
