<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Portofolio | Ramma Saputra</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <main id="adminApp" class="mx-auto min-h-screen max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Portfolio CMS</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight">Kelola portofolio</h1>
            </div>
            <a href="{{ route('home') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Lihat portofolio</a>
        </header>

        <p id="adminStatus" class="mb-5 min-h-6 text-sm font-medium text-blue-800" role="status" aria-live="polite"></p>

        <section id="adminLoginPanel" class="mx-auto max-w-md rounded-2xl bg-white p-6 shadow-lg ring-1 ring-slate-200 sm:p-8">
            <h2 class="text-xl font-bold">Masuk administrator</h2>
            <p class="mt-2 text-sm text-slate-600">Gunakan akun admin yang dibuat melalui perintah Artisan.</p>
            <form id="adminLoginForm" class="mt-6 grid gap-4">
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    Email
                    <input type="email" name="email" required autocomplete="username" class="rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    Kata sandi
                    <input type="password" name="password" required autocomplete="current-password" class="rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </label>
                <button type="submit" class="rounded-lg bg-blue-700 px-4 py-2.5 font-semibold text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-200">Masuk</button>
            </form>
        </section>

        <section id="adminDashboard" class="hidden">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-bold">Dashboard admin</h2>
                    <p class="mt-1 text-sm text-slate-600">Kelola konten portofolio secara aman.</p>
                </div>
                <button id="logoutButton" type="button" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Keluar</button>
            </div>

            <section class="mb-10">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-2xl font-bold">Kelola keahlian</h2>
                    <button id="newSkillButton" type="button" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">Tambah keahlian</button>
                </div>
                <div id="adminSkillList" class="mt-4 grid content-start gap-3"></div>
                <dialog id="skillDialog" class="m-auto max-h-[90vh] w-[min(90vw,32rem)] overflow-y-auto rounded-2xl p-0 backdrop:bg-slate-950/40">
                    <form id="adminSkillForm" class="grid content-start gap-4 bg-white p-5 shadow-sm sm:p-6">
                        <h3 id="skillDialogTitle" class="text-lg font-bold">Tambah keahlian</h3>
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700">Nama
                            <input name="name" required maxlength="80" class="rounded-lg border border-slate-300 px-3 py-2">
                        </label>
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700">Kategori
                            <select name="category" required class="rounded-lg border border-slate-300 px-3 py-2">
                                <option>Frontend</option><option>Backend</option><option>Database</option><option>Tools</option>
                            </select>
                        </label>
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700">Tingkat
                            <select name="level" required class="rounded-lg border border-slate-300 px-3 py-2">
                                <option>Beginner</option><option selected>Intermediate</option><option>Advanced</option>
                            </select>
                        </label>
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700">Ikon (opsional)
                            <input name="icon" maxlength="10" class="rounded-lg border border-slate-300 px-3 py-2">
                        </label>
                        <div class="flex gap-2">
                            <button id="saveSkillButton" type="submit" class="flex-1 rounded-lg bg-blue-700 px-4 py-2.5 font-semibold text-white hover:bg-blue-800">Tambah keahlian</button>
                            <button id="cancelSkillEditButton" type="button" class="rounded-lg border border-slate-300 px-4 py-2.5 font-semibold">Batal</button>
                        </div>
                    </form>
                </dialog>
            </section>

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-bold">Kelola proyek</h2>
                    <p class="mt-1 text-sm text-slate-600">Tambah, perbarui, publikasikan, atau hapus proyek.</p>
                </div>
                <button id="newProjectButton" type="button" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">Tambah proyek</button>
            </div>
            <div id="adminProjectList" class="grid content-start gap-3"></div>
            <dialog id="projectDialog" class="m-auto max-h-[90vh] w-[min(90vw,40rem)] overflow-y-auto rounded-2xl p-0 backdrop:bg-slate-950/40">
                <form id="adminProjectForm" class="grid content-start gap-4 bg-white p-5 shadow-sm sm:p-6">
                    <h3 id="projectDialogTitle" class="text-lg font-bold">Tambah proyek</h3>
                    <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                        Judul
                        <input name="title" required maxlength="120" class="rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                        Kategori
                        <input name="category" required maxlength="80" value="Web Development" class="rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                        Ringkasan
                        <input name="summary" maxlength="255" class="rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                        Deskripsi
                        <textarea name="description" rows="4" required maxlength="3000" class="rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"></textarea>
                    </label>
                    <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                        URL gambar (opsional)
                        <input type="url" name="image_url" class="rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <div class="grid gap-2" aria-live="polite">
                        <img id="projectImagePreview" class="hidden aspect-video max-h-56 w-full rounded-lg border border-slate-200 bg-slate-100 object-cover" alt="Pratinjau gambar proyek">
                        <p id="projectImagePreviewStatus" class="text-sm text-slate-500">Belum ada URL gambar.</p>
                    </div>
                    <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                        URL repository (opsional)
                        <input type="url" name="repository_url" class="rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                        URL demo (opsional)
                        <input type="url" name="demo_url" class="rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                        Teknologi (pisahkan dengan koma)
                        <input name="tech_stack" required placeholder="Laravel, Tailwind CSS, MySQL" class="rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                        Keahlian terkait
                        <select id="projectSkills" name="skills" multiple size="4" class="rounded-lg border border-slate-300 px-3 py-2"></select>
                    </label>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="is_published" class="size-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                        Publikasikan proyek
                    </label>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="is_featured" class="size-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                        Proyek unggulan
                    </label>
                    <div class="flex gap-2">
                        <button id="saveProjectButton" type="submit" class="flex-1 rounded-lg bg-blue-700 px-4 py-2.5 font-semibold text-white hover:bg-blue-800">Tambah proyek</button>
                        <button id="cancelEditButton" type="button" class="rounded-lg border border-slate-300 px-4 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    </div>
                </form>
            </dialog>
            <dialog id="projectDeleteDialog" class="m-auto w-[min(90vw,28rem)] rounded-2xl p-0 backdrop:bg-slate-950/50">
                <div class="grid gap-4 bg-white p-6 shadow-xl">
                    <h3 class="text-lg font-bold">Hapus proyek?</h3>
                    <p class="text-sm leading-6 text-slate-600">Proyek <strong id="projectDeleteName" class="text-slate-900"></strong> akan disembunyikan dari portofolio publik. Kamu dapat memulihkannya nanti.</p>
                    <div class="flex justify-end gap-3">
                        <button id="cancelProjectDeleteButton" type="button" class="rounded-lg border border-slate-300 px-4 py-2 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                        <button id="confirmProjectDeleteButton" type="button" class="rounded-lg bg-red-700 px-4 py-2 font-semibold text-white hover:bg-red-800">Hapus proyek</button>
                    </div>
                </div>
            </dialog>
        </section>
    </main>
</body>
</html>
