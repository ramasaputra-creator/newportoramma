<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portofolio Ramma Saputra - Mahasiswa Informatika dan Web Developer">
  <title>Portfolio | Ramma Saputra</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-900 antialiased">

  <!-- NAVBAR -->
  <header class="navbar sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur-lg">
    <nav class="nav-container mx-auto flex min-h-[76px] w-[92%] flex-col items-start gap-2 md:flex-row md:items-center md:justify-between md:gap-6">
      <a href="{{ route('home') }}#home" class="logo font-black tracking-tight">RAMMA<span>.</span></a>

      <button id="mobileMenuButton" type="button" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold md:hidden" aria-expanded="false" aria-controls="primaryNavigation">
        <span class="sr-only">Buka atau tutup menu navigasi</span>
        <span aria-hidden="true">☰</span>
      </button>
      <div id="primaryNavigation" class="hidden flex-wrap items-center gap-4 text-xs text-slate-600 md:flex">
        <a href="{{ route('home') }}#home">Home</a>
        <a href="{{ route('home') }}#about">Tentang</a>
        <a href="{{ route('home') }}#skills">Keahlian</a>
        <a href="{{ route('home') }}#projects">Proyek</a>
        <a href="{{ route('home') }}#experience">Pengalaman</a>
        <a href="{{ route('home') }}#certificates">Sertifikat</a>
        <a href="{{ route('contact') }}" class="nav-button">Hubungi Saya</a>
      </div>
    </nav>
  </header>

  <main>

    <!-- 1. PROFILE / HERO -->
    <section id="home" class="hero section-container mx-auto grid w-[90%] max-w-[1120px] grid-cols-1 items-center gap-10 py-15 text-center lg:grid-cols-[1.2fr_0.8fr] lg:gap-[70px] lg:py-[75px] lg:text-left">
      <div class="hero-content">
        <p class="eyebrow"><span class="status-dot"></span> PORTOFOLIO MAHASISWA</p>

        <h1 class="font-bold tracking-tight text-slate-950">
          Halo, saya<br>
          <span id="profileName" class="red-text text-blue-600">Ramma Saputra.</span>
        </h1>

        <h2 id="profileHeadline">Mahasiswa Informatika</h2>

        <p id="profileBio" class="hero-description max-w-xl text-[15px] leading-7 text-slate-600">
          Saya Ramma Saputra, mahasiswa Informatika di Universitas Teknokrat Indonesia yang tertarik pada pengembangan aplikasi web. Saya terus belajar membangun pengalaman digital yang responsif dan bermanfaat melalui proyek-proyek praktikum.
        </p>

        <div class="hero-actions mt-7 flex flex-wrap justify-center gap-3 lg:justify-start">
          <a href="{{ route('home') }}#projects" class="btn btn-primary rounded-lg px-5 py-3 text-sm font-bold shadow-lg transition duration-200">Lihat Proyek ↗</a>
          <a href="{{ asset('CV_Ramma_Saputra.pdf') }}" download="CV_Ramma_Saputra.pdf" class="btn btn-outline rounded-lg px-5 py-3 text-sm font-bold transition duration-200">Download CV ↓</a>
          <a href="{{ route('contact') }}" class="btn btn-outline rounded-lg px-5 py-3 text-sm font-bold transition duration-200">Hubungi Saya</a>
        </div>

        <!-- Social media: ganti URL dengan akun asli -->
        <div class="social-links mt-8 flex flex-wrap justify-center gap-6 text-sm lg:justify-start">
          <a id="profileGithub" href="https://github.com/ramasaputra-creator" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
          <a id="profileLinkedin" href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" hidden>LinkedIn ↗</a>
          <a id="profileEmail" href="mailto:ramasaputratekno@gmail.com">Email ↗</a>
        </div>
      </div>

      <div class="hero-image-wrapper">
        <div class="image-glow"></div>
        <img
          class="profile-image"
          src="{{ asset('images/profile.jpeg') }}"
          alt="Foto profil Ramma Saputra"
        >
        <div class="floating-card">
          <span class="floating-icon">✦</span>
          <div>
            <strong>Creative Developer</strong>
            <p>Learning & Building</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. ABOUT / BIODATA -->
    <section id="about" class="section-container section-block mx-auto w-[90%] max-w-[1120px] scroll-mt-[75px] pt-[100px] pb-[35px] max-md:pt-[70px]">
      <div class="section-heading mx-auto mb-10 max-w-3xl text-center">
        <p class="eyebrow">KENALI SAYA</p>
        <h2>Tentang <span class="red-text">Saya</span></h2>
        <p>Berkenalan lebih jauh dengan minat dan tujuan karier saya.</p>
      </div>

      <div class="about-grid grid gap-6 md:grid-cols-2">
        <div class="about-card rounded-xl border border-slate-200 bg-slate-50 p-7 shadow-sm">
          <span class="card-number">01 / PROFILE</span>
          <h3>Siapa Saya?</h3>
          <p id="aboutProfileBio">
            Saya Ramma Saputra, mahasiswa Informatika di Universitas Teknokrat Indonesia yang tertarik pada pengembangan aplikasi web. Saya terus belajar membangun pengalaman digital yang responsif dan bermanfaat melalui proyek-proyek praktikum.
          </p>
        </div>

        <div class="about-details rounded-xl border border-slate-200 bg-slate-50 p-7 shadow-sm">
          <div class="detail-row">
            <span>Nama Lengkap</span>
            <strong id="aboutProfileName">Ramma Saputra</strong>
          </div>
          <div class="detail-row">
            <span>Email</span>
            <strong id="aboutProfileEmail">ramasaputratekno@gmail.com</strong>
          </div>
          <div class="detail-row">
            <span>NPM</span>
            <strong>{{ $studentIdentity['npm'] }}</strong>
          </div>
          <div class="detail-row">
            <span>Kelas</span>
            <strong>{{ $studentIdentity['class'] }}</strong>
          </div>
          <div class="detail-row">
            <span>Kampus</span>
            <strong>{{ $studentIdentity['university'] }}</strong>
          </div>
          <div class="detail-row">
            <span>Tanggal Lahir</span>
            <strong>{{ $studentIdentity['birthDate'] }}</strong>
          </div>
          <div class="detail-row">
            <span>Framework</span>
            <strong>Laravel {{ $laravelVersion }}</strong>
          </div>
          <div class="detail-row">
            <span>Database aktif:</span>
            <strong>{{ $databaseName }}</strong>
          </div>

          <!-- Ganti URL dengan link CV PDF milikmu -->


