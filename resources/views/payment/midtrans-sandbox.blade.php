<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Midtrans Snap Sandbox — Order #{{ $order->order_number }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|playfair-display:500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FBF9F6] text-[#231D1A] min-h-screen py-10 px-4 sm:px-6">
    <div class="max-w-2xl mx-auto space-y-6">
        <!-- Top Merchant Header -->
        <div class="flex justify-between items-center bg-white border border-[#E8E1D9] p-5 shadow-subtle">
            <div>
                <span class="font-serif text-2xl font-bold tracking-tight text-[#332A26]">StyleMuse<span class="text-[#C48B96]">.</span></span>
                <span class="text-[10px] uppercase tracking-[0.2em] text-[#8C6D58] block mt-0.5">Midtrans Snap Checkout</span>
            </div>
            <div class="text-right">
                <span class="text-[10px] uppercase tracking-wider font-semibold px-2.5 py-1 bg-[#EAF0E8] text-[#4A6B53] border border-[#D5E2D2]">
                    Midtrans Sandbox Mode
                </span>
                <span class="text-[11px] text-[#8A7E77] block mt-1">Order ID: {{ $order->order_number }}</span>
            </div>
        </div>

        <!-- Main Snap Card -->
        <div class="bg-white border border-[#E8E1D9] shadow-subtle p-6 sm:p-8 space-y-6" x-data="{ selectedChannel: 'BCA Virtual Account' }">
            <!-- Amount Header -->
            <div class="flex justify-between items-baseline border-b border-[#F0EBE5] pb-4">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8A7E77] block">Gross Amount</span>
                    <div class="text-2xl sm:text-3xl font-bold font-sans text-[#332A26] mt-0.5">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </div>
                </div>
                <div class="text-right text-xs text-[#8A7E77]">
                    Batas waktu: <strong class="text-[#231D1A]">{{ now()->addDay()->format('d M Y, H:i') }}</strong>
                </div>
            </div>

            <!-- Customer & Order Summary -->
            <div class="bg-[#F7F2EE] border border-[#E8E1D9] p-4 text-xs space-y-2">
                <div class="flex justify-between">
                    <span class="text-[#8A7E77]">Pelanggan:</span>
                    <span class="font-semibold text-[#231D1A]">{{ $order->recipient_name }} ({{ $order->user->email }})</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#8A7E77]">Subtotal Busana:</span>
                    <span class="font-semibold text-[#231D1A]">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#8A7E77]">Ekspedisi ({{ $order->shipping_provider ?? 'JNE' }} {{ $order->shipping_service ?? '' }}):</span>
                    <span class="font-semibold text-[#231D1A]">Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Payment Method Selection -->
            <div class="space-y-3">
                <label class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36]">
                    Pilih Metode Pembayaran (Midtrans Sandbox Simulator)
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @foreach ([
                        ['name' => 'BCA Virtual Account', 'desc' => 'Bank Transfer BCA VA', 'icon' => '🏦'],
                        ['name' => 'Mandiri Bill Payment', 'desc' => 'Mandiri Virtual Account / Livin', 'icon' => '🏦'],
                        ['name' => 'BNI Virtual Account', 'desc' => 'Bank Transfer BNI VA', 'icon' => '🏦'],
                        ['name' => 'BRI Virtual Account', 'desc' => 'Bank Transfer BRI VA / BRImo', 'icon' => '🏦'],
                        ['name' => 'GoPay / QRIS', 'desc' => 'Scan QRIS atau GoPay Deeplink', 'icon' => '📱'],
                        ['name' => 'ShopeePay', 'desc' => 'Pembayaran via ShopeePay', 'icon' => '🛍️'],
                    ] as $channel)
                        <button type="button" @click="selectedChannel = '{{ $channel['name'] }}'"
                            :class="selectedChannel === '{{ $channel['name'] }}' ? 'border-[#332A26] bg-[#332A26] text-white' : 'border-[#E8E1D9] text-[#231D1A] hover:border-[#8C6D58] bg-white'"
                            class="border p-3.5 text-left transition flex items-start gap-3">
                            <span class="text-xl shrink-0">{{ $channel['icon'] }}</span>
                            <div class="space-y-0.5">
                                <span class="font-bold block text-xs">{{ $channel['name'] }}</span>
                                <span class="text-[10px] opacity-80 block">{{ $channel['desc'] }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Simulation Info Notice -->
            <div class="bg-[#FBF9F6] border border-[#E8E1D9] p-3.5 text-[11px] text-[#575253] leading-relaxed">
                <strong class="text-[#332A26]">Info Sandbox Midtrans:</strong> Halaman ini adalah simulator lokal bawaan ketika <code class="bg-[#F2ECE4] px-1">MIDTRANS_SERVER_KEY</code> masih berupa placeholder. Setelah Anda mengisi <em>Server Key &amp; Client Key</em> Sandbox Midtrans di <code class="bg-[#F2ECE4] px-1">.env</code>, tombol bayar di halaman pesanan akan langsung membuka <strong>Midtrans Snap Popup</strong> resmi dan dapat diuji melalui <a href="https://simulator.sandbox.midtrans.com/" target="_blank" class="underline text-[#8C6D58] font-semibold">simulator.sandbox.midtrans.com</a>.
            </div>

            <!-- Simulation Action Form -->
            <div class="pt-4 border-t border-[#F0EBE5] space-y-3">
                <form action="{{ route('payment.simulate-success', $order) }}" method="POST">
                    @csrf
                    <input type="hidden" name="channel" :value="selectedChannel">
                    <button type="submit"
                            class="w-full py-4 bg-[#332A26] hover:bg-[#241D1A] text-white text-xs uppercase tracking-[0.2em] font-bold transition flex items-center justify-center gap-2 shadow-sm">
                        <span>Simulasikan Settlement Midtrans Sekarang</span>
                        <span>&rarr;</span>
                    </button>
                </form>

                <div class="flex justify-between items-center text-xs text-[#8A7E77] pt-2">
                    <a href="{{ route('orders.show', $order) }}" class="underline hover:text-[#332A26]">
                        &larr; Kembali ke Rincian Pesanan
                    </a>
                    <span class="text-[11px] text-[#A89E97]">
                        Midtrans Sandbox Simulation &bull; Tanpa dana nyata
                    </span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
