function initializeTheme() {
    const themeButtons = document.querySelectorAll('[data-theme-toggle]');
    const updateThemeButtons = () => {
        const isDark = document.documentElement.classList.contains('dark');

        for (const button of themeButtons) {
            button.setAttribute('aria-pressed', String(isDark));
            button.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode malam');
            button.querySelector('[data-theme-icon]').textContent = isDark ? '☀' : '☾';
            button.querySelector('[data-theme-label]').textContent = isDark ? 'Mode terang' : 'Mode malam';
        }
    };

    updateThemeButtons();
    for (const button of themeButtons) {
        button.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('portfolio-theme', isDark ? 'dark' : 'light');
            updateThemeButtons();
        });
    }
}

initializeTheme();

function createElement(tag, className = '', text = '') {
    const element = document.createElement(tag);

    if (className) {
        element.className = className;
    }

    if (text) {
        element.textContent = text;
    }

    return element;
}

let toastTimeoutId;

function showToast(message, type = 'success') {
    let toast = document.querySelector('#appToast');

    if (!toast) {
        toast = createElement('div');
        toast.id = 'appToast';
        toast.setAttribute('aria-live', 'polite');
        document.body.append(toast);
    }

    toast.className = `fixed inset-x-4 bottom-4 z-[100] mx-auto max-w-md rounded-xl px-5 py-4 text-sm font-semibold text-white shadow-xl ${
        type === 'error' ? 'bg-red-700' : 'bg-emerald-700'
    }`;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
    toast.textContent = message;

    window.clearTimeout(toastTimeoutId);
    toastTimeoutId = window.setTimeout(() => toast.remove(), 5000);
}

function getErrorMessage(payload) {
    if (payload?.errors) {
        return Object.values(payload.errors).flat().join(' ');
    }

    return payload?.message ?? 'Permintaan gagal. Silakan coba lagi.';
}

async function apiRequest(path, options = {}) {
    const token = sessionStorage.getItem('portfolio_admin_token');
    const headers = {
        Accept: 'application/json',
        ...(options.body ? { 'Content-Type': 'application/json' } : {}),
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
        ...options.headers,
    };
    const response = await fetch(path, {
        ...options,
        headers,
        credentials: 'same-origin',
    });
    let payload = null;

    if (response.status !== 204) {
        try {
            payload = await response.json();
        } catch {
            payload = { message: 'Respons server tidak dapat dibaca.' };
        }
    }

    if (!response.ok) {
        if (response.status === 401) {
            sessionStorage.removeItem('portfolio_admin_token');
        }

        const error = new Error(getErrorMessage(payload));
        error.status = response.status;
        error.payload = payload;
        throw error;
    }

    return payload;
}

function safeUrl(value) {
    if (!value) {
        return null;
    }

    try {
        const url = new URL(value, window.location.origin);
        return ['http:', 'https:'].includes(url.protocol) ? url.href : null;
    } catch {
        return null;
    }
}

function setProfileLink(selector, value, prefix = '') {
    const link = document.querySelector(selector);

    if (!link) {
        return;
    }

    if (prefix === 'mailto:') {
        const email = typeof value === 'string' ? value.trim() : '';
        if (!email || /[\r\n]/.test(email)) {
            link.hidden = true;
            return;
        }

        link.href = `${prefix}${email}`;
        link.hidden = false;
        return;
    }

    const url = safeUrl(value);
    if (!url) {
        link.hidden = true;
        return;
    }

    link.href = url;
    link.hidden = false;
}

