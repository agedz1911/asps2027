<section class="relative w-full min-h-52 sm:min-h-60 lg:min-h-80 flex items-center overflow-hidden bg-slate-900 pt-24 pb-18 sm:pt-28 sm:pb-20">
    <!-- 1. VIDEO BACKGROUND -->
    <video
      autoplay
      muted
      loop
      playsinline
      poster="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1920&q=80"
      class="absolute inset-0 w-full h-full object-cover scale-105"
    >
      <!-- Ganti URL src di bawah dengan file video lokal Anda (misal: assets/video/congress-banner.mp4) -->
      <source src="{{asset('assets/images/background/bali.webm')}}" type="video/webm" />
    </video>

    <!-- 2. OVERLAY GRADASI GELAP & TEAL AGAR TEKS KONTRAS -->
    <div class="absolute inset-0 bg-linear-to-r from-base-300/90 via-base-300/80 to-accent/75"></div>
    <div class="absolute inset-0 bg-linear-to-t from-base-300/70 via-transparent to-base-300/40"></div>

    <!-- Cahaya Aksen Halus -->
    <div class="pointer-events-none absolute -top-20 right-10 w-80 h-80 rounded-full bg-base-300/20 blur-3xl"></div>

    <!-- 3. KONTEN UTAMA (BREADCRUMBS + JUDUL PAGE) -->
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-3xl space-y-5">

        <!-- BREADCRUMBS -->
        <nav aria-label="Breadcrumb" class="breadcrumbs w-fit max-w-full px-4 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs sm:text-sm text-slate-200 opacity-0 animate-fade-up">
          <ul>
            <li>
              <a href="{{ route('homepage') }}" class="inline-flex items-center gap-1.5 text-slate-200 hover:text-accent transition-colors">
                <svg class="w-3.5 h-3.5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Home</span>
              </a>
            </li>

            @foreach ($items as $item)
              <li>
                <a href="{{ $item['url'] }}" class="text-slate-200 hover:text-accent transition-colors">{{ $item['label'] }}</a>
              </li>
            @endforeach

            <li class="font-semibold text-accent" aria-current="page">
              {{ $title }}
            </li>
          </ul>
        </nav>

        <!-- JUDUL HALAMAN (PAGE TITLE) -->
        <div class="space-y-3 opacity-0 animate-fade-up animation-delay-100">
          @if ($category)
            <div class="flex items-center gap-3">
              <span class="h-1 w-10 rounded-full bg-linear-to-r from-accent to-primary"></span>
              <span class="text-xs font-bold uppercase tracking-[0.18em] text-accent">
                {{ $category }}
              </span>
            </div>
          @endif

          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
            {{ $title }}
          </h1>
        </div>

      </div>
    </div>

    <!-- 4. WAVE DIVIDER DI BAGIAN BAWAH -->
    <div class="pointer-events-none absolute inset-x-0 bottom-0 leading-none overflow-hidden">
      <svg class="relative block w-full h-10 sm:h-14" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M0,40 C300,110 900,-10 1200,50 L1200,120 L0,120 Z" fill=""></path>
      </svg>
    </div>

  </section>