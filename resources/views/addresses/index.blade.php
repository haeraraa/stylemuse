<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-serif-luxury text-2xl font-bold text-[#2D2729]">
                    Buku Alamat Pengiriman
                </h2>
                <p class="text-xs text-[#8C8586] mt-0.5">
                    Kelola alamat penerimaan pesanan busana Anda di StyleMuse
                </p>
            </div>
            <a href="{{ route('addresses.create') }}" class="inline-flex items-center px-5 py-2.5 bg-[#8C4755] text-white rounded-full text-xs font-bold uppercase tracking-widest hover:bg-[#723744] shadow-sm transition">
                + Tambah Alamat Baru
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#FAF7F5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-[#F7EBEF] border border-[#F3DDE1] text-[#8C4755] px-4 py-3 rounded-2xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($addresses->isEmpty())
                <div class="bg-white rounded-3xl shadow-sm border border-[#EFE8E3] p-16 text-center space-y-4">
                    <div class="w-16 h-16 bg-[#F7EBEF] text-[#8C4755] rounded-full flex items-center justify-center mx-auto text-2xl">
                        📍
                    </div>
                    <h3 class="font-serif-luxury text-xl font-bold text-[#2D2729]">Belum Ada Alamat Tersimpan</h3>
                    <p class="text-xs text-[#8C8586] max-w-md mx-auto leading-relaxed">
                        Tambahkan alamat pengiriman utama Anda untuk kemudahan proses checkout pemesanan busana di StyleMuse.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('addresses.create') }}" class="inline-flex items-center px-6 py-3 bg-[#8C4755] hover:bg-[#723744] text-white rounded-full font-bold text-xs uppercase tracking-widest shadow-sm transition">
                            Tambah Alamat Pengiriman &rarr;
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($addresses as $address)
                        <div class="bg-white rounded-3xl p-7 border {{ $address->is_default ? 'border-[#8C4755] ring-2 ring-[#8C4755]/20 shadow-sm' : 'border-[#EFE8E3]' }} flex flex-col justify-between space-y-5">
                            <div class="space-y-3">
                                <div class="flex justify-between items-start gap-2">
                                    <h4 class="font-serif-luxury font-bold text-base text-[#2D2729]">{{ $address->recipient_name }}</h4>
                                    @if ($address->is_default)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase bg-[#F7EBEF] text-[#8C4755] border border-[#F3DDE1]">
                                            Alamat Utama
                                        </span>
                                    @endif
                                </div>
                                <div class="text-xs text-[#8C8586] font-medium">{{ $address->phone }}</div>
                                <p class="text-xs text-[#575253] leading-relaxed">{{ $address->full_address }}</p>
                                <div class="text-[11px] text-stone-400">
                                    {{ $address->district }}, {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}
                                </div>
                                @if ($address->delivery_notes)
                                    <div class="text-[11px] italic text-[#8C8586] bg-[#FAF7F5] p-2.5 rounded-xl border border-[#EFE8E3]">
                                        Catatan: {{ $address->delivery_notes }}
                                    </div>
                                @endif
                            </div>

                            <div class="border-t border-[#EFE8E3] pt-4 flex items-center justify-between text-xs">
                                <div>
                                    @if (! $address->is_default)
                                        <form action="{{ route('addresses.set-default', $address) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-[11px] text-[#8C4755] hover:underline font-bold uppercase tracking-wider">
                                                Jadikan Alamat Utama
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                <div class="flex items-center gap-4">
                                    <a href="{{ route('addresses.edit', $address) }}" class="text-[#2D2729] hover:text-[#8C4755] font-semibold transition">Edit</a>
                                    <form action="{{ route('addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus alamat ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold transition">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
