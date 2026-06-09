<div>
    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section" style="padding: 5rem 1.5rem 4rem; text-align: center; position: relative;">
        <div style="position: relative; z-index: 1; max-width: 900px; margin: 0 auto;">
            <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(99, 102, 241, 0.2); border: 1px solid rgba(99, 102, 241, 0.4); border-radius: 50px; padding: 0.35rem 1rem; margin-bottom: 1.5rem;">
                <span style="width: 6px; height: 6px; border-radius: 50%; background: #818cf8; display: inline-block; animation: pulse 2s infinite;"></span>
                <span style="color: #c7d2fe; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.05em;">SOLUSI CONTAINER TERPERCAYA</span>
            </div>
            <h1 style="color: white; font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 800; line-height: 1.15; margin-bottom: 1.25rem; letter-spacing: -0.02em;">
                Container Modification &<br>
                <span style="background: linear-gradient(135deg, #818cf8, #c4b5fd); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Knock Down Solutions</span>
            </h1>
            <p style="color: rgba(255,255,255,0.7); font-size: 1.1rem; line-height: 1.7; max-width: 600px; margin: 0 auto 2rem;">
                Produk container berkualitas tinggi untuk kebutuhan industri, basecamp, dan komersial Anda. Pesan sekarang dan dapatkan penawaran terbaik.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="#katalog" style="background: white; color: #1e1b4b; padding: 0.875rem 2rem; border-radius: 10px; font-weight: 700; font-size: 0.95rem; text-decoration: none; transition: all 0.2s; box-shadow: 0 4px 20px rgba(0,0,0,0.2);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 30px rgba(0,0,0,0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.2)'">
                    Lihat Katalog
                </a>
                <a href="#kontak" style="background: rgba(255,255,255,0.12); color: white; padding: 0.875rem 2rem; border-radius: 10px; font-weight: 600; font-size: 0.95rem; text-decoration: none; border: 1.5px solid rgba(255,255,255,0.3); transition: all 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.12)'">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <!-- ===== STATS BAR ===== -->
    <section style="background: white; border-bottom: 1px solid #f1f5f9;">
        <div style="max-width: 1280px; margin: 0 auto; padding: 1.5rem; display: flex; justify-content: space-around; flex-wrap: wrap; gap: 1rem;">
            @foreach([
                ['10+', 'Tahun Pengalaman'],
                ['500+', 'Proyek Selesai'],
                ['100%', 'Kepuasan Klien'],
                ['24/7', 'Layanan Konsultasi'],
            ] as $stat)
            <div style="text-align: center; padding: 0.5rem 1.5rem;">
                <div style="font-size: 1.75rem; font-weight: 800; color: #1e1b4b; line-height: 1;">{{ $stat[0] }}</div>
                <div style="font-size: 0.8rem; color: #6b7280; font-weight: 500; margin-top: 0.25rem;">{{ $stat[1] }}</div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- ===== KATALOG SECTION ===== -->
    <section id="katalog" style="padding: 4rem 1.5rem; max-width: 1280px; margin: 0 auto;">

        <!-- Section Header -->
        <div style="margin-bottom: 2.5rem;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 0.75rem;">
                <div>
                    <p style="color: #4f46e5; font-weight: 600; font-size: 0.85rem; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 0.5rem;">KATALOG KAMI</p>
                    <h2 style="font-size: clamp(1.5rem, 3vw, 2.25rem); font-weight: 800; color: #0f172a; letter-spacing: -0.02em; line-height: 1.2;">
                        Produk Container Kami
                    </h2>
                </div>
                <!-- Category Filter -->
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;" x-data="{ activeCategory: 'Semua' }">
                    @php
                        $categories = ['Semua'] + $products->pluck('category')->unique()->values()->toArray();
                    @endphp
                    @foreach($categories as $cat)
                        <button
                            wire:click="$set('filterCategory', '{{ $cat === 'Semua' ? '' : $cat }}')"
                            style="padding: 0.4rem 1rem; border-radius: 50px; border: 1.5px solid {{ ($filterCategory ?? '') === ($cat === 'Semua' ? '' : $cat) ? '#4f46e5' : '#e5e7eb' }}; background: {{ ($filterCategory ?? '') === ($cat === 'Semua' ? '' : $cat) ? '#4f46e5' : 'white' }}; color: {{ ($filterCategory ?? '') === ($cat === 'Semua' ? '' : $cat) ? 'white' : '#6b7280' }}; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        @if (session()->has('message'))
            <div class="flash-success" style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <svg style="width:18px;height:18px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('message') }}
            </div>
        @endif

        <!-- Product Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
            @forelse ($products as $product)
                <div style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 12px rgba(0,0,0,0.06); border: 1px solid #f1f5f9; transition: all 0.3s ease; display: flex; flex-direction: column;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 40px rgba(30,27,75,0.12)'; this.style.borderColor='#e0e7ff';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 12px rgba(0,0,0,0.06)'; this.style.borderColor='#f1f5f9';">

                    <!-- Product Image -->
                    <div style="position: relative; overflow: hidden; background: linear-gradient(135deg, #f0f1ff, #e8eaf6); height: 200px;">
                        @if($product->image_path)
                            <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        @else
                            <!-- Placeholder with Category Icon -->
                            <div style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.75rem;">
                                <div style="width: 72px; height: 72px; background: linear-gradient(135deg, #1e1b4b, #4f46e5); border-radius: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(79, 70, 229, 0.3);">
                                    @if(str_contains(strtolower($product->category ?? ''), 'dry'))
                                        <svg style="width:36px;height:36px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 10V11"/></svg>
                                    @elseif(str_contains(strtolower($product->category ?? ''), 'reefer'))
                                        <svg style="width:36px;height:36px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                                    @else
                                        <svg style="width:36px;height:36px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    @endif
                                </div>
                                <span style="color: #6366f1; font-size: 0.75rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase;">{{ $product->category }}</span>
                            </div>
                        @endif

                        <!-- Category Badge -->
                        <div style="position: absolute; top: 12px; left: 12px; background: rgba(30, 27, 75, 0.85); backdrop-filter: blur(8px); color: white; font-size: 0.7rem; font-weight: 700; padding: 0.25rem 0.75rem; border-radius: 50px; letter-spacing: 0.04em; text-transform: uppercase;">
                            {{ $product->category }}
                        </div>

                        @if($product->is_featured ?? false)
                        <div style="position: absolute; top: 12px; right: 12px; background: linear-gradient(135deg, #f59e0b, #d97706); color: white; font-size: 0.7rem; font-weight: 700; padding: 0.25rem 0.75rem; border-radius: 50px;">
                            ⭐ Unggulan
                        </div>
                        @endif
                    </div>

                    <!-- Product Info -->
                    <div style="padding: 1.25rem; display: flex; flex-direction: column; flex: 1; gap: 0.75rem;">
                        <div>
                            <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; line-height: 1.3; margin-bottom: 0.4rem;">{{ $product->name }}</h3>
                            <p style="font-size: 0.8rem; color: #64748b; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $product->description }}</p>
                        </div>

                        <!-- Specs (if available) -->
                        @if($product->specs ?? null)
                        <div style="display: flex; flex-wrap: wrap; gap: 0.35rem;">
                            @foreach(explode(',', $product->specs) as $spec)
                            <span style="background: #f1f5f9; color: #475569; font-size: 0.7rem; font-weight: 500; padding: 0.2rem 0.6rem; border-radius: 6px;">{{ trim($spec) }}</span>
                            @endforeach
                        </div>
                        @endif

                        <div style="display: flex; align-items: center; justify-content: space-between; margin-top: auto; padding-top: 0.75rem; border-top: 1px solid #f1f5f9;">
                            <div>
                                <p style="font-size: 0.7rem; color: #94a3b8; font-weight: 500; margin-bottom: 0.15rem;">Harga mulai dari</p>
                                <p style="font-size: 1.2rem; font-weight: 800; color: #1e1b4b; line-height: 1;">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            </div>

                            <button
                                wire:click="addToCart({{ $product->id }})"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-75"
                                style="background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 100%); color: white; border: none; padding: 0.6rem 1.1rem; border-radius: 10px; font-size: 0.82rem; font-weight: 700; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 0.4rem; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);"
                                onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 6px 20px rgba(79,70,229,0.4)'"
                                onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 12px rgba(79,70,229,0.3)'">
                                <svg wire:loading.remove wire:target="addToCart({{ $product->id }})" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                <svg wire:loading wire:target="addToCart({{ $product->id }})" style="width:16px;height:16px; animation: spin 1s linear infinite;" fill="none" viewBox="0 0 24 24">
                                    <circle style="opacity:.25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path style="opacity:.75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                Pesan
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 5rem 2rem;">
                    <div style="width: 80px; height: 80px; background: #f1f5f9; border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem;">
                        <svg style="width:36px;height:36px;color:#94a3b8;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 10V11"/></svg>
                    </div>
                    <h3 style="font-size: 1.125rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">Belum ada produk</h3>
                    <p style="color: #64748b; font-size: 0.9rem;">Produk akan segera tersedia.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- ===== WHY US SECTION ===== -->
    <section id="tentang" style="background: linear-gradient(135deg, #0f0d2e 0%, #1e1b4b 100%); padding: 4rem 1.5rem; color: white;">
        <div style="max-width: 1280px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 3rem;">
                <p style="color: #818cf8; font-weight: 600; font-size: 0.85rem; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 0.75rem;">MENGAPA MEMILIH KAMI</p>
                <h2 style="font-size: clamp(1.5rem, 3vw, 2.25rem); font-weight: 800; line-height: 1.2; letter-spacing: -0.02em;">Keunggulan Portable Camp</h2>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem;">
                @foreach([
                    ['🏭', 'Produksi Sendiri', 'Kami memproduksi sendiri setiap container sehingga kualitas terjamin dan harga kompetitif.'],
                    ['⚡', 'Pengiriman Cepat', 'Armada pengiriman profesional siap mengantar ke seluruh Indonesia dengan aman.'],
                    ['🔧', 'Custom Modifikasi', 'Tim ahli kami siap mengkustomisasi container sesuai kebutuhan spesifik proyek Anda.'],
                    ['✅', 'Garansi Kualitas', 'Setiap produk telah melalui quality control ketat dengan garansi purna jual.'],
                ] as $feature)
                <div style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 1.75rem; transition: all 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.12)'; this.style.borderColor='rgba(129,140,248,0.4)'" onmouseout="this.style.background='rgba(255,255,255,0.07)'; this.style.borderColor='rgba(255,255,255,0.1)'">
                    <div style="font-size: 2rem; margin-bottom: 1rem;">{{ $feature[0] }}</div>
                    <h3 style="font-size: 1rem; font-weight: 700; color: white; margin-bottom: 0.5rem;">{{ $feature[1] }}</h3>
                    <p style="font-size: 0.85rem; color: rgba(255,255,255,0.6); line-height: 1.6;">{{ $feature[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</div>
