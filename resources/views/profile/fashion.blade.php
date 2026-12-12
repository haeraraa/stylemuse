<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
            <div>
                <span class="text-[10px] uppercase tracking-[0.25em] font-semibold text-[#8C6D58] block">
                    Style Calibration
                </span>
                <h2 class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#231D1A] mt-0.5">
                    Personal Fashion Profile
                </h2>
                <p class="text-xs text-[#8A7E77] font-light tracking-wide">
                    Feature extraction for Content-Based Filtering recommendation
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-xs text-[#8C6D58] hover:text-[#332A26] font-semibold flex items-center gap-1.5 underline underline-offset-4">
                &larr; Back to Dashboard
            </a>
        </div>
    </x-slot>

    @php
        $selectedStyles = old('preferred_styles', $profile->preferred_styles ?? []);
        $selectedColors = old('favorite_colors', $profile->favorite_colors ?? []);

        $bodyShapes = [
            'Hourglass' => [
                'desc' => 'Bahu dan pinggul seimbang dengan lekuk pinggang yang tegas.',
                'flattering' => 'Cocok: Wrap dress, belt accents, fitted tops, V-neck, high-waisted pencil skirts.'
            ],
            'Triangle' => [
                'desc' => 'Pinggul lebih lebar daripada garis bahu (siluet tipe pir).',
                'flattering' => 'Cocok: A-line skirts, boatneck, ruffles di dada, statement sleeves, wide-leg trousers.'
            ],
            'Inverted Triangle' => [
                'desc' => 'Garis bahu atau dada bagian atas lebih lebar dibanding pinggul.',
                'flattering' => 'Cocok: Peplum tops, pleated skirts, V-neck, wide-leg palazzo, flare dresses.'
            ],
            'Rectangle' => [
                'desc' => 'Lebar bahu, pinggang, dan pinggul relatif sejajar lurus.',
                'flattering' => 'Cocok: Belted blazers, layered silhouettes, fit & flare skirts.'
            ],
            'Apple' => [
                'desc' => 'Volume tubuh lebih terpusat di area torso/perut dengan tungkai kaki jenjang.',
                'flattering' => 'Cocok: Empire waist, flowy tunics, wrap blouses, monokromatik vertikal, midi dresses.'
            ],
        ];

        $skinTones = [
            'Fair' => '#F6DFD0',
            'Light' => '#EAC3A5',
            'Medium' => '#CF9873',
            'Tan' => '#A96F4D',
            'Deep' => '#70432F',
        ];

        $styles = [
            'Casual', 'Minimalist', 'Feminine', 'Streetwear',
            'Elegant', 'Vintage', 'Sporty', 'Formal'
        ];

        $colors = [
            'Black' => '#222222',
            'White' => '#FFFFFF',
            'Cream' => '#FFF1D6',
            'Brown' => '#805438',
            'Beige' => '#D9C2A0',
            'Pink' => '#EBA4B7',
            'Blue' => '#6495C8',
            'Green' => '#759B76',
            'Red' => '#B94747',
            'Grey' => '#999999',
            'Purple' => '#9A80B8',
            'Navy' => '#263B63',
        ];
    @endphp

    <div class="min-h-screen bg-[#FBF9F6] py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Introduction Banner -->
            <div class="bg-white border border-[#E8E1D9] p-8 space-y-2 shadow-subtle">
                <span class="text-[10px] uppercase tracking-[0.25em] font-semibold text-[#8C6D58] block">
                    Feature Vector Representation
                </span>
                <h1 class="font-serif-luxury text-3xl font-bold text-[#231D1A]">
                    Calibrate Your Personal Silhouette &amp; Tones
                </h1>
                <p class="text-xs sm:text-sm text-[#8A7E77] leading-relaxed font-light">
                    Kuesioner ini menyusun representasi fitur profil Anda. Algoritma <em>Content-Based Filtering</em> mencocokkan fitur ini dengan atribut busana untuk menyajikan rekomendasi terbaik di dashboard dan pencarian.
                </p>
            </div>

            <!-- Notifications -->
            @if (session('success'))
                <div class="bg-[#F7F2EE] border border-[#E8E1D9] text-[#332A26] p-4 text-xs font-medium flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <a href="{{ route('dashboard') }}" class="underline font-bold uppercase tracking-wider ml-4">Lihat Rekomendasi &rarr;</a>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 text-xs space-y-1">
                    <p class="font-bold uppercase tracking-wider">Periksa kembali data Anda:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('fashion-profile.update') }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- 01 Body Shape -->
                <section class="bg-white border border-[#E8E1D9] p-6 sm:p-8 space-y-6">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">01 &bull; Siluet Tubuh</span>
                        <h2 class="font-serif-luxury text-xl font-bold text-[#231D1A] mt-0.5">Bentuk Tubuh (Body Shape)</h2>
                        <p class="text-xs text-[#8A7E77] mt-1">Pilih siluet yang paling mendekati proporsi alami Anda.</p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                        @foreach ($bodyShapes as $shape => $details)
                            <label class="cursor-pointer">
                                <input type="radio" name="body_shape" value="{{ $shape }}" class="peer sr-only"
                                    @checked(old('body_shape', $profile->body_shape) === $shape)>

                                <div class="border border-[#E8E1D9] p-4 bg-white transition hover:border-[#8C6D58] peer-checked:border-[#332A26] peer-checked:bg-[#F7F2EE] h-full flex flex-col justify-between text-center group">
                                    <div>
                                        <!-- SVG Silhouette Illustration -->
                                        <div class="flex justify-center mb-3">
                                            <svg viewBox="0 0 100 160" class="w-full h-28" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="50" cy="17" r="10" class="fill-[#D9CFC7] transition" />
                                                @if ($shape === 'Hourglass')
                                                    <!-- Hourglass: Balanced shoulders & hips with defined waist -->
                                                    <path d="M36 36 Q26 40 28 54 L36 76 Q42 83 35 96 L25 151 L42 151 L50 112 L58 151 L75 151 L65 96 Q58 83 64 76 L72 54 Q74 40 64 36 Q50 42 36 36Z"
                                                          class="fill-[#8C6D58] peer-checked:group-[]:fill-[#332A26] transition" />
                                                @elseif ($shape === 'Triangle')
                                                    <!-- Triangle / Pear: Narrower shoulders, wider hips -->
                                                    <path d="M38 36 Q30 39 34 53 L37 75 Q32 88 22 96 L15 151 L39 151 L50 112 L61 151 L85 151 L78 96 Q68 88 63 75 L66 53 Q70 39 62 36 Q50 40 38 36Z"
                                                          class="fill-[#8C6D58] peer-checked:group-[]:fill-[#332A26] transition" />
                                                @elseif ($shape === 'Inverted Triangle')
                                                    <!-- Inverted Triangle: Broader shoulders, narrower hips -->
                                                    <path d="M28 36 Q18 39 21 53 L32 78 Q37 85 37 96 L30 151 L44 151 L50 112 L56 151 L70 151 L63 96 Q63 85 68 78 L79 53 Q82 39 72 36 Q50 44 28 36Z"
                                                          class="fill-[#8C6D58] peer-checked:group-[]:fill-[#332A26] transition" />
                                                @elseif ($shape === 'Rectangle')
                                                    <!-- Rectangle: Balanced straight silhouette -->
                                                    <path d="M35 36 Q26 39 28 53 L33 76 Q33 86 33 96 L28 151 L43 151 L50 112 L57 151 L72 151 L67 96 Q67 86 67 76 L72 53 Q74 39 65 36 Q50 39 35 36Z"
                                                          class="fill-[#8C6D58] peer-checked:group-[]:fill-[#332A26] transition" />
                                                @else
                                                    <!-- Apple: Softer fuller midsection with slender legs -->
                                                    <path d="M35 36 Q25 40 28 55 L30 73 Q22 84 26 99 L24 151 L42 151 L50 112 L58 151 L76 151 L74 99 Q78 84 70 73 L72 55 Q75 40 65 36 Q50 41 35 36Z"
                                                          class="fill-[#8C6D58] peer-checked:group-[]:fill-[#332A26] transition" />
                                                    <ellipse cx="50" cy="78" rx="19" ry="19" class="fill-[#8C6D58] peer-checked:group-[]:fill-[#332A26] transition" />
                                                @endif
                                            </svg>
                                        </div>

                                        <h3 class="font-serif-luxury font-bold text-sm text-[#231D1A]">{{ $shape }}</h3>
                                        <p class="text-[11px] text-[#8A7E77] mt-1 leading-relaxed font-light">{{ $details['desc'] }}</p>
                                    </div>
                                    <div class="mt-3 text-[10px] font-bold uppercase tracking-wider text-[#332A26] opacity-0 peer-checked:opacity-100">
                                        &check; Terpilih
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </section>

                <!-- 02 Torso Length -->
                <section class="bg-white border border-[#E8E1D9] p-6 sm:p-8 space-y-6">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">02 &bull; Proporsi Torso</span>
                        <h2 class="font-serif-luxury text-xl font-bold text-[#231D1A] mt-0.5">Panjang Torso (Torso Proportion)</h2>
                        <p class="text-xs text-[#8A7E77] mt-1">Menentukan potongan garis pinggang yang proporsional.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach (['Short' => 'Short Torso (Torso Lebih Pendek)', 'Long' => 'Long Torso (Torso Lebih Panjang)'] as $value => $title)
                            <label class="cursor-pointer">
                                <input type="radio" name="torso" value="{{ $value }}" class="peer sr-only"
                                    @checked(old('torso', $profile->torso) === $value)>

                                <div class="border border-[#E8E1D9] p-5 bg-white transition hover:border-[#8C6D58] peer-checked:border-[#332A26] peer-checked:bg-[#F7F2EE] h-full flex flex-col justify-between group">
                                    <div>
                                        <!-- Visual Torso Proportion Illustration -->
                                        <div class="flex justify-center mb-4 bg-[#FBF9F6] p-3 border border-[#F0EBE5]">
                                            <svg viewBox="0 0 160 160" class="w-full h-32" xmlns="http://www.w3.org/2000/svg">
                                                <!-- Head -->
                                                <circle cx="80" cy="18" r="9" class="fill-[#D9CFC7]" />

                                                @if ($value === 'Short')
                                                    <!-- SHORT TORSO: Compact torso (top to y=65), long legs (y=65 to y=150) -->
                                                    <!-- Upper Torso -->
                                                    <path d="M68 35 L92 35 L95 65 L65 65 Z" class="fill-[#8C6D58] peer-checked:group-[]:fill-[#332A26] transition" />
                                                    <!-- Waist Marker Line -->
                                                    <line x1="45" y1="65" x2="115" y2="65" stroke="#C48B96" stroke-width="1.5" stroke-dasharray="3 3" />
                                                    <text x="120" y="68" font-size="9" font-family="sans-serif" font-weight="bold" fill="#8C6D58">Waist (High)</text>

                                                    <!-- Lower Body / Legs (Longer) -->
                                                    <path d="M65 65 L95 65 L93 90 L98 150 L84 150 L80 96 L76 150 L62 150 L67 90 Z" class="fill-[#A89E97] peer-checked:group-[]:fill-[#575253] transition" />

                                                    <!-- Measurement Bracket: Torso -->
                                                    <path d="M40 36 L36 36 L36 64 L40 64" fill="none" stroke="#8C6D58" stroke-width="1" />
                                                    <text x="32" y="52" font-size="8" text-anchor="end" font-family="sans-serif" fill="#8C6D58">Short</text>

                                                    <!-- Measurement Bracket: Legs -->
                                                    <path d="M40 66 L36 66 L36 149 L40 149" fill="none" stroke="#8A7E77" stroke-width="1" />
                                                    <text x="32" y="110" font-size="8" text-anchor="end" font-family="sans-serif" fill="#8A7E77">Long</text>
                                                @else
                                                    <!-- LONG TORSO: Elongated torso (top to y=88), shorter legs (y=88 to y=150) -->
                                                    <!-- Upper Torso (Elongated) -->
                                                    <path d="M68 35 L92 35 L95 88 L65 88 Z" class="fill-[#8C6D58] peer-checked:group-[]:fill-[#332A26] transition" />
                                                    <!-- Waist Marker Line -->
                                                    <line x1="45" y1="88" x2="115" y2="88" stroke="#C48B96" stroke-width="1.5" stroke-dasharray="3 3" />
                                                    <text x="120" y="91" font-size="9" font-family="sans-serif" font-weight="bold" fill="#8C6D58">Waist (Low)</text>

                                                    <!-- Lower Body / Legs (Shorter) -->
                                                    <path d="M65 88 L95 88 L93 108 L98 150 L84 150 L80 114 L76 150 L62 150 L67 108 Z" class="fill-[#A89E97] peer-checked:group-[]:fill-[#575253] transition" />

                                                    <!-- Measurement Bracket: Torso -->
                                                    <path d="M40 36 L36 36 L36 87 L40 87" fill="none" stroke="#8C6D58" stroke-width="1" />
                                                    <text x="32" y="64" font-size="8" text-anchor="end" font-family="sans-serif" fill="#8C6D58">Long</text>

                                                    <!-- Measurement Bracket: Legs -->
                                                    <path d="M40 89 L36 89 L36 149 L40 149" fill="none" stroke="#8A7E77" stroke-width="1" />
                                                    <text x="32" y="122" font-size="8" text-anchor="end" font-family="sans-serif" fill="#8A7E77">Compact</text>
                                                @endif
                                            </svg>
                                        </div>

                                        <h3 class="font-serif-luxury font-bold text-base text-[#231D1A]">{{ $title }}</h3>
                                        <p class="text-xs text-[#575253] mt-1.5 leading-relaxed font-light">
                                            @if ($value === 'Short')
                                                Panjang torso relatif lebih pendek dibandingkan tungkai kaki. Garis pinggang alami terletak lebih tinggi. Sangat cocok dengan model atasan midi, drop-waist, atau potongan vertikal.
                                            @else
                                                Panjang torso relatif lebih panjang dibandingkan tungkai kaki. Garis pinggang alami terletak lebih rendah. Sangat cocok dengan bawahan berpinggang tinggi (high-waist) atau atasan cropped.
                                            @endif
                                        </p>
                                    </div>
                                    <div class="mt-4 text-[10px] font-bold uppercase tracking-wider text-[#332A26] opacity-0 peer-checked:opacity-100">
                                        &check; Terpilih
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </section>

                <!-- 03 Skin Tone & Undertone -->
                <section class="bg-white border border-[#E8E1D9] p-6 sm:p-8 space-y-6">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">03 &bull; Kolorimetri</span>
                        <h2 class="font-serif-luxury text-xl font-bold text-[#231D1A] mt-0.5">Tingkat Kecerahan &amp; Undertone</h2>
                    </div>

                    <!-- Skin Tone -->
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-2.5">Kompleksi Warna Kulit</label>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                            @foreach ($skinTones as $tone => $hex)
                                <label class="cursor-pointer">
                                    <input type="radio" name="skin_tone" value="{{ $tone }}" class="peer sr-only"
                                        @checked(old('skin_tone', $profile->skin_tone) === $tone)>

                                    <div class="border border-[#E8E1D9] p-3 text-center transition hover:border-[#8C6D58] peer-checked:border-[#332A26] peer-checked:bg-[#F7F2EE]">
                                        <div class="w-full h-12 border border-black/10" style="background-color: {{ $hex }}"></div>
                                        <span class="font-serif-luxury font-bold text-xs text-[#231D1A] mt-2 block">{{ $tone }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Undertone -->
                    <div class="pt-4 border-t border-[#F0EBE5]">
                        <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-2.5">Undertone Kulit</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach ([
                                'Warm' => 'Rona dasar keemasan / peachy. Urat nadi kehijauan. Cocok dengan perhiasan emas & warna earthy.',
                                'Cool' => 'Rona dasar kemerahan / kebiruan. Urat nadi keunguan/biru. Cocok dengan perhiasan perak & navy/rose.',
                                'Neutral' => 'Keseimbangan rona hangat & sejuk. Fleksibel memakai seluruh spektrum warna busana.'
                            ] as $u => $desc)
                                <label class="cursor-pointer">
                                    <input type="radio" name="undertone" value="{{ $u }}" class="peer sr-only"
                                        @checked(old('undertone', $profile->undertone) === $u)>

                                    <div class="border border-[#E8E1D9] p-4 transition hover:border-[#8C6D58] peer-checked:border-[#332A26] peer-checked:bg-[#F7F2EE] h-full flex flex-col justify-between">
                                        <div>
                                            <h3 class="font-serif-luxury font-bold text-sm text-[#231D1A]">{{ $u }}</h3>
                                            <p class="text-[11px] text-[#575253] mt-1 font-light leading-relaxed">{{ $desc }}</p>
                                        </div>
                                        <div class="mt-2 text-[10px] font-bold uppercase tracking-wider text-[#332A26] opacity-0 peer-checked:opacity-100">
                                            &check; Terpilih
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </section>

                <!-- 04 Biometrics (Height & Weight) -->
                <section class="bg-white border border-[#E8E1D9] p-6 sm:p-8 space-y-4">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">04 &bull; Biometrik</span>
                        <h2 class="font-serif-luxury text-xl font-bold text-[#231D1A] mt-0.5">Tinggi &amp; Berat Badan</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-1">Tinggi Badan (cm)</label>
                            <input type="number" step="0.1" name="height" value="{{ old('height', $profile->height) }}" placeholder="165"
                                   class="w-full border-[#E8E1D9] text-xs py-2.5 px-3 focus:border-[#332A26] focus:ring-[#332A26]">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-1">Berat Badan (kg)</label>
                            <input type="number" step="0.1" name="weight" value="{{ old('weight', $profile->weight) }}" placeholder="54"
                                   class="w-full border-[#E8E1D9] text-xs py-2.5 px-3 focus:border-[#332A26] focus:ring-[#332A26]">
                        </div>
                    </div>
                </section>

                <!-- 05 Styles & Colors -->
                <section class="bg-white border border-[#E8E1D9] p-6 sm:p-8 space-y-6">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">05 &bull; Estetika</span>
                        <h2 class="font-serif-luxury text-xl font-bold text-[#231D1A] mt-0.5">Preferensi Gaya &amp; Warna</h2>
                    </div>

                    <!-- Styles -->
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-2">Gaya Busana Favorit</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            @foreach ($styles as $style)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="preferred_styles[]" value="{{ $style }}" class="peer sr-only"
                                        @checked(in_array($style, $selectedStyles) || in_array(strtolower($style), array_map('strtolower', $selectedStyles)))>

                                    <div class="border border-[#E8E1D9] p-3 text-center transition hover:border-[#8C6D58] peer-checked:border-[#332A26] peer-checked:bg-[#332A26] peer-checked:text-white">
                                        <span class="text-xs font-semibold block">{{ $style }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Colors -->
                    <div class="pt-4 border-t border-[#F0EBE5]">
                        <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36] mb-2">Palet Warna Favorit</label>
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5">
                            @foreach ($colors as $color => $hex)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="favorite_colors[]" value="{{ $color }}" class="peer sr-only"
                                        @checked(in_array($color, $selectedColors) || in_array(strtolower($color), array_map('strtolower', $selectedColors)))>

                                    <div class="border border-[#E8E1D9] p-2 text-center transition hover:border-[#8C6D58] peer-checked:border-[#332A26] peer-checked:bg-[#F7F2EE]">
                                        <div class="w-full aspect-square border border-black/10" style="background-color: {{ $hex }}"></div>
                                        <span class="text-[11px] font-medium text-[#231D1A] mt-1.5 block">{{ $color }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </section>

                <!-- Submit Button -->
                <div class="flex justify-between items-center bg-white border border-[#E8E1D9] p-6">
                    <p class="text-xs text-[#8A7E77]">Perubahan akan langsung mengkalibrasi rekomendasi katalog Anda.</p>
                    <button type="submit"
                            class="px-8 py-3.5 bg-[#332A26] hover:bg-[#241D1A] text-white text-xs uppercase tracking-[0.2em] font-medium transition">
                        Save &amp; Calibrate &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
