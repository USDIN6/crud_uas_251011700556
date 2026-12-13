@extends('layouts.public')

@section('title', 'Auralis Acoustics — Precision Spatial & Studio Audio')

@section('content')
    {{-- Hero Section --}}
    <section class="hero-artcraft py-5">
        <div class="container py-4 py-lg-5 position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-lg-8">
                    <div class="section-label mb-3">
                        <b>00 /</b> AURALIS ACOUSTICS &middot; FLAGSHIP HARDWARE
                    </div>
                    <h1 class="hero-title mb-4">
                        <span class="hero-mask"><span class="hero-line hero-line-1">Pure acoustic</span></span>
                        <span class="hero-mask"><span class="hero-line hero-line-2">precision, <span class="text-accent">sculpted</span></span></span>
                        <span class="hero-mask"><span class="hero-line hero-line-3">for spatial depth.</span></span>
                    </h1>
                    <p class="lead text-muted mb-4" style="max-width: 56ch;">
                        Sistem audio spasial beresolusi tinggi, monitor referensi studio, dan headphone planar-magnetic yang dirancang untuk kejernihan tanpa kompromi.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <x-ui.button :href="route('public.products')" class="px-4 py-2" arrow>
                            Explore Products
                        </x-ui.button>
                        <x-ui.button variant="outline" href="#acoustic-lab" class="px-4 py-2 btn-arrow">
                            Acoustic Lab <i class="bi bi-arrow-up-right ms-1"></i>
                        </x-ui.button>
                    </div>
                    <div class="font-mono small text-muted">
                        Dolby-grade Spatial 7.1.4 &middot; 32-Bit / 384 kHz Lossless &middot; 2-Year Studio Warranty
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <x-ui.stat-card class="reveal" label="Lineup" :value="$stats['total']" subtitle="Active Models" />
                        </div>
                        <div class="col-6">
                            <x-ui.stat-card class="reveal" label="Ready" :value="$stats['tersedia']" subtitle="In Stock" color="success" :delay="70" />
                        </div>
                        <div class="col-6">
                            <x-ui.stat-card class="reveal" label="THD+N" value="0.002%" subtitle="Reference Spec" color="accent" mono :animate="false" :delay="140" />
                        </div>
                        <div class="col-6">
                            <x-ui.stat-card class="reveal" label="Ceiling" value="48 kHz" subtitle="Planar Response" mono :animate="false" :delay="210" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 01 / Flagship Bento Showcase --}}
    @if ($featuredProducts->isNotEmpty())
        <section class="container py-5">
            <x-ui.section-header
                class="mb-4 reveal"
                number="01 /"
                eyebrow="FLAGSHIP ARCHITECTURE"
                title="Sculpted hardware for studio and home cinema."
            >
                <x-slot:actions>
                    <a href="{{ route('public.products') }}" class="text-decoration-none small font-mono text-accent btn-arrow">
                        BROWSE ALL PRODUCTS <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </x-slot:actions>
            </x-ui.section-header>

            <div class="row g-4">
                @foreach ($featuredProducts as $featured)
                    <div class="{{ $loop->first ? 'col-lg-6' : 'col-md-6 col-lg-3' }}">
                        <x-ui.product-card
                            :product="$featured"
                            :index="$loop->index"
                            :bento-hero="$loop->first"
                            show-index-label
                        />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 02 / Interactive Acoustic Lab (Dolby / Bose style) --}}
    <section id="acoustic-lab" class="container py-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5 reveal">
                <x-ui.section-header
                    class="mb-3"
                    number="02 /"
                    eyebrow="ACOUSTIC ENGINE"
                    title="Adaptive sound curves tuned to your room."
                    subtitle="Pilih profil akustik untuk melihat bagaimana DSP internal Auralis memetakan respon frekuensi dari sub-bass hingga harmonik tertinggi."
                />

                <div class="d-grid gap-2 mt-4">
                    <button type="button" class="acoustic-tab active" data-acoustic-profile="spatial" aria-pressed="true">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Spatial Cinema 7.1.4</span>
                            <span class="font-mono small text-accent">ATMOS READY</span>
                        </div>
                        <div class="small text-muted mt-1">Panggung suara tiga dimensi dengan proyeksi elevasi presisi.</div>
                    </button>

                    <button type="button" class="acoustic-tab" data-acoustic-profile="studio" aria-pressed="false">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Studio Reference Flat</span>
                            <span class="font-mono small text-muted">MASTERING</span>
                        </div>
                        <div class="small text-muted mt-1">Kurva netral ±1.5 dB untuk akurasi mixing &amp; mastering kritis.</div>
                    </button>

                    <button type="button" class="acoustic-tab" data-acoustic-profile="bass" aria-pressed="false">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Force-Cancelling Sub Contour</span>
                            <span class="font-mono small text-muted">22 HZ DEEP</span>
                        </div>
                        <div class="small text-muted mt-1">Ekstensi sub-bass bertenaga tanpa getaran resonansi kabinet.</div>
                    </button>
                </div>
            </div>

            <div class="col-lg-7 reveal" style="transition-delay: 90ms;">
                <x-ui.card padding="p-4">
                    <div class="mb-3">
                        <div class="section-label mb-1">REAL-TIME DSP TELEMETRY</div>
                        <h3 id="acoustic-title" class="h5 fw-bold mb-1">Auralis Spatial Engine 7.1.4</h3>
                        <p id="acoustic-desc" class="small text-muted mb-0">
                            Memetakan objek suara tiga dimensi secara real-time dengan proyeksi elevasi overhead untuk kedalaman sinematik.
                        </p>
                    </div>

                    <div class="rounded-3 p-3 mb-3" style="background: #0B0B0C; border: 1px solid var(--border);">
                        <svg viewBox="0 0 760 180" class="w-100" style="height: 185px;" role="img" aria-label="Kurva respon frekuensi akustik">
                            <defs>
                                <linearGradient id="waveFill" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.35"/>
                                    <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            <line x1="0" y1="45" x2="760" y2="45" stroke="rgba(255,255,255,0.06)" stroke-dasharray="4 4"/>
                            <line x1="0" y1="90" x2="760" y2="90" stroke="rgba(255,255,255,0.08)" stroke-dasharray="4 4"/>
                            <line x1="0" y1="135" x2="760" y2="135" stroke="rgba(255,255,255,0.06)" stroke-dasharray="4 4"/>
                            <path id="acoustic-wave-area" class="acoustic-wave-path" d="M 0 115 C 60 110, 100 58, 165 62 C 230 66, 280 86, 360 72 C 440 58, 510 38, 595 54 C 655 64, 710 92, 760 105 L 760 180 L 0 180 Z" fill="url(#waveFill)"/>
                            <path id="acoustic-wave-line" class="acoustic-wave-path" d="M 0 115 C 60 110, 100 58, 165 62 C 230 66, 280 86, 360 72 C 440 58, 510 38, 595 54 C 655 64, 710 92, 760 105" fill="none" stroke="#A78BFA" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                        <div class="d-flex justify-content-between font-mono text-muted mt-1" style="font-size: 0.7rem;">
                            <span>20 Hz</span>
                            <span>120 Hz</span>
                            <span>1 kHz</span>
                            <span>8 kHz</span>
                            <span>40 kHz</span>
                        </div>
                    </div>

                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div class="p-2 rounded-3" style="background: var(--surface-2); border: 1px solid var(--border);">
                                <div class="font-mono text-muted" style="font-size: 0.68rem;">RESPONSE</div>
                                <div id="acoustic-range" class="fw-bold font-mono small mt-1">18 Hz – 42 kHz</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 rounded-3" style="background: var(--surface-2); border: 1px solid var(--border);">
                                <div class="font-mono text-muted" style="font-size: 0.68rem;">HEADROOM</div>
                                <div id="acoustic-headroom" class="fw-bold font-mono small mt-1">116 dB SPL</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 rounded-3" style="background: var(--surface-2); border: 1px solid var(--border);">
                                <div class="font-mono text-muted" style="font-size: 0.68rem;">DISTORTION</div>
                                <div id="acoustic-thd" class="fw-bold font-mono small mt-1 text-accent">0.002% THD</div>
                            </div>
                        </div>
                    </div>
                </x-ui.card>
            </div>
        </div>
    </section>

    {{-- 03 / Engineering Principles --}}
    <section id="engineering" class="container py-5">
        <x-ui.section-header
            class="mb-4 reveal"
            number="03 /"
            eyebrow="ENGINEERING PRINCIPLES"
            title="Built like mastering-room instruments."
            subtitle="Standar akustik dan rekayasa material di balik setiap perangkat Auralis."
        />

        @php
            $principles = [
                ['01', 'Planar-Magnetic Transducers', 'Diafragma ultra-tipis berimpedansi linier menghasilkan respon transien secepat kilat hingga 48 kHz.'],
                ['02', 'Adaptive Room Calibration', 'Mikrofon referensi mengukur pantulan dinding ruangan secara otomatis untuk menyeimbangkan fase dan bass.'],
                ['03', 'Discrete Class-A & Class-D Stages', 'Topologi penguatan ganda memadukan kehangatan musikal dengan headroom daya hingga 600W tanpa klipping.'],
                ['04', 'CNC Anodized Aluminum Chassis', 'Bodi aluminium solid meredam resonansi mekanis sekaligus melindungi sirkuit presisi di dalamnya.'],
                ['05', 'True 32-Bit Lossless Pipeline', 'Dukungan HDMI eARC, USB-C audio langsung, dan aptX Lossless menjaga integritas bit dari sumber ke telinga.'],
                ['06', 'Direct Studio Support & Warranty', 'Setiap unit melewati uji anechoic chamber dan dilindungi garansi resmi serta kalibrasi berkala.'],
            ];
        @endphp

        <div class="mt-2">
            @foreach ($principles as $item)
                <div class="principle-row row align-items-center g-2 reveal" style="transition-delay: {{ $loop->index * 55 }}ms;">
                    <div class="col-2 col-md-1">
                        <span class="principle-num">{{ $item[0] }}</span>
                    </div>
                    <div class="col-10 col-md-4">
                        <h3 class="h6 fw-semibold mb-0">{{ $item[1] }}</h3>
                    </div>
                    <div class="col-12 col-md-7">
                        <p class="text-muted small mb-0">{{ $item[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Closing CTA --}}
    <section class="container py-5">
        <x-ui.card class="p-lg-5 text-center reveal" padding="p-4" style="background: radial-gradient(540px circle at 50% 0%, rgba(139,92,246,0.18), transparent 70%), var(--surface);">
            <x-ui.section-header
                class="mb-3"
                number="04 /"
                eyebrow="PRIVATE LISTENING"
                title="Ready to upgrade your acoustic space?"
                center
            />
            <p class="text-muted mx-auto mb-4" style="max-width: 52ch;">
                Jelajahi katalog lengkap perangkat audio kami atau lacak status pengiriman pesanan Anda secara langsung.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <x-ui.button :href="route('public.products')" class="px-4 py-2" arrow>
                    Browse Full Catalog
                </x-ui.button>
                <x-ui.button variant="outline" :href="route('orders.track')" class="px-4 py-2">
                    <i class="bi bi-truck me-1"></i> Lacak Pesanan
                </x-ui.button>
            </div>
        </x-ui.card>
    </section>
@endsection
