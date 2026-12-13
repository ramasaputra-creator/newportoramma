<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Hubungi Ramma Saputra untuk berdiskusi atau bekerja sama">
  <title>Kontak | Ramma Saputra</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
  <header class="navbar">
    <nav class="nav-container">
      <a href="{{ route('home') }}#home" class="logo">RAMMA<span>.</span></a>

      <div class="nav-links">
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
    <section class="section-container section-block">
      <div class="contact-grid">
        <div class="contact-info">
          <p class="eyebrow">MARI TERHUBUNG</p>
          <h1>Ada ide menarik?<br><span class="red-text">Mari berdiskusi.</span></h1>
          <p>
            Punya pertanyaan, ide proyek, atau ingin bekerja sama?
            Silakan kirim pesan melalui formulir ini.
          </p>

          <div class="contact-detail">
            <span class="contact-symbol">@</span>
            <div>
              <small>Email</small>
              <a id="contactProfileEmail" href="mailto:ramasaputratekno@gmail.com">ramasaputratekno@gmail.com</a>
            </div>
          </div>

          <div class="contact-detail">
            <span class="contact-symbol">GH</span>
            <div>
              <small>GitHub</small>
              <a id="contactProfileGithub" href="https://github.com/ramasaputra-creator" target="_blank" rel="noopener noreferrer">Lihat profil GitHub ↗</a>
            </div>
          </div>
        </div>

        <form id="contactForm" class="contact-form rounded-2xl bg-white p-6 shadow-xl ring-1 ring-slate-200 sm:p-8">
          <div class="form-row">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" minlength="3" maxlength="100" required>
          </div>

          <div class="form-row">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="nama@email.com" maxlength="255" required>
          </div>

          <div class="form-row">
            <label for="subject">Subjek</label>
            <input type="text" id="subject" name="subject" placeholder="Topik pesan" minlength="3" maxlength="150" required>
          </div>

          <div class="form-row">
            <label for="message">Pesan</label>
            <textarea id="message" name="message" rows="5" minlength="10" maxlength="2000" placeholder="Tulis pesan kamu di sini..." required></textarea>
          </div>

          <button type="submit" class="btn btn-primary submit-button">
            Kirim Pesan <span>↗</span>
          </button>

          <p class="form-note">
            Pesan akan dikirim dan disimpan melalui aplikasi.
          </p>
          <p id="formStatus" class="form-status" aria-live="polite"></p>
        </form>
      </div>
    </section>
  </main>

  <footer class="footer">
    <a href="{{ route('home') }}#home" class="logo">RAMMA<span>.</span></a>
    <p>© 2026 Ramma Saputra. Dibuat dengan semangat belajar.</p>
    <a href="{{ route('home') }}#home" class="back-to-top">Kembali ke atas ↑</a>
  </footer>

</body>
</html>
