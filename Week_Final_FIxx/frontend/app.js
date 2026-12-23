const API_HOST = window.location.hostname === '127.0.0.1' ? '127.0.0.1' : 'localhost';
const API_BASE_URL = `http://${API_HOST}:8000/api`;
const STORAGE_BASE_URL = `http://${API_HOST}:8000/storage`;
const TOKEN_KEY = 'bangunsewa_jwt_token';

const alertBox = document.getElementById('alert-box');
const authBadge = document.getElementById('auth-badge');
const logoutBtn = document.getElementById('logout-btn');
const fillDemoBtn = document.getElementById('fill-demo-btn');

const loginForm = document.getElementById('login-form');
const loginEmailInput = document.getElementById('login-email');
const loginPasswordInput = document.getElementById('login-password');

const programForm = document.getElementById('program-form');
const programIdInput = document.getElementById('program-id');
const programNamaInput = document.getElementById('program-nama');
const programDeskripsiInput = document.getElementById('program-deskripsi');
const programImageInput = document.getElementById('program-image');
const formModeLabel = document.getElementById('form-mode-label');
const formTitle = document.getElementById('form-title');
const programSubmitBtn = document.getElementById('program-submit-btn');
const cancelEditBtn = document.getElementById('cancel-edit-btn');
const imageRequiredMark = document.getElementById('image-required-mark');
const imageHelp = document.getElementById('image-help');

const programsContainer = document.getElementById('programs-container');
const programCount = document.getElementById('program-count');
const refreshBtn = document.getElementById('refresh-btn');
const canonicalLink = document.getElementById('canonical-link');

if (canonicalLink) {
    canonicalLink.setAttribute('href', window.location.origin + window.location.pathname);
}

let cachedPrograms = [];

function getToken() {
    return localStorage.getItem(TOKEN_KEY);
}

function setToken(token) {
    if (token) {
        localStorage.setItem(TOKEN_KEY, token);
    } else {
        localStorage.removeItem(TOKEN_KEY);
    }
    updateAuthUI();
}

function updateAuthUI() {
    const hasToken = Boolean(getToken());
    if (hasToken) {
        authBadge.textContent = 'JWT Aktif (Terautentikasi)';
        authBadge.className = 'badge on';
        logoutBtn.classList.remove('hidden');
    } else {
        authBadge.textContent = 'Belum Login';
        authBadge.className = 'badge';
        logoutBtn.classList.add('hidden');
    }
}

function showAlert(message, type = 'success') {
    alertBox.textContent = message;
    alertBox.className = `alert ${type === 'error' ? 'alert-error' : 'alert-success'}`;
}

function clearAlert() {
    alertBox.classList.add('hidden');
}

function extractErrorMessage(data, fallback) {
    if (data && data.errors && typeof data.errors === 'object') {
        const firstField = Object.keys(data.errors)[0];
        if (firstField && Array.isArray(data.errors[firstField]) && data.errors[firstField].length > 0) {
            return data.errors[firstField][0];
        }
    }
    if (data && typeof data.message === 'string' && data.message.trim() !== '') {
        return data.message;
    }
    return fallback;
}

async function safeParseJson(response) {
    const rawText = await response.text();
    try {
        return JSON.parse(rawText);
    } catch {
        const jsonStart = rawText.indexOf('{');
        if (jsonStart !== -1) {
            try {
                return JSON.parse(rawText.slice(jsonStart));
            } catch {
                // fallback below
            }
        }
        const plainText = rawText.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
        throw new Error(plainText || `Respons server bukan JSON (HTTP ${response.status}).`);
    }
}

function resetProgramForm() {
    programForm.reset();
    programIdInput.value = '';
    formModeLabel.textContent = 'Create / Update';
    formTitle.textContent = 'Tambah Program Baru';
    programSubmitBtn.textContent = 'Simpan Program';
    cancelEditBtn.classList.add('hidden');
    imageRequiredMark.classList.remove('hidden');
    imageHelp.textContent = 'Wajib diisi saat tambah program baru (maks. 2 MB).';
}