async function loadProfile() {
    const payload = await apiRequest('/api/portfolio/profile');
    const profile = payload.data;
    const name = profile.full_name ?? '';

    for (const selector of ['#profileName', '#aboutProfileName', '#footerProfileName']) {
        const element = document.querySelector(selector);
        if (element) {
            element.textContent = selector === '#profileName' ? `${name}.` : name;
        }
    }

    for (const selector of ['#profileBio', '#aboutProfileBio']) {
        const element = document.querySelector(selector);
        if (element) {
            element.textContent = profile.bio ?? '';
        }
    }

    const headline = document.querySelector('#profileHeadline');
    if (headline) {
        headline.textContent = profile.headline ?? '';
    }

    const email = document.querySelector('#aboutProfileEmail');
    if (email) {
        email.textContent = profile.email ?? '';
    }

    if (profile.photo_url) {
        const image = document.querySelector('#profileImage');
        const imageUrl = safeUrl(profile.photo_url);
        if (image && imageUrl) {
            image.src = imageUrl;
            image.alt = `Foto profil ${name}`;
        }
    }

    setProfileLink('#profileGithub', profile.github_url);
    setProfileLink('#profileLinkedin', profile.linkedin_url);
    setProfileLink('#profileEmail', profile.email, 'mailto:');
    setProfileLink('#footerGithub', profile.github_url);
    setProfileLink('#footerLinkedin', profile.linkedin_url);
    setProfileLink('#contactProfileGithub', profile.github_url);
    setProfileLink('#contactProfileEmail', profile.email, 'mailto:');

    const githubWidget = document.querySelector('#github-stats-container');
    if (githubWidget && profile.github_url) {
        githubWidget.dataset.username = profile.github_url?.replace(/\/+$/, '').split('/').pop() ?? '';
    }
}

function renderSkills(skills) {
    const container = document.querySelector('#skillsContainer');
    const status = document.querySelector('#skillsLoadStatus');
    if (!container || !status) {
        return;
    }

    container.replaceChildren();
    const categories = new Map();
    for (const skill of skills) {
        if (!categories.has(skill.category)) {
            categories.set(skill.category, []);
        }
        categories.get(skill.category).push(skill);
    }

    for (const [category, categorySkills] of categories) {
        const card = createElement('article', 'rounded-xl border border-slate-200 bg-slate-50 p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-slate-700 dark:bg-slate-900');
        card.append(createElement('h3', 'mb-4 text-lg font-bold text-slate-900 dark:text-white', category));
        const list = createElement('div', 'flex flex-wrap gap-2');

        for (const skill of categorySkills) {
            const badge = createElement('span', 'rounded-lg bg-white px-3 py-2 text-sm font-medium text-slate-700 ring-1 ring-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-700', skill.name);
            badge.title = skill.level ?? '';
            list.append(badge);
        }

        card.append(list);
        container.append(card);
    }

    status.textContent = skills.length ? '' : 'Belum ada data keahlian.';
}

let allProjectsData = [];

function renderProjects(projects) {
    const projectList = document.querySelector('#projectsList');
    const status = document.querySelector('#projectLoadStatus');

    if (!projectList || !status) {
        return;
    }

    projectList.replaceChildren();

    for (const project of projects) {
        const article = createElement('article', 'group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-xl dark:border-slate-700 dark:bg-slate-900');
        const imageWrapper = createElement('div', 'relative aspect-video overflow-hidden bg-slate-100 dark:bg-slate-800');
        const imageUrl = safeUrl(project.thumbnail_url ?? project.image_url);

        if (imageUrl) {
            const image = createElement('img', 'h-full w-full object-cover transition duration-300 group-hover:scale-105');
            image.src = imageUrl;
            image.alt = `Gambar proyek ${project.title}`;
            image.loading = 'lazy';
            image.addEventListener('error', () => {
                image.replaceWith(createElement(
                    'div',
                    'flex h-full w-full items-center justify-center bg-slate-100 px-4 text-center text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400',
                    'Pratinjau proyek tidak tersedia',
                ));
            }, { once: true });
            imageWrapper.append(image);
        } else {
            imageWrapper.append(createElement(
                'div',
                'flex h-full w-full items-center justify-center bg-slate-100 px-4 text-center text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400',
                'Pratinjau proyek belum ditambahkan',
            ));
        }

        imageWrapper.append(createElement('span', 'absolute right-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm dark:bg-slate-900/90 dark:text-slate-200', project.category ?? 'Project'));
        const content = createElement('div', 'grid h-full gap-3 p-5');
        content.append(createElement('h3', 'text-xl font-bold text-slate-900 dark:text-white', project.title));
        content.append(createElement('p', 'text-sm leading-6 text-slate-600 dark:text-slate-300', project.summary ?? project.description));

        const technologies = project.skills?.map((skill) => skill.name) ?? project.tech_stack ?? [];
        const badges = createElement('div', 'flex flex-wrap gap-2');
        for (const technology of technologies) {
            badges.append(createElement('span', 'rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-800 dark:bg-blue-950 dark:text-blue-200', `#${technology}`));
        }
        content.append(badges);

        const links = createElement('div', 'mt-auto flex flex-wrap gap-4 border-t border-slate-100 pt-3 text-sm font-semibold dark:border-slate-700');
        for (const [url, label] of [
            [project.github_url ?? project.repository_url, 'GitHub Repository ↗'],
            [project.demo_url, 'Lihat Demo ↗'],
        ]) {
            const validUrl = safeUrl(url);
            if (!validUrl) {
                continue;
            }

            const link = createElement('a', 'text-blue-700 hover:underline', label);
            link.href = validUrl;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            links.append(link);
        }
        content.append(links);
        article.append(imageWrapper, content);
        projectList.append(article);
    }

    status.textContent = projects.length ? '' : 'Belum ada proyek yang cocok.';
}

