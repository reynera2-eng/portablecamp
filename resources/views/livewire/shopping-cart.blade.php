<div style="background: #f8f9fc; min-height: calc(100vh - 65px); padding: 2.5rem 1.5rem;">
    <div style="max-width: 1100px; margin: 0 auto;">

        <!-- Page Header -->
        <div style="margin-bottom: 2rem;">
            <a href="/" style="display: inline-flex; align-items: center; gap: 0.5rem; color: #6366f1; font-size: 0.85rem; font-weight: 600; text-decoration: none; margin-bottom: 1rem; transition: gap 0.2s;" onmouseover="this.style.gap='0.75rem'" onmouseout="this.style.gap='0.5rem'">
                <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Katalog
            </a>
            <h1 style="font-size: 2rem; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; margin: 0;">Keranjang Belanja</h1>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: 0.375rem;">Review pesanan Anda sebelum melanjutkan pembayaran</p>
        </div>

        <!-- Flash Messages -->
        @if (session()->has('error'))
            <div style="background: linear-gradient(135deg,#fee2e2,#fecaca); border:1px solid #fca5a5; color:#991b1b; border-radius:12px; padding:1rem 1.25rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:0.75rem;">
                <svg style="width:20px;height:20px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @if(empty($cart))
            <!-- Empty Cart -->
            <div style="background: white; border-radius: 20px; border: 1px solid #e2e8f0; padding: 5rem 2rem; text-align: center; box-shadow: 0 1px 12px rgba(0,0,0,0.04);">
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #f1f0fe, #e0e7ff); border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <svg style="width:48px;height:48px;color:#6366f1;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h2 style="font-size: 1.375rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">Keranjang Masih Kosong</h2>
                <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 2rem; max-width: 320px; margin-left: auto; margin-right: auto;">Tambahkan produk container pilihan Anda ke keranjang terlebih dahulu.</p>
                <a href="/" style="display: inline-flex; align-items: center; gap: 0.5rem; background: linear-gradient(135deg, #1e1b4b, #4f46e5); color: white; padding: 0.875rem 2rem; border-radius: 12px; font-weight: 700; font-size: 0.9rem; text-decoration: none; box-shadow: 0 4px 16px rgba(79,70,229,0.35); transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <svg style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                    Lihat Katalog Produk
                </a>
            </div>

        @else
            <div style="display: grid; grid-template-columns: 1fr 380px; gap: 1.5rem; align-items: start;" class="cart-grid">

                <!-- LEFT: Cart Items -->
                <div style="display: flex; flex-direction: column; gap: 0.875rem;">

                    <!-- Item count header -->
                    <div style="background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 1px 8px rgba(0,0,0,0.03);">
                        <span style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">
                            {{ count($cart) }} item dalam keranjang
                        </span>
                        <button wire:click="clearCart" style="background: none; border: none; color: #ef4444; font-size: 0.8rem; font-weight: 600; cursor: pointer; padding: 0.35rem 0.75rem; border-radius: 8px; transition: background 0.2s;" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='transparent'">
                            Hapus Semua
                        </button>
                    </div>

                    @foreach($cart as $id => $item)
                    <div style="background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 1.25rem; box-shadow: 0 1px 8px rgba(0,0,0,0.03); display: flex; gap: 1.25rem; align-items: center; transition: border-color 0.2s;" onmouseover="this.style.borderColor='#c7d2fe'" onmouseout="this.style.borderColor='#e2e8f0'">

                        <!-- Icon / Image -->
                        <div style="width: 72px; height: 72px; background: linear-gradient(135deg, #1e1b4b, #4f46e5); border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(79,70,229,0.25);">
                            <svg style="width:32px;height:32px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 10V11"/>
                            </svg>
                        </div>

                        <!-- Product Info -->
                        <div style="flex: 1; min-width: 0;">
                            <h3 style="font-size: 0.95rem; font-weight: 700; color: #0f172a; margin-bottom: 0.25rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item['name'] }}</h3>
                            <p style="font-size: 0.82rem; color: #64748b; font-weight: 500;">Rp {{ number_format($item['price'], 0, ',', '.') }} / unit</p>
                        </div>

                        <!-- Qty Controls -->
                        <div style="display: flex; align-items: center; gap: 0.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 0.25rem;">
                            <button wire:click="updateQty({{ $id }}, {{ max(1, $item['qty'] - 1) }})"
                                style="width: 30px; height: 30px; border: none; background: white; border-radius: 7px; cursor: pointer; font-size: 1.1rem; font-weight: 600; color: #1e1b4b; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 4px rgba(0,0,0,0.08); transition: all 0.15s;"
                                onmouseover="this.style.background='#f1f0fe'; this.style.color='#4f46e5'" onmouseout="this.style.background='white'; this.style.color='#1e1b4b'">−</button>
                            <span style="font-size: 0.9rem; font-weight: 700; color: #0f172a; min-width: 24px; text-align: center;">{{ $item['qty'] }}</span>
                            <button wire:click="updateQty({{ $id }}, {{ $item['qty'] + 1 }})"
                                style="width: 30px; height: 30px; border: none; background: white; border-radius: 7px; cursor: pointer; font-size: 1.1rem; font-weight: 600; color: #1e1b4b; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 4px rgba(0,0,0,0.08); transition: all 0.15s;"
                                onmouseover="this.style.background='#f1f0fe'; this.style.color='#4f46e5'" onmouseout="this.style.background='white'; this.style.color='#1e1b4b'">+</button>
                        </div>

                        <!-- Subtotal -->
                        <div style="text-align: right; flex-shrink: 0; min-width: 120px;">
                            <p style="font-size: 1rem; font-weight: 800; color: #1e1b4b;">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                        </div>

                        <!-- Delete -->
                        <button wire:click="removeFromCart({{ $id }})"
                            style="background: none; border: none; cursor: pointer; color: #cbd5e1; padding: 0.4rem; border-radius: 8px; transition: all 0.2s; display: flex; align-items: center;"
                            onmouseover="this.style.background='#fee2e2'; this.style.color='#ef4444'" onmouseout="this.style.background='none'; this.style.color='#cbd5e1'">
                            <svg style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                    @endforeach
                </div>

                <!-- RIGHT: Order Summary -->
                <div style="position: sticky; top: 85px;">
                    <div style="background: white; border-radius: 20px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.06);">

                        <!-- Summary Header -->
                        <div style="background: linear-gradient(135deg, #1e1b4b, #312e81); padding: 1.25rem 1.5rem;">
                            <h2 style="color: white; font-size: 1.05rem; font-weight: 800; margin: 0; letter-spacing: -0.01em;">Ringkasan Pesanan</h2>
                        </div>

                        <div style="padding: 1.5rem;">

                            <!-- Delivery Address -->
                            <div style="margin-bottom: 1.25rem;">
                                <label style="display: flex; align-items: center; gap: 0.75rem; font-weight: 700; color: #374151; margin-bottom: 0.5rem;">
                                    <input type="checkbox" wire:model="delivery_requested" style="width: 18px; height: 18px; accent-color: #4f46e5;">
                                    <span>Butuh delivery?</span>
                                </label>
                                <p style="color: #64748b; font-size: 0.85rem; margin: 0;">
                                    Masukkan alamat atau titik delivery jika Anda ingin dikirim. Jika tidak, pilih tanpa delivery dan biaya delivery akan ditentukan oleh admin.
                                </p>
                            </div>

                            @if($delivery_requested)
                            <div style="margin-bottom: 1.25rem;">
                                <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; font-weight: 700; color: #374151; margin-bottom: 0.5rem;">
                                    <svg style="width:15px;height:15px;color:#6366f1;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Lokasi Pengiriman <span style="color:#94a3b8; font-weight:400;">(Opsional)</span>
                                </label>
                                <textarea
                                    wire:model.live="delivery_address"
                                    rows="2"
                                    placeholder="Masukkan alamat lengkap tujuan pengiriman..."
                                    style="width: 100%; padding: 0.75rem; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.85rem; color: #374151; resize: none; outline: none; transition: border-color 0.2s; font-family: inherit; box-sizing: border-box;"
                                    onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'"></textarea>
                            </div>

                            <!-- Delivery Fee -->
                            <div style="margin-bottom: 1.25rem; animation: fadeIn 0.3s ease;">
                                <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; font-weight: 700; color: #374151; margin-bottom: 0.5rem;">
                                    <svg style="width:15px;height:15px;color:#6366f1;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 20h16a2 2 0 002-2V6a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Ongkos Kirim (Rp)
                                </label>
                                <input
                                    type="number"
                                    wire:model.live="delivery_fee"
                                    min="0"
                                    placeholder="0"
                                    style="width: 100%; padding: 0.75rem; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.875rem; color: #374151; outline: none; transition: border-color 0.2s; font-family: inherit; box-sizing: border-box;"
                                    onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'">
                            </div>
                            @endif

                            <!-- Divider -->
                            <div style="height: 1px; background: #f1f5f9; margin-bottom: 1.25rem;"></div>

                            <!-- Price Breakdown -->
                            @php
                                $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
                                $fee = (float) $delivery_fee;
                                $total = $subtotal + $fee;
                            @endphp

                            <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.25rem;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 0.875rem; color: #64748b;">Subtotal ({{ count($cart) }} item)</span>
                                    <span style="font-size: 0.875rem; font-weight: 600; color: #1e293b;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 0.875rem; color: #64748b;">Ongkos Kirim</span>
                                    <span style="font-size: 0.875rem; font-weight: 600; color: {{ $fee > 0 ? '#1e293b' : '#94a3b8' }};">
                                        {{ $fee > 0 ? 'Rp ' . number_format($fee, 0, ',', '.') : 'Gratis/Belum diset' }}
                                    </span>
                                </div>
                                <div style="height: 1px; background: #f1f5f9;"></div>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 1rem; font-weight: 800; color: #0f172a;">Total</span>
                                    <span style="font-size: 1.25rem; font-weight: 800; color: #1e1b4b;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Payment Info -->
                            <div style="background: #f8f9fc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1rem; margin-bottom: 1.25rem;">
                                <p style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 0.6rem;">Info Pembayaran</p>
                                <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                                    <p style="font-size: 0.8rem; color: #475569;"><strong>BCA:</strong> 8990163163 (Robert Manalu)</p>
                                    <p style="font-size: 0.8rem; color: #475569;"><strong>QRIS:</strong> ID1026523650889</p>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                                <button
                                    wire:click="processCheckout('quotation')"
                                    wire:loading.attr="disabled"
                                    wire:loading.class="opacity-60"
                                    style="width: 100%; background: white; border: 2px solid #1e1b4b; color: #1e1b4b; padding: 0.875rem; border-radius: 12px; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.5rem;"
                                    onmouseover="this.style.background='#f1f0fe'; this.style.borderColor='#4f46e5'; this.style.color='#4f46e5'" onmouseout="this.style.background='white'; this.style.borderColor='#1e1b4b'; this.style.color='#1e1b4b'">
                                    <svg style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span wire:loading.remove wire:target="processCheckout('quotation')">Buat Quotation / Penawaran</span>
                                    <span wire:loading wire:target="processCheckout('quotation')">Memproses...</span>
                                </button>

                                <button
                                    wire:click="processCheckout('invoice')"
                                    wire:loading.attr="disabled"
                                    wire:loading.class="opacity-60"
                                    style="width: 100%; background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 100%); border: none; color: white; padding: 0.875rem; border-radius: 12px; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.5rem; box-shadow: 0 4px 16px rgba(79,70,229,0.35);"
                                    onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 8px 24px rgba(79,70,229,0.45)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 16px rgba(79,70,229,0.35)'">
                                    <svg style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    <span wire:loading.remove wire:target="processCheckout('invoice')">Lanjut ke Invoice & Bayar</span>
                                    <span wire:loading wire:target="processCheckout('invoice')">Memproses...</span>
                                </button>
                            </div>

                            <p style="text-align: center; font-size: 0.75rem; color: #94a3b8; margin-top: 1rem; line-height: 1.5;">
                                🔒 Dokumen akan digenerate otomatis setelah konfirmasi pesanan
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 900px) {
            .cart-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
    </div>
</div>
