<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">
            <div class="space-y-3">
                <h1 class="text-3xl font-bold text-gray-900">Halo, {{ auth()->user()->name }}</h1>
                <p class="max-w-2xl text-sm text-gray-600">Selamat datang di dashboard pelanggan Portable Camp. Di sini Anda dapat melihat status pesanan, mengunduh dokumen, dan mengunggah bukti pembayaran.</p>
            </div>
            <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center justify-center rounded-full bg-indigo-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-800">Kembali ke Katalog</a>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            @php
                $orderCount = $orders->count();
                $totalSpent = $orders->sum('total_price');
                $pendingCount = $orders->whereIn('status', ['Pending', 'Invoiced'])->count();
            @endphp

            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5">
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Total Pesanan</p>
                <p class="mt-4 text-3xl font-bold text-gray-900">{{ $orderCount }}</p>
                <p class="mt-2 text-sm text-gray-500">Pesanan yang sudah Anda buat.</p>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5">
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Total Tagihan</p>
                <p class="mt-4 text-3xl font-bold text-gray-900">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                <p class="mt-2 text-sm text-gray-500">Jumlah tagihan seluruh pesanan Anda.</p>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5">
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Belum Bayar</p>
                <p class="mt-4 text-3xl font-bold text-gray-900">{{ $pendingCount }}</p>
                <p class="mt-2 text-sm text-gray-500">Pesanan yang masih menunggu pembayaran.</p>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="rounded-3xl bg-emerald-50 p-5 text-sm text-emerald-900 ring-1 ring-emerald-200">
                {{ session('message') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="rounded-3xl bg-red-50 p-5 text-sm text-red-900 ring-1 ring-red-200">
                {{ session('error') }}
            </div>
        @endif

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5">
            <div class="mb-6 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Riwayat Pesanan</h2>
                    <p class="text-sm text-gray-500">Kelola dan lihat detail semua pesanan Anda.</p>
                </div>
            </div>

            @forelse ($orders as $order)
                <div class="mb-4 rounded-3xl border border-gray-200 bg-gray-50 p-5">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Order ID</p>
                            <p class="text-lg font-bold text-gray-900">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                                @if($order->status === 'Paid') bg-emerald-100 text-emerald-800
                                @elseif($order->status === 'Invoiced') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ $order->status }}
                            </span>
                            <p class="mt-3 text-lg font-bold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            @if($order->type)
                                <p class="text-xs text-gray-500">{{ $order->type }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 rounded-3xl bg-white p-4 shadow-sm ring-1 ring-black/5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-3">Item Pesanan</p>
                        <ul class="space-y-2">
                            @foreach($order->items as $item)
                                <li class="flex justify-between text-sm text-gray-700">
                                    <span>{{ $item->product_name }} × {{ $item->qty }}</span>
                                    <span class="font-medium">Rp {{ number_format($item->total, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                            @if($order->delivery_fee > 0)
                                <li class="flex justify-between border-t border-gray-200 pt-2 text-sm text-gray-700">
                                    <span>Ongkos Kirim</span>
                                    <span class="font-medium">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('document.download', ['order' => $order->id, 'type' => 'quotation']) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Unduh Quotation
                        </a>
                        <a href="{{ route('document.download', ['order' => $order->id, 'type' => 'invoice']) }}" class="inline-flex items-center gap-2 rounded-full bg-indigo-900 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">
                            Unduh Invoice
                        </a>

                        @if($order->receipt_issued)
                            <a href="{{ route('document.download', ['order' => $order->id, 'type' => 'receipt']) }}" class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                Unduh Kwitansi
                            </a>
                        @endif

                        @if($order->status !== 'Paid')
                            @if($uploadingOrderId === $order->id)
                                <div class="w-full rounded-3xl border border-dashed border-indigo-300 bg-white p-4">
                                    <p class="text-sm font-semibold text-gray-700 mb-3">Unggah Bukti Pembayaran</p>
                                    <input type="file" wire:model="paymentProof" accept="image/*" class="text-sm w-full mb-3" />
                                    @error('paymentProof') <p class="text-red-600 text-xs mb-2">{{ $message }}</p> @enderror
                                    <div wire:loading wire:target="paymentProof" class="text-xs text-gray-500 mb-2">Mengunggah...</div>
                                    <div class="flex flex-wrap gap-2">
                                        <button wire:click="uploadPaymentProof({{ $order->id }})" wire:loading.attr="disabled" class="rounded-full bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 disabled:opacity-50">
                                            Kirim Bukti
                                        </button>
                                        <button wire:click="cancelUpload" class="rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                            Batal
                                        </button>
                                    </div>
                                </div>
                            @else
                                <button wire:click="setUploadingOrder({{ $order->id }})" class="inline-flex items-center gap-2 rounded-full border border-green-300 bg-white px-4 py-2 text-sm font-semibold text-green-700 hover:bg-green-50">
                                    Upload Bukti Bayar
                                </button>
                            @endif
                        @else
                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-800">
                                ✓ Pembayaran terverifikasi
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-16">
                    <p class="text-gray-500 mb-4">Anda belum memiliki pesanan.</p>
                    <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center justify-center rounded-full bg-indigo-900 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-800">Mulai Belanja</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
