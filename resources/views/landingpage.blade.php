@extends('layouts.app')

@section('title', 'PERSIS PERS | Penerbitan & Percetakan')

@section('content')
    <!-- Hero Slider Section (Seamless, Adaptive Full-Width Banner with Zero Excess Gap) -->
    <section class="relative bg-brand-950 bg-[#032c21] text-white overflow-hidden select-none">
        <!-- Slider Container (Adaptive Height Matching Slide Content & Banner Aspect Ratio) -->
        <div id="hero-slider" class="relative w-full overflow-hidden">
            
            @foreach($slides as $index => $slide)
                @php
                    $isClean = ($slide['type'] ?? 'standard') === 'clean' || (empty($slide['title']) && empty($slide['desc']));
                    $fitMode = $slide['fit'] ?? ($isClean ? 'contain' : 'cover');
                    $hasButtons = !empty(trim($slide['btn1_text'] ?? '')) || !empty(trim($slide['btn2_text'] ?? ''));
                    $slideImg = $slide['image'] ?? 'https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=1600&auto=format&fit=crop';
                    if (!empty($slideImg) && !str_starts_with($slideImg, 'http') && !str_starts_with($slideImg, '//')) {
                        $slideImg = asset(ltrim($slideImg, '/'));
                    }
                @endphp
                <div class="slide relative w-full transition-opacity duration-500 ease-in-out {{ $index === 0 ? 'opacity-100 z-10 block' : 'opacity-0 z-0 hidden' }}" data-index="{{ $index }}">
                    
                    @if($isClean && $fitMode === 'contain')
                        <!-- Clean Banner Mode (No-Crop): Natural Aspect Height with Zero Top/Bottom Gap -->
                        <div class="relative w-full bg-[#032c21]">
                            <img 
                                src="{{ $slideImg }}" 
                                alt="Banner Slide {{ $index + 1 }}" 
                                class="w-full h-auto block object-contain object-center"
                            />
                        </div>

                        @if($hasButtons)
                            <!-- Compact CTA Strip Right Under Banner -->
                            <div class="bg-[#032c21] border-t border-white/10 py-2.5 sm:py-3">
                                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center gap-2.5 sm:gap-3 flex-wrap">
                                    @if(!empty(trim($slide['btn1_text'] ?? '')))
                                        <a href="{{ $slide['btn1_url'] ?? '#layanan' }}" class="bg-lime-500 hover:bg-lime-600 text-brand-950 font-extrabold px-4 sm:px-5 py-2 rounded-sm text-xs tracking-wider uppercase transition flex items-center gap-1.5 shadow-md">
                                            <span>{{ $slide['btn1_text'] }}</span>
                                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </a>
                                    @endif
                                    @if(!empty(trim($slide['btn2_text'] ?? '')))
                                        <a href="{{ $slide['btn2_url'] ?? '/kontak' }}" class="bg-black/60 hover:bg-black/80 text-white font-bold px-4 sm:px-5 py-2 rounded-sm border border-white/30 text-xs tracking-wider uppercase transition flex items-center gap-1.5 shadow-md">
                                            <span>{{ $slide['btn2_text'] }}</span>
                                            <i class="fa-brands fa-whatsapp text-xs text-lime-400"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @elseif($isClean)
                        <!-- Clean Banner Mode (Cover): Proportional Widescreen Banner -->
                        <div class="relative w-full aspect-[21/9] min-h-[220px] max-h-[520px] overflow-hidden">
                            <img 
                                src="{{ $slideImg }}" 
                                alt="Banner Slide {{ $index + 1 }}" 
                                class="w-full h-full object-cover object-center"
                            />
                            @if($hasButtons)
                                <div class="absolute inset-0 z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full h-full flex flex-col justify-end pb-4 sm:pb-6 pointer-events-none">
                                    <div class="flex items-center gap-2.5 sm:gap-3 pointer-events-auto flex-wrap">
                                        @if(!empty(trim($slide['btn1_text'] ?? '')))
                                            <a href="{{ $slide['btn1_url'] ?? '#layanan' }}" class="bg-lime-500 hover:bg-lime-600 text-brand-950 font-extrabold px-4 sm:px-5 py-2 rounded-sm text-xs tracking-wider uppercase transition flex items-center gap-1.5 shadow-xl">
                                                <span>{{ $slide['btn1_text'] }}</span>
                                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                            </a>
                                        @endif
                                        @if(!empty(trim($slide['btn2_text'] ?? '')))
                                            <a href="{{ $slide['btn2_url'] ?? '/kontak' }}" class="bg-black/70 hover:bg-black/90 text-white font-bold px-4 sm:px-5 py-2 rounded-sm border border-white/40 text-xs tracking-wider uppercase transition flex items-center gap-1.5 backdrop-blur-md shadow-xl">
                                                <span>{{ $slide['btn2_text'] }}</span>
                                                <i class="fa-brands fa-whatsapp text-xs text-lime-400"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <!-- Text Content Mode: Proportional Hero Height -->
                        <div class="relative w-full min-h-[340px] sm:min-h-[420px] lg:h-[480px] xl:h-[520px] flex items-center overflow-hidden">
                            @if($fitMode === 'contain')
                                <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none bg-[#032c21]">
                                    <img 
                                        src="{{ $slideImg }}" 
                                        alt="" 
                                        class="w-full h-full object-cover blur-2xl opacity-40 scale-110"
                                        aria-hidden="true"
                                    />
                                </div>
                                <div class="absolute inset-0 z-1 w-full h-full flex items-center justify-center">
                                    <img 
                                        src="{{ $slideImg }}" 
                                        alt="Banner Slide {{ $index + 1 }}" 
                                        class="w-full h-full object-contain object-center"
                                    />
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/35 lg:via-black/20 to-transparent pointer-events-none z-10"></div>
                            @else
                                <div class="absolute inset-0 z-0 w-full h-full">
                                    <img 
                                        src="{{ $slideImg }}" 
                                        alt="Banner Slide {{ $index + 1 }}" 
                                        class="w-full h-full object-cover object-center"
                                    />
                                    <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/35 lg:via-black/20 to-transparent pointer-events-none"></div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>
                                </div>
                            @endif

                            @if(!empty($slide['title']) && trim($slide['title']) !== '')
                                <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-8 sm:py-12">
                                    <div class="max-w-lg lg:max-w-xl">
                                        <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-white leading-tight tracking-tight mb-2.5 sm:mb-3 [text-shadow:_0_2px_12px_rgba(0,0,0,0.7)]">
                                            {!! nl2br(e($slide['title'])) !!}<br>
                                            @if(!empty($slide['highlight']))
                                                <span class="text-lime-400 font-black">{{ $slide['highlight'] }}</span>
                                            @endif
                                        </h2>
                                        
                                        @if(!empty($slide['desc']))
                                            <p class="text-xs sm:text-sm text-slate-100/95 leading-relaxed mb-5 sm:mb-6 max-w-md [text-shadow:_0_1px_8px_rgba(0,0,0,0.7)]">
                                                {{ $slide['desc'] }}
                                            </p>
                                        @endif

                                        <div class="flex items-center gap-3 flex-wrap">
                                            @if(!empty($slide['btn1_text']))
                                                <a href="{{ $slide['btn1_url'] ?? '#layanan' }}" class="bg-lime-500 hover:bg-lime-600 text-brand-950 font-extrabold px-4 sm:px-5 py-2 sm:py-2.5 rounded-sm text-xs tracking-wider uppercase transition flex items-center gap-1.5 shadow-lg transform hover:-translate-y-0.5">
                                                    <span>{{ $slide['btn1_text'] }}</span>
                                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                                </a>
                                            @endif
                                            @if(!empty($slide['btn2_text']))
                                                <a href="{{ $slide['btn2_url'] ?? '/katalog' }}" class="bg-black/30 hover:bg-black/50 text-white font-bold px-4 sm:px-5 py-2 sm:py-2.5 rounded-sm border border-white/40 text-xs tracking-wider uppercase transition flex items-center gap-1.5 backdrop-blur-xs shadow-lg transform hover:-translate-y-0.5">
                                                    <span>{{ $slide['btn2_text'] }}</span>
                                                    <i class="fa-solid fa-book-open text-[10px]"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach

            @if(count($slides) > 1)
                <!-- Left & Right Arrow Navigation -->
                <button id="slider-prev" aria-label="Slide Sebelumnya" class="hidden sm:flex absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 z-30 w-9 h-9 rounded-full bg-black/60 hover:bg-black/90 text-white items-center justify-center transition border border-white/20 shadow-md cursor-pointer">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>

                <button id="slider-next" aria-label="Slide Selanjutnya" class="hidden sm:flex absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 z-30 w-9 h-9 rounded-full bg-black/60 hover:bg-black/90 text-white items-center justify-center transition border border-white/20 shadow-md cursor-pointer">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>

                <!-- Slide Dots Indicators (Clean Position at Bottom Right to Avoid CTA Overlap) -->
                <div class="absolute bottom-3 right-4 sm:right-6 lg:right-8 z-30 flex items-center gap-2">
                    @foreach($slides as $index => $slide)
                        <button class="dot-indicator {{ $index === 0 ? 'w-6 bg-lime-400' : 'w-2 bg-white/40 hover:bg-white/70' }} h-2 rounded-full transition-all duration-300 cursor-pointer" data-slide="{{ $index }}" aria-label="Slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

    <!-- Section: Layanan Kami (Tampilkan Semua Menu dengan Warna Khas Tiap Kartu - Flat & Solid) -->
    <section id="layanan" class="py-10 sm:py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-7 sm:mb-10">
                <span class="text-brand-800 font-bold text-[10px] sm:text-[11px] uppercase tracking-widest block mb-1">{{ $settings['home_services_badge'] ?? 'LAYANAN KAMI' }}</span>
                <h3 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-slate-900 leading-tight">{{ $settings['home_services_title'] ?? 'Solusi Lengkap Untuk Kebutuhan Anda' }}</h3>
                <div class="w-10 h-1 bg-emerald-700 mx-auto mt-2 rounded-full"></div>
            </div>

            @php
                // Palet warna solid flat untuk masing-masing kartu menu layanan
                $serviceColorThemes = [
                    [
                        // Menu 1: Emerald / Hijau Tua (Penerbitan Buku)
                        'top_accent'  => 'bg-emerald-600',
                        'icon_bg'     => 'bg-emerald-50 text-emerald-700 group-hover:bg-emerald-700 group-hover:text-white',
                        'card_hover'  => 'hover:border-emerald-600',
                        'title_hover' => 'group-hover:text-emerald-800',
                        'link'        => 'text-emerald-700 hover:text-emerald-950',
                    ],
                    [
                        // Menu 2: Biru Royal (Konversi KTI)
                        'top_accent'  => 'bg-blue-600',
                        'icon_bg'     => 'bg-blue-50 text-blue-700 group-hover:bg-blue-700 group-hover:text-white',
                        'card_hover'  => 'hover:border-blue-600',
                        'title_hover' => 'group-hover:text-blue-800',
                        'link'        => 'text-blue-700 hover:text-blue-950',
                    ],
                    [
                        // Menu 3: Indigo / Ungu Elegan (Pengurusan ISBN)
                        'top_accent'  => 'bg-indigo-600',
                        'icon_bg'     => 'bg-indigo-50 text-indigo-700 group-hover:bg-indigo-700 group-hover:text-white',
                        'card_hover'  => 'hover:border-indigo-600',
                        'title_hover' => 'group-hover:text-indigo-800',
                        'link'        => 'text-indigo-700 hover:text-indigo-950',
                    ],
                    [
                        // Menu 4: Amber / Oranye Hangat (Cetak Custom)
                        'top_accent'  => 'bg-amber-600',
                        'icon_bg'     => 'bg-amber-50 text-amber-700 group-hover:bg-amber-700 group-hover:text-white',
                        'card_hover'  => 'hover:border-amber-600',
                        'title_hover' => 'group-hover:text-amber-800',
                        'link'        => 'text-amber-700 hover:text-amber-950',
                    ],
                    [
                        // Menu 5: Rose / Merah Bata
                        'top_accent'  => 'bg-rose-600',
                        'icon_bg'     => 'bg-rose-50 text-rose-700 group-hover:bg-rose-700 group-hover:text-white',
                        'card_hover'  => 'hover:border-rose-600',
                        'title_hover' => 'group-hover:text-rose-800',
                        'link'        => 'text-rose-700 hover:text-rose-950',
                    ],
                    [
                        // Menu 6: Teal / Tosca
                        'top_accent'  => 'bg-teal-600',
                        'icon_bg'     => 'bg-teal-50 text-teal-700 group-hover:bg-teal-700 group-hover:text-white',
                        'card_hover'  => 'hover:border-teal-600',
                        'title_hover' => 'group-hover:text-teal-800',
                        'link'        => 'text-teal-700 hover:text-teal-950',
                    ],
                ];

                // Gabungkan $services dari database dengan Buku Digital & Tanya Jawab Agama
                $mergedServices = collect($services);

                $hasEbookSrv = $mergedServices->contains(function($srv) {
                    $t = strtolower(is_object($srv) ? $srv->title : ($srv['title'] ?? ''));
                    $s = strtolower(is_object($srv) ? ($srv->slug ?? '') : ($srv['slug'] ?? ''));
                    return str_contains($t, 'e-book') || str_contains($t, 'buku digital') || str_contains($s, 'e-book') || str_contains($s, 'buku-digital');
                });
                if (!$hasEbookSrv) {
                    $mergedServices->push([
                        'icon'       => 'fa-solid fa-book-bookmark',
                        'title'      => 'Buku Digital',
                        'short_desc' => 'Akses dan baca koleksi buku digital dakwah serta publikasi ilmiah resmi PERSIS PERS secara praktis langsung dari perangkat Anda.',
                        'slug'       => 'buku-digital',
                        'link'       => route('katalog.digital'),
                    ]);
                }

                $hasForumSrv = $mergedServices->contains(function($srv) {
                    $t = strtolower(is_object($srv) ? $srv->title : ($srv['title'] ?? ''));
                    return str_contains($t, 'tanya jawab');
                });
                if (!$hasForumSrv) {
                    $mergedServices->push([
                        'icon'       => 'fa-solid fa-scale-balanced',
                        'title'      => 'Tanya Jawab Agama',
                        'short_desc' => 'Layanan konsultasi dan forum tanya jawab hukum syariat, fikih ibadah, dan muamalah bersama dewan asatidz terpercaya.',
                        'slug'       => 'forum-tanya-jawab',
                        'link'       => route('forum.index'),
                    ]);
                }

                $srvCount = $mergedServices->count();
                if ($srvCount <= 3) {
                    $gridClass = 'grid-cols-1 sm:grid-cols-2 md:grid-cols-3';
                } elseif ($srvCount === 4) {
                    $gridClass = 'grid-cols-2 sm:grid-cols-2 md:grid-cols-4';
                } elseif ($srvCount === 5) {
                    $gridClass = 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-5';
                } else {
                    $gridClass = 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-6';
                }
            @endphp

            <!-- Dynamic Services Cards: Menampilkan Semua Menu dalam Grid Terbuka -->
            <div class="grid {{ $gridClass }} gap-3 sm:gap-4">
                @foreach($mergedServices as $idx => $srv)
                    @php
                        $srvTitle = is_object($srv) ? $srv->title : ($srv['title'] ?? 'Layanan');
                        $srvIcon = is_object($srv) ? $srv->icon : ($srv['icon'] ?? 'fa-solid fa-circle-check');
                        $srvDesc = is_object($srv) ? $srv->short_desc : ($srv['desc'] ?? ($srv['short_desc'] ?? ''));
                        $srvSlug = is_object($srv) ? $srv->slug : ($srv['slug'] ?? null);

                        $isEbook = str_contains(strtolower($srvSlug ?? ''), 'e-book') || 
                                   str_contains(strtolower($srvSlug ?? ''), 'buku-digital') || 
                                   str_contains(strtolower($srvTitle), 'e-book') || 
                                   str_contains(strtolower($srvTitle), 'buku digital');

                        $isForum = str_contains(strtolower($srvSlug ?? ''), 'forum') ||
                                   str_contains(strtolower($srvTitle), 'tanya jawab');

                        $srvUrl = $isEbook 
                            ? route('katalog.digital') 
                            : ($isForum ? route('forum.index') : ($srvSlug ? route('layanan.show', $srvSlug) : ($srv['link'] ?? route('kontak'))));

                        $theme = $serviceColorThemes[$idx % count($serviceColorThemes)];
                    @endphp
                    <div class="bg-white p-4 sm:p-5 rounded-sm border border-slate-200 {{ $theme['card_hover'] }} hover:shadow-md transition-all duration-200 flex flex-col justify-between shadow-2xs group relative overflow-hidden">
                        <!-- Top Accent Line (Solid Color) -->
                        <div class="absolute top-0 left-0 right-0 h-1 {{ $theme['top_accent'] }} opacity-90 group-hover:opacity-100 transition-opacity"></div>

                        <div>
                            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xs {{ $theme['icon_bg'] }} flex items-center justify-center text-base sm:text-lg mb-3 transition-colors duration-200 shadow-2xs">
                                <i class="{{ $srvIcon }}"></i>
                            </div>
                            <h4 class="font-bold text-xs sm:text-sm text-slate-900 mb-1.5 leading-snug {{ $theme['title_hover'] }} transition-colors">
                                <a href="{{ $srvUrl }}" class="hover:underline">{{ $srvTitle }}</a>
                            </h4>
                            <p class="text-[10px] sm:text-[11px] text-slate-500 leading-relaxed mb-3 sm:mb-4 line-clamp-3 sm:line-clamp-none">
                                {{ $srvDesc }}
                            </p>
                        </div>
                        <a href="{{ $srvUrl }}" class="text-[10px] sm:text-[11px] font-bold {{ $theme['link'] }} inline-flex items-center gap-1 mt-auto pt-2.5 border-t border-slate-100">
                            <span>Selengkapnya</span>
                            <i class="fa-solid fa-arrow-right text-[8px] sm:text-[9px] group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section 3 Kolom: Tentang Kami, Proses Kami, Produk Terbaru dari Katalog -->
    <section class="py-10 sm:py-12 bg-slate-50 border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">
                
                <!-- Kolom 1: Forum Tanya Jawab Hukum Agama -->
                <div id="forum-tanya-jawab" class="lg:col-span-4 bg-white p-4 sm:p-5 rounded-sm border border-slate-200 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-brand-800 font-bold text-[9.5px] sm:text-[10px] uppercase tracking-widest block">
                                {{ $settings['home_forum_badge'] ?? 'FORUM TANYA JAWAB' }}
                            </span>
                            <span class="text-[9px] text-emerald-800 font-mono font-bold bg-emerald-50 px-1.5 py-0.5 rounded-xs border border-emerald-200">Terbuka untuk Umum</span>
                        </div>
                        <h4 class="font-extrabold text-sm sm:text-base text-slate-900 mb-2 sm:mb-2.5">
                            {{ $settings['home_forum_title'] ?? 'Forum Tanya Jawab Bersama Ust. Gianjar Nugraha, M.Sy.' }}
                        </h4>
                        
                        <div class="text-[11px] sm:text-xs text-slate-600 leading-relaxed mb-3.5 space-y-2">
                            <p>
                                Tanya Jawab seputar permasalahan Fiqih, Ibadah, Muamalah, serta Problematika Hukum keagamaan kontemporer, merupakan rubrik edukasi keislaman dari Persis Pers yang membahas berbagai persoalan hukum Islam dalam kehidupan sehari-hari berdasarkan Al-Qur’an dan Sunnah. Melalui rubrik ini, pembaca dapat memperoleh pemahaman dan jawaban atas berbagai pertanyaan keagamaan secara jelas, ilmiah, dan mudah dipahami.
                            </p>
                            <p class="p-2 sm:p-2.5 bg-emerald-50/80 rounded-xs border-l-2 border-emerald-600 text-slate-700 font-medium">
                                Rubrik ini menghadirkan <strong class="text-emerald-950 font-bold">Ust. Gianjar Nugraha, M.Sy.</strong> sebagai narasumber untuk memberikan penjelasan dan wawasan keislaman guna membantu umat memahami serta mengamalkan ajaran Islam sesuai tuntunan syariat.
                            </p>
                        </div>
                    </div>

                    @php
                        $defaultForumUrl = route('forum.index');
                        $forumBtnUrl = $settings['home_forum_btn_url'] ?? $defaultForumUrl;
                    @endphp

                    <div class="pt-2 flex items-center justify-between gap-2 border-t border-slate-100">
                        <a href="{{ $forumBtnUrl }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-4 py-2 bg-[#006830] hover:bg-[#032c21] text-white rounded-sm text-xs font-bold transition shadow-2xs">
                            <i class="fa-solid fa-comments text-[11px]"></i>
                            <span>{{ $settings['home_forum_btn_text'] ?? 'Tanya Sekarang' }}</span>
                            <i class="fa-solid fa-arrow-right text-[9px]"></i>
                        </a>
                        <a href="{{ route('forum.index') }}" class="text-[11px] font-semibold text-slate-500 hover:text-emerald-800 transition inline-flex items-center gap-1">
                            <span>Buka Forum &rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom 2: Cara Pemesanan & Alur Transaksi Buku (Balanced & Clean) -->
                <div class="lg:col-span-4 bg-white p-4 sm:p-5 rounded-sm border border-slate-200 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-brand-800 font-bold text-[9.5px] sm:text-[10px] uppercase tracking-widest block">CARA PEMESANAN</span>
                            <span class="text-[9px] text-emerald-800 font-mono font-bold bg-emerald-50 px-1.5 py-0.5 rounded-xs border border-emerald-200">6 Langkah Mudah</span>
                        </div>
                        <h4 class="font-extrabold text-sm sm:text-base text-slate-900 mb-2.5 sm:mb-3">
                            Alur Pemesanan &amp; Transaksi Buku
                        </h4>
                        
                        <!-- 6 Steps (Clean 2 Rows x 3 Cols Grid, Balanced Proportions) -->
                        <div class="grid grid-cols-3 gap-2 sm:gap-2.5 mb-3 sm:mb-4">
                            
                            <!-- 1. Pilih Buku -->
                            <div class="p-2 sm:p-2.5 rounded-xs bg-slate-50 border border-slate-200/80 hover:border-emerald-500 hover:bg-emerald-50/50 transition flex flex-col items-center text-center group shadow-2xs">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xs bg-[#006830] text-white flex items-center justify-center text-xs mb-1 shadow-2xs group-hover:scale-105 transition">
                                    <i class="fa-solid fa-book-open text-lime-300"></i>
                                </div>
                                <span class="text-[10px] sm:text-[11px] font-bold text-slate-900 leading-tight">1. Pilih Buku</span>
                                <span class="text-[8px] sm:text-[9px] text-slate-500 leading-none mt-0.5">Lihat Katalog</span>
                            </div>

                            <!-- 2. Keranjang -->
                            <div class="p-2 sm:p-2.5 rounded-xs bg-slate-50 border border-slate-200/80 hover:border-emerald-500 hover:bg-emerald-50/50 transition flex flex-col items-center text-center group shadow-2xs">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xs bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs mb-1 group-hover:bg-emerald-700 group-hover:text-white transition">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </div>
                                <span class="text-[10px] sm:text-[11px] font-bold text-slate-900 leading-tight">2. Keranjang</span>
                                <span class="text-[8px] sm:text-[9px] text-slate-500 leading-none mt-0.5">Atur Jumlah</span>
                            </div>

                            <!-- 3. Checkout -->
                            <div class="p-2 sm:p-2.5 rounded-xs bg-slate-50 border border-slate-200/80 hover:border-emerald-500 hover:bg-emerald-50/50 transition flex flex-col items-center text-center group shadow-2xs">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xs bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs mb-1 group-hover:bg-emerald-700 group-hover:text-white transition">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </div>
                                <span class="text-[10px] sm:text-[11px] font-bold text-slate-900 leading-tight">3. Checkout</span>
                                <span class="text-[8px] sm:text-[9px] text-slate-500 leading-none mt-0.5">Isi Alamat</span>
                            </div>

                            <!-- 4. Bayar QRIS -->
                            <div class="p-2 sm:p-2.5 rounded-xs bg-slate-50 border border-slate-200/80 hover:border-emerald-500 hover:bg-emerald-50/50 transition flex flex-col items-center text-center group shadow-2xs">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xs bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs mb-1 group-hover:bg-emerald-700 group-hover:text-white transition">
                                    <i class="fa-solid fa-qrcode"></i>
                                </div>
                                <span class="text-[10px] sm:text-[11px] font-bold text-slate-900 leading-tight">4. Bayar</span>
                                <span class="text-[8px] sm:text-[9px] text-slate-500 leading-none mt-0.5">QRIS Instan</span>
                            </div>

                            <!-- 5. Packing -->
                            <div class="p-2 sm:p-2.5 rounded-xs bg-slate-50 border border-slate-200/80 hover:border-emerald-500 hover:bg-emerald-50/50 transition flex flex-col items-center text-center group shadow-2xs">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xs bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs mb-1 group-hover:bg-emerald-700 group-hover:text-white transition">
                                    <i class="fa-solid fa-box-archive"></i>
                                </div>
                                <span class="text-[10px] sm:text-[11px] font-bold text-slate-900 leading-tight">5. Packing</span>
                                <span class="text-[8px] sm:text-[9px] text-slate-500 leading-none mt-0.5">Kemas Rapi</span>
                            </div>

                            <!-- 6. Kirim -->
                            <div class="p-2 sm:p-2.5 rounded-xs bg-slate-50 border border-slate-200/80 hover:border-emerald-500 hover:bg-emerald-50/50 transition flex flex-col items-center text-center group shadow-2xs">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xs bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs mb-1 group-hover:bg-emerald-700 group-hover:text-white transition">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </div>
                                <span class="text-[10px] sm:text-[11px] font-bold text-slate-900 leading-tight">6. Kirim</span>
                                <span class="text-[8px] sm:text-[9px] text-slate-500 leading-none mt-0.5">Resi Terlacak</span>
                            </div>

                        </div>
                    </div>

                    <!-- Bottom Action & Info (Symmetrical with Kolom 1 & 3) -->
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="text-[10.5px] text-slate-500 leading-tight">
                            Pesan buku praktis &amp; bayar via QRIS.
                        </span>
                        <a href="{{ route('katalog') }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-[#006830] hover:bg-[#032c21] text-white rounded-xs text-[11px] font-bold transition shrink-0 shadow-2xs">
                            <span>Pesan Buku</span>
                            <i class="fa-solid fa-cart-shopping text-[9px] text-lime-300"></i>
                        </a>
                    </div>
                </div>

                <!-- Kolom 3: Katalog Buku Terbaru -->
                <div id="katalog" class="lg:col-span-4 bg-white p-4 sm:p-5 rounded-sm border border-slate-200 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-brand-800 font-bold text-[9.5px] sm:text-[10px] uppercase tracking-widest block">PRODUK TERBARU</span>
                            <span class="text-[9px] text-emerald-700 font-mono font-bold bg-emerald-50 px-1.5 py-0.5 rounded-xs border border-emerald-200">Koleksi Terkini</span>
                        </div>
                        <h4 class="font-extrabold text-sm sm:text-base text-slate-900 mb-2.5 sm:mb-3">Katalog Buku Terbaru</h4>
                        
                        <div class="grid grid-cols-4 gap-2 mb-3">
                            @forelse($featuredBooks as $fb)
                                <a href="{{ route('katalog') }}" class="group aspect-[3/4.15] bg-slate-900 rounded-xs overflow-hidden shadow-2xs border border-slate-300/80 relative block hover:-translate-y-1 hover:shadow-md transition-all duration-300" title="{{ $fb->title }}">
                                    @if($fb->cover_image && (file_exists(public_path('storage/' . $fb->cover_image)) || file_exists(public_path('images/' . $fb->cover_image))))
                                        <img src="{{ file_exists(public_path('storage/' . $fb->cover_image)) ? asset('storage/' . $fb->cover_image) : asset('images/' . $fb->cover_image) }}" alt="{{ $fb->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                                    @else
                                        <div class="w-full h-full bg-[#032c21] p-1 sm:p-1.5 flex flex-col justify-between text-white select-none border-l-2 border-emerald-500/40">
                                            <span class="text-[6px] text-emerald-300 font-bold truncate">PERSIS</span>
                                            <span class="font-black line-clamp-3 leading-tight text-[6px] sm:text-[6.5px] text-slate-100">{{ $fb->title }}</span>
                                            <span class="text-[5px] sm:text-[5.5px] text-slate-400 truncate">{{ $fb->author }}</span>
                                        </div>
                                    @endif
                                    
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex flex-col justify-end p-1 select-none">
                                        <span class="text-[6px] font-mono font-bold text-lime-300 truncate">{{ $fb->price ? 'Rp '.number_format((float)preg_replace('/[^0-9]/', '', $fb->price), 0, ',', '.') : 'Lihat Buku' }}</span>
                                    </div>
                                </a>
                            @empty
                                <div class="col-span-4 py-4 text-center text-slate-400 text-xs">
                                    Belum ada buku terbit.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <a href="{{ route('katalog') }}" class="text-[11px] font-bold text-emerald-800 hover:text-emerald-950 inline-flex items-center gap-1 mt-2 group">
                        <span>Buka Katalog Lengkap</span>
                        <i class="fa-solid fa-arrow-right text-[9px] group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Banner Promo / Informasi Slider (Di Atas Kabar Literasi / Berita) -->
    @if(($promoActive ?? true) && isset($promoSlides) && count($promoSlides) > 0)
    <section class="py-6 sm:py-8 bg-white border-t border-slate-200/70 select-none">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="promo-slider" class="relative w-full rounded-sm overflow-hidden border border-slate-200 shadow-xs group bg-[#032c21]">
                @foreach($promoSlides as $pIdx => $pSlide)
                    @php
                        $pFitMode = $pSlide['fit'] ?? 'contain';
                        $pHasText = !empty(trim($pSlide['title'] ?? '')) || !empty(trim($pSlide['subtitle'] ?? ''));
                        $pSlideImg = $pSlide['image'] ?? 'https://images.unsplash.com/photo-1457369804613-52c61a468e7d?q=80&w=1600&auto=format&fit=crop';
                        if (!empty($pSlideImg) && !str_starts_with($pSlideImg, 'http') && !str_starts_with($pSlideImg, '//')) {
                            $pSlideImg = asset(ltrim($pSlideImg, '/'));
                        }
                    @endphp
                    <div class="promo-slide relative w-full transition-opacity duration-500 ease-in-out {{ $pIdx === 0 ? 'opacity-100 z-10 block' : 'opacity-0 z-0 hidden' }}" data-pindex="{{ $pIdx }}">
                        @if(!empty($pSlide['url']))
                            <a href="{{ $pSlide['url'] }}" class="block w-full relative group">
                        @else
                            <div class="block w-full relative">
                        @endif

                            @if($pFitMode === 'contain' && !$pHasText)
                                <!-- 100% Complete Image (No-Crop & Zero Gap) -->
                                <img 
                                    src="{{ $pSlideImg }}" 
                                    alt="{{ $pSlide['title'] ?? 'Banner Promo PERSIS PERS' }}" 
                                    class="w-full h-auto block object-contain object-center group-hover:scale-[1.01] transition-transform duration-500" 
                                    loading="lazy"
                                />
                            @else
                                <div class="relative w-full aspect-[16/8] sm:aspect-[16/6] md:aspect-[21/8] overflow-hidden">
                                    @if($pFitMode === 'cover')
                                        <img 
                                            src="{{ $pSlideImg }}" 
                                            alt="{{ $pSlide['title'] ?? 'Banner Promo PERSIS PERS' }}" 
                                            class="w-full h-full object-cover object-center group-hover:scale-[1.02] transition-transform duration-500" 
                                            loading="lazy"
                                        />
                                    @else
                                        <!-- Ambient Blurred Backdrop for 100% complete seamless display -->
                                        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none bg-[#032c21]">
                                            <img 
                                                src="{{ $pSlideImg }}" 
                                                alt="" 
                                                class="w-full h-full object-cover blur-2xl opacity-40 scale-110"
                                                aria-hidden="true"
                                            />
                                        </div>
                                        <!-- 100% Complete Image (No-Crop) -->
                                        <div class="absolute inset-0 z-1 w-full h-full flex items-center justify-center">
                                            <img 
                                                src="{{ $pSlideImg }}" 
                                                alt="{{ $pSlide['title'] ?? 'Banner Promo PERSIS PERS' }}" 
                                                class="w-full h-full object-contain object-center group-hover:scale-[1.01] transition-transform duration-500" 
                                                loading="lazy"
                                            />
                                        </div>
                                    @endif

                                    @if($pHasText)
                                        <div class="absolute inset-0 z-10 bg-gradient-to-r from-black/85 via-black/45 to-transparent flex flex-col justify-center px-6 sm:px-10 md:px-14 py-6 pointer-events-none">
                                            <div class="max-w-xl space-y-1.5 sm:space-y-2 pointer-events-auto">
                                                @if(!empty(trim($pSlide['title'] ?? '')))
                                                    <h4 class="text-base sm:text-xl md:text-2xl font-black text-white leading-tight tracking-tight">
                                                        {{ $pSlide['title'] }}
                                                    </h4>
                                                @endif
                                                @if(!empty(trim($pSlide['subtitle'] ?? '')))
                                                    <p class="text-xs sm:text-sm text-slate-200/90 line-clamp-2 leading-relaxed">
                                                        {{ $pSlide['subtitle'] }}
                                                    </p>
                                                @endif
                                                @if(!empty(trim($pSlide['btn_text'] ?? '')))
                                                    <div class="pt-1.5">
                                                        <span class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-1.5 bg-lime-400 group-hover:bg-lime-500 text-slate-950 text-[10.5px] sm:text-xs font-black uppercase tracking-wider rounded-xs shadow-md transition">
                                                            <span>{{ $pSlide['btn_text'] }}</span>
                                                            <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                        @if(!empty($pSlide['url']))
                            </a>
                        @else
                            </div>
                        @endif
                    </div>
                @endforeach

                @if(count($promoSlides) > 1)
                    <!-- Navigation Arrows -->
                    <button id="promo-prev" aria-label="Promo Sebelumnya" class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-xs bg-black/60 hover:bg-black/90 text-white items-center justify-center transition border border-white/20 shadow-md cursor-pointer hidden sm:flex">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button id="promo-next" aria-label="Promo Selanjutnya" class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-xs bg-black/60 hover:bg-black/90 text-white items-center justify-center transition border border-white/20 shadow-md cursor-pointer hidden sm:flex">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>

                    <!-- Indicators Dots -->
                    <div class="absolute bottom-3 right-4 z-20 flex items-center gap-1.5">
                        @foreach($promoSlides as $pIdx => $pSlide)
                            <button class="promo-dot-indicator {{ $pIdx === 0 ? 'w-5 bg-lime-400' : 'w-2 bg-white/50 hover:bg-white/80' }} h-1.5 rounded-full transition-all duration-300 cursor-pointer" data-pslide="{{ $pIdx }}" aria-label="Promo Slide {{ $pIdx + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    <!-- Section: Berita & Artikel Terbaru -->
    @if(isset($latestArticles) && $latestArticles->count() > 0)
    <section id="berita" class="py-12 sm:py-16 bg-slate-50 border-t border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="text-brand-800 font-bold text-[10.5px] uppercase tracking-widest block mb-1">KABAR LITERASI</span>
                    <h3 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-slate-900 leading-tight">Berita &amp; Artikel Terkini</h3>
                    <div class="w-10 h-1 bg-emerald-700 mt-2 rounded-full"></div>
                </div>
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#006830] hover:text-emerald-900 transition group">
                    <span>Lihat Semua Berita</span>
                    <i class="fa-solid fa-arrow-right text-[10px] transform group-hover:translate-x-1 transition"></i>
                </a>
            </div>

            <!-- Articles Grid (3 cols) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($latestArticles->take(3) as $art)
                    <article class="bg-white rounded-sm border border-slate-200/90 shadow-2xs hover:shadow-md transition overflow-hidden flex flex-col justify-between group">
                        <div>
                            <a href="{{ route('berita.show', $art->slug) }}" class="block aspect-[16/9] overflow-hidden bg-slate-100 relative">
                                @php
                                    $artThumb = $art->thumbnail ?: 'https://images.unsplash.com/photo-1455390582262-044cdead277a?q=80&w=600&auto=format&fit=crop';
                                    if (!empty($artThumb) && !str_starts_with($artThumb, 'http') && !str_starts_with($artThumb, '//')) {
                                        $artThumb = asset(ltrim($artThumb, '/'));
                                    }
                                @endphp
                                <img 
                                    src="{{ $artThumb }}" 
                                    alt="{{ $art->title }}" 
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500" 
                                    loading="lazy"
                                />
                                @if($art->category)
                                    <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 bg-[#006830]/90 backdrop-blur-xs text-white text-[9.5px] font-bold uppercase tracking-wider rounded-xs shadow-xs">
                                        {{ $art->category->name }}
                                    </span>
                                @endif
                            </a>

                            <div class="p-4 sm:p-5 space-y-2">
                                <div class="flex items-center gap-2 text-[10.5px] text-slate-400">
                                    <i class="fa-regular fa-calendar text-[10px] text-emerald-700"></i>
                                    <span>{{ $art->published_at ? $art->published_at->format('d M Y') : '-' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $art->reading_time }} mnt baca</span>
                                </div>

                                <h4 class="font-bold text-sm text-slate-900 group-hover:text-emerald-700 transition leading-snug line-clamp-2">
                                    <a href="{{ route('berita.show', $art->slug) }}">{{ $art->title }}</a>
                                </h4>

                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                                    {{ $art->excerpt ?: Str::limit(strip_tags($art->content), 100) }}
                                </p>
                            </div>
                        </div>

                        <div class="px-4 sm:p-5 pt-0 pb-4">
                            <a href="{{ route('berita.show', $art->slug) }}" class="text-xs font-bold text-[#006830] inline-flex items-center gap-1 group-hover:underline">
                                <span>Baca Selengkapnya</span>
                                <i class="fa-solid fa-arrow-right text-[9px] group-hover:translate-x-0.5 transition"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

@endsection

@push('scripts')
<script>
    (function() {
        function initHeroSlider() {
            const slides = document.querySelectorAll('#hero-slider .slide');
            const dots = document.querySelectorAll('#hero-slider .dot-indicator');
            const prevBtn = document.getElementById('slider-prev');
            const nextBtn = document.getElementById('slider-next');
            const sliderContainer = document.getElementById('hero-slider');
            
            if (!slides || slides.length === 0) return;

            let currentIndex = 0;
            let slideInterval = null;

            function showSlide(index) {
                if (index >= slides.length) index = 0;
                if (index < 0) index = slides.length - 1;
                currentIndex = index;

                slides.forEach((slide, i) => {
                    if (i === currentIndex) {
                        slide.style.display = 'block';
                        slide.style.opacity = '1';
                        slide.style.zIndex = '10';
                        slide.classList.remove('hidden', 'opacity-0', 'z-0');
                        slide.classList.add('block', 'opacity-100', 'z-10');
                    } else {
                        slide.style.display = 'none';
                        slide.style.opacity = '0';
                        slide.style.zIndex = '0';
                        slide.classList.remove('block', 'opacity-100', 'z-10');
                        slide.classList.add('hidden', 'opacity-0', 'z-0');
                    }
                });

                dots.forEach((dot, i) => {
                    if (i === currentIndex) {
                        dot.classList.remove('bg-white/40');
                        dot.classList.add('bg-lime-400', 'w-6');
                        dot.classList.remove('w-2');
                    } else {
                        dot.classList.remove('bg-lime-400', 'w-6');
                        dot.classList.add('bg-white/40', 'w-2');
                    }
                });
            }

            function nextSlide() {
                showSlide(currentIndex + 1);
            }

            function prevSlide() {
                showSlide(currentIndex - 1);
            }

            function startTimer() {
                clearInterval(slideInterval);
                slideInterval = setInterval(nextSlide, 5000);
            }

            function resetTimer() {
                clearInterval(slideInterval);
                startTimer();
            }

            if (nextBtn) {
                nextBtn.onclick = function(e) {
                    if (e) e.preventDefault();
                    nextSlide();
                    resetTimer();
                };
            }

            if (prevBtn) {
                prevBtn.onclick = function(e) {
                    if (e) e.preventDefault();
                    prevSlide();
                    resetTimer();
                };
            }

            dots.forEach(dot => {
                dot.onclick = function(e) {
                    if (e) e.preventDefault();
                    const idx = parseInt(this.getAttribute('data-slide'));
                    showSlide(idx);
                    resetTimer();
                };
            });

            // Touch Swipe Support for Mobile Devices
            let touchStartX = 0;
            let touchEndX = 0;

            if (sliderContainer) {
                sliderContainer.addEventListener('touchstart', function(e) {
                    touchStartX = e.changedTouches[0].screenX;
                    clearInterval(slideInterval);
                }, { passive: true });

                sliderContainer.addEventListener('touchend', function(e) {
                    touchEndX = e.changedTouches[0].screenX;
                    handleSwipe();
                    startTimer();
                }, { passive: true });

                sliderContainer.onmouseenter = function() { clearInterval(slideInterval); };
                sliderContainer.onmouseleave = function() { startTimer(); };
            }

            function handleSwipe() {
                const threshold = 40;
                if (touchEndX < touchStartX - threshold) {
                    nextSlide();
                } else if (touchEndX > touchStartX + threshold) {
                    prevSlide();
                }
            }

            showSlide(0);
            startTimer();
        }

        function initPromoSlider() {
            const promoContainer = document.getElementById('promo-slider');
            if (!promoContainer) return;

            const slides = promoContainer.querySelectorAll('.promo-slide');
            const prevBtn = document.getElementById('promo-prev');
            const nextBtn = document.getElementById('promo-next');
            const dots = promoContainer.querySelectorAll('.promo-dot-indicator');
            let currentIndex = 0;
            let slideInterval = null;

            if (slides.length <= 1) return;

            function showPromo(index) {
                if (index >= slides.length) index = 0;
                if (index < 0) index = slides.length - 1;
                currentIndex = index;

                slides.forEach((slide, i) => {
                    if (i === currentIndex) {
                        slide.classList.remove('opacity-0', 'z-0', 'hidden');
                        slide.classList.add('opacity-100', 'z-10', 'block');
                    } else {
                        slide.classList.remove('opacity-100', 'z-10', 'block');
                        slide.classList.add('opacity-0', 'z-0', 'hidden');
                    }
                });

                dots.forEach((dot, i) => {
                    if (i === currentIndex) {
                        dot.classList.remove('bg-white/50', 'w-2');
                        dot.classList.add('bg-lime-400', 'w-5');
                    } else {
                        dot.classList.remove('bg-lime-400', 'w-5');
                        dot.classList.add('bg-white/50', 'w-2');
                    }
                });
            }

            function nextPromo() { showPromo(currentIndex + 1); }
            function prevPromo() { showPromo(currentIndex - 1); }

            function startPromoTimer() {
                clearInterval(slideInterval);
                slideInterval = setInterval(nextPromo, 6000);
            }

            function resetPromoTimer() {
                clearInterval(slideInterval);
                startPromoTimer();
            }

            if (nextBtn) {
                nextBtn.onclick = function(e) {
                    if (e) e.preventDefault();
                    nextPromo();
                    resetPromoTimer();
                };
            }

            if (prevBtn) {
                prevBtn.onclick = function(e) {
                    if (e) e.preventDefault();
                    prevPromo();
                    resetPromoTimer();
                };
            }

            dots.forEach(dot => {
                dot.onclick = function(e) {
                    if (e) e.preventDefault();
                    const idx = parseInt(this.getAttribute('data-pslide'));
                    showPromo(idx);
                    resetPromoTimer();
                };
            });

            promoContainer.onmouseenter = function() { clearInterval(slideInterval); };
            promoContainer.onmouseleave = function() { startPromoTimer(); };

            showPromo(0);
            startPromoTimer();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                initHeroSlider();
                initPromoSlider();
            });
        } else {
            initHeroSlider();
            initPromoSlider();
        }
    })();
</script>
@endpush
