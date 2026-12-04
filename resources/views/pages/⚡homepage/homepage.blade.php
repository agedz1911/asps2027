<div>
  <section class="hero min-h-screen" style="background-image: url('{{asset('assets/images/background/bg.png')}}');">
    <div class="hero-overlay bg-base-300/60"></div>
    <div class="hero-content text-neutral-content">
      <div class="max-w-7xl flex flex-col items-center justify-between sm:flex-row">
        <div class="w-full sm:w-1/2 order-2 sm:order-1">
          <div class="mb-5 flex items-center">
            <img src="{{asset('assets/images/logo_all.png')}}" alt="Logo" class="w-full">

          </div>
          <h1 class="text-4xl sm:text-6xl lg:text-[4rem] font-extrabold leading-[1.08] tracking-tight">
            <span
              class="bg-linear-to-b from-secondary to-accent bg-clip-text text-transparent w-fit text-4xl font-bold">
              dvvdfvdfvdv
            </span>
          </h1>
          <p class="mb-5 text-secondary">
            Provident cupiditate voluptatem et in. Quaerat fugiat ut assumenda excepturi exercitationem
            quasi. In deleniti eaque aut repudiandae et a id nisi.
          </p>

          <div
            class="inline-flex flex-wrap items-center justify-center lg:justify-start gap-2.5 px-5 py-2 rounded-full bg-base-100/90 border border-primary/60 shadow-lg shadow-accent/10">
            <span class="w-2 h-2 rounded-full bg-accent animate-ping"></span>
            <span class="text-accent font-bold text-xs sm:text-sm tracking-wide">September 22nd – 25th, 2027</span>
            <span class="text-accent/50">•</span>
            <span class="text-accent text-xs sm:text-sm font-medium">BNDCC, Nusa Dua, Bali</span>
          </div>
        </div>
        <div class="w-full sm:w-1/2 order-1 sm:order-2 mt-16 sm:mt-0">
          <livewire:flyer />
        </div>
      </div>
    </div>
  </section>

  <section class="bg-linear-to-b from-accent to-base-100 px-10 py-10">
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
      <div
        class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6 divide-y sm:divide-y-0 sm:divide-x divide-slate-800/80">

        <div class="flex flex-col md:flex-row items-center justify-center gap-2 group cursor-pointer">
          <div
            class="w-16 h-16 rounded-full border border-slate-700 flex items-center justify-center text-amber-400 group-hover:border-amber-400 group-hover:bg-amber-400/10 transition-all">
            <i class="fa-solid fa-microscope text-4xl"></i>
          </div>
          <span
            class="text-[11px] text-center md:text-start font-extrabold tracking-wider text-slate-200 uppercase">cutting-edge<br>science</span>
        </div>


        <div class="flex flex-col items-center md:flex-row justify-center gap-2 group cursor-pointer">
          <div
            class="w-16 h-16 rounded-full border border-slate-700 flex items-center justify-center text-amber-400 group-hover:border-amber-400 group-hover:bg-amber-400/10 transition-all">
            <i class="fa-solid fa-gear text-4xl"></i>
          </div>
          <span
            class="text-[11px] font-extrabold text-center md:text-start tracking-wider text-slate-200 uppercase">PRACTICAL<br>INNOVATION</span>
        </div>


        <div class="flex flex-col md:flex-row items-center justify-center gap-2 group cursor-pointer">
          <div
            class="w-16 h-16 rounded-full border border-slate-700 flex items-center justify-center text-amber-400 group-hover:border-amber-400 group-hover:bg-amber-400/10 transition-all">
            <i class="fa-solid fa-people-group text-4xl"></i>
          </div>
          <span
            class="text-[11px] text-center md:text-start font-extrabold tracking-wider text-slate-200 uppercase">REGIONAL<br>COLLABORATION</span>
        </div>


        <div class="flex flex-col items-center md:flex-row justify-center gap-2 group cursor-pointer">
          <div
            class="w-16 h-16 rounded-full border border-slate-700 flex items-center justify-center text-amber-400 group-hover:border-amber-400 group-hover:bg-amber-400/10 transition-all">
            <i class="fa-solid fa-globe text-4xl"></i>
          </div>
          <span
            class="text-[11px] font-extrabold tracking-wider text-slate-200 uppercase">GLOBAL<br>PERSPECTIVE</span>
        </div>

        <div
          class="col-span-2 sm:col-span-1 flex flex-col md:flex-row items-center justify-center gap-2 group cursor-pointer">
          <div
            class="w-16 h-16 rounded-full border border-slate-700 flex items-center justify-center text-amber-400 group-hover:border-amber-400 group-hover:bg-amber-400/10 transition-all">
            <i class="fa-solid fa-mountain-sun text-4xl"></i>
          </div>
          <span
            class="text-[11px] text-center md:text-start font-extrabold tracking-wider text-slate-200 uppercase">A
            UNIQUE<br>DESTINATION</span>
        </div>

      </div>
    </div>
  </section>

  <x-section.card-menu />

  <livewire:carousel-sponsor />

  <section class="sm:pt-12 sm:pb-18 py-14 relative">
    <div class="pointer-events-none  absolute -z-10 -top-24 -left-24 w-64 h-64 rounded-full bg-accent/20 blur-3xl">
    </div>
    <div id="countdown-section" class="w-full max-w-4xl mx-auto">
      <div class=" overflow-hidden rounded-3xl p-6 sm:p-10">
        <div class="relative z-10 text-center space-y-6">
          <div class="space-y-2">
            <span
              class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-secondary border border-primary/70">
              <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
              Join us
            </span>
            <h2 class="text-3xl sm:text-5xl font-bold text-primary tracking-wide uppercase">
              Bali Awaits
            </h2>
            <p class="text-secondary pt-1 text-xs sm:text-sm">
              22 - 25 September 2027 | Bali Nusa Dua Convention Center (BNDCC), Bali, Indonesia
            </p>
          </div>
          <div id="countdown-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-5 pt-2">
            <div
              class="group relative rounded-2xl bg-base-100 hover:bg-accent border border-accent hover:border-primary p-4 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/10">
              <div
                class="text-3xl sm:text-5xl font-extrabold tracking-tight text-secondary group-hover:text-white transition-colors tabular-nums"
                id="days">
                00
              </div>
              <div
                class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest text-primary group-hover:text-white transition-colors">
                Days
              </div>
              <div
                class="mt-3 h-1 w-8 mx-auto rounded-full bg-primary/30 group-hover:w-14 group-hover:bg-white transition-all duration-300">
              </div>
            </div>

            <div
              class="group relative rounded-2xl bg-base-100 hover:bg-accent border border-accent hover:border-primary p-4 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/10">
              <div
                class="text-3xl sm:text-5xl font-extrabold tracking-tight text-secondary group-hover:text-white transition-colors tabular-nums"
                id="hours">
                00
              </div>
              <div
                class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest text-primary group-hover:text-white transition-colors">
                Hours
              </div>
              <div
                class="mt-3 h-1 w-8 mx-auto rounded-full bg-primary/30 group-hover:w-14 group-hover:bg-white transition-all duration-300">
              </div>
            </div>

            <div
              class="group relative rounded-2xl bg-base-100 hover:bg-accent border border-accent hover:border-primary p-4 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/10">
              <div
                class="text-3xl sm:text-5xl font-extrabold tracking-tight text-secondary group-hover:text-white transition-colors tabular-nums"
                id="minutes">
                00
              </div>
              <div
                class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest text-primary group-hover:text-white transition-colors">
                Minutes
              </div>
              <div
                class="mt-3 h-1 w-8 mx-auto rounded-full bg-primary/30 group-hover:w-14 group-hover:bg-white transition-all duration-300">
              </div>
            </div>

            <div
              class="group relative rounded-2xl bg-linear-to-t from-accent to-primary text-white p-4 sm:p-6 shadow-md shadow-white/20 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/30">
              <div class="pointer-events-none absolute inset-x-0 bottom-0 h-10 opacity-25 overflow-hidden">
                <svg class="w-[200%] h-full animate-wave-fast" viewBox="0 0 1200 120" preserveAspectRatio="none">
                  <path d="M0,40 C150,90 350,0 600,40 C850,80 1050,0 1200,40 L1200,120 L0,120 Z" fill="#ffffff"></path>
                </svg>
              </div>
              <div class="text-3xl sm:text-5xl font-extrabold tracking-tight tabular-nums" id="seconds">
                00
              </div>
              <div class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest text-white">
                Seconds
              </div>
              <div class="mt-3 h-1 w-10 mx-auto rounded-full bg-primary/50 animate-soft-pulse"></div>
            </div>
          </div>

          <div class="py-6">
            <button class="btn btn-accent btn-outline rounded-xl uppercase px-4"><i class="fa-solid fa-edit mr-2"></i>
              Register Now</button>
          </div>
        </div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 sm:h-24 overflow-hidden leading-none">

          <svg class="absolute bottom-0 left-0 w-full h-full animate-wave-slow text-primary/15" viewBox="0 0 1200 120"
            preserveAspectRatio="none">
            <path d="M0,30 C150,90 350,0 600,30 C850,60 1050,0 1200,30 L1200,120 L0,120 Z" fill="currentColor"></path>
          </svg>

          <svg class="absolute bottom-0 left-0 w-full h-4/5 animate-wave-medium text-secondary/20"
            viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,50 C200,10 400,90 600,50 C800,10 1000,90 1200,50 L1200,120 L0,120 Z" fill="currentColor"></path>
          </svg>

          <svg class="absolute bottom-0 left-0 w-full h-3/5 animate-wave-fast text-primary/20" viewBox="0 0 1200 120"
            preserveAspectRatio="none">
            <path d="M0,45 C180,85 420,15 600,45 C780,75 1020,15 1200,45 L1200,120 L0,120 Z" fill="currentColor"></path>
          </svg>

        </div>
      </div>
    </div>
  </section>
</div>