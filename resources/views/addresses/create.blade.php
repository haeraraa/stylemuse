<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-serif-luxury text-2xl font-bold text-[#2D2729]">
                    Tambah Alamat Baru
                </h2>
                <p class="text-xs text-[#8C8586] mt-0.5">
                    Tambahkan informasi lokasi penerima untuk pengiriman pesanan busana Anda
                </p>
            </div>
            <a href="{{ route('addresses.index') }}" class="text-xs text-[#8C4755] hover:underline font-semibold flex items-center gap-1">
                &larr; Kembali ke Buku Alamat
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#FAF7F5]">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-sm border border-[#EFE8E3] p-8 sm:p-10">
                <form action="{{ route('addresses.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="recipient_name" class="block text-xs font-bold uppercase tracking-wider text-[#575253] mb-1">Nama Penerima</label>
                            <input type="text" name="recipient_name" id="recipient_name" value="{{ old('recipient_name') }}" required
                                class="mt-1 block w-full rounded-xl border-[#EFE8E3] shadow-sm text-xs py-2.5 focus:border-[#8C4755] focus:ring-[#8C4755]">
                            @error('recipient_name')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-[#575253] mb-1">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                                class="mt-1 block w-full rounded-xl border-[#EFE8E3] shadow-sm text-xs py-2.5 focus:border-[#8C4755] focus:ring-[#8C4755]">
                            @error('phone')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="province" class="block text-xs font-bold uppercase tracking-wider text-[#575253] mb-1">Provinsi</label>
                            <input type="text" name="province" id="province" value="{{ old('province') }}" required placeholder="Contoh: DKI Jakarta"
                                class="mt-1 block w-full rounded-xl border-[#EFE8E3] shadow-sm text-xs py-2.5 focus:border-[#8C4755] focus:ring-[#8C4755]">
                            @error('province')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="city" class="block text-xs font-bold uppercase tracking-wider text-[#575253] mb-1">Kota / Kabupaten</label>
                            <input type="text" name="city" id="city" value="{{ old('city') }}" required placeholder="Contoh: Jakarta Selatan"
                                class="mt-1 block w-full rounded-xl border-[#EFE8E3] shadow-sm text-xs py-2.5 focus:border-[#8C4755] focus:ring-[#8C4755]">
                            @error('city')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="district" class="block text-xs font-bold uppercase tracking-wider text-[#575253] mb-1">Kecamatan</label>
                            <input type="text" name="district" id="district" value="{{ old('district') }}" required placeholder="Contoh: Kebayoran Baru"
                                class="mt-1 block w-full rounded-xl border-[#EFE8E3] shadow-sm text-xs py-2.5 focus:border-[#8C4755] focus:ring-[#8C4755]">
                            @error('district')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="postal_code" class="block text-xs font-bold uppercase tracking-wider text-[#575253] mb-1">Kode Pos</label>
                            <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code') }}" required placeholder="Contoh: 12160"
                                class="mt-1 block w-full rounded-xl border-[#EFE8E3] shadow-sm text-xs py-2.5 focus:border-[#8C4755] focus:ring-[#8C4755]">
                            @error('postal_code')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="full_address" class="block text-xs font-bold uppercase tracking-wider text-[#575253] mb-1">Alamat Lengkap</label>
                        <textarea name="full_address" id="full_address" rows="3" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, patokan lokasi..."
                            class="mt-1 block w-full rounded-xl border-[#EFE8E3] shadow-sm text-xs focus:border-[#8C4755] focus:ring-[#8C4755]">{{ old('full_address') }}</textarea>
                        @error('full_address')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="delivery_notes" class="block text-xs font-bold uppercase tracking-wider text-[#575253] mb-1">Catatan Pengiriman (Opsional)</label>
                        <textarea name="delivery_notes" id="delivery_notes" rows="2" placeholder="Contoh: Titipkan di satpam jika tidak ada orang..."
                            class="mt-1 block w-full rounded-xl border-[#EFE8E3] shadow-sm text-xs focus:border-[#8C4755] focus:ring-[#8C4755]">{{ old('delivery_notes') }}</textarea>
                    </div>

                    <div class="flex items-center pt-2">
                        <input type="checkbox" name="is_default" id="is_default" value="1" {{ old('is_default') ? 'checked' : '' }}
                            class="rounded border-stone-300 text-[#8C4755] shadow-sm focus:ring-[#8C4755]">
                        <label for="is_default" class="ml-2.5 text-xs text-[#2D2729] font-medium">Jadikan sebagai alamat pengiriman utama</label>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t border-[#EFE8E3]">
                        <a href="{{ route('addresses.index') }}" class="px-6 py-2.5 bg-stone-100 text-[#575253] rounded-full text-xs font-bold uppercase tracking-wider hover:bg-stone-200 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-[#8C4755] text-white rounded-full text-xs font-bold uppercase tracking-widest hover:bg-[#723744] shadow-sm transition">
                            Simpan Alamat &rarr;
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
