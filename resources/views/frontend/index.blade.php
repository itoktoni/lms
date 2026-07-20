@extends('frontend.layouts.public')

@section('title', $homeEntry?->title ?? 'ECM - PT. Elsyahfi Calibratech Mandiri')

@section('content')
    @php
        $sliderItems = $homeData['sections']['Slider']['slider'] ?? [];
    @endphp

    @if(!empty($sliderItems))
    <!-- Hero Section Fullscreen Slider -->
    <div class="hero-main-slider">
        <div class="hs-track">
            @foreach($sliderItems as $slide)
            <div class="hs-slide">
                <div class="absolute inset-0 z-0">
                    @if(!empty($slide['image']))
                        <img data-alt="{{ $slide['text'] ?? '' }}" src="{{ $slide['image'] }}" />
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-r from-background/95 via-background/60 to-transparent z-10"></div>
                </div>
                <div class="relative z-20 max-w-7xl mx-auto px-4 md:px-8 w-full">
                    <div class="hs-content max-w-2xl glass-card p-6 md:p-12 rounded-xl">
                        @if(!empty($slide['text']))
                            <p class="font-body-lg text-body-lg text-on-surface-variant mb-10">{!! $slide['text'] !!}</p>
                        @endif
                        <div class="flex flex-wrap gap-4">
                            <a href="#order" class="bg-primary text-on-primary px-6 md:px-8 py-3 md:py-4 rounded-lg font-label-md text-base md:text-lg flex items-center gap-2 hover:shadow-lg transition-all group">Order Sekarang <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span></a>
                            <a href="#services" class="border border-outline px-6 md:px-8 py-3 md:py-4 rounded-lg font-label-md text-base md:text-lg hover:bg-surface-container transition-all">Layanan Kami</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <button class="hs-arrow hs-prev" aria-label="Prev"><span class="material-symbols-outlined text-on-surface">chevron_left</span></button>
        <button class="hs-arrow hs-next" aria-label="Next"><span class="material-symbols-outlined text-on-surface">chevron_right</span></button>
        <div class="hs-dots">
            @foreach($sliderItems as $i => $slide)
                <span class="hs-dot {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}"></span>
            @endforeach
        </div>
    </div>
    @endif

    @forelse ($homeData['sections'] as $sectionName => $fields)
        @if($sectionName !== 'Slider')
            @includeIf('frontend.sections.' . Str::kebab($sectionName), ['data' => $fields])
        @endif
    @empty
    @endforelse

    <!-- Certifications Section -->
    <section class="py-24 bg-surface-container-low">
        <div class="max-w-7xl mx-auto px-8">
            <div class="text-center mb-16">
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Standar Kualitas Kami</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- KAN Card -->
                <div class="glass-card p-8 rounded-xl flex flex-col items-center text-center group hover:-translate-y-2 transition-all duration-300 relative overflow-hidden">
                    <div class="absolute inset-0 gold-shimmer opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="w-24 h-24 mb-6 relative">
                        <img class="w-full h-full object-contain" data-alt="Official high-resolution KAN logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAni7KlIuMfqfnEQ_xYG7xGURljqIBBhN1LZSLAetRSJWwY9fTZm2sjPZQcrynMPEjeJhf9PxYdTlcZfLo9BS0W5QTKEh4hprmUOag6MxXdivQL6qpl-ayH0Y_wSQNUizWjUNeR836PhR1DOnv3Ep0UAG61AQ1QA9_h_ZGhkgJ8cwZBjpv_DoeR8S6BzTwE6GxYlPdte8fRkoU6aS7W6F89XcG_4WfUA67cyD4HSp5Wqk8s3xtNDgcqsZzeb3_wIPV7iw3R5vOF5Vq5" />
                    </div>
                    <h3 class="font-headline-md text-headline-md mb-2">KAN LK-XXX-IDN</h3>
                    <p class="text-on-surface-variant font-body-md">Akreditasi nasional untuk institusi pengujian fasilitas kesehatan sesuai standar nasional dan internasional.</p>
                    <div class="mt-6 text-secondary-container flex items-center gap-2 font-label-md">
                        Verify Details <span class="material-symbols-outlined text-sm">open_in_new</span>
                    </div>
                </div>
                <!-- ISO 17025 Card -->
                <div class="glass-card p-8 rounded-xl flex flex-col items-center text-center group hover:-translate-y-2 transition-all duration-300 relative overflow-hidden">
                    <div class="absolute inset-0 gold-shimmer opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="w-24 h-24 mb-6">
                        <img class="w-full h-full object-contain" data-alt="International ISO 17025 certification mark" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCHXcQ4pYaxFlXnw4afuReAYyYozJTtqq1_xu7PIXXwz3jmwNQb8iFN1kpLHG_1XQL__NYC5-X5TOwNUMARBpCRByGF41PqvqkctH66qWwAqXtle339tKsYTEQIl-1GgN-3ABOFxeS4wQbxcm2mDmewwc6u31v9OLjgpnESB-mTu4kfD6t2MZ7U27kW4vNzsR6bMi0XYY-LJoF9z3pLH5LUd4ml7ya1b-snpleH-4RfKchIaPcnQ6MR5rHrC5AwarmqN0DP3ElTrma6" />
                    </div>
                    <h3 class="font-headline-md text-headline-md mb-2">IPFK Berstandar</h3>
                    <p class="text-on-surface-variant font-body-md">Standar kompetensi lembaga pengujian fasilitas kesehatan untuk memastikan ketelitian teknis dan mutu layanan.</p>
                    <div class="mt-6 text-secondary-container flex items-center gap-2 font-label-md">
                        Verify Details <span class="material-symbols-outlined text-sm">open_in_new</span>
                    </div>
                </div>
                <!-- Quality Assurance Card -->
                <div class="glass-card p-8 rounded-xl flex flex-col items-center text-center group hover:-translate-y-2 transition-all duration-300 relative overflow-hidden">
                    <div class="absolute inset-0 gold-shimmer opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="w-24 h-24 mb-6">
                        <img class="w-full h-full object-contain" data-alt="Modern quality assurance seal" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBpZmIBi2QvqRC46sGLZQP7BvqUcnWA_XbRqAONaeGEjT967DViGQ2s_kA2ZXKn_Bl0x6f9R7aoB0MH1LmaIkPepUH4iMGyFaMOy0DQyh0Tas5zKY3bwRga6GpRcZCryfwP3N993SsgQHc-iiDBP0Sr8jOhBNlVimtzXvZxzRM-cxDeEBSD9gV4hysMhutAZWwlerM01lWFkBgCaCJ4VtojG6eUT9ZMytCPaCocpgs4rQ9hvLhMpnkdjiX7g_M8HOiAYRUQiH-cCmJM" />
                    </div>
                    <h3 class="font-headline-md text-headline-md mb-2">Ketelitian Tinggi</h3>
                    <p class="text-on-surface-variant font-body-md">Ketelitian mutlak melalui standar yang tertraceability untuk setiap alat yang dikalibrasi.</p>
                    <div class="mt-6 text-secondary-container flex items-center gap-2 font-label-md">
                        Verify Details <span class="material-symbols-outlined text-sm">open_in_new</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Verification Tool (Command Center) - REDESIGNED -->
    <section class="py-24 bg-[#007A4D] relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-96 h-96 bg-secondary-container rounded-full blur-[100px] -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-secondary-container rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>
        </div>
        <div class="max-w-4xl mx-auto px-8 relative z-10">
            <div class="text-center mb-12">
                <span class="font-label-md text-secondary-container tracking-widest uppercase block mb-2">Otoritas Sertifikat</span>
                <h2 class="font-headline-lg text-headline-lg text-white">Portal Verifikasi Sertifikat</h2>
                <p class="text-white/80 mt-4 max-w-lg mx-auto">Verifikasi keaslian sertifikat kalibrasi alat kesehatan Anda menggunakan database akreditasi kami yang terintegrasi.</p>
            </div>
            <div class="glass-dark p-2 rounded-2xl flex flex-col md:flex-row items-stretch gap-2 border-white/20">
                <div class="flex-grow flex items-center px-6 py-4 gap-4">
                    <span class="material-symbols-outlined text-secondary-container text-3xl">qr_code_scanner</span>
                    <input class="w-full bg-transparent border-none text-white focus:ring-0 text-lg placeholder:text-white/40" placeholder="Masukkan Nomor Sertifikat (contoh: ECM-2024-XXXX)" type="text" />
                </div>
                <button class="bg-secondary-container text-on-secondary-container px-10 py-4 rounded-xl font-headline-md flex items-center justify-center gap-3 hover:bg-secondary-fixed-dim transition-all shadow-lg shadow-black/10">
                    Verifikasi Sekarang
                </button>
            </div>
            <div class="flex justify-center gap-8 mt-10">
                <div class="flex items-center gap-2 text-white/70 text-label-sm">
                    <span class="material-symbols-outlined text-sm text-secondary-container">verified_user</span>
                    256-bit Encrypted
                </div>
                <div class="flex items-center gap-2 text-white/70 text-label-sm">
                    <span class="material-symbols-outlined text-sm text-secondary-container">history</span>
                    Real-time Logs
                </div>
                <div class="flex items-center gap-2 text-white/70 text-label-sm">
                    <span class="material-symbols-outlined text-sm text-secondary-container">account_balance</span>
                    Terakreditasi KAN
                </div>
            </div>
        </div>
    </section>

    <!-- Clinical Solutions Ecosystem -->
    <section class="py-24 bg-surface-container-low">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
                <div class="max-w-2xl">
                    <div class="w-12 h-1 bg-secondary-container mb-6"></div>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-4">Pelayanan Kami</h2>
                    <p class="text-on-surface-variant text-body-lg">Solusi teknis terdepan untuk fasilitas kesehatan modern, memastikan setiap alat diagnostik beroperasi dalam batas presisi yang ketat.</p>
                </div>
                <a class="text-primary font-label-md font-bold inline-flex items-center gap-2 hover:gap-3 transition-all shrink-0" href="#">Semua Layanan <span class="material-symbols-outlined">arrow_right_alt</span></a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-xl p-8 border border-outline-variant/30 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-surface-container-low text-primary flex items-center justify-center rounded-lg mb-6 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                        <span class="material-symbols-outlined text-[32px]">monitor_heart</span>
                    </div>
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-4">Kalibrasi Alat Kesehatan</h3>
                    <p class="text-on-surface-variant text-[15px] mb-6 leading-relaxed">Pengukuran dan penyesuaian ketelitian alat kesehatan sesuai standar nasional dan internasional.</p>
                    <div class="h-px bg-outline-variant/30 mb-6"></div>
                    <ul class="space-y-3 font-body-md text-[13px] text-outline">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-secondary-container rounded-full"></span> Alat Monitoring Vital Signs</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-secondary-container rounded-full"></span> Alat Lab &amp; Diagnostik</li>
                    </ul>
                </div>
                <!-- Card 2 -->
                <div class="bg-white rounded-xl p-8 border border-outline-variant/30 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-surface-container-low text-primary flex items-center justify-center rounded-lg mb-6 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                        <span class="material-symbols-outlined text-[32px]">radiology</span>
                    </div>
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-4">Inspeksi Preventive</h3>
                    <p class="text-on-surface-variant text-[15px] mb-6 leading-relaxed">Pemeriksaan berkala untuk memastikan alat kesehatan berfungsi optimal dan aman digunakan.</p>
                    <div class="h-px bg-outline-variant/30 mb-6"></div>
                    <ul class="space-y-3 font-body-md text-[13px] text-outline">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-secondary-container rounded-full"></span> Pemeriksaan Fungsional</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-secondary-container rounded-full"></span> Uji Keselamatan Alat</li>
                    </ul>
                </div>
                <!-- Card 3 -->
                <div class="bg-white rounded-xl p-8 border border-outline-variant/30 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-surface-container-low text-primary flex items-center justify-center rounded-lg mb-6 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                        <span class="material-symbols-outlined text-[32px]">medical_services</span>
                    </div>
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-4">Konsultasi Teknis</h3>
                    <p class="text-on-surface-variant text-[15px] mb-6 leading-relaxed">Bimbingan ahli untuk pengelolaan dan pemeliharaan alat kesehatan di fasilitas Anda.</p>
                    <div class="h-px bg-outline-variant/30 mb-6"></div>
                    <ul class="space-y-3 font-body-md text-[13px] text-outline">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-secondary-container rounded-full"></span> Rencana Pemeliharaan</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-secondary-container rounded-full"></span> Dokumentasi &amp; Sertifikat</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-32 bg-background" id="services">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
                <div class="max-w-2xl">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-4">Keunggulan <span class="text-primary italic">Teknis Kami</span></h2>
                    <p class="text-on-surface-variant text-body-lg">Lebih dari sekadar kalibrasi, kami menyediakan jaminan teknis menyeluruh untuk lingkungan medis paling kritis.</p>
                </div>
                <div class="cmp-nav shrink-0">
                    <button class="cmp-btn cmp-prev" aria-label="Prev"><span class="material-symbols-outlined text-on-surface">chevron_left</span></button>
                    <button class="cmp-btn cmp-next" aria-label="Next"><span class="material-symbols-outlined text-on-surface">chevron_right</span></button>
                </div>
            </div>
            <div class="cmp-slid">
                <div style="overflow:hidden;">
                    <div class="cmp-track">
                        <!-- Service 1 -->
                        <div class="cmp-item">
                            <div class="group rounded-2xl overflow-hidden bg-white shadow-sm border border-outline-variant/30 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                <div class="h-48 overflow-hidden relative">
                                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Technician calibrating a digital infusion pump" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCiT2ICMT31yHvNTlw3DoKD-EtcQ8QSParinKwYZsDYy7LJyDVzi0SQbN-KuVBYsHG4RRuo68xFNAv-WMZM6mO33uvNUwOPMx_P3Wb9r8__3dXheQyf4626kp12aCig05lNhjbfJR97GoBSojdEpysX03xzIgBcDv7jyPuN_Fx_93m98JjfMU1zrXb2PhsftTvPbTOBj5q3WcJA2oiPAkXDwUCyEvl5UBjNdOGNIQOdqtd3tE-5LMoqameG9Xr2YzI4AdUulHQqYDj1" />
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-lg bg-primary-container/10 flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">medical_services</span>
                                        </div>
                                        <h4 class="font-headline-md text-headline-md group-hover:text-primary transition-colors">Peralatan Diagnostik</h4>
                                    </div>
                                    <p class="text-on-surface-variant text-sm">Kalibrasi menyeluruh untuk radiologi, ultrasonografi, dan sistem monitoring hemodinamik.</p>
                                </div>
                            </div>
                        </div>
                        <!-- Service 2 -->
                        <div class="cmp-item">
                            <div class="group rounded-2xl overflow-hidden bg-white shadow-sm border border-outline-variant/30 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                <div class="h-48 overflow-hidden relative">
                                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Anesthetic workstation" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC_MQvVMWqA2WzHZCaT40MEuZHXZF_IUxQ0SIi_gXQ7UzrSiMtC735KEtlU5AS0VNjivAyTU_YxthvLqC83-CazK5HfEWuJk4EW_8WTNXVTxzc07SRUj91e_qSd1rJmw6VGSw4DjEUBZRsZKPk_vT80-jBIG2LCcePYwNm3aN3f6QDRwfdg_Zge3cfHUFGd0UKcXnwemIY4RhQiR3-rJtjdHTzaeFO2wLR7FFMqLBn4eIMbPGjjc9tUHF5LuGnsDJpHOGedPhl2CVoP" />
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-lg bg-primary-container/10 flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">vital_signs</span>
                                        </div>
                                        <h4 class="font-headline-md text-headline-md group-hover:text-primary transition-colors">Sistem Life Support</h4>
                                    </div>
                                    <p class="text-on-surface-variant text-sm">Verifikasi kritis untuk ventilator, mesin anestesi, dan unit life support jantung.</p>
                                </div>
                            </div>
                        </div>
                        <!-- Service 3 -->
                        <div class="cmp-item">
                            <div class="group rounded-2xl overflow-hidden bg-white shadow-sm border border-outline-variant/30 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                <div class="h-48 overflow-hidden relative">
                                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Automated clinical laboratory" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDfBzaN7GVPg5R1-N15vIiN7ALsjLuEiE0ciwhNuFrUwfLQQqznUs4D_vCdCJTL9FVqewA1EJG1k0gorTBJLLtdmxDlRkkurIgnIX9b4WqdsXFXvOsYbTYs_xHfQr9_rPet5toxmK-SV_AVjzJSBm-bVxypkZ8pDuIov7B-nn600nIkjK8ff_QkpNDV4YcvN_pZRo16yrmd0IcUyyDS64XiskopusEofGaKcle-Ky00zuP5tAwFAPXtfpPaKfc1PfaLmtTNIc58Extu" />
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-lg bg-primary-container/10 flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">biotech</span>
                                        </div>
                                        <h4 class="font-headline-md text-headline-md group-hover:text-primary transition-colors">Analisis Laboratorium</h4>
                                    </div>
                                    <p class="text-on-surface-variant text-sm">Traceability metrologis untuk analyzer otomatis, pipet, dan spektrofotometer.</p>
                                </div>
                            </div>
                        </div>
                        <!-- Service 4 -->
                        <div class="cmp-item">
                            <div class="group rounded-2xl overflow-hidden bg-white shadow-sm border border-outline-variant/30 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                <div class="h-48 overflow-hidden relative">
                                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Surgical laser device" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDW9kZzAbRGg-YAIHL2H8MRy2IKQSuT0ffZIMZsC8AHNsI1N5JBSnbGy0U4Xm5KQYZmzwWQQM_lV9zEiqbuuFbZGFlH_0UTEJXvb3ieqnLn4xVAHyceQYfjnJmpMabseKnc3ik7D1JF8HOUzSB1gstQdK820_nh4KVkJxVLyRbyAyG8DD1MN_WFqu_YmJbtCAx0hnyAXmwCr2bE4SsBFc-w8F1KEFJe8vHOnJCTaHeP-kCcmCsLDKcNFH3IC8IQnJ23pabmUN4heBOp" />
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-lg bg-primary-container/10 flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">precision_manufacturing</span>
                                        </div>
                                        <h4 class="font-headline-md text-headline-md group-hover:text-primary transition-colors">Instrumen Bedah</h4>
                                    </div>
                                    <p class="text-on-surface-variant text-sm">Pengujian presisi untuk laser bedah, unit elektrokauter, dan asisten robotik.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cmp-dots">
                <span class="cmp-dot active" data-group="0"></span>
                <span class="cmp-dot" data-group="1"></span>
            </div>
        </div>
    </section>

    <!-- Industry Insights (Bento Grid) -->
    <section class="py-24 bg-surface-container-highest">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex items-center gap-4 mb-12">
                <div class="h-px bg-outline-variant flex-grow"></div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface shrink-0 px-4">Berita &amp; Informasi</h2>
                <div class="h-px bg-outline-variant flex-grow"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 h-auto md:h-[600px]">
                <!-- Main Feature -->
                <div class="md:col-span-7 h-full relative group rounded-2xl overflow-hidden shadow-xl">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" data-alt="Senior medical director reviewing data" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBd8xKBdkjsLHWibHkNIx5Nn4N8Z-446sgDnskdWs7Rbio7ON1Zjmf1qg0xtT9v5g48WtqcAkljp642B287Sk0xjGOpqa7Zs1rD89wSum2TB0uMrzJKqt_Vd-gVdSSDHa5dLQGz9ecLgIRGTXFRALl0fEUilDx8phdo6z9fC6Z-_w3K1oDO0uFsG8lIdeohBqvI3FzuJyOJqpaFCkOdLibJR0guo1MSJuWIK7OYzoz96j3ra0ydC_cwaJYEWn2HZqJp83MWZnuigdZ1" />
                    <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/90 via-inverse-surface/40 to-transparent p-12 flex flex-col justify-end">
                        <span class="font-label-md text-secondary-fixed-dim mb-4">ARTIKEL • 2024</span>
                        <h3 class="font-headline-xl text-headline-xl text-white mb-6">Kalibrasi Alat Kesehatan: Panduan Lengkap untuk Fasilitas Kesehatan</h3>
                        <a href="#" class="text-white flex items-center gap-2 font-label-md hover:translate-x-2 transition-transform w-fit">Baca Selengkapnya <span class="material-symbols-outlined">north_east</span></a>
                    </div>
                </div>
                <!-- Side Grid -->
                <div class="md:col-span-5 grid grid-rows-2 gap-6 h-full">
                    <div class="bg-primary p-10 rounded-2xl text-on-primary flex flex-col justify-between group cursor-pointer hover:shadow-2xl transition-all border border-primary-container">
                        <div>
                            <span class="material-symbols-outlined text-4xl mb-4 text-secondary-container">policy</span>
                            <h4 class="font-headline-md text-headline-md mb-4">Regulasi Terbaru: Pedoman Kemenkes 2024</h4>
                            <p class="opacity-80 line-clamp-2">Bagaimana mandat baru untuk alat terapi mempengaruhi penyedia layanan kesehatan di Indonesia.</p>
                        </div>
                        <span class="font-label-md mt-6 group-hover:translate-x-2 transition-transform flex items-center gap-2">Baca Selengkapnya <span class="material-symbols-outlined">arrow_right_alt</span></span>
                    </div>
                    <div class="glass-card p-10 rounded-2xl flex flex-col justify-between group cursor-pointer hover:bg-surface transition-all">
                        <div>
                            <span class="material-symbols-outlined text-4xl mb-4 text-primary">microwave</span>
                            <h4 class="font-headline-md text-headline-md mb-4">Studi Kasus: Efisiensi Kalibrasi di Fasilitas Kesehatan</h4>
                            <p class="text-on-surface-variant line-clamp-2">Analisis mendalam implementasi sistem manajemen kalibrasi terintegrasi kami.</p>
                        </div>
                        <span class="font-label-md mt-6 text-primary group-hover:translate-x-2 transition-transform flex items-center gap-2">Lihat Metrics <span class="material-symbols-outlined">arrow_right_alt</span></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 relative overflow-hidden bg-white">
        <div class="absolute top-0 right-0 w-1/3 h-full emerald-gradient clip-path-slant opacity-10"></div>
        <div class="max-w-7xl mx-auto px-8 relative z-10 flex flex-col md:flex-row items-center gap-16">
            <div class="flex-grow">
                <h2 class="font-headline-xl text-headline-xl mb-6">Tingkatkan Keandalan <span class="text-primary">Fasilitas Anda</span></h2>
                <p class="text-body-lg text-on-surface-variant max-w-xl mb-10">Bekerja sama dengan ECM untuk audit teknis dan siklus kalibrasi yang menjamin ketersediaan alat dan ketelitian maksimal.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="#contact" class="bg-primary text-on-primary px-10 py-5 rounded-xl font-headline-md text-lg shadow-xl shadow-primary/20 hover:scale-105 transition-all">Konsultasi Sekarang</a>
                    <a href="#services" class="bg-white border-2 border-primary text-primary px-10 py-5 rounded-xl font-headline-md text-lg hover:bg-surface-container transition-all">Lihat Katalog Layanan</a>
                </div>
            </div>
            <div class="w-full md:w-1/3 glass-card p-1 rounded-2xl rotate-3 shadow-2xl">
                <img class="rounded-xl w-full" data-alt="Premium calibration certificate template" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDDfRjdC6ppIdw5jdSCd8Lce1igf3dUFJWbP2IRf59vbWKvWzNFDTtGmFnSkQvOl7ye99nQs09SwAR7H0NIQkdJX3OQhv6ljvXpOovVPwttC6cX36KVgPzSYaMgn43VvPYSXla4rxkMls1NKwyTqDMxVFpIaIhyEYXJqkc292X8bgxQDmBjWZzY4FyC1XN2TeYMAkW0P3AB94-Q2XJEvbMvq2uNE9Y-HnsJohg5DZHJQRTc3rDODA7VcwOMjCsMQLnTaWDyG18BMvHk" />
            </div>
        </div>
    </section>

    <!-- Our Trusted Clients Section -->
    <section class="py-24 bg-surface-container-low">
        <div class="max-w-7xl mx-auto px-8">
            <div class="text-center mb-12">
                <span class="font-label-sm text-primary tracking-[0.25em] uppercase mb-2 block">Daftar Klien Kami</span>
                <h2 class="font-headline-md text-headline-md text-on-surface">Dipercaya oleh Institusi Terkemuka</h2>
            </div>
            <div class="client-slid">
                <div class="cl-track">
                    <div class="cl-item"><div class="cl-card"><span class="material-symbols-outlined text-4xl text-primary/40 mb-2">apartment</span><span class="font-label-md text-on-surface-variant text-center">National Hospital</span></div></div>
                    <div class="cl-item"><div class="cl-card"><span class="material-symbols-outlined text-4xl text-primary/40 mb-2">science</span><span class="font-label-md text-on-surface-variant text-center">BioMed Research Lab</span></div></div>
                    <div class="cl-item"><div class="cl-card"><span class="material-symbols-outlined text-4xl text-primary/40 mb-2">medical_services</span><span class="font-label-md text-on-surface-variant text-center">St. Mary's Medical</span></div></div>
                    <div class="cl-item"><div class="cl-card"><span class="material-symbols-outlined text-4xl text-primary/40 mb-2">public</span><span class="font-label-md text-on-surface-variant text-center">Global Health Institute</span></div></div>
                    <div class="cl-item"><div class="cl-card"><span class="material-symbols-outlined text-4xl text-primary/40 mb-2">biotech</span><span class="font-label-md text-on-surface-variant text-center">Apex Diagnostics</span></div></div>
                    <div class="cl-item"><div class="cl-card"><span class="material-symbols-outlined text-4xl text-primary/40 mb-2">local_hospital</span><span class="font-label-md text-on-surface-variant text-center">Mayo Regional Clinic</span></div></div>
                    <div class="cl-item"><div class="cl-card"><span class="material-symbols-outlined text-4xl text-primary/40 mb-2">biotech</span><span class="font-label-md text-on-surface-variant text-center">Siloam Hospitals</span></div></div>
                    <div class="cl-item"><div class="cl-card"><span class="material-symbols-outlined text-4xl text-primary/40 mb-2">science</span><span class="font-label-md text-on-surface-variant text-center">Pondok Indah Group</span></div></div>
                    <div class="cl-item"><div class="cl-card"><span class="material-symbols-outlined text-4xl text-primary/40 mb-2">apartment</span><span class="font-label-md text-on-surface-variant text-center">RS Cipto</span></div></div>
                    <div class="cl-item"><div class="cl-card"><span class="material-symbols-outlined text-4xl text-primary/40 mb-2">health_and_safety</span><span class="font-label-md text-on-surface-variant text-center">Medistra Hospital</span></div></div>
                </div>
                <button class="cl-btn cl-prev" aria-label="Prev"><span class="material-symbols-outlined text-on-surface text-[20px]">chevron_left</span></button>
                <button class="cl-btn cl-next" aria-label="Next"><span class="material-symbols-outlined text-on-surface text-[20px]">chevron_right</span></button>
                <div class="cl-dots">
                    <span class="cl-dot active" data-group="0"></span>
                    <span class="cl-dot" data-group="1"></span>
                    <span class="cl-dot" data-group="2"></span>
                </div>
            </div>
        </div>
    </section>
@endsection