function debounce(callback, delay = 400) {
    let timeoutId;
    return (...args) => {
        window.clearTimeout(timeoutId);
        timeoutId = window.setTimeout(() => callback(...args), delay);
    };
}

function renderExperiences(experiences) {
    const container = document.querySelector('#experienceContainer');
    const status = document.querySelector('#experienceLoadStatus');
    if (!container || !status) {
        return;
    }

    container.replaceChildren();
    for (const experience of experiences) {
        const item = createElement('article', 'relative pb-2 pl-5 last:pb-0');
        item.append(createElement('span', 'absolute -left-[1.7rem] top-1 size-4 rounded-full border-4 border-white bg-blue-600 shadow-sm dark:border-slate-950'));
        const card = createElement('div', 'rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900');
        const startDate = experience.start_date ? new Date(experience.start_date).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' }) : '';
        const endDate = experience.is_current || !experience.end_date
            ? 'Sekarang'
            : new Date(experience.end_date).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });

        card.append(createElement('span', 'timeline-period text-sm font-semibold text-blue-700', `${startDate} — ${endDate}`));
        card.append(createElement('h3', 'mt-2 text-lg font-bold text-slate-900 dark:text-white', experience.title));
        card.append(createElement('h4', 'mt-1 text-sm font-medium text-slate-600 dark:text-slate-300', `${experience.organization} · ${experience.type}`));
        if (experience.description) {
            card.append(createElement('p', 'mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300', experience.description));
        }
        item.append(card);
        container.append(item);
    }

    status.textContent = experiences.length ? '' : 'Belum ada data pengalaman.';
}

function renderCertificates(certificates) {
    const container = document.querySelector('#certificatesContainer');
    const status = document.querySelector('#certificatesLoadStatus');
    if (!container || !status) {
        return;
    }

    container.replaceChildren();
    for (const certificate of certificates) {
        const card = createElement('article', 'grid content-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-slate-700 dark:bg-slate-900');
        const year = certificate.issued_date ? new Date(certificate.issued_date).getFullYear() : '';
        card.append(createElement('span', 'certificate-year text-xs font-bold uppercase tracking-wider text-blue-700', year ? `TAHUN: ${year}` : 'SERTIFIKAT'));
        card.append(createElement('h3', 'text-lg font-bold text-slate-900 dark:text-white', certificate.title));
        card.append(createElement('p', 'text-sm text-slate-600 dark:text-slate-300', certificate.issuer));
        if (certificate.description) {
            card.append(createElement('p', 'text-sm leading-6 text-slate-600 dark:text-slate-300', certificate.description));
        }
        const url = safeUrl(certificate.credential_url);
        if (url) {
            const link = createElement('a', 'text-sm font-semibold text-blue-700 hover:underline', 'Lihat kredensial ↗');
            link.href = url;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            card.append(link);
        }
        container.append(card);
    }

    status.textContent = certificates.length ? '' : 'Belum ada sertifikat yang ditambahkan.';
}