function enterEditMode(program) {
    programIdInput.value = String(program.id);
    programNamaInput.value = program.nama || '';
    programDeskripsiInput.value = program.deskripsi || '';
    programImageInput.value = '';
    formModeLabel.textContent = `Edit Program #${program.id}`;
    formTitle.textContent = `Ubah Program: ${program.nama}`;
    programSubmitBtn.textContent = 'Perbarui Program';
    cancelEditBtn.classList.remove('hidden');
    imageRequiredMark.classList.add('hidden');
    imageHelp.textContent = 'Opsional saat edit. Kosongkan jika tidak ingin mengganti gambar.';
    programForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function renderPrograms(programs) {
    cachedPrograms = Array.isArray(programs) ? programs : [];
    programCount.textContent = `${cachedPrograms.length} program`;

    if (cachedPrograms.length === 0) {
        programsContainer.innerHTML = `
            <div class="empty">
                <div class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                </div>
                <h3>Belum ada data program</h3>
                <p>Login terlebih dahulu atau tambahkan program baru melalui form di atas.</p>
            </div>
        `;
        return;
    }

    programsContainer.innerHTML = cachedPrograms.map((program) => {
        const slug = toSlug(program.nama);
        const imageMarkup = program.image
            ? `<img src="${STORAGE_BASE_URL}/${encodeURI(program.image)}" alt="Program ${escapeHtml(program.nama)} - BangunSewa" width="400" height="300" loading="lazy" decoding="async">`
            : `<div class="placeholder"><div>Belum ada gambar</div></div>`;

        return `
            <article id="program-${slug}" class="card">
                <div class="card-media">${imageMarkup}</div>
                <div class="card-body">
                    <p class="slug">/program/${slug}</p>
                    <h3>${escapeHtml(program.nama)}</h3>
                    <p class="desc">${escapeHtml(program.deskripsi)}</p>
                    <div class="card-actions">
                        <button type="button" data-action="edit" data-id="${program.id}" class="btn btn-outline btn-sm">Edit</button>
                        <button type="button" data-action="delete" data-id="${program.id}" class="btn btn-danger-ghost btn-sm">Hapus</button>
                    </div>
                </div>
            </article>
        `;
    }).join('');
}

function toSlug(value) {
    const slug = String(value ?? '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-|-$/g, '');

    return slug || 'program';
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

async function fetchPrograms() {
    const token = getToken();
    if (!token) {
        renderPrograms([]);
        return;
    }

    try {
        const response = await fetch(`${API_BASE_URL}/programs`, {
            method: 'GET',
            cache: 'no-store',
            headers: {
                Accept: 'application/json',
                Authorization: `Bearer ${token}`,
            },
        });

        const data = await safeParseJson(response);
        if (!response.ok) {
            if (response.status === 401) {
                setToken(null);
            }
            showAlert(extractErrorMessage(data, 'Gagal memuat daftar program.'), 'error');
            renderPrograms([]);
            return;
        }

        renderPrograms(data.data || []);
    } catch (error) {
        showAlert(`Gagal terhubung ke API (${error.message}). Pastikan backend Laravel dan konfigurasi CORS berjalan.`, 'error');
    }
}

loginForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    clearAlert();

    try {
        const response = await fetch(`${API_BASE_URL}/login`, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                email: loginEmailInput.value.trim(),
                password: loginPasswordInput.value,
            }),
        });

        const data = await safeParseJson(response);
        if (!response.ok) {
            showAlert(extractErrorMessage(data, 'Login gagal.'), 'error');
            return;
        }

        setToken(data.access_token);
        showAlert('Login berhasil! Bearer token JWT aktif dan daftar program dimuat.', 'success');
        await fetchPrograms();
    } catch (error) {
        showAlert(`Error saat login: ${error.message}`, 'error');
    }
});

logoutBtn.addEventListener('click', () => {
    setToken(null);
    resetProgramForm();
    renderPrograms([]);
    showAlert('Anda telah logout. Token dihapus dari browser.', 'success');
});

fillDemoBtn.addEventListener('click', () => {
    loginEmailInput.value = 'user@example.com';
    loginPasswordInput.value = 'password';
});

