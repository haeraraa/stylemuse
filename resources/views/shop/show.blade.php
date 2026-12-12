<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 text-xs text-[#8A7E77]">
                <a href="{{ route('shop.index') }}" class="hover:text-[#332A26] transition">Collection</a>
                <span class="text-stone-300">/</span>
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-[#332A26] transition">{{ $product->category->name }}</a>
                <span class="text-stone-300">/</span>
                <span class="text-[#332A26] font-semibold truncate max-w-xs">{{ $product->name }}</span>
            </div>
            <a href="{{ route('shop.index') }}" class="text-xs text-[#8C6D58] hover:text-[#332A26] font-semibold underline underline-offset-4 flex items-center gap-1">
                &larr; Back to collection
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#FBF9F6]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @if (session('success'))
                <div class="bg-[#F7F2EE] border border-[#E8E1D9] text-[#332A26] px-5 py-3.5 text-xs flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <a href="{{ route('cart.index') }}" class="underline font-bold text-xs uppercase tracking-wider ml-4">View Cart &rarr;</a>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3.5 text-xs">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white border border-[#E8E1D9] shadow-subtle p-6 sm:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10" x-data="{
                    selectedVariantId: '{{ $product->variants->first()?->id }}',
                    quantity: 1,
                    variants: {{ $product->variants->toJson() }},
                    get currentVariant() {
                        return this.variants.find(v => v.id == this.selectedVariantId) || this.variants[0];
                    }
                }">
                    <!-- Product Image Viewport (Portrait 3:4) -->
                    <div class="lg:col-span-6 flex flex-col items-center justify-center bg-[#F7F2EE] border border-[#E8E1D9] min-h-[460px] relative overflow-hidden group">
                        @if (isset($matchAnalysis) && $matchAnalysis['percentage'] > 0)
                            <div class="absolute top-4 left-4 z-10">
                                <span class="inline-flex items-center px-3 py-1 text-xs font-bold uppercase tracking-wider {{ $matchAnalysis['percentage'] >= 75 ? 'bg-[#332A26] text-white' : 'bg-white text-[#332A26] border border-[#E8E1D9]' }}">
                                    {{ $matchAnalysis['percentage'] }}% Silhouette Match
                                </span>
                            </div>
                        @endif

                        <div class="absolute top-4 right-4 z-10">
                            <span class="text-[9px] uppercase tracking-widest px-2.5 py-1 bg-white/90 text-[#8A7E77] border border-[#E8E1D9]">
                                {{ $product->category->name }}
                            </span>
                        </div>

                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="max-h-[500px] w-auto object-contain group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-32 h-32 bg-white flex items-center justify-center text-[#8C6D58] font-serif-luxury text-5xl font-bold border border-[#E8E1D9]">
                                {{ substr($product->name, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <!-- Product Info & Variant Selection -->
                    <div class="lg:col-span-6 flex flex-col justify-between space-y-6">
                        <div class="space-y-5">
                            <div>
                                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">
                                    {{ $product->category->name }}
                                </span>
                                <h1 class="font-serif-luxury text-3xl sm:text-4xl font-normal text-[#231D1A] mt-1 leading-tight">
                                    {{ $product->name }}
                                </h1>
                                <div class="mt-2 font-sans font-bold text-2xl text-[#332A26]">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </div>
                            </div>

                            <p class="text-xs text-[#575253] leading-relaxed border-t border-b border-[#F0EBE5] py-4 font-light">
                                {{ $product->description ?? 'Timeless piece crafted with precision, designed to drape naturally and flatter your body proportion.' }}
                            </p>

                            <!-- AI Match Analysis Box -->
                            @if (auth()->check() && !empty($matchAnalysis['matched_reasons']))
                                <div class="bg-[#F7F2EE] border border-[#E8E1D9] p-4 space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[10px] uppercase tracking-[0.15em] font-bold text-[#332A26]">
                                            Silhouette Analysis ({{ $matchAnalysis['percentage'] }}% Match)
                                        </span>
                                        <span class="text-[9px] uppercase tracking-wider text-[#8A7E77]">Content-Based</span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                        @foreach ($matchAnalysis['matched_reasons'] as $reason)
                                            <div class="flex items-center gap-2 bg-white p-2 border border-[#E8E1D9] text-[#423A36]">
                                                <span class="text-[#8C6D58] font-bold">&check;</span>
                                                <span class="text-[11px]">{{ $reason }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Characteristics Tags -->
                            @if ($product->tags->isNotEmpty())
                                <div>
                                    <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8A7E77] block mb-2">Garment Characteristics</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($product->tags as $tag)
                                            <span class="text-[11px] px-2.5 py-0.5 bg-[#F7F2EE] text-[#423A36] border border-[#E8E1D9]">
                                                {{ str_replace('_', ' ', $tag->attribute_type) }}: <strong>{{ $tag->attribute_value }}</strong>
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Variant Selector -->
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-2">
                                    Select Size &amp; Color
                                </label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                    @foreach ($product->variants as $variant)
                                        <button type="button" @click="selectedVariantId = {{ $variant->id }}"
                                            :class="selectedVariantId == {{ $variant->id }} ? 'border-[#332A26] bg-[#332A26] text-white' : 'border-[#E8E1D9] text-[#423A36] hover:border-[#8C6D58] bg-white'"
                                            class="border p-3 text-left transition flex flex-col justify-between">
                                            <div class="flex justify-between items-center">
                                                <span class="font-bold text-xs">{{ $variant->size }}</span>
                                                <span class="text-[9px] opacity-75 font-mono">{{ $variant->sku }}</span>
                                            </div>
                                            <span class="text-[11px] mt-1">{{ $variant->color }}</span>
                                            <span class="text-[10px] mt-2 font-medium opacity-80">
                                                {{ $variant->stock > 0 ? 'Stock: ' . $variant->stock : 'Sold Out' }}
                                            </span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Action Form -->
                        <div class="pt-6 border-t border-[#F0EBE5]">
                            @auth
                                <form action="{{ route('cart.add') }}" method="POST" class="space-y-4">
                                    @csrf
                                    <input type="hidden" name="variant_id" :value="selectedVariantId">
                                    <div class="flex items-center gap-4">
                                        <div class="w-24 shrink-0">
                                            <label class="block text-[10px] uppercase tracking-wider text-[#8A7E77] font-semibold mb-1">Quantity</label>
                                            <input type="number" name="quantity" min="1" :max="currentVariant ? currentVariant.stock : 1" x-model="quantity"
                                                   class="block w-full border-[#E8E1D9] text-xs text-center py-2.5 focus:border-[#332A26] focus:ring-[#332A26]">
                                        </div>
                                        <div class="flex-1 pt-5">
                                            <button type="submit" :disabled="!currentVariant || currentVariant.stock <= 0"
                                                    class="w-full py-3.5 px-6 bg-[#332A26] hover:bg-[#241D1A] disabled:opacity-40 disabled:cursor-not-allowed text-white text-xs uppercase tracking-[0.2em] font-medium transition">
                                                Add to Cart &rarr;
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @else
                                <div class="bg-[#F7F2EE] border border-[#E8E1D9] p-5 text-center space-y-2">
                                    <p class="text-xs text-[#575253]">Please log in to add this piece to your wardrobe cart.</p>
                                    <a href="{{ route('login') }}" class="inline-block px-6 py-2.5 bg-[#332A26] text-white text-xs uppercase tracking-[0.15em] font-medium hover:bg-[#241D1A] transition">
                                        Log In
                                    </a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            @if ($relatedProducts->isNotEmpty())
                <div class="space-y-6 pt-4">
                    <div class="pb-2 border-b border-[#E8E1D9]">
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">Related Pieces</span>
                        <h3 class="font-serif-luxury text-2xl font-bold text-[#231D1A] mt-0.5">Complementary Wardrobe</h3>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        @foreach ($relatedProducts as $rel)
                            <a href="{{ route('shop.show', $rel) }}" class="bg-white border border-[#E8E1D9] hover:border-[#8C6D58] overflow-hidden group flex flex-col justify-between transition">
                                <div class="aspect-[3/4] bg-[#F7F2EE] flex items-center justify-center p-4 relative overflow-hidden">
                                    @if ($rel->image)
                                        <img src="{{ asset('storage/' . $rel->image) }}" alt="{{ $rel->name }}" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500">
                                    @else
                                        <span class="font-serif-luxury text-3xl text-[#8C6D58] font-bold">{{ substr($rel->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div class="p-4 flex-1 flex flex-col justify-between space-y-1 bg-white">
                                    <span class="text-[9px] uppercase tracking-wider text-[#8A7E77]">{{ $rel->category->name }}</span>
                                    <h4 class="font-serif-luxury text-sm text-[#231D1A] group-hover:text-[#8C6D58] transition line-clamp-1">{{ $rel->name }}</h4>
                                    <div class="font-sans font-bold text-xs text-[#332A26] pt-1">
                                        Rp {{ number_format($rel->price, 0, ',', '.') }}
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