async function loadGitHubStats() {
    const container = document.querySelector('#github-stats-container');
    const username = container?.dataset.username;
    if (!container || !username) {
        return;
    }

    try {
        const response = await fetch(`https://api.github.com/users/${encodeURIComponent(username)}`, {
            headers: { Accept: 'application/vnd.github+json' },
        });
        if (!response.ok) {
            throw new Error(`GitHub mengembalikan status ${response.status}.`);
        }

        const data = await response.json();
        const widget = createElement('div', 'flex items-center gap-3 rounded-full bg-slate-900 px-4 py-3 text-sm text-white');
        const avatarUrl = safeUrl(data.avatar_url);
        if (avatarUrl) {
            const avatar = createElement('img', 'size-9 rounded-full');
            avatar.src = avatarUrl;
            avatar.alt = `Avatar GitHub ${data.login}`;
            widget.append(avatar);
        }
        widget.append(createElement('span', 'font-semibold', `@${data.login}`));
        widget.append(createElement('span', 'text-slate-300', `${data.public_repos} repositori · ${data.followers} followers`));
        container.replaceChildren(widget);
    } catch (error) {
        container.replaceChildren(createElement('p', 'text-sm text-slate-500', `Statistik GitHub belum dapat dimuat: ${error.message}`));
    }
}

const publicPortfolio = document.querySelector('#projectsList');
if (publicPortfolio) {
    const loadPublicResource = (path, render, statusSelector, containerSelector) => apiRequest(path)
        .then((payload) => render(payload.data ?? []))
        .catch((error) => {
            const status = document.querySelector(statusSelector);
            const container = document.querySelector(containerSelector);
            container?.replaceChildren();
            if (status) {
                status.textContent = error.message;
            }
        });

    loadProfile().then(loadGitHubStats).catch((error) => {
        const status = document.querySelector('#profileBio');
        if (status) {
            status.textContent = `Data profil belum dapat dimuat: ${error.message}`;
        }
    });

    loadPublicResource('/api/portfolio/skills', renderSkills, '#skillsLoadStatus', '#skillsContainer');
    loadPublicResource('/api/portfolio/projects', (projects) => {
        allProjectsData = projects;
        renderProjects(allProjectsData);
    }, '#projectLoadStatus', '#projectsList');
    loadPublicResource('/api/portfolio/experiences', renderExperiences, '#experienceLoadStatus', '#experienceContainer');
    loadPublicResource('/api/portfolio/certificates', renderCertificates, '#certificatesLoadStatus', '#certificatesContainer');

    const searchInput = document.querySelector('#search-project');
    searchInput?.addEventListener('input', debounce(() => {
        const query = searchInput.value.trim().toLowerCase();
        renderProjects(allProjectsData.filter((project) => {
            const searchable = [
                project.title,
                project.summary,
                project.description,
                project.category,
                ...(project.tech_stack ?? []),
                ...(project.skills ?? []).map((skill) => skill.name),
            ].join(' ').toLowerCase();
            return searchable.includes(query);
        }));
    }));

    const menuButton = document.querySelector('#mobileMenuButton');
    const navigation = document.querySelector('#primaryNavigation');
    menuButton?.addEventListener('click', () => {
        const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!isExpanded));
        navigation?.classList.toggle('hidden', isExpanded);
        navigation?.classList.toggle('flex', !isExpanded);
    });
}

