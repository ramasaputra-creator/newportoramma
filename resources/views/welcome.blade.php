<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portofolio Ramma Saputra - Mahasiswa Informatika dan Web Developer">
  <title>Portfolio | Ramma Saputra</title>

  <script>
    const savedTheme = localStorage.getItem('portfolio-theme');
    document.documentElement.classList.toggle(
      'dark',
      savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches),
    );
  </script>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-900 antialiased transition-colors dark:bg-slate-950 dark:text-slate-100 dark:scheme-dark">
  <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur-lg dark:border-slate-800 dark:bg-slate-950/90">
    <div class="mx-auto flex min-h-18 w-[92%] max-w-7xl flex-wrap items-center justify-between gap-3">
      <a href="{{ route('home') }}#home" class="text-2xl font-black tracking-tight text-slate-950 dark:text-white">
        RAMMA<span class="text-blue-700">.</span>
      </a>
      <div class="flex items-center gap-2">
        <button type="button" data-theme-toggle aria-label="Aktifkan mode malam" aria-pressed="false" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
          <span data-theme-icon aria-hidden="true">☾</span>
          <span data-theme-label>Mode malam</span>
        </button>
        <button id="mobileMenuButton" type="button" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold dark:border-slate-700 md:hidden" aria-expanded="false" aria-controls="primaryNavigation">
          <span class="sr-only">Buka atau tutup menu navigasi</span>
          <span aria-hidden="true">☰</span>
        </button>
      </div>
      <nav id="primaryNavigation" class="hidden w-full flex-col items-start gap-4 pb-4 text-sm text-slate-600 dark:text-slate-300 md:flex md:w-auto md:flex-row md:items-center md:pb-0" aria-label="Navigasi utama">
        <a class="transition hover:text-blue-700" href="{{ route('home') }}#home">Home</a>
        <a class="transition hover:text-blue-700" href="{{ route('home') }}#about">Tentang</a>
        <a class="transition hover:text-blue-700" href="{{ route('home') }}#skills">Keahlian</a>
        <a class="transition hover:text-blue-700" href="{{ route('home') }}#projects">Proyek</a>
        <a class="transition hover:text-blue-700" href="{{ route('home') }}#experience">Pengalaman</a>
        <a class="transition hover:text-blue-700" href="{{ route('home') }}#certificates">Sertifikat</a>
        <a class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white transition hover:bg-blue-800" href="{{ route('contact') }}">Hubungi Saya</a>
      </div>
    </nav>
  </header>

  <main>
    <section id="home" class="mx-auto grid min-h-[36rem] w-[90%] max-w-7xl grid-cols-1 items-center gap-12 py-16 text-center lg:grid-cols-[1.2fr_0.8fr] lg:gap-16 lg:py-24 lg:text-left">
      <div>
        <p class="mb-4 inline-flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-blue-700">
          <span class="size-2 rounded-full bg-emerald-500"></span>
          PORTOFOLIO MAHASISWA
        </p>
        <h1 class="text-4xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-5xl lg:text-6xl">
          Halo, saya<br>
          <span id="profileName" class="text-blue-700">Ramma Saputra.</span>
        </h1>
        <h2 id="profileHeadline" class="mt-4 text-lg font-semibold text-slate-800 dark:text-slate-200">Mahasiswa Informatika</h2>
        <p id="profileBio" class="mx-auto mt-4 max-w-xl text-base leading-7 text-slate-600 dark:text-slate-300 lg:mx-0">
          Saya Ramma Saputra, mahasiswa Informatika di Universitas Teknokrat Indonesia yang tertarik pada pengembangan aplikasi web. Saya terus belajar membangun pengalaman digital yang responsif dan bermanfaat melalui proyek-proyek praktikum.
        </p>
        <div class="mt-7 flex flex-wrap justify-center gap-3 lg:justify-start">
          <a href="{{ route('home') }}#projects" class="rounded-lg bg-blue-700 px-5 py-3 text-sm font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-blue-800 hover:shadow-xl">Lihat Proyek ↗</a>
          <a href="{{ asset('CV_Ramma_Saputra.pdf') }}" download="CV_Ramma_Saputra.pdf" class="rounded-lg border border-blue-200 px-5 py-3 text-sm font-bold text-slate-800 transition hover:border-blue-700 hover:text-blue-700 dark:border-slate-700 dark:text-slate-100">Download CV ↓</a>
          <a href="{{ route('contact') }}" class="rounded-lg border border-blue-200 px-5 py-3 text-sm font-bold text-slate-800 transition hover:border-blue-700 hover:text-blue-700 dark:border-slate-700 dark:text-slate-100">Hubungi Saya</a>
        </div>
        <div class="mt-8 flex flex-wrap justify-center gap-6 text-sm text-slate-600 dark:text-slate-300 lg:justify-start">
          <a id="profileGithub" class="transition hover:text-blue-700" href="https://github.com/ramasaputra-creator" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
          <a id="profileLinkedin" class="transition hover:text-blue-700" href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" hidden>LinkedIn ↗</a>
          <a id="profileEmail" class="transition hover:text-blue-700" href="mailto:ramasaputratekno@gmail.com">Email ↗</a>
        </div>
      </div>
      <div class="relative mx-auto w-full max-w-sm">
        <div class="absolute inset-8 rounded-full bg-blue-400/30 blur-3xl"></div>
        <img id="profileImage" class="relative aspect-square w-full rounded-full border-4 border-blue-100 object-cover shadow-2xl ring-1 ring-blue-600 dark:border-slate-700" src="{{ asset('images/profile.jpeg') }}" alt="Foto profil Ramma Saputra">
        <div class="absolute bottom-4 left-0 flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-xl dark:border-slate-700 dark:bg-slate-900 sm:-left-8">
          <span class="text-2xl text-blue-700" aria-hidden="true">✦</span>
          <div>
            <strong class="text-sm">Creative Developer</strong>
            <p class="text-xs text-slate-500 dark:text-slate-400">Learning & Building</p>
          </div>
        </div>
      </div>
    </section>

    <section id="about" class="mx-auto w-[90%] max-w-7xl scroll-mt-24 py-16">
      <div class="mx-auto mb-10 max-w-3xl text-center">
        <p class="text-xs font-bold tracking-[0.2em] text-blue-700">KENALI SAYA</p>
        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-4xl">Tentang <span class="text-blue-700">Saya</span></h2>
        <p class="mt-3 text-slate-600 dark:text-slate-300">Berkenalan lebih jauh dengan minat dan tujuan karier saya.</p>
      </div>
      <div class="grid gap-6 md:grid-cols-2">
        <article class="rounded-xl border border-slate-200 bg-slate-50 p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900 sm:p-8">
          <span class="text-xs font-bold tracking-widest text-blue-700">01 / PROFILE</span>
          <h3 class="mt-4 text-xl font-bold">Siapa Saya?</h3>
          <p id="aboutProfileBio" class="mt-3 leading-7 text-slate-600 dark:text-slate-300">
            Saya Ramma Saputra, mahasiswa Informatika di Universitas Teknokrat Indonesia yang tertarik pada pengembangan aplikasi web. Saya terus belajar membangun pengalaman digital yang responsif dan bermanfaat melalui proyek-proyek praktikum.
          </p>
        </article>
        <article class="rounded-xl border border-slate-200 bg-slate-50 p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900 sm:p-8">
          <dl class="grid gap-3">
            <div class="flex flex-wrap justify-between gap-2 border-b border-slate-200 py-2 text-sm dark:border-slate-700"><dt class="text-slate-500 dark:text-slate-400">Nama Lengkap</dt><dd id="aboutProfileName" class="font-semibold">Ramma Saputra</dd></div>
            <div class="flex flex-wrap justify-between gap-2 border-b border-slate-200 py-2 text-sm dark:border-slate-700"><dt class="text-slate-500 dark:text-slate-400">Email</dt><dd id="aboutProfileEmail" class="font-semibold">ramasaputratekno@gmail.com</dd></div>
            <div class="flex flex-wrap justify-between gap-2 border-b border-slate-200 py-2 text-sm dark:border-slate-700"><dt class="text-slate-500 dark:text-slate-400">NPM</dt><dd class="font-semibold">{{ $studentIdentity['npm'] }}</dd></div>
            <div class="flex flex-wrap justify-between gap-2 border-b border-slate-200 py-2 text-sm dark:border-slate-700"><dt class="text-slate-500 dark:text-slate-400">Kelas</dt><dd class="font-semibold">{{ $studentIdentity['class'] }}</dd></div>
            <div class="flex flex-wrap justify-between gap-2 border-b border-slate-200 py-2 text-sm dark:border-slate-700"><dt class="text-slate-500 dark:text-slate-400">Kampus</dt><dd class="text-right font-semibold">{{ $studentIdentity['university'] }}</dd></div>
            <div class="flex flex-wrap justify-between gap-2 border-b border-slate-200 py-2 text-sm dark:border-slate-700"><dt class="text-slate-500 dark:text-slate-400">Tanggal Lahir</dt><dd class="font-semibold">{{ $studentIdentity['birthDate'] }}</dd></div>
            <div class="flex flex-wrap justify-between gap-2 border-b border-slate-200 py-2 text-sm dark:border-slate-700"><dt class="text-slate-500 dark:text-slate-400">Framework</dt><dd class="font-semibold">Laravel {{ $laravelVersion }}</dd></div>
            <div class="flex flex-wrap justify-between gap-2 py-2 text-sm"><dt class="text-slate-500 dark:text-slate-400">Database aktif:</dt><dd class="font-semibold">{{ $databaseName }}</dd></div>
          </dl>
          <div class="mt-5 flex flex-wrap gap-3">
            <a href="{{ asset('CV_Ramma_Saputra.pdf') }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">Lihat Resume / CV ↗</a>
            <a href="{{ asset('CV_Ramma_Saputra.pdf') }}" download="CV_Ramma_Saputra.pdf" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-blue-700 hover:text-blue-700 dark:border-slate-700 dark:text-slate-200">Download CV ↓</a>
          </div>
        </article>
      </div>
    </section>

    <section id="skills" class="mx-auto w-[90%] max-w-7xl scroll-mt-24 py-16">
      <div class="mx-auto mb-10 max-w-3xl text-center">
        <p class="text-xs font-bold tracking-[0.2em] text-blue-700">KEMAMPUAN TEKNIS</p>
        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-4xl">Keahlian <span class="text-blue-700">Saya</span></h2>
        <p class="mt-3 text-slate-600 dark:text-slate-300">Teknologi dan tools yang saya pelajari dan gunakan dalam proyek.</p>
      </div>
      <div id="skillsContainer" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-live="polite">
        <div class="h-40 animate-pulse rounded-xl bg-slate-100 dark:bg-slate-800"></div>
        <div class="h-40 animate-pulse rounded-xl bg-slate-100 dark:bg-slate-800"></div>
        <div class="h-40 animate-pulse rounded-xl bg-slate-100 dark:bg-slate-800"></div>
      </div>
      <p id="skillsLoadStatus" class="mt-4 text-center text-sm text-slate-500 dark:text-slate-400" role="status">Memuat keahlian...</p>
    </section>

    <section id="projects" class="mx-auto w-[90%] max-w-7xl scroll-mt-24 py-16">
      <div class="mx-auto mb-10 max-w-3xl text-center">
        <p class="text-xs font-bold tracking-[0.2em] text-blue-700">KARYA PILIHAN</p>
        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-4xl">Proyek <span class="text-blue-700">Saya</span></h2>
        <p class="mt-3 text-slate-600 dark:text-slate-300">Beberapa contoh proyek perkuliahan dan pengembangan aplikasi.</p>
      </div>
      <label class="mx-auto mb-6 block max-w-xl">
        <span class="sr-only">Cari proyek</span>
        <input id="search-project" type="search" placeholder="Cari proyek atau teknologi..." class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500">
      </label>
      <div id="projectsList" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-live="polite">
        <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900" aria-hidden="true">
          <div class="aspect-video animate-pulse bg-slate-100 dark:bg-slate-800"></div>
          <div class="grid gap-3 p-5"><div class="h-5 w-2/3 animate-pulse rounded bg-slate-100 dark:bg-slate-800"></div><div class="h-4 animate-pulse rounded bg-slate-100 dark:bg-slate-800"></div><div class="h-4 w-4/5 animate-pulse rounded bg-slate-100 dark:bg-slate-800"></div></div>
        </article>
        <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900" aria-hidden="true">
          <div class="aspect-video animate-pulse bg-slate-100 dark:bg-slate-800"></div>
          <div class="grid gap-3 p-5"><div class="h-5 w-2/3 animate-pulse rounded bg-slate-100 dark:bg-slate-800"></div><div class="h-4 animate-pulse rounded bg-slate-100 dark:bg-slate-800"></div><div class="h-4 w-4/5 animate-pulse rounded bg-slate-100 dark:bg-slate-800"></div></div>
        </article>
        <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900" aria-hidden="true">
          <div class="aspect-video animate-pulse bg-slate-100 dark:bg-slate-800"></div>
          <div class="grid gap-3 p-5"><div class="h-5 w-2/3 animate-pulse rounded bg-slate-100 dark:bg-slate-800"></div><div class="h-4 animate-pulse rounded bg-slate-100 dark:bg-slate-800"></div><div class="h-4 w-4/5 animate-pulse rounded bg-slate-100 dark:bg-slate-800"></div></div>
        </article>
      </div>
      <p id="projectLoadStatus" class="mt-4 text-center text-sm text-slate-500 dark:text-slate-400" role="status">Memuat proyek...</p>
      <div id="github-stats-container" class="mt-6 flex justify-center" data-username="{{ config('services.github.username') }}"></div>
    </section>

    <section id="experience" class="mx-auto w-[90%] max-w-7xl scroll-mt-24 py-16">
      <div class="mx-auto mb-10 max-w-3xl text-center">
        <p class="text-xs font-bold tracking-[0.2em] text-blue-700">PERJALANAN SAYA</p>
        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-4xl">Pengalaman & <span class="text-blue-700">Pendidikan</span></h2>
        <p class="mt-3 text-slate-600 dark:text-slate-300">Perjalanan belajar dan pengembangan kemampuan saya.</p>
      </div>
      <div id="experienceContainer" class="grid gap-4 border-l-2 border-blue-100 pl-5 dark:border-slate-700 sm:pl-7" aria-live="polite">
        <div class="h-32 animate-pulse rounded-xl bg-slate-100 dark:bg-slate-800"></div>
      </div>
      <p id="experienceLoadStatus" class="mt-4 text-center text-sm text-slate-500 dark:text-slate-400" role="status">Memuat pengalaman...</p>
    </section>

    <section id="certificates" class="mx-auto w-[90%] max-w-7xl scroll-mt-24 py-16">
      <div class="mx-auto mb-10 max-w-3xl text-center">
        <p class="text-xs font-bold tracking-[0.2em] text-blue-700">PENCAPAIAN</p>
        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-4xl">Sertifikasi & <span class="text-blue-700">Penghargaan</span></h2>
        <p class="mt-3 text-slate-600 dark:text-slate-300">Pelatihan dan pencapaian yang mendukung perkembangan kompetensi.</p>
      </div>
      <div id="certificatesContainer" class="grid gap-5 sm:grid-cols-2" aria-live="polite">
        <div class="h-36 animate-pulse rounded-xl bg-slate-100 dark:bg-slate-800"></div>
        <div class="h-36 animate-pulse rounded-xl bg-slate-100 dark:bg-slate-800"></div>
      </div>
      <p id="certificatesLoadStatus" class="mt-4 text-center text-sm text-slate-500 dark:text-slate-400" role="status">Memuat sertifikat...</p>
    </section>
  </main>

  <footer class="mx-auto mt-12 flex w-[90%] max-w-7xl flex-col items-center justify-between gap-5 border-t border-slate-200 py-8 text-center dark:border-slate-800 md:flex-row md:text-left">
    <div class="grid justify-items-center gap-2 md:justify-items-start">
      <a href="{{ route('home') }}#home" class="text-xl font-black tracking-tight text-slate-950 dark:text-white">RAMMA<span class="text-blue-700">.</span></a>
      <p class="text-sm text-slate-500 dark:text-slate-400">© 2026 <span id="footerProfileName">Ramma Saputra</span>. Dibuat dengan semangat belajar.</p>
    </div>
    <nav class="flex flex-wrap justify-center gap-4 text-sm text-slate-600 dark:text-slate-300" aria-label="Tautan cepat">
      <a class="hover:text-blue-700" href="{{ route('home') }}#about">Tentang</a>
      <a class="hover:text-blue-700" href="{{ route('home') }}#skills">Keahlian</a>
      <a class="hover:text-blue-700" href="{{ route('home') }}#projects">Proyek</a>
      <a class="hover:text-blue-700" href="{{ route('contact') }}">Kontak</a>
    </nav>
    <div class="flex flex-wrap items-center justify-center gap-4 text-sm text-slate-600 dark:text-slate-300">
      <a id="footerGithub" class="hover:text-blue-700" href="https://github.com/" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
      <a id="footerLinkedin" class="hover:text-blue-700" href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
      <a class="hover:text-blue-700" href="{{ route('admin') }}">Admin</a>
    </div>
  </footer>
</body>
</html>
