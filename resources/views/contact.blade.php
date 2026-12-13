<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Hubungi Ramma Saputra untuk berdiskusi atau bekerja sama">
  <title>Kontak | Ramma Saputra</title>

  <script>
    const savedTheme = localStorage.getItem('portfolio-theme');
    document.documentElement.classList.toggle(
      'dark',
      savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches),
    );
  </script>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased transition-colors dark:bg-slate-950 dark:text-slate-100 dark:scheme-dark">
  <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur-lg dark:border-slate-800 dark:bg-slate-950/90">
    <div class="mx-auto flex min-h-18 w-[92%] max-w-7xl flex-wrap items-center justify-between gap-3">
      <a href="{{ route('home') }}#home" class="text-2xl font-black tracking-tight text-slate-950 dark:text-white">RAMMA<span class="text-blue-700">.</span></a>
      <nav class="flex flex-wrap items-center justify-end gap-x-4 gap-y-2 text-sm text-slate-600 dark:text-slate-300" aria-label="Navigasi utama">
        <a class="hover:text-blue-700" href="{{ route('home') }}#home">Home</a>
        <a class="hover:text-blue-700" href="{{ route('home') }}#about">Tentang</a>
        <a class="hover:text-blue-700" href="{{ route('home') }}#skills">Keahlian</a>
        <a class="hover:text-blue-700" href="{{ route('home') }}#projects">Proyek</a>
        <a class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800" href="{{ route('contact') }}">Kontak</a>
        <button type="button" data-theme-toggle aria-label="Aktifkan mode malam" aria-pressed="false" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
          <span data-theme-icon aria-hidden="true">☾</span>
          <span data-theme-label>Mode malam</span>
        </button>
      </nav>
    </div>
  </header>

  <main class="mx-auto w-[90%] max-w-7xl py-12 sm:py-20">
    <section class="grid gap-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16">
      <div>
        <p class="text-xs font-bold tracking-[0.2em] text-blue-700">MARI TERHUBUNG</p>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-4xl">Ada ide menarik?<br><span class="text-blue-700">Mari berdiskusi.</span></h1>
        <p class="mt-4 leading-7 text-slate-600 dark:text-slate-300">
          Punya pertanyaan, ide proyek, atau ingin bekerja sama?
          Silakan kirim pesan melalui formulir ini.
        </p>

        <div class="mt-8 grid gap-5">
          <div class="flex items-center gap-4">
            <span class="grid size-11 place-items-center rounded-lg border border-blue-100 bg-blue-50 font-bold text-blue-700 dark:border-slate-700 dark:bg-slate-800" aria-hidden="true">@</span>
            <div class="min-w-0">
              <p class="text-xs text-slate-500 dark:text-slate-400">Email</p>
              <a id="contactProfileEmail" class="break-words text-sm font-medium hover:text-blue-700" href="mailto:ramasaputratekno@gmail.com">ramasaputratekno@gmail.com</a>
            </div>
          </div>
          <div class="flex items-center gap-4">
            <span class="grid size-11 place-items-center rounded-lg border border-blue-100 bg-blue-50 text-xs font-bold text-blue-700 dark:border-slate-700 dark:bg-slate-800" aria-hidden="true">GH</span>
            <div>
              <p class="text-xs text-slate-500 dark:text-slate-400">GitHub</p>
              <a id="contactProfileGithub" class="text-sm font-medium hover:text-blue-700" href="https://github.com/ramasaputra-creator" target="_blank" rel="noopener noreferrer">Lihat profil GitHub ↗</a>
            </div>
          </div>
        </div>
      </div>

      <form id="contactForm" class="grid gap-5 rounded-2xl bg-white dark:bg-slate-900 sm:p-2">
        <div class="form-row grid gap-2">
          <label class="text-sm font-semibold text-slate-700 dark:text-slate-200" for="name">Nama Lengkap</label>
          <input class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500" type="text" id="name" name="name" placeholder="Masukkan nama lengkap" minlength="3" maxlength="100" required>
        </div>
        <div class="form-row grid gap-2">
          <label class="text-sm font-semibold text-slate-700 dark:text-slate-200" for="email">Email</label>
          <input class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500" type="email" id="email" name="email" placeholder="nama@email.com" maxlength="255" required>
        </div>
        <div class="form-row grid gap-2">
          <label class="text-sm font-semibold text-slate-700 dark:text-slate-200" for="subject">Subjek</label>
          <input class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500" type="text" id="subject" name="subject" placeholder="Topik pesan" minlength="3" maxlength="150" required>
        </div>
        <div class="form-row grid gap-2">
          <label class="text-sm font-semibold text-slate-700 dark:text-slate-200" for="message">Pesan</label>
          <textarea class="w-full resize-y rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500" id="message" name="message" rows="5" minlength="10" maxlength="2000" placeholder="Tulis pesan kamu di sini..." required></textarea>
        </div>

        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-60">
          Kirim Pesan <span aria-hidden="true">↗</span>
        </button>
        <p class="text-xs text-slate-500 dark:text-slate-400">Pesan akan dikirim dan disimpan melalui aplikasi.</p>
        <p id="formStatus" class="mt-1 text-sm text-slate-600 dark:text-slate-300" aria-live="polite"></p>
      </form>
    </section>
  </main>

  <footer class="mx-auto flex w-[90%] max-w-7xl flex-col items-center justify-between gap-3 border-t border-slate-200 py-6 text-center text-sm text-slate-500 dark:border-slate-800 dark:text-slate-400 sm:flex-row sm:text-left">
    <a href="{{ route('home') }}#home" class="font-black tracking-tight text-slate-950 dark:text-white">RAMMA<span class="text-blue-700">.</span></a>
    <p>© 2026 Ramma Saputra. Dibuat dengan semangat belajar.</p>
    <a class="font-medium text-blue-700 hover:text-blue-900" href="{{ route('home') }}#home">Kembali ke beranda ↑</a>
  </footer>
</body>
</html>