const contactForm = document.querySelector('#contactForm');
if (contactForm) {
    loadProfile().catch((error) => {
        document.querySelector('#formStatus').textContent = `Data kontak belum dapat dimuat: ${error.message}`;
    });

    contactForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const status = document.querySelector('#formStatus');
        const submitButton = contactForm.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.textContent.trim();
        const values = Object.fromEntries(new FormData(contactForm).entries());
        const payload = {
            sender_name: values.name,
            sender_email: values.email,
            subject: values.subject,
            body: values.message,
        };

        contactForm.querySelectorAll('.form-error').forEach((element) => element.remove());
        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
        const spinner = createElement('span', 'inline-block size-4 animate-spin rounded-full border-2 border-current border-r-transparent');
        spinner.setAttribute('aria-hidden', 'true');
        submitButton.replaceChildren(spinner, createElement('span', '', 'Mengirim...'));
        status.textContent = 'Mengirim pesan...';

        try {
            const response = await apiRequest('/api/portfolio/messages', {
                method: 'POST',
                body: JSON.stringify(payload),
            });
            status.textContent = response.message;
            status.className = 'mt-3 text-sm font-medium text-emerald-700 dark:text-emerald-300';
            showToast(response.message);
            contactForm.reset();
        } catch (error) {
            status.textContent = error.message;
            status.className = 'mt-3 text-sm font-medium text-red-700 dark:text-red-300';
            showToast(error.message, 'error');

            for (const [field, messages] of Object.entries(error.payload?.errors ?? {})) {
                const formName = { sender_name: 'name', sender_email: 'email', body: 'message' }[field] ?? field;
                const input = contactForm.elements.namedItem(formName);
                const wrapper = input?.closest('.form-row');
                if (wrapper) {
                    wrapper.append(createElement('p', 'form-error mt-1 text-sm text-red-700', messages[0]));
                }
            }
        } finally {
            submitButton.disabled = false;
            submitButton.removeAttribute('aria-busy');
            submitButton.replaceChildren(document.createTextNode(originalButtonText));
        }
    });
}

