<nav x-data="{ open: false }" class="bg-white/95 backdrop-blur-md border-b border-[#E8E1D9] sticky top-0 z-40 transition-all">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-18 items-center">
            <div class="flex items-center">
                <!-- Brand Logo: StyleMuse. (Clean serif with dot) -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')) : url('/') }}" class="group">
                        <span class="font-serif-luxury text-2xl font-bold tracking-tight text-[#332A26] group-hover:text-[#8C6D58] transition-colors">
                            StyleMuse<span class="text-[#C48B96]">.</span>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-12 sm:flex items-center">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                                {{ __('Dashboard Admin') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                                {{ __('Katalog Produk') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                                {{ __('Kategori') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                                {{ __('Pesanan') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.inventory.index')" :active="request()->routeIs('admin.inventory.*')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                                {{ __('Inventaris') }}
                            </x-nav-link>
                        @else
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                            <x-nav-link :href="route('shop.index')" :active="request()->routeIs('shop.*')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                                {{ __('Koleksi Busana') }}
                            </x-nav-link>
                            <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                                <span class="relative flex items-center gap-1.5">
                                    {{ __('Keranjang') }}
                                    @php
                                        $cartCount = auth()->user()->cart?->items()?->sum('quantity') ?? 0;
                                    @endphp
                                    @if ($cartCount > 0)
                                        <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-[#332A26] rounded-full">
                                            {{ $cartCount }}
                                        </span>
                                    @endif
                                </span>
                            </x-nav-link>
                            <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                                {{ __('Pesanan Saya') }}
                            </x-nav-link>
                            <x-nav-link :href="route('fashion-profile.edit')" :active="request()->routeIs('fashion-profile.*')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#8C6D58] hover:text-[#332A26] transition">
                                <span class="flex items-center gap-1.5 border-b border-[#C48B96]/60 pb-0.5">
                                    {{ __('Fashion Profile') }}
                                </span>
                            </x-nav-link>
                        @endif
                    @else
                        <x-nav-link :href="route('shop.index')" :active="request()->routeIs('shop.*')" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                            {{ __('Koleksi Busana') }}
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <!-- Settings / VIP User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3.5 py-1.5 border border-[#E8E1D9] text-xs font-medium rounded-full text-[#332A26] bg-[#FBF9F6] hover:border-[#8C6D58] focus:outline-none transition">
                                <span class="w-6 h-6 rounded-full bg-[#332A26] text-white flex items-center justify-center text-[10px] font-semibold me-2">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </span>
                                <span class="text-xs">{{ Auth::user()->name }}</span>
                                <svg class="ms-2 h-3.5 w-3.5 text-[#8A7E77]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-2.5 border-b border-[#F0EBE5] bg-[#FBF9F6] text-[11px] text-[#8A7E77]">
                                Masuk sebagai <span class="font-semibold text-[#332A26] block truncate">{{ Auth::user()->email }}</span>
                            </div>

                            @if (!Auth::user()->isAdmin())
                                <x-dropdown-link :href="route('fashion-profile.edit')">
                                    {{ __('Fashion Profile & Fit') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('addresses.index')">
                                    {{ __('Buku Alamat') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('orders.index')">
                                    {{ __('Riwayat Pesanan') }}
                                </x-dropdown-link>
                            @endif

                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Pengaturan Akun') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-[#F0EBE5]">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="text-rose-700 hover:bg-rose-50">
                                    {{ __('Keluar (Log Out)') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-4">
                        <a href="{{ route('login') }}" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-[#332A26] text-white text-xs uppercase tracking-[0.15em] font-medium rounded-md hover:bg-[#241D1A] transition">Daftar</a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger Button for Mobile -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-[#423A36] hover:text-[#332A26] hover:bg-[#F7F2EE] focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-[#E8E1D9] bg-white">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if (auth()->user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        {{ __('Dashboard Admin') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                        {{ __('Produk') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                        {{ __('Kategori') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                        {{ __('Pesanan') }}
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('shop.index')" :active="request()->routeIs('shop.*')">
                        {{ __('Koleksi Busana') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                        {{ __('Keranjang Belanja') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                        {{ __('Pesanan Saya') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('fashion-profile.edit')" :active="request()->routeIs('fashion-profile.*')">
                        {{ __('Fashion Profile') }}
                    </x-responsive-nav-link>
                @endif
            @else
                <x-responsive-nav-link :href="route('shop.index')" :active="request()->routeIs('shop.*')">
                    {{ __('Koleksi Busana') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('login')">
                    {{ __('Masuk') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">
                    {{ __('Daftar') }}
                </x-responsive-nav-link>
            @endauth
        </div>
    </div>
</nav>
