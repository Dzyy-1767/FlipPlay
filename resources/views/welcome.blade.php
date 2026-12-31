<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#10110d" />
  <meta name="description"
    content="FlipPlay — platform kurasi anime, drama, manga, dan light novel berbasis Laravel dengan Autentikasi JWT, File Upload, dan File Storage." />
  <title>FlipPlay — Semua Cerita, Satu Tempat</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-w-80 bg-[#10110d] text-[#f4f4ed] antialiased">
  <div id="scroll-progress"
    class="fixed inset-x-0 top-0 z-[60] h-0.5 origin-left scale-x-0 bg-[#c8ff3d] will-change-transform"
    aria-hidden="true"></div>

  <!-- Toast Notification -->
  <div id="toast-container" class="pointer-events-none fixed bottom-6 right-5 z-[80] flex max-w-sm flex-col gap-2.5"></div>

  <!-- Header -->
  <header class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-[#10110d]/90 backdrop-blur-xl">
    <nav class="mx-auto flex h-20 max-w-[1440px] items-center justify-between px-5 sm:px-8 lg:px-14"
      aria-label="Navigasi utama">
      <a href="#beranda" class="flex items-center gap-2.5" aria-label="FlipPlay - Beranda">
        <span class="grid size-9 place-items-center rounded-full bg-[#c8ff3d] text-[#10110d]">
          <svg class="ml-0.5 size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M8.5 6.2v11.6a1 1 0 0 0 1.52.85l9.14-5.8a1 1 0 0 0 0-1.7l-9.14-5.8a1 1 0 0 0-1.52.85Z"></path>
          </svg>
        </span>
        <span class="text-xl font-bold tracking-[-0.04em]">FlipPlay</span>
        <span class="hidden rounded-full border border-[#c8ff3d]/35 bg-[#c8ff3d]/10 px-2 py-0.5 font-mono text-[10px] uppercase tracking-wider text-[#c8ff3d] lg:inline-block">Laravel + JWT</span>
      </a>

      <div class="hidden items-center gap-8 md:flex">
        <a href="#beranda" class="text-sm font-medium text-white/65 transition-colors hover:text-white">Beranda</a>
        <a href="#jelajahi" class="text-sm font-medium text-white/65 transition-colors hover:text-white">Ruang Kurasi</a>
        <a href="/creator-studio" data-creator-nav class="hidden text-sm font-medium text-white/65 transition-colors hover:text-white">Creator Studio</a>
        <a href="#fitur" class="text-sm font-medium text-white/65 transition-colors hover:text-white">Fitur</a>
        <a href="#kontak" class="text-sm font-medium text-white/65 transition-colors hover:text-white">Kontak</a>
      </div>

      <!-- Desktop Auth Action -->
      <div class="hidden items-center gap-3 md:flex">
        <div id="nav-guest-actions" class="flex items-center gap-2.5">
          <button type="button" data-open-auth="login"
            class="rounded-full border border-white/15 px-4 py-2 text-sm font-semibold text-white/80 transition hover:border-[#c8ff3d] hover:text-[#c8ff3d]">
            Masuk
          </button>
          <button type="button" data-open-auth="register"
            class="inline-flex items-center gap-2 rounded-full bg-[#c8ff3d] px-5 py-2.5 text-sm font-bold text-[#10110d] transition-transform hover:-translate-y-0.5">
            Daftar JWT
            <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M6 18 18 6M9 6h9v9" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>

        <div id="nav-user-actions" class="hidden items-center gap-3">
          <a href="#studio"
            class="flex items-center gap-2.5 rounded-full border border-white/15 bg-white/[0.04] py-1.5 pl-1.5 pr-4 transition hover:border-[#c8ff3d]/60">
            <img id="nav-user-avatar" src="" alt="Avatar pengguna"
              class="hidden size-8 rounded-full object-cover ring-1 ring-[#c8ff3d]/50" />
            <span id="nav-user-initials"
              class="grid size-8 place-items-center rounded-full bg-[#c8ff3d] font-mono text-xs font-bold text-[#10110d]">FP</span>
            <span class="text-left leading-tight">
              <span id="nav-user-name" class="block max-w-[120px] truncate text-xs font-bold text-white">Kurator</span>
              <span id="nav-user-role" class="block font-mono text-[10px] text-[#c8ff3d]">JWT Aktif</span>
            </span>
          </a>
          <button id="nav-logout-btn" type="button"
            class="rounded-full border border-white/15 px-3.5 py-2 text-xs font-semibold text-white/70 transition hover:border-[#ff7455] hover:text-[#ff7455]">
            Keluar
          </button>
        </div>
      </div>

      <button id="menu-toggle" type="button"
        class="grid size-11 place-items-center rounded-full border border-white/15 md:hidden" aria-expanded="false"
        aria-controls="mobile-menu" aria-label="Buka menu">
        <span class="flex w-5 flex-col gap-1.5">
          <span id="menu-line-one" class="h-px w-full bg-white transition-transform"></span>
          <span id="menu-line-two" class="h-px w-full bg-white transition-transform"></span>
        </span>
      </button>
    </nav>

    <div id="mobile-menu" class="hidden border-t border-white/10 bg-[#10110d] px-5 py-5 md:hidden">
      <div class="flex flex-col">
        <a href="#beranda" class="border-b border-white/10 py-3.5 text-base font-semibold">Beranda</a>
        <a href="#jelajahi" class="border-b border-white/10 py-3.5 text-base font-semibold">Ruang Kurasi</a>
        <a href="/creator-studio" data-creator-nav class="hidden border-b border-white/10 py-3.5 text-base font-semibold">Creator Studio</a>
        <a href="#fitur" class="border-b border-white/10 py-3.5 text-base font-semibold">Fitur</a>
        <a href="#kontak" class="border-b border-white/10 py-3.5 text-base font-semibold">Kontak</a>
        <div class="mt-4 flex gap-3">
          <button type="button" data-open-auth="login" id="mobile-auth-btn"
            class="flex-1 rounded-full bg-[#c8ff3d] px-4 py-3 text-center text-sm font-bold text-[#10110d]">
            Masuk / Daftar JWT
          </button>
          <button type="button" id="mobile-logout-btn"
            class="hidden rounded-full border border-[#ff7455]/40 px-4 py-3 text-sm font-semibold text-[#ff927a]">
            Keluar
          </button>
        </div>
      </div>
    </div>
  </header>

  <main>
    <!-- Hero -->
    <section id="beranda" class="relative min-h-svh overflow-hidden pt-20">
      <img
        src="https://images.unsplash.com/photo-1789160378558-9a5b88b19fba?crop=entropy&cs=tinysrgb&fit=crop&fm=jpg&q=85&w=1800"
        alt="Dua orang berjalan di gang kota dengan lampu neon"
        class="hero-visual absolute inset-0 h-full w-full object-cover object-center opacity-65" />
      <div
        class="absolute inset-0 bg-[linear-gradient(90deg,rgba(16,17,13,.97)_0%,rgba(16,17,13,.68)_48%,rgba(16,17,13,.18)_100%)]">
      </div>
      <div class="absolute inset-0 bg-[linear-gradient(0deg,#10110d_0%,transparent_28%)]"></div>

      <div
        class="relative mx-auto flex min-h-[calc(100svh-5rem)] max-w-[1440px] flex-col justify-end px-5 pb-10 sm:px-8 sm:pb-12 lg:px-14">
        <div class="grid items-end gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:gap-14">
          <div class="reveal-item max-w-3xl" data-scroll-reveal>
            <p class="mb-7 flex items-center gap-3 text-xs font-bold uppercase tracking-[0.22em] text-[#c8ff3d]">
              <span class="h-px w-10 bg-current"></span> Satu ruang. Banyak cerita.
            </p>
            <h1 class="text-[clamp(3.3rem,6.8vw,6.8rem)] font-bold leading-[0.88] tracking-[-0.07em]">
              Tonton. Baca. <span class="text-[#c8ff3d]">Hanyut.</span>
            </h1>
            <div class="mt-8">
              <p class="max-w-xl text-base leading-7 text-white/70 sm:text-lg">
                Anime, drama, manga, dan light novel dalam satu pengalaman kurasi berbasis Laravel — kini dilengkapi
                autentikasi JWT, unggah poster &amp; avatar, serta manajemen File Storage publik dan privat.
              </p>
              <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="/creator-studio" data-creator-nav
                  class="inline-flex items-center gap-2 rounded-full bg-[#c8ff3d] px-6 py-3.5 text-sm font-bold text-[#10110d] transition-transform hover:-translate-y-0.5">
                  Buka Studio Kurasi <span aria-hidden="true">↗</span>
                </a>
                <a href="#jelajahi"
                  class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur transition hover:border-[#c8ff3d]/60 hover:text-[#c8ff3d]">
                  Jelajahi Katalog
                </a>
              </div>
            </div>
          </div>

          <!-- Hero Marquee Poster Rail -->
          <div class="reveal-item relative w-full overflow-hidden rounded-[2rem] border border-white/10 bg-black/45 p-4 backdrop-blur-md"
            data-scroll-reveal>
            <div
              class="pointer-events-none absolute inset-y-0 left-0 z-10 w-12 bg-gradient-to-r from-[#10110d] to-transparent">
            </div>
            <div
              class="pointer-events-none absolute inset-y-0 right-0 z-10 w-12 bg-gradient-to-l from-[#10110d] to-transparent">
            </div>
            <div class="mb-3 flex items-center justify-between px-2">
              <span class="flex items-center gap-2 font-mono text-[11px] uppercase tracking-wider text-[#c8ff3d]">
                <span class="size-1.5 animate-pulse rounded-full bg-[#c8ff3d]"></span> Live Feed &amp; Storage
              </span>
              <span class="text-xs text-white/45">Katalog aktif</span>
            </div>
            <div id="hero-marquee-track" class="hero-marquee flex w-max gap-3.5 py-1">
              <div class="h-44 w-32 animate-pulse rounded-2xl bg-white/10"></div>
              <div class="h-44 w-32 animate-pulse rounded-2xl bg-white/10"></div>
              <div class="h-44 w-32 animate-pulse rounded-2xl bg-white/10"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Ruang Kurasi (Live API + Community Catalog) -->
    <section id="jelajahi" class="scroll-mt-20 px-5 py-24 sm:px-8 lg:px-14 lg:py-28">
      <div class="mx-auto max-w-[1440px]">
        <div class="reveal-item grid gap-8 lg:grid-cols-[1fr_.75fr] lg:items-end" data-scroll-reveal>
          <div>
            <p class="mb-4 text-xs font-bold uppercase tracking-[0.22em] text-[#c8ff3d]">Curated by your mood</p>
            <h2 class="text-5xl font-bold tracking-[-0.06em] sm:text-7xl">Ruang <span
                class="text-[#c8ff3d]">Kurasi.</span></h2>
          </div>
          <p class="max-w-xl text-lg leading-8 text-white/55 lg:justify-self-end">
            Temukan tontonan dari katalog komunitas yang tersimpan di Laravel File Storage maupun data live TVMaze &amp; Jikan API.
          </p>
        </div>

        <!-- Source Switcher -->
        <div class="reveal-item mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-6"
          data-scroll-reveal>
          <div id="catalog-source-tabs" class="inline-flex rounded-full border border-white/15 bg-white/[0.03] p-1">
            <button type="button" data-source-tab="community"
              class="source-tab rounded-full bg-[#c8ff3d] px-4 py-2 text-xs font-bold text-[#10110d] transition sm:px-5 sm:text-sm">
              Koleksi Komunitas (Storage)
            </button>
            <button type="button" data-source-tab="live"
              class="source-tab rounded-full px-4 py-2 text-xs font-semibold text-white/65 transition hover:text-white sm:px-5 sm:text-sm">
              Katalog Live API
            </button>
          </div>

          <a href="/creator-studio" data-creator-nav
            class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-[#c8ff3d] hover:underline">
            + Unggah Cerita Baru ke Storage
          </a>
        </div>

        <div class="reveal-item mt-5 border-b border-white/15 pb-6" data-scroll-reveal>
          <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <label class="relative block w-full lg:max-w-md">
              <span class="sr-only">Cari judul cerita</span>
              <svg class="pointer-events-none absolute left-5 top-1/2 size-5 -translate-y-1/2 text-white/40"
                viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"></circle>
                <path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path>
              </svg>
              <input id="search-input" type="search" placeholder="Cari judul, misalnya Midnight Echo atau Frieren..."
                class="h-14 w-full rounded-full border border-white/15 bg-white/[0.04] pl-13 pr-5 text-sm outline-none transition placeholder:text-white/30 focus:border-[#c8ff3d] focus:bg-white/[0.07]" />
            </label>

            <div id="aura-filters" class="grid w-full grid-cols-2 gap-2 sm:flex sm:w-auto sm:flex-wrap"
              aria-label="Filter berdasarkan Aura">
              <button type="button" data-aura="all"
                class="aura-button min-w-0 rounded-full border px-3 py-3 text-xs font-semibold transition sm:px-5 sm:text-sm"
                aria-pressed="true">Semua Cerita</button>
              <button type="button" data-aura="high-energy"
                class="aura-button min-w-0 rounded-full border px-3 py-3 text-xs font-semibold transition sm:px-5 sm:text-sm"
                aria-pressed="false">Penuh Aksi</button>
              <button type="button" data-aura="melancholy"
                class="aura-button min-w-0 rounded-full border px-3 py-3 text-xs font-semibold transition sm:px-5 sm:text-sm"
                aria-pressed="false">Melankolis</button>
              <button type="button" data-aura="binge-mode"
                class="aura-button min-w-0 rounded-full border px-3 py-3 text-xs font-semibold transition sm:px-5 sm:text-sm"
                aria-pressed="false">Maraton Seru</button>
            </div>
          </div>
        </div>

        <div class="flex items-center justify-between py-7">
          <p id="result-count" class="font-mono text-xs uppercase tracking-[0.16em] text-white/40" aria-live="polite">
            Memuat katalog...</p>
          <p id="data-source" class="hidden text-xs text-white/40 sm:block"></p>
        </div>

        <div id="catalog-status"></div>
        <div id="anime-grid"
          class="grid grid-cols-2 gap-x-3 gap-y-9 sm:grid-cols-3 sm:gap-x-5 lg:grid-cols-4 xl:grid-cols-5"
          aria-live="polite"></div>
      </div>
    </section>

    <!-- Studio Kurasi: JWT Authentication + File Upload + File Storage -->
    <section id="studio" class="scroll-mt-20 border-y border-white/10 bg-[#151711] px-5 py-24 sm:px-8 lg:px-14 lg:py-28">
      <div class="mx-auto max-w-[1440px]">
        <div class="reveal-item flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between" data-scroll-reveal>
          <div>
            <p class="mb-4 font-mono text-xs font-bold uppercase tracking-[0.22em] text-[#c8ff3d]">
              JWT Auth · File Upload · File Storage
            </p>
            <h2 class="text-4xl font-bold tracking-[-0.05em] sm:text-6xl">
              Studio Kurasi <span class="text-[#c8ff3d]">FlipPlay.</span>
            </h2>
          </div>
          <p class="max-w-xl text-base leading-7 text-white/60">
            Unggah poster ke <code class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-xs text-[#c8ff3d]">public</code> disk,
            lampiran panduan ke <code class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-xs text-[#c8ff3d]">local</code> private disk,
            dan kelola sesi token JWT secara real-time.
          </p>
        </div>

        <!-- Locked State (Guest) -->
        <div id="studio-guest-panel"
          class="mt-12 grid gap-8 rounded-[2rem] border border-white/10 bg-[#10110d] p-7 sm:p-10 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
          <div>
            <span
              class="inline-flex items-center gap-2 rounded-full border border-[#c8ff3d]/35 bg-[#c8ff3d]/10 px-3 py-1 font-mono text-[11px] uppercase tracking-wider text-[#c8ff3d]">
              Protected API · Middleware auth:api (JWT)
            </span>
            <h3 class="mt-5 text-3xl font-bold tracking-[-0.04em] sm:text-4xl">
              Creator Studio tersedia khusus untuk role creator.
            </h3>
            <p class="mt-4 max-w-xl text-sm leading-7 text-white/60 sm:text-base">
              Akun user dapat menjelajahi katalog dan membuat koleksi pribadi. Daftar untuk role user atau login sebagai creator
              untuk mengelola konten dan file menggunakan JWT.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
              <button type="button" data-open-auth="login"
                class="rounded-full bg-[#c8ff3d] px-6 py-3.5 text-sm font-bold text-[#10110d] transition-transform hover:-translate-y-0.5">
                Masuk Sekarang
              </button>
              <button type="button" data-open-auth="register"
                class="rounded-full border border-white/20 px-6 py-3.5 text-sm font-semibold text-white transition hover:border-[#c8ff3d] hover:text-[#c8ff3d]">
                Buat Akun Baru
              </button>
              <button type="button" id="quick-demo-login"
                class="rounded-full border border-[#c8ff3d]/40 bg-[#c8ff3d]/10 px-5 py-3.5 font-mono text-xs font-semibold text-[#c8ff3d] transition hover:bg-[#c8ff3d]/20">
                ⚡ Masuk Akun Demo
              </button>
            </div>
          </div>

          <div class="rounded-[1.5rem] border border-white/10 bg-white/[0.03] p-6 font-mono text-xs leading-6 text-white/70">
            <p class="text-[11px] uppercase tracking-widest text-[#c8ff3d]">Akun Demo</p>
            <div class="mt-3 space-y-1.5 border-y border-white/10 py-3">
              <p><span class="text-white/40">Creator:</span> kurator@flipplay.id</p>
              <p><span class="text-white/40">User:</span> user@flipplay.id</p>
              <p><span class="text-white/40">Sandi:</span> password123</p>
              <p><span class="text-white/40">Auth:</span> JWT Bearer · HS256</p>
            </div>
            <p class="mt-3 text-[11px] text-white/45">
              Anda juga dapat mendaftar akun baru sendiri melalui modal Daftar JWT.
            </p>
          </div>
        </div>

        <div id="studio-user-panel"
          class="mt-12 hidden rounded-[2rem] border border-white/10 bg-[#10110d] p-7 sm:p-10" role="status">
          <p class="font-mono text-xs uppercase tracking-widest text-[#c8ff3d]">Role: User</p>
          <h3 class="mt-3 text-2xl font-bold">Creator Studio hanya untuk akun creator.</h3>
          <p class="mt-2 text-sm text-white/60">Akun user dapat menjelajahi katalog dan mengelola koleksi pribadi. Hubungi administrator untuk akses creator.</p>
        </div>

        <!-- Authenticated Workspace -->
        <div id="studio-auth-panel" class="mt-12 hidden space-y-8">
          <div class="grid gap-8 lg:grid-cols-[1.25fr_0.75fr]">
            <!-- Left: Story Upload Form (File Upload: Poster Public + Attachment Private) -->
            <form id="story-upload-form"
              class="rounded-[2rem] border border-white/10 bg-[#10110d] p-6 sm:p-8" enctype="multipart/form-data">
              <input type="hidden" id="story-edit-id" name="edit_id" value="" />
              <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-5">
                <div>
                  <span class="font-mono text-[11px] uppercase tracking-widest text-[#c8ff3d]">Multipart File Upload</span>
                  <h3 id="story-form-heading" class="mt-1 text-2xl font-bold tracking-[-0.03em]">
                    Unggah Cerita &amp; Poster Baru
                  </h3>
                </div>
                <button id="cancel-edit-btn" type="button"
                  class="hidden rounded-full border border-white/20 px-4 py-1.5 text-xs font-semibold text-white/70 hover:border-white hover:text-white">
                  Batal Edit
                </button>
              </div>

              <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <label class="block sm:col-span-2">
                  <span class="mb-2 block text-xs font-semibold uppercase tracking-wider text-white/70">Judul Cerita *</span>
                  <input id="story-title" name="title" type="text" required placeholder="Contoh: Frieren: Beyond Journey's End"
                    class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]" />
                </label>

                <label class="block">
                  <span class="mb-2 block text-xs font-semibold uppercase tracking-wider text-white/70">Format *</span>
                  <select id="story-type" name="type" required
                    class="w-full rounded-xl border border-white/15 bg-[#151711] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]">
                    <option value="Anime">Anime</option>
                    <option value="Drama">Drama</option>
                    <option value="Manga">Manga</option>
                    <option value="Light Novel">Light Novel</option>
                  </select>
                </label>

                <label class="block">
                  <span class="mb-2 block text-xs font-semibold uppercase tracking-wider text-white/70">Aura Suasana *</span>
                  <select id="story-aura" name="aura" required
                    class="w-full rounded-xl border border-white/15 bg-[#151711] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]">
                    <option value="high-energy">Penuh Aksi (High Energy)</option>
                    <option value="melancholy">Melankolis (Melancholy)</option>
                    <option value="binge-mode">Maraton Seru (Binge Mode)</option>
                  </select>
                </label>

                <label class="block">
                  <span class="mb-2 block text-xs font-semibold uppercase tracking-wider text-white/70">Episode / Bab *</span>
                  <input id="story-episodes" name="episodes" type="number" min="1" max="2000" value="12" required
                    class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]" />
                </label>

                <label class="block">
                  <span class="mb-2 block text-xs font-semibold uppercase tracking-wider text-white/70">Skor (1.0 - 10.0) *</span>
                  <input id="story-score" name="score" type="number" step="0.1" min="1" max="10" value="8.8" required
                    class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]" />
                </label>

                <label class="block sm:col-span-2">
                  <span class="mb-2 block text-xs font-semibold uppercase tracking-wider text-white/70">Genre (pisah koma)</span>
                  <input id="story-genres" name="genres" type="text" placeholder="Action, Fantasy, Drama"
                    class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]" />
                </label>

                <label class="block sm:col-span-2">
                  <span class="mb-2 block text-xs font-semibold uppercase tracking-wider text-white/70">Sinopsis *</span>
                  <textarea id="story-synopsis" name="synopsis" rows="3" required
                    placeholder="Tuliskan ringkasan cerita menarik untuk pengunjung FlipPlay..."
                    class="w-full resize-none rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]"></textarea>
                </label>

                <!-- Poster Upload (Public Disk) -->
                <div class="rounded-2xl border border-dashed border-white/20 bg-white/[0.02] p-4 sm:col-span-1">
                  <label class="block cursor-pointer">
                    <span class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#c8ff3d]">
                      <span>Poster Sampul *</span>
                      <span class="font-mono text-[10px] text-white/45">Public Disk</span>
                    </span>
                    <span class="mt-1 block text-[11px] text-white/50">JPG, PNG, WEBP · Maks 2 MB</span>
                    <input id="story-poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp"
                      class="mt-3 block w-full text-xs text-white/70 file:mr-3 file:rounded-full file:border-0 file:bg-[#c8ff3d] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-[#10110d] hover:file:bg-[#d8ff6e]" />
                  </label>
                  <div id="poster-preview-wrap" class="mt-3 hidden items-center gap-3">
                    <img id="poster-preview-img" src="" alt="Preview poster"
                      class="h-16 w-12 rounded-lg border border-white/15 object-cover" />
                    <span id="poster-preview-name" class="truncate font-mono text-[11px] text-white/65"></span>
                  </div>
                </div>

                <!-- Attachment Upload (Private Local Disk) -->
                <div class="rounded-2xl border border-dashed border-white/20 bg-white/[0.02] p-4 sm:col-span-1">
                  <label class="block cursor-pointer">
                    <span class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-white">
                      <span>Lampiran Panduan</span>
                      <span class="font-mono text-[10px] text-[#c8ff3d]">Private Disk</span>
                    </span>
                    <span class="mt-1 block text-[11px] text-white/50">Opsional: PDF, TXT, MD · Maks 4 MB</span>
                    <input id="story-attachment" name="attachment" type="file" accept=".pdf,.txt,.md,application/pdf,text/plain"
                      class="mt-3 block w-full text-xs text-white/70 file:mr-3 file:rounded-full file:border-0 file:bg-white/15 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-white/25" />
                  </label>
                  <p class="mt-2.5 font-mono text-[10px] text-white/40">
                    Disimpan di <code class="text-white/65">storage/app/private/attachments</code> &amp; hanya bisa diunduh dengan JWT.
                  </p>
                </div>
              </div>

              <div id="story-form-errors" class="mt-4 hidden rounded-xl border border-[#ff7455]/40 bg-[#ff7455]/10 px-4 py-3 text-xs leading-5 text-[#ffb4a2]" role="alert"></div>

              <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-5">
                <p id="story-form-feedback" class="text-xs text-white/55">File disimpan otomatis menggunakan Laravel Storage Facade.</p>
                <button id="story-submit-btn" type="submit"
                  class="inline-flex items-center gap-2 rounded-full bg-[#c8ff3d] px-6 py-3 text-sm font-bold text-[#10110d] transition-transform hover:-translate-y-0.5 disabled:opacity-50">
                  Unggah ke Storage ↗
                </button>
              </div>
            </form>

            <!-- Right Column: Profile Avatar Upload + JWT Session Inspector -->
            <div class="space-y-6">
              <!-- Profile & Avatar Upload Card -->
              <form id="profile-form" class="rounded-[2rem] border border-white/10 bg-[#10110d] p-6"
                enctype="multipart/form-data">
                <div class="flex items-center justify-between">
                  <span class="font-mono text-[11px] uppercase tracking-widest text-[#c8ff3d]">Profil &amp; Avatar Upload</span>
                  <span class="font-mono text-[10px] text-white/45">Public Disk</span>
                </div>

                <div class="mt-5 flex items-center gap-4">
                  <div class="relative shrink-0">
                    <img id="profile-avatar-img" src="" alt="Foto profil"
                      class="hidden size-16 rounded-full border-2 border-[#c8ff3d]/60 object-cover" />
                    <div id="profile-avatar-fallback"
                      class="grid size-16 place-items-center rounded-full bg-[#c8ff3d]/15 font-mono text-lg font-bold text-[#c8ff3d] ring-1 ring-[#c8ff3d]/40">
                      FP
                    </div>
                  </div>
                  <div class="min-w-0 flex-1">
                    <p id="profile-email-display" class="truncate font-mono text-xs text-white/50">user@flipplay.id</p>
                    <label class="mt-2 inline-block cursor-pointer rounded-full border border-white/20 px-3 py-1.5 text-xs font-semibold text-white transition hover:border-[#c8ff3d] hover:text-[#c8ff3d]">
                      Pilih Foto Baru
                      <input id="profile-avatar-input" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="hidden" />
                    </label>
                    <button id="delete-avatar-btn" type="button"
                      class="ml-1.5 hidden rounded-full border border-[#ff7455]/40 px-3 py-1.5 text-xs font-semibold text-[#ff927a] transition hover:bg-[#ff7455]/15">
                      Hapus
                    </button>
                  </div>
                </div>

                <div class="mt-5 space-y-3.5">
                  <label class="block">
                    <span class="mb-1.5 block text-xs text-white/60">Nama Tampilan</span>
                    <input id="profile-name-input" name="name" type="text" required
                      class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-3.5 py-2.5 text-sm outline-none focus:border-[#c8ff3d]" />
                  </label>
                  <label class="block">
                    <span class="mb-1.5 block text-xs text-white/60">Bio Singkat</span>
                    <input id="profile-bio-input" name="bio" type="text" placeholder="Kurator anime &amp; light novel"
                      class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-3.5 py-2.5 text-sm outline-none focus:border-[#c8ff3d]" />
                  </label>
                </div>

                <button type="submit"
                  class="mt-5 w-full rounded-full bg-[#f4f4ed] px-5 py-2.5 text-xs font-bold text-[#10110d] transition hover:bg-[#c8ff3d]">
                  Simpan Profil &amp; Unggah Avatar
                </button>
              </form>

              <!-- JWT Session Inspector Card -->
              <div class="rounded-[2rem] border border-white/10 bg-[#10110d] p-6">
                <div class="flex items-center justify-between">
                  <span class="font-mono text-[11px] uppercase tracking-widest text-[#c8ff3d]">Sesi Autentikasi JWT</span>
                  <span class="inline-flex items-center gap-1.5 rounded-full bg-[#c8ff3d]/15 px-2.5 py-0.5 font-mono text-[10px] text-[#c8ff3d]">
                    <span class="size-1.5 rounded-full bg-[#c8ff3d]"></span> Verified
                  </span>
                </div>

                <div class="mt-4 space-y-2 rounded-xl border border-white/10 bg-black/40 p-3.5 font-mono text-[11px]">
                  <div class="flex justify-between gap-2">
                    <span class="text-white/40">Algoritma:</span>
                    <span id="jwt-algo" class="text-white">HS256</span>
                  </div>
                  <div class="flex justify-between gap-2">
                    <span class="text-white/40">Berakhir pada:</span>
                    <span id="jwt-exp" class="text-white">-</span>
                  </div>
                  <div class="pt-1">
                    <span class="text-white/40">Bearer Token:</span>
                    <p id="jwt-token-preview" class="mt-1 truncate rounded bg-white/5 px-2 py-1 text-[10px] text-[#c8ff3d]">eyJ...</p>
                  </div>
                </div>

                <div class="mt-4 flex gap-2.5">
                  <button id="jwt-refresh-btn" type="button"
                    class="flex-1 rounded-full border border-[#c8ff3d]/40 bg-[#c8ff3d]/10 px-3 py-2 text-xs font-bold text-[#c8ff3d] transition hover:bg-[#c8ff3d]/20">
                    Refresh Token
                  </button>
                  <button id="jwt-copy-btn" type="button"
                    class="rounded-full border border-white/15 px-3.5 py-2 text-xs font-semibold text-white/75 transition hover:border-white hover:text-white">
                    Salin
                  </button>
                  <button id="jwt-logout-btn" type="button"
                    class="rounded-full border border-[#ff7455]/40 px-3.5 py-2 text-xs font-semibold text-[#ff927a] transition hover:bg-[#ff7455]/15">
                    Logout
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- File Storage Telemetry Panel -->
          <div class="rounded-[2rem] border border-white/10 bg-[#10110d] p-6 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
              <div>
                <span class="font-mono text-[11px] uppercase tracking-widest text-[#c8ff3d]">Laravel Filesystem Monitor</span>
                <h3 class="mt-1 text-xl font-bold">Ringkasan File Storage Akun Anda</h3>
              </div>
              <div class="flex flex-wrap gap-3 font-mono text-xs">
                <div class="rounded-xl border border-white/10 bg-white/[0.03] px-4 py-2.5">
                  <span class="block text-[10px] text-white/45">Public Disk</span>
                  <span id="stat-public-count" class="text-base font-bold text-[#c8ff3d]">0</span> file
                </div>
                <div class="rounded-xl border border-white/10 bg-white/[0.03] px-4 py-2.5">
                  <span class="block text-[10px] text-white/45">Private Local Disk</span>
                  <span id="stat-private-count" class="text-base font-bold text-white">0</span> file
                </div>
                <div class="rounded-xl border border-white/10 bg-white/[0.03] px-4 py-2.5">
                  <span class="block text-[10px] text-white/45">Total Ukuran</span>
                  <span id="stat-total-kb" class="text-base font-bold text-white">0 KB</span>
                </div>
              </div>
            </div>

            <div id="storage-file-list" class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
              <!-- Diisi dinamis oleh JS dari GET /api/storage/summary -->
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Fitur Section -->
    <section id="fitur" class="scroll-mt-20 bg-[#c8ff3d] px-5 py-24 text-[#10110d] sm:px-8 lg:px-14 lg:py-32">
      <div class="mx-auto max-w-[1440px]">
        <div class="reveal-item grid gap-14 lg:grid-cols-[1.15fr_.85fr]" data-scroll-reveal>
          <div>
            <p class="mb-5 text-xs font-bold uppercase tracking-[0.22em]">Arsitektur Lanjutan Laravel</p>
            <h2 class="max-w-3xl text-5xl font-bold leading-[0.95] tracking-[-0.06em] sm:text-7xl">Satu akun JWT untuk
              semua duniamu.</h2>
          </div>
          <ol class="flex flex-col justify-end gap-2">
            <li class="flex items-center justify-between border-t border-black/25 py-4"><span
                class="flex items-center gap-4 font-semibold"><span class="font-mono text-xs opacity-50">01</span>
                Autentikasi Stateless dengan JWT Bearer (HS256)</span><span aria-hidden="true">›</span></li>
            <li class="flex items-center justify-between border-t border-black/25 py-4"><span
                class="flex items-center gap-4 font-semibold"><span class="font-mono text-xs opacity-50">02</span>
                Validasi File Upload Gambar &amp; Dokumen Panduan</span><span aria-hidden="true">›</span></li>
            <li class="flex items-center justify-between border-t border-black/25 py-4"><span
                class="flex items-center gap-4 font-semibold"><span class="font-mono text-xs opacity-50">03</span>
                Pemisahan File Storage Public &amp; Private Disk</span><span aria-hidden="true">›</span></li>
            <li class="flex items-center justify-between border-t border-black/25 py-4"><span
                class="flex items-center gap-4 font-semibold"><span class="font-mono text-xs opacity-50">04</span>
                Pembersihan Otomatis File Lama saat Update/Hapus</span><span aria-hidden="true">›</span></li>
          </ol>
        </div>

        <article
          class="reveal-item mt-20 grid overflow-hidden border border-black/20 bg-[#171812] sm:grid-cols-[1.2fr_.8fr]"
          data-scroll-reveal>
          <div class="relative min-h-[380px] overflow-hidden sm:min-h-[520px]">
            <img
              src="https://images.unsplash.com/photo-1766465738586-b75e63349e30?crop=entropy&cs=tinysrgb&fit=crop&fm=jpg&q=85&w=1200"
              alt="Jalan kota dengan pantulan lampu neon di malam hari"
              class="absolute inset-0 h-full w-full object-cover opacity-80" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
            <div class="absolute bottom-0 left-0 p-7 text-white sm:p-10">
              <span
                class="rounded-full border border-white/40 px-3 py-1 text-xs font-bold uppercase tracking-widest">Sedang
                trending</span>
              <h3 class="mt-5 text-3xl font-bold tracking-[-0.04em] sm:text-5xl">Midnight Echo</h3>
              <p class="mt-2 text-sm text-white/65">S1 • E08 — Suara dari masa lalu</p>
            </div>
          </div>
          <div class="flex flex-col justify-between p-7 text-white sm:p-10">
            <div class="flex items-center justify-between"><span
                class="text-xs font-bold uppercase tracking-[0.2em] text-[#c8ff3d]">Lanjutkan</span><span
                class="text-sm text-white/45">18:42 / 24:10</span></div>
            <div class="my-14">
              <div class="mx-auto grid size-28 place-items-center rounded-full border border-white/20 bg-white/5"><span
                  class="grid size-16 place-items-center rounded-full bg-[#c8ff3d] text-black"><svg class="ml-1 size-7"
                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M8.5 6.2v11.6a1 1 0 0 0 1.52.85l9.14-5.8a1 1 0 0 0 0-1.7l-9.14-5.8a1 1 0 0 0-1.52.85Z">
                    </path>
                  </svg></span></div>
            </div>
            <div>
              <div class="h-1 overflow-hidden rounded-full bg-white/15">
                <div class="h-full w-[78%] bg-[#c8ff3d]"></div>
              </div>
              <p class="mt-5 text-sm leading-6 text-white/55">Mulai di ponsel, lanjutkan di laptop. Ceritamu selalu
                menunggumu.</p>
            </div>
          </div>
        </article>
      </div>
    </section>

    <!-- Kontak Section (with Optional File Attachment to Laravel Backend) -->
    <section id="kontak" class="scroll-mt-20 px-5 py-24 sm:px-8 lg:px-14 lg:py-32">
      <div class="mx-auto grid max-w-[1440px] gap-16 lg:grid-cols-[.8fr_1.2fr]">
        <div class="reveal-item" data-scroll-reveal>
          <p class="mb-5 text-xs font-bold uppercase tracking-[0.22em] text-[#c8ff3d]">Hubungi kami</p>
          <h2 class="text-5xl font-bold leading-[0.95] tracking-[-0.06em] sm:text-7xl">Punya cerita untuk dibagikan?
          </h2>
          <p class="mt-7 max-w-md leading-7 text-white/55">Kami ingin mendengarnya. Kirim pertanyaan, ide kolaborasi,
            atau lampirkan dokumen proposal langsung ke server FlipPlay.</p>
          <a href="mailto:hello@flipplay.id"
            class="mt-10 inline-flex items-center gap-2 border-b border-[#c8ff3d] pb-1 font-semibold text-[#c8ff3d]">hello@flipplay.id
            <span aria-hidden="true">↗</span></a>
        </div>

        <form id="contact-form" class="reveal-item grid gap-x-6 gap-y-8 sm:grid-cols-2" enctype="multipart/form-data"
          data-scroll-reveal>
          <label class="block"><span class="mb-3 block text-sm font-semibold">Nama lengkap</span><input required
              name="name" type="text" autocomplete="name" placeholder="Nama kamu"
              class="w-full border-b border-white/20 bg-transparent py-4 text-base outline-none transition-colors placeholder:text-white/25 focus:border-[#c8ff3d]" /></label>
          <label class="block"><span class="mb-3 block text-sm font-semibold">Email</span><input required name="email"
              type="email" autocomplete="email" placeholder="kamu@email.com"
              class="w-full border-b border-white/20 bg-transparent py-4 text-base outline-none transition-colors placeholder:text-white/25 focus:border-[#c8ff3d]" /></label>
          <label class="block sm:col-span-2"><span class="mb-3 block text-sm font-semibold">Topik</span><select required
              name="topic"
              class="w-full border-b border-white/20 bg-[#10110d] py-4 text-base text-white/70 outline-none transition-colors focus:border-[#c8ff3d]">
              <option value="" disabled selected>Pilih topik pesan</option>
              <option value="general">Pertanyaan umum</option>
              <option value="partnership">Kolaborasi &amp; kemitraan</option>
              <option value="feedback">Saran produk</option>
            </select></label>
          <label class="block sm:col-span-2"><span class="mb-3 block text-sm font-semibold">Pesan</span><textarea
              required name="message" rows="4" placeholder="Ceritakan lebih banyak..."
              class="w-full resize-none border-b border-white/20 bg-transparent py-4 text-base outline-none transition-colors placeholder:text-white/25 focus:border-[#c8ff3d]"></textarea></label>
          <label class="block sm:col-span-2">
            <span class="mb-2 block text-sm font-semibold">Lampiran Opsional <span class="font-mono text-xs font-normal text-white/45">(JPG/PNG/PDF/TXT · Maks 3 MB · Private Storage)</span></span>
            <input name="attachment" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf,.txt"
              class="mt-1 block w-full text-xs text-white/70 file:mr-4 file:rounded-full file:border-0 file:bg-white/10 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#c8ff3d] hover:file:text-[#10110d]" />
          </label>
          <div class="flex flex-col gap-4 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
            <p id="form-status" class="text-sm text-[#c8ff3d] opacity-0 transition-opacity" role="status">Pesan
              diterima. Kami akan segera menghubungimu.</p>
            <button type="submit"
              class="inline-flex items-center justify-center gap-3 rounded-full bg-[#c8ff3d] px-7 py-4 font-bold text-[#10110d] transition-transform hover:-translate-y-1">Kirim
              pesan <span aria-hidden="true">↗</span></button>
          </div>
        </form>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="border-t border-white/10 px-5 pb-8 pt-16 sm:px-8 lg:px-14">
    <div class="mx-auto max-w-[1440px]">
      <div class="flex flex-col gap-10 pb-14 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <a href="#beranda" class="text-2xl font-bold tracking-[-0.04em]">FlipPlay</a>
          <p class="mt-5 max-w-xs text-sm leading-6 text-white/45">Semua cerita yang kamu suka, dalam satu pengalaman
            tanpa jeda. Didukung Laravel 12, JWT Auth, dan Laravel Storage.</p>
        </div>
        <nav class="flex flex-wrap gap-x-8 gap-y-4 text-sm font-medium text-white/60" aria-label="Navigasi footer">
          <a href="#jelajahi" class="hover:text-white">Ruang Kurasi</a>
          <a href="/creator-studio" data-creator-nav class="hidden hover:text-white">Creator Studio</a>
          <a href="#fitur" class="hover:text-white">Fitur</a>
          <a href="#kontak" class="hover:text-white">Kontak</a>
        </nav>
      </div>
      <div
        class="flex flex-col gap-3 border-t border-white/10 pt-7 text-xs text-white/35 sm:flex-row sm:justify-between">
        <p>© 2026 FlipPlay. Semua hak dilindungi.</p>
        <p>Proyek Praktikum Lanjutan — Laravel · JWT · File Upload · File Storage.</p>
      </div>
    </div>
  </footer>

  <!-- Auth Modal (JWT Login & Register) -->
  <div id="auth-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/80 p-4 backdrop-blur-md"
    role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
    <div class="relative w-full max-w-md rounded-[2rem] border border-white/15 bg-[#141610] p-7 shadow-2xl sm:p-8">
      <button id="close-auth-modal" type="button" aria-label="Tutup modal"
        class="absolute right-5 top-5 grid size-9 place-items-center rounded-full border border-white/15 text-white/65 transition hover:border-white hover:text-white">
        ✕
      </button>

      <p class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#c8ff3d]">JWT Authentication</p>
      <h3 id="auth-modal-title" class="mt-2 text-2xl font-bold tracking-[-0.03em]">Masuk ke FlipPlay</h3>

      <div class="mt-5 grid grid-cols-2 rounded-full border border-white/15 bg-black/30 p-1">
        <button type="button" data-auth-tab="login"
          class="auth-tab rounded-full bg-[#c8ff3d] py-2 text-xs font-bold text-[#10110d] transition">
          Masuk
        </button>
        <button type="button" data-auth-tab="register"
          class="auth-tab rounded-full py-2 text-xs font-semibold text-white/65 transition hover:text-white">
          Daftar Baru
        </button>
      </div>

      <p id="auth-error" class="mt-4 hidden rounded-xl border border-[#ff7455]/40 bg-[#ff7455]/10 px-3.5 py-2.5 text-xs text-[#ff927a]"></p>

      <!-- Login Form -->
      <form id="login-form" class="mt-5 space-y-4">
        <label class="block">
          <span class="mb-1.5 block text-xs font-semibold text-white/70">Email</span>
          <input name="email" type="email" required value="kurator@flipplay.id" placeholder="kurator@flipplay.id"
            class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]" />
        </label>
        <label class="block">
          <span class="mb-1.5 block text-xs font-semibold text-white/70">Kata Sandi</span>
          <input name="password" type="password" required value="password123" placeholder="Minimal 6 karakter"
            class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]" />
        </label>
        <button type="submit"
          class="mt-2 w-full rounded-full bg-[#c8ff3d] py-3.5 text-sm font-bold text-[#10110d] transition-transform hover:-translate-y-0.5">
          Masuk &amp; Terbitkan Token JWT
        </button>
        <p class="text-center font-mono text-[11px] text-white/45">
          Demo: kurator@flipplay.id / password123
        </p>
      </form>

      <!-- Register Form -->
      <form id="register-form" class="mt-5 hidden space-y-3.5">
        <label class="block">
          <span class="mb-1.5 block text-xs font-semibold text-white/70">Nama Lengkap</span>
          <input name="name" type="text" required placeholder="Nama kurator"
            class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]" />
        </label>
        <label class="block">
          <span class="mb-1.5 block text-xs font-semibold text-white/70">Email</span>
          <input name="email" type="email" required placeholder="kamu@email.com"
            class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]" />
        </label>
        <label class="block">
          <span class="mb-1.5 block text-xs font-semibold text-white/70">Kata Sandi</span>
          <input name="password" type="password" required minlength="6" placeholder="Minimal 6 karakter"
            class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]" />
        </label>
        <label class="block">
          <span class="mb-1.5 block text-xs font-semibold text-white/70">Konfirmasi Kata Sandi</span>
          <input name="password_confirmation" type="password" required minlength="6" placeholder="Ulangi kata sandi"
            class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm outline-none focus:border-[#c8ff3d]" />
        </label>
        <button type="submit"
          class="mt-2 w-full rounded-full bg-[#c8ff3d] py-3.5 text-sm font-bold text-[#10110d] transition-transform hover:-translate-y-0.5">
          Daftar &amp; Dapatkan Token JWT
        </button>
      </form>
    </div>
  </div>
</body>

</html>
