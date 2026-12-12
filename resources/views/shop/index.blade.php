<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
            <div>
                <span class="text-[10px] uppercase tracking-[0.25em] font-semibold text-[#8C6D58] block">
                    Wardrobe Collection
                </span>
                <h2 class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#231D1A] mt-0.5">
                    Curated Collection
                </h2>
            </div>
            @if ($hasProfile)
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#F7F2EE] border border-[#E8E1D9] text-[#332A26] text-xs font-medium">
                    <span>✦</span>
                    <span>Content-Based Filtering Active</span>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8 bg-[#FBF9F6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Recommendation Quick Banner --}}
            @if (auth()->check() && $hasProfile)
                <div class="bg-[#F7F2EE] border border-[#E8E1D9] p-5 sm:p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="space-y-1">
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">Personalized Ranking</span>
                        <h4 class="font-serif-luxury font-bold text-[#231D1A] text-lg">
                            Pieces Selected for Your Silhouette &amp; Undertone
                        </h4>
                        <p class="text-xs text-[#8A7E77] font-light">
                            Rank products by similarity score to view garments that complement your body shape first.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('shop.index', array_merge(request()->except('page'), ['sort' => 'match_desc'])) }}"
                           class="inline-block px-5 py-2.5 text-xs uppercase tracking-[0.15em] font-semibold transition {{ request('sort', $sort) === 'match_desc' ? 'bg-[#332A26] text-white' : 'border border-[#332A26] text-[#332A26] hover:bg-[#332A26] hover:text-white' }}">
                            Sort by Highest Match
                        </a>
                    </div>
                </div>
            @endif

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Sidebar Filters -->
                <aside class="w-full lg:w-64 shrink-0 space-y-6">
                    <div class="bg-white border border-[#E8E1D9] p-6 space-y-6 sticky top-28">
                        <div>
                            <div class="flex justify-between items-center mb-4 pb-2 border-b border-[#F0EBE5]">
                                <h3 class="font-serif-luxury font-bold text-[#231D1A] text-base">Filter</h3>
                                @if (request()->hasAny(['search', 'category', 'min_price', 'max_price', 'only_recommended', 'sort']))
                                    <a href="{{ route('shop.index') }}" class="text-[11px] text-[#8C6D58] hover:text-[#332A26] underline">Reset</a>
                                @endif
                            </div>

                            <form method="GET" action="{{ route('shop.index') }}" class="space-y-4">
                                @if(request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif

                                <div>
                                    <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-1.5">Search</label>
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Blouse, Wrap, Satin..."
                                           class="block w-full border-[#E8E1D9] text-xs py-2 px-3 focus:border-[#332A26] focus:ring-[#332A26]">
                                </div>

                                <div>
                                    <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-1.5">Sort</label>
                                    <select name="sort" class="block w-full border-[#E8E1D9] text-xs py-2 focus:border-[#332A26] focus:ring-[#332A26]" onchange="this.form.submit()">
                                        @if ($hasProfile)
                                            <option value="match_desc" {{ request('sort', $sort) === 'match_desc' ? 'selected' : '' }}>Highest Profile Match</option>
                                        @endif
                                        <option value="newest" {{ request('sort', $sort) === 'newest' ? 'selected' : '' }}>Newest</option>
                                        <option value="price_asc" {{ request('sort', $sort) === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                        <option value="price_desc" {{ request('sort', $sort) === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                        <option value="name_asc" {{ request('sort', $sort) === 'name_asc' ? 'selected' : '' }}>Alphabetical (A-Z)</option>
                                    </select>
                                </div>

                                @if ($hasProfile)
                                    <div class="pt-3 border-t border-[#F0EBE5]">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="only_recommended" value="1" {{ request('only_recommended') ? 'checked' : '' }} onchange="this.form.submit()"
                                                   class="border-[#E8E1D9] text-[#332A26] focus:ring-[#332A26] rounded-sm">
                                            <span class="text-xs text-[#231D1A]">Match &ge; 50% only</span>
                                        </label>
                                    </div>
                                @endif

                                <div class="pt-3 border-t border-[#F0EBE5] space-y-2">
                                    <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36]">Price Range</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full border-[#E8E1D9] text-xs py-1.5 px-2">
                                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full border-[#E8E1D9] text-xs py-1.5 px-2">
                                    </div>
                                    <button type="submit" class="w-full mt-2 py-2 bg-[#332A26] text-white text-[10px] uppercase tracking-[0.15em] font-medium hover:bg-[#241D1A] transition">
                                        Apply
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Categories -->
                        <div class="border-t border-[#F0EBE5] pt-4">
                            <h4 class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-2.5">Categories</h4>
                            <ul class="space-y-1 text-xs">
                                <li>
                                    <a href="{{ route('shop.index', array_merge(request()->except('category', 'page'))) }}"
                                       class="flex justify-between py-1.5 px-2 {{ !request('category') ? 'bg-[#F7F2EE] font-bold text-[#332A26]' : 'text-[#8A7E77] hover:text-[#332A26]' }}">
                                        <span>All Categories</span>
                                    </a>
                                </li>
                                @foreach ($categories as $cat)
                                    <li>
                                        <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}"
                                           class="flex justify-between py-1.5 px-2 {{ request('category') == $cat->slug || request('category') == $cat->id ? 'bg-[#F7F2EE] font-bold text-[#332A26]' : 'text-[#8A7E77] hover:text-[#332A26]' }}">
                                            <span>{{ $cat->name }}</span>
                                            <span class="text-[10px] text-[#A89E97]">({{ $cat->products_count }})</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </aside>

                <!-- Product Grid -->
                <div class="flex-1 space-y-6">
                    <div class="flex justify-between items-center text-xs text-[#8A7E77] pb-2 border-b border-[#E8E1D9]">
                        <span>Showing <strong class="text-[#231D1A]">{{ $products->total() }}</strong> pieces</span>
                    </div>

                    @if ($products->isEmpty())
                        <div class="bg-white border border-[#E8E1D9] p-16 text-center space-y-3">
                            <h3 class="font-serif-luxury text-xl font-bold text-[#231D1A]">No Pieces Found</h3>
                            <p class="text-xs text-[#8A7E77] max-w-sm mx-auto">
                                Adjust your filter or search keywords to view other pieces from our wardrobe.
                            </p>
                            <a href="{{ route('shop.index') }}" class="inline-block mt-2 px-5 py-2 border border-[#332A26] text-[#332A26] text-xs uppercase tracking-wider font-medium">
                                Reset Filters
                            </a>
                        </div>
                    @else
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                            @foreach ($products as $product)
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
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="pt-8">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