<div class="cv-buttons">

    <!-- Tombol untuk melihat CV -->
    <a href="{{ asset('CV_Ramma_Saputra.pdf') }}"
       target="_blank"
       rel="noopener noreferrer"
       class="btn-cv">
        Lihat Resume / CV ↗
    </a>

    <!-- Tombol untuk download CV -->
    <a href="{{ asset('CV_Ramma_Saputra.pdf') }}"
       download="CV_Ramma_Saputra.pdf"
       class="btn-download">
        Download CV ↓
    </a>

</div>


        </div>
      </div>
    </section>

    <!-- 3. SKILLS -->
    <section id="skills" class="section-container section-block mx-auto w-[90%] max-w-[1120px] scroll-mt-[75px] pt-[100px] pb-[35px] max-md:pt-[70px]">
      <div class="section-heading mx-auto mb-10 max-w-3xl text-center">
        <p class="eyebrow">KEMAMPUAN TEKNIS</p>
        <h2>Keahlian <span class="red-text">Saya</span></h2>
        <p>Teknologi dan tools yang saya pelajari dan gunakan dalam proyek.</p>
      </div>

      <div id="skillsContainer" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-live="polite">
        <div class="h-40 animate-pulse rounded-xl bg-slate-100"></div>
        <div class="h-40 animate-pulse rounded-xl bg-slate-100"></div>
        <div class="h-40 animate-pulse rounded-xl bg-slate-100"></div>
      </div>
      <p id="skillsLoadStatus" class="small-note" role="status">Memuat keahlian...</p>

      <div class="hidden">

        <article class="skill-category rounded-xl border border-slate-200 bg-slate-50 p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
          <h3><span class="category-mark">01</span> Frontend</h3>
          <div class="skill-list">
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <path fill="#E34F26" d="M6 3h28l-3 30-11 4-11-4z"/>
                <path fill="#F06529" d="M20 6h11l-2.5 25L20 34z"/>
                <path fill="#fff" d="M11 10h19l-.5 4H15l.5 4h13l-1.5 11-7 2-7-2-.5-6h4l.5 3 3 1 3-1 .5-4H13z"/>
              </svg>
              <span>HTML5</span>
            </div>
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <path fill="#1572B6" d="M6 3h28l-3 30-11 4-11-4z"/>
                <path fill="#33A9DC" d="M20 6h11l-2.5 25L20 34z"/>
                <path fill="#fff" d="M11 10h19l-.5 4H15l.5 4h13l-1 10-7.5 2-7-2-.5-5h4l.5 2 3 1 3-1 .5-3H13z"/>
              </svg>
              <span>CSS3</span>
            </div>
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <path fill="#38BDF8" d="M20 4c-6 0-10 2-14 6 5-2 9-2 13 1-7-1-12 1-16 5 5-1 9 0 12 3-5 0-8 2-11 5 6-2 11-1 16 3 6-4 11-5 16-3-3-3-6-5-11-5 3-3 7-4 12-3-4-4-9-6-16-5 4-3 8-3 13-1-4-4-8-6-14-6z"/>
              </svg>
              <span>Tailwind CSS</span>
            </div>
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <rect x="3" y="3" width="34" height="34" rx="5" fill="#F7DF1E"/>
                <path d="M21 27c1 2 2 3 5 3 2 0 3-1 3-2 0-2-2-2-4-3-3-1-5-3-5-6 0-3 2-5 6-5 3 0 5 1 6 4l-4 2c-1-2-1-2-2-2-2 0-2 1-2 2 0 1 1 2 3 2 4 2 6 3 6 7 0 4-3 6-7 6-4 0-6-2-7-5zM6 27l4-1c0 2 1 3 2 3s2-1 2-3V14h5v13c0 5-3 7-7 7-4 0-6-3-6-7z" fill="#111"/>
              </svg>
              <span>JavaScript</span>
            </div>
          </div>
        </article>

        <article class="skill-category rounded-xl border border-slate-200 bg-slate-50 p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
          <h3><span class="category-mark">02</span> Backend & Database</h3>
          <div class="skill-list">
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <rect x="3" y="4" width="34" height="32" rx="5" fill="#777BB4"/>
                <text x="20" y="26" font-size="15" font-weight="bold" text-anchor="middle" fill="#fff">php</text>
              </svg>
              <span>PHP</span>
            </div>
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <path fill="#F9322C" d="M20 3 3 12v16l17 9 17-9V12z"/>
                <path fill="#fff" d="M20 10 10 16v3l10-5 10 5v-3zM10 22l10 6 10-6v-3l-10 6-10-6z"/>
              </svg>
              <span>Laravel</span>
            </div>
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <ellipse cx="20" cy="9" rx="14" ry="6" fill="#00758F"/>
                <path d="M6 9v20c0 8 28 8 28 0V9c0 8-28 8-28 0z" fill="#00758F"/>
                <ellipse cx="20" cy="19" rx="14" ry="6" fill="#00A4C7"/>
                <ellipse cx="20" cy="29" rx="14" ry="6" fill="#00758F"/>
              </svg>
              <span>MySQL</span>
            </div>
          </div>
        </article>

        <article class="skill-category rounded-xl border border-slate-200 bg-slate-50 p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
          <h3><span class="category-mark">03</span> Tools & Design</h3>
          <div class="skill-list">
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <path fill="#F05032" d="M20 4 36 13v14L20 36 4 27V13z"/>
                <path fill="none" stroke="#fff" stroke-width="3" d="M13 12 27 28M27 12 13 28"/>
              </svg>
              <span>Git</span>
            </div>
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <path fill="#fff" d="M20 4C11 4 8 9 8 14c0 4 2 6 5 7-4 1-6 4-6 8 0 5 4 8 9 8 6 0 10-4 10-10V14c0-6-2-10-6-10z"/>
                <path fill="#181717" d="M20 4C11 4 8 9 8 14c0 4 2 6 5 7-4 1-6 4-6 8 0 5 4 8 9 8 6 0 10-4 10-10V14c0-6-2-10-6-10z"/>
                <path fill="#fff" d="M20 8c-4 0-7 2-7 6s3 6 7 6 7-2 7-6-3-6-7-6z"/>
              </svg>
              <span>GitHub</span>
            </div>
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <rect x="4" y="3" width="32" height="34" rx="5" fill="#007ACC"/>
                <path fill="#fff" d="M11 15h18v3h-7v13h-4V18h-7z"/>
              </svg>
              <span>VS Code</span>
            </div>
            <div class="skill-item">
              <svg viewBox="0 0 40 40" aria-hidden="true">
                <path fill="#F24E1E" d="M14 3h6v11h-6a5.5 5.5 0 0 1 0-11z"/>
                <path fill="#FF7262" d="M20 3h6a5.5 5.5 0 0 1 0 11h-6z"/>
                <path fill="#A259FF" d="M14 14h6v11h-6a5.5 5.5 0 0 1 0-11z"/>
                <circle cx="25.5" cy="19.5" r="5.5" fill="#1ABCFE"/>
                <path fill="#0ACF83" d="M14 25h6v6a5.5 5.5 0 1 1-6-6z"/>
              </svg>
              <span>Figma</span>
            </div>
          </div>
        </article>

      </div>
    </section>

    <!-- 4. PROJECTS -->
    <section id="projects" class="section-container section-block mx-auto w-[90%] max-w-[1120px] scroll-mt-[75px] pt-[100px] pb-[35px] max-md:pt-[70px]">
      <div class="section-heading mx-auto mb-10 max-w-3xl text-center">
        <p class="eyebrow">KARYA PILIHAN</p>
        <h2>Proyek <span class="red-text">Saya</span></h2>
        <p>Beberapa contoh proyek perkuliahan dan pengembangan aplikasi.</p>
      </div>

      <label class="mx-auto mb-6 block max-w-xl">
        <span class="sr-only">Cari proyek</span>
        <input id="search-project" type="search" placeholder="Cari proyek atau teknologi..." class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
      </label>
      <div id="projectsList" class="projects-grid grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-live="polite">
        <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-hidden="true">
          <div class="aspect-video animate-pulse bg-slate-100"></div>
          <div class="grid gap-3 p-5">
            <div class="h-5 w-2/3 animate-pulse rounded bg-slate-100"></div>
            <div class="h-4 animate-pulse rounded bg-slate-100"></div>
            <div class="h-4 w-4/5 animate-pulse rounded bg-slate-100"></div>
          </div>
        </article>
        <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-hidden="true">
          <div class="aspect-video animate-pulse bg-slate-100"></div>
          <div class="grid gap-3 p-5">
            <div class="h-5 w-2/3 animate-pulse rounded bg-slate-100"></div>
            <div class="h-4 animate-pulse rounded bg-slate-100"></div>
            <div class="h-4 w-4/5 animate-pulse rounded bg-slate-100"></div>
          </div>
        </article>
        <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-hidden="true">
          <div class="aspect-video animate-pulse bg-slate-100"></div>
          <div class="grid gap-3 p-5">
            <div class="h-5 w-2/3 animate-pulse rounded bg-slate-100"></div>
            <div class="h-4 animate-pulse rounded bg-slate-100"></div>
            <div class="h-4 w-4/5 animate-pulse rounded bg-slate-100"></div>
          </div>
        </article>
      </div>
      <p id="projectLoadStatus" class="small-note" role="status">Memuat proyek...</p>
      <div id="github-stats-container" class="mt-6 flex justify-center" data-username="{{ config('services.github.username') }}"></div>
    </section>

    <!-- 5. EXPERIENCE & EDUCATION -->
    <section id="experience" class="section-container section-block mx-auto w-[90%] max-w-[1120px] scroll-mt-[75px] pt-[100px] pb-[35px] max-md:pt-[70px]">
      <div class="section-heading mx-auto mb-10 max-w-3xl text-center">
        <p class="eyebrow">PERJALANAN SAYA</p>
        <h2>Pengalaman & <span class="red-text">Pendidikan</span></h2>
        <p>Perjalanan belajar dan pengembangan kemampuan saya.</p>
      </div>

      <div id="experienceContainer" class="timeline" aria-live="polite">
        <div class="h-32 animate-pulse rounded-xl bg-slate-100"></div>
      </div>
      <div class="hidden">

        <article class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <span class="timeline-period">2024 — Sekarang</span>
            <h3>Mahasiswa Informatika</h3>
            <h4>Perguruan Tinggi / Universitas</h4>
            <ul>
              <li>Mempelajari dasar pemrograman dan pengembangan aplikasi.</li>
              <li>Mengerjakan proyek perkuliahan berbasis website dan mobile.</li>
              <li>Mengembangkan kemampuan analisis, desain, dan pemecahan masalah.</li>
            </ul>
          </div>
        </article>

        <article class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-card">
            <span class="timeline-period">Pengalaman Proyek</span>
            <h3>Student Web Developer</h3>
            <h4>Proyek Praktikum & Pribadi</h4>
            <ul>
              <li>Membuat antarmuka website menggunakan HTML dan CSS.</li>
              <li>Mempelajari pengolahan data menggunakan PHP dan MySQL.</li>
              <li>Mengembangkan aplikasi mobile menggunakan Flutter.</li>
            </ul>
          </div>
        </article>

      </div>
      <p id="experienceLoadStatus" class="small-note" role="status">Memuat pengalaman...</p>
      <p class="small-note hidden">
        Sesuaikan nama universitas, periode, dan pengalaman dengan data asli kamu.
      </p>
    </section>

    <!-- 6. CERTIFICATES -->
    <section id="certificates" class="section-container section-block mx-auto w-[90%] max-w-[1120px] scroll-mt-[75px] pt-[100px] pb-[35px] max-md:pt-[70px]">
      <div class="section-heading mx-auto mb-10 max-w-3xl text-center">
        <p class="eyebrow">PENCAPAIAN</p>
        <h2>Sertifikasi & <span class="red-text">Penghargaan</span></h2>
        <p>Pelatihan dan pencapaian yang mendukung perkembangan kompetensi.</p>
      </div>

      <div id="certificatesContainer" class="certificates-grid grid gap-5 sm:grid-cols-2" aria-live="polite">
        <div class="h-36 animate-pulse rounded-xl bg-slate-100"></div>
        <div class="h-36 animate-pulse rounded-xl bg-slate-100"></div>
      </div>
      <p id="certificatesLoadStatus" class="small-note" role="status">Memuat sertifikat...</p>
      <div class="hidden">
        <article class="certificate-card rounded-xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
          <div class="certificate-icon">
            <svg viewBox="0 0 48 48" aria-hidden="true">
              <path d="M10 5h22l7 7v31H10z" fill="none" stroke="currentColor" stroke-width="2.5"/>
              <path d="M31 5v9h8M16 22h17M16 28h17M16 34h10" fill="none" stroke="currentColor" stroke-width="2.5"/>
              <circle cx="36" cy="36" r="8" fill="#E50914" stroke="#111" stroke-width="1.5"/>
              <path d="m32 36 3 3 5-6" fill="none" stroke="#fff" stroke-width="2"/>
            </svg>
          </div>
          <div>
            <span class="certificate-year">TAHUN: SESUAIKAN</span>
            <h3>Pelatihan Web Development</h3>
            <p>Lembaga penyelenggara pelatihan</p>
            <span class="certificate-status">Contoh data — ganti dengan sertifikat asli</span>
          </div>
        </article>

        <article class="certificate-card rounded-xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
          <div class="certificate-icon">
            <svg viewBox="0 0 48 48" aria-hidden="true">
              <circle cx="24" cy="17" r="12" fill="none" stroke="currentColor" stroke-width="2.5"/>
              <path d="m17 27-3 16 10-5 10 5-3-16" fill="#E50914" stroke="currentColor" stroke-width="2"/>
              <path d="m19 17 4 4 7-8" fill="none" stroke="currentColor" stroke-width="2.5"/>
            </svg>
          </div>
          <div>
            <span class="certificate-year">TAHUN: SESUAIKAN</span>
            <h3>Seminar Teknologi Informasi</h3>
            <p>Lembaga atau penyelenggara seminar</p>
            <span class="certificate-status">Contoh data — ganti dengan sertifikat asli</span>
          </div>
        </article>
      </div>
    </section>

  </main>

  <!-- FOOTER -->
  <footer class="footer mx-auto flex w-[90%] flex-col items-center justify-between gap-4 border-t border-slate-200 py-6 text-center md:flex-row md:text-left">
    <div class="grid justify-items-center gap-3 md:justify-items-start">
      <a href="{{ route('home') }}#home" class="logo">RAMMA<span>.</span></a>
      <p>© 2026 <span id="footerProfileName">Ramma Saputra</span>. Dibuat dengan semangat belajar.</p>
    </div>
    <nav class="flex flex-wrap justify-center gap-4 text-sm" aria-label="Tautan cepat">
      <a href="{{ route('home') }}#about">Tentang</a>
      <a href="{{ route('home') }}#skills">Keahlian</a>
      <a href="{{ route('home') }}#projects">Proyek</a>
      <a href="{{ route('contact') }}">Kontak</a>
    </nav>
    <div class="flex flex-wrap items-center justify-center gap-4 text-sm">
      <a id="footerGithub" href="https://github.com/" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
      <a id="footerLinkedin" href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
      <a href="{{ route('admin') }}" class="back-to-top">Admin</a>
    </div>
  </footer>

</body>
</html>
