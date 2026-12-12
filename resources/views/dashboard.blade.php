<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
            <div>
                <span class="text-[10px] uppercase tracking-[0.25em] font-semibold text-[#8C6D58] block">
                    Curated For You
                </span>
                <h2 class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#231D1A] mt-0.5">
                    Personal Style Dashboard
                </h2>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('shop.index', ['sort' => 'match_desc']) }}" class="inline-flex items-center px-5 py-2.5 bg-[#332A26] hover:bg-[#241D1A] text-white text-xs uppercase tracking-[0.15em] font-medium transition">
                    <span>Explore Recommendations</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-[#FBF9F6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            <!-- Profile Summary & Welcome Box (Broken-White / Warm Tan Aesthetic) -->
            <div class="bg-white border border-[#E8E1D9] p-6 sm:p-10 shadow-subtle">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-3">
                        <h1 class="font-serif-luxury text-3xl sm:text-4xl font-normal text-[#231D1A]">
                            Welcome back, <span class="italic font-normal">{{ $user->name }}</span>
                        </h1>
                        <p class="text-xs sm:text-sm text-[#8A7E77] leading-relaxed max-w-xl font-light">
                            Your silhouette, skin undertone, and aesthetic preferences are mapped to our wardrobe catalog to highlight pieces tailored specifically for you.
                        </p>
                    </div>

                    <!-- Mini Dossier Summary Card -->
                    <div class="lg:col-span-5 bg-[#F7F2EE] border border-[#E8E1D9] p-6 space-y-4">
                        <div class="flex justify-between items-center border-b border-[#E8E1D9] pb-3">
                            <span class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#332A26]">Your Style Identity</span>
                            <a href="{{ route('fashion-profile.edit') }}" class="text-xs text-[#8C6D58] hover:text-[#332A26] underline font-medium">Edit Profile &rarr;</a>
                        </div>

                        @if ($hasProfile)
                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div class="bg-white p-3 border border-[#E8E1D9]">
                                    <span class="text-[9px] uppercase tracking-wider text-[#8A7E77] block">Body Silhouette</span>
                                    <span class="font-bold text-[#332A26] mt-0.5 block capitalize">{{ str_replace('_', ' ', $userProfile->body_shape ?? 'Not specified') }}</span>
                                </div>
                                <div class="bg-white p-3 border border-[#E8E1D9]">
                                    <span class="text-[9px] uppercase tracking-wider text-[#8A7E77] block">Undertone</span>
                                    <span class="font-bold text-[#332A26] mt-0.5 block capitalize">{{ $userProfile->undertone ?? 'Not specified' }}</span>
                                </div>
                                <div class="bg-white p-3 border border-[#E8E1D9]">
                                    <span class="text-[9px] uppercase tracking-wider text-[#8A7E77] block">Skin Tone</span>
                                    <span class="font-bold text-[#332A26] mt-0.5 block capitalize">{{ $userProfile->skin_tone ?? 'Not specified' }}</span>
                                </div>
                                <div class="bg-white p-3 border border-[#E8E1D9]">
                                    <span class="text-[9px] uppercase tracking-wider text-[#8A7E77] block">Torso Proportion</span>
                                    <span class="font-bold text-[#332A26] mt-0.5 block capitalize">{{ $userProfile->torso ?? 'Balanced' }}</span>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-3 space-y-2">
                                <p class="text-xs text-[#8A7E77]">Complete your style questionnaire to unlock precise recommendations.</p>
                                <a href="{{ route('fashion-profile.edit') }}" class="inline-block px-5 py-2 bg-[#332A26] text-white text-xs uppercase tracking-wider font-medium">
                                    Complete Questionnaire &rarr;
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- CURATED RECOMMENDATIONS -->
            <section class="space-y-6">
                <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-3 pb-3 border-b border-[#E8E1D9]">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">
                            Top Similarity Matches
                        </span>
                        <h2 class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#231D1A] mt-0.5">
                            Recommended For Your Silhouette
                        </h2>
                    </div>
                    <a href="{{ route('shop.index', ['sort' => 'match_desc']) }}" class="text-xs text-[#8C6D58] hover:text-[#332A26] font-semibold underline underline-offset-4">
                        View All Recommended &rarr;
                    </a>
                </div>

                <!-- Product Grid (Portrait Cards with Clean Borders) -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @forelse ($curatedProducts as $product)
                        <div class="bg-white border border-[#E8E1D9] hover:border-[#8C6D58] transition duration-200 flex flex-col justify-between group">
                            <!-- Image Container -->
                            <div class="relative bg-[#F7F2EE] aspect-[3/4] flex items-center justify-center p-4 overflow-hidden">
                                @if (isset($product->match_percentage) && $product->match_percentage > 0)
                                    <div class="absolute top-3 left-3 z-10">
                                        <span class="inline-flex items-center px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $product->match_percentage >= 75 ? 'bg-[#332A26] text-white' : 'bg-white text-[#332A26] border border-[#E8E1D9]' }}">
                                            {{ $product->match_percentage }}% Match
                                        </span>
                                    </div>
                                @endif

                                <div class="absolute top-3 right-3 z-10">
                                    <span class="text-[9px] uppercase tracking-widest px-2 py-0.5 bg-white/90 text-[#8A7E77] border border-[#E8E1D9]">
                                        {{ $product->category->name }}
                                    </span>
                                </div>

                                <a href="{{ route('shop.show', $product) }}" class="w-full h-full flex items-center justify-center group-hover:scale-105 transition-transform duration-500">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                                    @else
                                        <span class="font-serif-luxury text-3xl text-[#8C6D58] font-bold">{{ substr($product->name, 0, 1) }}</span>
                                    @endif
                                </a>
                            </div>

                            <!-- Details -->
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                                <div>
                                    <span class="text-[10px] uppercase tracking-wider text-[#8A7E77] block">{{ $product->category->name }}</span>
                                    <h3 class="font-serif-luxury text-lg font-normal text-[#231D1A] group-hover:text-[#8C6D58] transition line-clamp-1 mt-0.5">
                                        <a href="{{ route('shop.show', $product) }}">{{ $product->name }}</a>
                                    </h3>
                                    <div class="font-sans font-bold text-sm text-[#332A26] mt-2">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </div>

                                    @if (!empty($product->matched_reasons))
                                        <div class="mt-2.5 flex flex-wrap gap-1">
                                            @foreach (array_slice($product->matched_reasons, 0, 2) as $reason)
                                                <span class="text-[10px] px-2 py-0.5 bg-[#F7F2EE] text-[#423A36] border border-[#E8E1D9]">
                                                    {{ $reason }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-3 border-t border-[#F0EBE5]">
                                    <a href="{{ route('shop.show', $product) }}"
                                       class="w-full block text-center border border-[#332A26] text-[#332A26] hover:bg-[#332A26] hover:text-white py-2 text-xs font-semibold tracking-wide transition">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white border border-[#E8E1D9] p-12 text-center text-[#8A7E77]">
                            No active products available at the moment.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Quick Links -->
            <section class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <a href="{{ route('shop.index') }}" class="bg-white border border-[#E8E1D9] hover:border-[#8C6D58] p-6 transition flex flex-col justify-between space-y-4">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">Explore</span>
                        <h3 class="font-serif-luxury text-xl font-bold text-[#231D1A] mt-1">Full Wardrobe</h3>
                        <p class="text-xs text-[#8A7E77] mt-1 leading-relaxed">Browse all dresses, blouses, blazers, and trousers.</p>
                    </div>
                    <span class="text-xs font-semibold text-[#332A26] flex items-center gap-1">Browse Catalog &rarr;</span>
                </a>

                <a href="{{ route('fashion-profile.edit') }}" class="bg-white border border-[#E8E1D9] hover:border-[#8C6D58] p-6 transition flex flex-col justify-between space-y-4">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">Calibrate</span>
                        <h3 class="font-serif-luxury text-xl font-bold text-[#231D1A] mt-1">Fashion Profile</h3>
                        <p class="text-xs text-[#8A7E77] mt-1 leading-relaxed">Update your silhouette measurements, undertone, and color preferences.</p>
                    </div>
                    <span class="text-xs font-semibold text-[#332A26] flex items-center gap-1">Calibrate Profile &rarr;</span>
                </a>

                <a href="{{ route('orders.index') }}" class="bg-white border border-[#E8E1D9] hover:border-[#8C6D58] p-6 transition flex flex-col justify-between space-y-4">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">Tracking</span>
                        <h3 class="font-serif-luxury text-xl font-bold text-[#231D1A] mt-1">Orders &amp; Shipments</h3>
                        <p class="text-xs text-[#8A7E77] mt-1 leading-relaxed">Check courier tracking numbers and purchase receipts.</p>
                    </div>
                    <span class="text-xs font-semibold text-[#332A26] flex items-center gap-1">View Orders &rarr;</span>
                </a>
            </section>
        </div>
    </div>
</x-app-layout>