cancelEditBtn.addEventListener('click', () => {
    resetProgramForm();
    clearAlert();
});

refreshBtn.addEventListener('click', () => {
    clearAlert();
    fetchPrograms();
});

programForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    clearAlert();

    const token = getToken();
    if (!token) {
        showAlert('Silakan login terlebih dahulu untuk mendapatkan token JWT.', 'error');
        return;
    }

    const programId = programIdInput.value.trim();
    const isEdit = programId !== '';
    const imageFile = programImageInput.files[0];

    if (!isEdit && !imageFile) {
        showAlert('Gambar program wajib dipilih saat menambahkan program baru.', 'error');
        return;
    }

    programSubmitBtn.disabled = true;
    programSubmitBtn.textContent = isEdit ? 'Memperbarui...' : 'Menyimpan...';

    try {
        let response;

        if (isEdit && !imageFile) {
            response = await fetch(`${API_BASE_URL}/programs/${programId}`, {
                method: 'PUT',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    Authorization: `Bearer ${token}`,
                },
                body: JSON.stringify({
                    nama: programNamaInput.value.trim(),
                    deskripsi: programDeskripsiInput.value.trim(),
                }),
            });
        } else {
            const formData = new FormData();
            formData.append('nama', programNamaInput.value.trim());
            formData.append('deskripsi', programDeskripsiInput.value.trim());
            if (imageFile) {
                formData.append('image', imageFile);
            }
            if (isEdit) {
                formData.append('_method', 'PUT');
            }

            const targetUrl = isEdit
                ? `${API_BASE_URL}/programs/${programId}`
                : `${API_BASE_URL}/programs`;

            response = await fetch(targetUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    Authorization: `Bearer ${token}`,
                },
                body: formData,
            });
        }

        const data = await safeParseJson(response);
        if (!response.ok) {
            showAlert(extractErrorMessage(data, 'Gagal menyimpan program.'), 'error');
            return;
        }

        if (data && data.data) {
            if (isEdit) {
                cachedPrograms = cachedPrograms.map((item) =>
                    item.id === data.data.id ? data.data : item
                );
            } else {
                cachedPrograms = [...cachedPrograms, data.data];
            }
            renderPrograms(cachedPrograms);
        }

        showAlert(
            isEdit ? 'Program berhasil diperbarui melalui API.' : 'Program baru berhasil ditambahkan melalui API.',
            'success'
        );
        resetProgramForm();
        await fetchPrograms();
    } catch (error) {
        showAlert(`Terjadi kesalahan saat menyimpan program: ${error.message}`, 'error');
    } finally {
        programSubmitBtn.disabled = false;
        if (!programIdInput.value) {
            programSubmitBtn.textContent = 'Simpan Program';
        }
    }
});

programsContainer.addEventListener('click', async (event) => {
    const button = event.target.closest('button[data-action]');
    if (!button) {
        return;
    }

    const action = button.dataset.action;
    const id = Number(button.dataset.id);
    const program = cachedPrograms.find((item) => item.id === id);

    if (action === 'edit' && program) {
        enterEditMode(program);
        return;
    }

    if (action === 'delete') {
        const token = getToken();
        if (!token) {
            showAlert('Silakan login terlebih dahulu.', 'error');
            return;
        }

        if (!confirm('Yakin ingin menghapus program ini?')) {
            return;
        }

        try {
            const response = await fetch(`${API_BASE_URL}/programs/${id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    Authorization: `Bearer ${token}`,
                },
            });

            const data = await safeParseJson(response);
            if (!response.ok) {
                showAlert(extractErrorMessage(data, 'Gagal menghapus program.'), 'error');
                return;
            }

            if (Number(programIdInput.value) === id) {
                resetProgramForm();
            }

            showAlert(data.message || 'Program berhasil dihapus.', 'success');
            await fetchPrograms();
        } catch (error) {
            showAlert(`Gagal menghapus program: ${error.message}`, 'error');
        }
    }
});

updateAuthUI();
fetchPrograms();