const adminApp = document.querySelector('#adminApp');
if (adminApp) {
    const loginPanel = document.querySelector('#adminLoginPanel');
    const dashboard = document.querySelector('#adminDashboard');
    const loginForm = document.querySelector('#adminLoginForm');
    const projectForm = document.querySelector('#adminProjectForm');
    const projectList = document.querySelector('#adminProjectList');
    const skillList = document.querySelector('#adminSkillList');
    const skillForm = document.querySelector('#adminSkillForm');
    const projectSkills = document.querySelector('#projectSkills');
    const projectDialog = document.querySelector('#projectDialog');
    const projectDeleteDialog = document.querySelector('#projectDeleteDialog');
    const projectDeleteName = document.querySelector('#projectDeleteName');
    const confirmProjectDeleteButton = document.querySelector('#confirmProjectDeleteButton');
    const projectImageInput = projectForm.elements.image_url;
    const projectImagePreview = document.querySelector('#projectImagePreview');
    const projectImagePreviewStatus = document.querySelector('#projectImagePreviewStatus');
    const skillDialog = document.querySelector('#skillDialog');
    const status = document.querySelector('#adminStatus');
    const saveButton = document.querySelector('#saveProjectButton');
    const saveSkillButton = document.querySelector('#saveSkillButton');
    let pendingProjectDelete = null;
    let projectDeleteCloseTimeout;

    function updateProjectImagePreview() {
        const imageUrl = safeUrl(projectImageInput.value.trim());
        projectImagePreview.onload = null;
        projectImagePreview.onerror = null;
        projectImagePreview.classList.add('hidden');
        projectImagePreview.removeAttribute('src');

        if (!projectImageInput.value.trim()) {
            projectImagePreviewStatus.textContent = 'Belum ada URL gambar.';
            return;
        }

        if (!imageUrl) {
            projectImagePreviewStatus.textContent = 'URL gambar harus menggunakan HTTP atau HTTPS.';
            return;
        }

        projectImagePreviewStatus.textContent = 'Memuat pratinjau gambar...';
        projectImagePreview.onload = () => {
            projectImagePreview.classList.remove('hidden');
            projectImagePreviewStatus.textContent = '';
        };
        projectImagePreview.onerror = () => {
            projectImagePreview.classList.add('hidden');
            projectImagePreviewStatus.textContent = 'Gambar tidak dapat dimuat.';
        };
        projectImagePreview.src = imageUrl;
    }

    function closeProjectDeleteDialog() {
        if (!projectDeleteDialog.open) {
            return;
        }

        window.clearTimeout(projectDeleteCloseTimeout);
        projectDeleteDialog.classList.add('is-closing');
        projectDeleteCloseTimeout = window.setTimeout(() => {
            if (projectDeleteDialog.open) {
                projectDeleteDialog.close();
            }
            projectDeleteDialog.classList.remove('is-closing');
            pendingProjectDelete = null;
        }, window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 1 : 160);
    }

    function showDashboard(isAuthenticated) {
        loginPanel.classList.toggle('hidden', isAuthenticated);
        dashboard.classList.toggle('hidden', !isAuthenticated);
    }

    async function loadAdminSkills() {
        const payload = await apiRequest('/api/v1/admin/skills');
        skillList.replaceChildren();
        projectSkills.replaceChildren();

        for (const skill of payload.data) {
            const option = createElement('option', '', `${skill.name} · ${skill.category}`);
            option.value = skill.id;
            projectSkills.append(option);

            const row = createElement('article', 'flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900');
            const details = createElement('div');
            details.append(createElement('h3', 'font-semibold text-slate-900 dark:text-white', skill.name));
            details.append(createElement('p', 'mt-1 text-sm text-slate-600 dark:text-slate-300', `${skill.category} · ${skill.level}`));
            const actions = createElement('div', 'flex gap-2');
            const editButton = createElement('button', 'rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium dark:border-slate-700 dark:text-slate-200', 'Edit');
            editButton.type = 'button';
            editButton.addEventListener('click', () => {
                skillForm.elements.name.value = skill.name;
                skillForm.elements.category.value = skill.category;
                skillForm.elements.level.value = skill.level;
                skillForm.elements.icon.value = skill.icon ?? '';
                skillForm.dataset.skillId = skill.id;
                saveSkillButton.textContent = 'Simpan perubahan';
                document.querySelector('#skillDialogTitle').textContent = 'Ubah keahlian';
                skillDialog.showModal();
            });
            const deleteButton = createElement('button', 'rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700', 'Hapus');
            deleteButton.type = 'button';
            deleteButton.addEventListener('click', async () => {
                if (!window.confirm(`Hapus keahlian "${skill.name}"?`)) {
                    return;
                }
                try {
                    await apiRequest(`/api/v1/admin/skills/${skill.id}`, { method: 'DELETE' });
                    status.textContent = 'Keahlian berhasil dihapus.';
                    await loadAdminSkills();
                    await loadAdminProjects();
                } catch (error) {
                    status.textContent = error.message;
                }
            });
            actions.append(editButton, deleteButton);
            row.append(details, actions);
            skillList.append(row);
        }

        if (!payload.data.length) {
            skillList.append(createElement('p', 'rounded-xl border border-dashed border-slate-300 p-6 text-center text-slate-600 dark:border-slate-700 dark:text-slate-300', 'Belum ada keahlian.'));
        }
    }

    async function loadAdminProjects() {
        const payload = await apiRequest('/api/v1/admin/projects');
        projectList.replaceChildren();

        for (const project of payload.data) {
            const row = createElement('article', 'flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-900 sm:flex-row sm:items-center sm:justify-between');
            const details = createElement('div', 'min-w-0');
            details.append(createElement('h3', 'font-semibold text-slate-900 dark:text-white', project.title));
            details.append(createElement('p', 'mt-1 text-sm text-slate-600 dark:text-slate-300', project.description));
            details.append(createElement(
                'p',
                'mt-2 text-xs font-medium text-slate-500 dark:text-slate-400',
                project.is_deleted ? 'Dihapus · dapat dipulihkan' : (project.is_published ? 'Dipublikasikan' : 'Draft'),
            ));

            const actions = createElement('div', 'flex shrink-0 gap-2');
            if (project.is_deleted) {
                const restoreButton = createElement('button', 'rounded-lg bg-emerald-50 px-3 py-2 text-sm font-medium text-emerald-800 hover:bg-emerald-100', 'Pulihkan');
                restoreButton.type = 'button';
                restoreButton.addEventListener('click', async () => {
                    try {
                        await apiRequest(`/api/v1/admin/projects/${project.id}/restore`, { method: 'POST' });
                        status.textContent = 'Proyek berhasil dipulihkan.';
                        await loadAdminProjects();
                    } catch (error) {
                        status.textContent = error.message;
                    }
                });
                actions.append(restoreButton);
            } else {
                const editButton = createElement('button', 'rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800', 'Edit');
                editButton.type = 'button';
                editButton.addEventListener('click', () => {
                    projectForm.elements.title.value = project.title;
                    projectForm.elements.category.value = project.category ?? 'Web Development';
                    projectForm.elements.summary.value = project.summary ?? '';
                    projectForm.elements.description.value = project.description;
                    projectForm.elements.image_url.value = project.image_url ?? '';
                    projectForm.elements.repository_url.value = project.repository_url ?? '';
                    projectForm.elements.demo_url.value = project.demo_url ?? '';
                    projectForm.elements.tech_stack.value = (project.tech_stack ?? []).join(', ');
                    projectForm.elements.is_published.checked = project.is_published;
                    projectForm.elements.is_featured.checked = project.is_featured;
                    const skillIds = new Set((project.skills ?? []).map((skill) => String(skill.id)));
                    Array.from(projectSkills.options).forEach((option) => {
                        option.selected = skillIds.has(option.value);
                    });
                    projectForm.dataset.projectId = project.id;
                    saveButton.textContent = 'Simpan perubahan';
                    document.querySelector('#projectDialogTitle').textContent = 'Ubah proyek';
                    updateProjectImagePreview();
                    projectDialog.showModal();
                });

                const deleteButton = createElement('button', 'rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100', 'Hapus');
                deleteButton.type = 'button';
                deleteButton.addEventListener('click', () => {
                    pendingProjectDelete = project;
                    projectDeleteName.textContent = project.title;
                    projectDeleteDialog.showModal();
                });
                actions.append(editButton, deleteButton);
            }
            row.append(details, actions);
            projectList.append(row);
        }

        if (!payload.data.length) {
            projectList.append(createElement('p', 'rounded-xl border border-dashed border-slate-300 p-6 text-center text-slate-600 dark:border-slate-700 dark:text-slate-300', 'Belum ada proyek. Tambahkan proyek pertama melalui formulir.'));
        }
    }

    loginForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        status.textContent = 'Memeriksa akun...';
        try {
            const payload = await apiRequest('/api/v1/auth/login', {
                method: 'POST',
                body: JSON.stringify(Object.fromEntries(new FormData(loginForm).entries())),
            });
            sessionStorage.setItem('portfolio_admin_token', payload.token);
            showDashboard(true);
            status.textContent = `Masuk sebagai ${payload.user.name}.`;
            await Promise.all([loadAdminSkills(), loadAdminProjects()]);
        } catch (error) {
            status.textContent = error.message;
        }
    });

    projectForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const formData = new FormData(projectForm);
        const payload = {
            title: formData.get('title'),
            category: formData.get('category'),
            summary: formData.get('summary') || null,
            description: formData.get('description'),
            image_url: formData.get('image_url') || null,
            repository_url: formData.get('repository_url') || null,
            demo_url: formData.get('demo_url') || null,
            tech_stack: String(formData.get('tech_stack')).split(',').map((item) => item.trim()).filter(Boolean),
            skills: Array.from(projectSkills.selectedOptions).map((option) => Number(option.value)),
            is_published: projectForm.elements.is_published.checked,
            is_featured: projectForm.elements.is_featured.checked,
        };
        const projectId = projectForm.dataset.projectId;

        try {
            await apiRequest(projectId ? `/api/v1/admin/projects/${projectId}` : '/api/v1/admin/projects', {
                method: projectId ? 'PATCH' : 'POST',
                body: JSON.stringify(payload),
            });
            status.textContent = projectId ? 'Proyek berhasil diperbarui.' : 'Proyek berhasil ditambahkan.';
            projectForm.reset();
            projectForm.elements.category.value = 'Web Development';
            updateProjectImagePreview();
            delete projectForm.dataset.projectId;
            saveButton.textContent = 'Tambah proyek';
            projectDialog.close();
            await loadAdminProjects();
        } catch (error) {
            status.textContent = error.message;
        }
    });

    projectImageInput.addEventListener('input', updateProjectImagePreview);

    document.querySelector('#cancelProjectDeleteButton').addEventListener('click', closeProjectDeleteDialog);
    projectDeleteDialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeProjectDeleteDialog();
    });
    confirmProjectDeleteButton.addEventListener('click', async () => {
        if (!pendingProjectDelete) {
            return;
        }

        confirmProjectDeleteButton.disabled = true;
        try {
            await apiRequest(`/api/v1/admin/projects/${pendingProjectDelete.id}`, { method: 'DELETE' });
            status.textContent = 'Proyek berhasil dihapus dan dapat dipulihkan.';
            pendingProjectDelete = null;
            closeProjectDeleteDialog();
            await loadAdminProjects();
        } catch (error) {
            status.textContent = error.message;
        } finally {
            confirmProjectDeleteButton.disabled = false;
        }
    });

    skillForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const formData = new FormData(skillForm);
        const skillId = skillForm.dataset.skillId;
        const payload = Object.fromEntries(formData.entries());
        payload.icon = payload.icon || null;

        try {
            await apiRequest(skillId ? `/api/v1/admin/skills/${skillId}` : '/api/v1/admin/skills', {
                method: skillId ? 'PATCH' : 'POST',
                body: JSON.stringify(payload),
            });
            status.textContent = skillId ? 'Keahlian berhasil diperbarui.' : 'Keahlian berhasil ditambahkan.';
            skillForm.reset();
            delete skillForm.dataset.skillId;
            saveSkillButton.textContent = 'Tambah keahlian';
            skillDialog.close();
            await Promise.all([loadAdminSkills(), loadAdminProjects()]);
        } catch (error) {
            status.textContent = error.message;
        }
    });

    document.querySelector('#cancelEditButton').addEventListener('click', () => {
        projectForm.reset();
        projectForm.elements.category.value = 'Web Development';
        updateProjectImagePreview();
        delete projectForm.dataset.projectId;
        saveButton.textContent = 'Tambah proyek';
        document.querySelector('#projectDialogTitle').textContent = 'Tambah proyek';
        projectDialog.close();
        status.textContent = '';
    });

    document.querySelector('#cancelSkillEditButton').addEventListener('click', () => {
        skillForm.reset();
        delete skillForm.dataset.skillId;
        saveSkillButton.textContent = 'Tambah keahlian';
        document.querySelector('#skillDialogTitle').textContent = 'Tambah keahlian';
        skillDialog.close();
    });

    document.querySelector('#newProjectButton').addEventListener('click', () => {
        projectForm.reset();
        projectForm.elements.category.value = 'Web Development';
        updateProjectImagePreview();
        delete projectForm.dataset.projectId;
        saveButton.textContent = 'Tambah proyek';
        document.querySelector('#projectDialogTitle').textContent = 'Tambah proyek';
        projectDialog.showModal();
    });

    document.querySelector('#newSkillButton').addEventListener('click', () => {
        skillForm.reset();
        delete skillForm.dataset.skillId;
        saveSkillButton.textContent = 'Tambah keahlian';
        document.querySelector('#skillDialogTitle').textContent = 'Tambah keahlian';
        skillDialog.showModal();
    });

    document.querySelector('#logoutButton').addEventListener('click', async () => {
        try {
            await apiRequest('/api/v1/auth/logout', { method: 'POST' });
        } catch (error) {
            status.textContent = error.message;
        } finally {
            sessionStorage.removeItem('portfolio_admin_token');
            showDashboard(false);
        }
    });

    if (sessionStorage.getItem('portfolio_admin_token')) {
        showDashboard(true);
        Promise.all([loadAdminSkills(), loadAdminProjects()]).catch((error) => {
            status.textContent = error.message;
            showDashboard(false);
        });
    } else {
        showDashboard(false);
    }
}
