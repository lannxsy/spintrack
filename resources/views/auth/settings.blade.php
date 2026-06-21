@extends('auth.app')

@section('content')
@php
    // Fallback: kalau name null, pakai username
    $displayName = Auth::user()->name ?: Auth::user()->username ?: 'Admin';
    $photoUrl    = Auth::user()->photo
        ? asset('storage/' . Auth::user()->photo)
        : null;
@endphp
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
* { font-family: 'Plus Jakarta Sans', sans-serif; }

.profile-header-card {
    background:#fff; border-radius:20px;
    box-shadow:0 4px 18px rgba(0,0,0,.07);
    padding:24px 28px; display:flex; align-items:center;
    gap:20px; flex-wrap:wrap; margin-bottom:24px;
}

/* Avatar */
.profile-avatar-wrap { position:relative; flex-shrink:0; cursor:pointer; }
.profile-avatar-wrap:hover .avatar-overlay { opacity:1; }
.profile-avatar {
    width:72px; height:72px; border-radius:50%;
    object-fit:cover; background:#ede9fe;
    display:flex; align-items:center; justify-content:center;
    font-size:1.6rem; font-weight:800; color:#6d28d9;
    overflow:hidden;
}
.profile-avatar img { width:100%; height:100%; object-fit:cover; border-radius:50%; }
.avatar-overlay {
    position:absolute; inset:0; border-radius:50%;
    background:rgba(0,0,0,.45); display:flex; align-items:center; justify-content:center;
    opacity:0; transition:.2s; cursor:pointer;
}
.avatar-overlay i { color:#fff; font-size:.9rem; }
.profile-avatar-badge {
    position:absolute; bottom:2px; right:2px; width:20px; height:20px;
    border-radius:50%; background:#10b981; border:2px solid #fff;
    display:flex; align-items:center; justify-content:center; pointer-events:none;
}
.profile-avatar-badge i { color:#fff; font-size:.55rem; }
#photo-input { display:none; }

.profile-meta { flex:1; min-width:0; }
.profile-name  { font-size:1.2rem; font-weight:800; color:#1e293b; }
.profile-email { font-size:.82rem; color:#94a3b8; margin-top:2px; }

.profile-actions { display:flex; gap:10px; flex-wrap:wrap; margin-left:auto; }
.btn-act-outline {
    border:1.5px solid #e2e8f0; border-radius:10px; padding:7px 16px;
    font-size:.78rem; font-weight:700; color:#475569; background:#fff;
    cursor:pointer; font-family:inherit; transition:all .15s; display:flex; align-items:center; gap:6px;
}
.btn-act-outline:hover { border-color:#3b82f6; color:#3b82f6; }
.btn-act-danger {
    border:none; border-radius:10px; padding:7px 16px;
    font-size:.78rem; font-weight:700; color:#fff; background:#ef4444;
    cursor:pointer; font-family:inherit; transition:opacity .15s; display:flex; align-items:center; gap:6px;
}
.btn-act-danger:hover { opacity:.88; }

/* Profile info card */
.profile-info-card {
    background:#fff; border-radius:20px;
    box-shadow:0 4px 18px rgba(0,0,0,.07); padding:28px 32px;
    max-width:680px; margin:0 auto;
}
.pinfo-title { font-size:1rem; font-weight:800; color:#1e293b; margin-bottom:6px; }
.pinfo-bio   { font-size:.84rem; color:#94a3b8; line-height:1.6; margin-bottom:20px; }
.pinfo-divider { border:none; border-top:1px solid #f1f5f9; margin:18px 0; }
.pinfo-row { display:flex; align-items:center; gap:12px; padding:12px 0; border-bottom:1px solid #f8fafc; }
.pinfo-row:last-child { border-bottom:none; }
.pinfo-label { font-size:.82rem; font-weight:700; color:#94a3b8; width:100px; flex-shrink:0; }
.pinfo-value { font-size:.88rem; font-weight:600; color:#1e293b; }

/* Modal */
.st-overlay {
    display:none; position:fixed; inset:0; z-index:1050;
    background:rgba(15,23,42,.45); align-items:center; justify-content:center;
}
.st-overlay.open { display:flex; }
.st-modal {
    background:#fff; border-radius:20px; box-shadow:0 24px 60px rgba(0,0,0,.2);
    padding:28px 28px 22px; width:100%; max-width:420px; animation:modal-pop .22s ease;
}
@keyframes modal-pop {
    from { opacity:0; transform:translateY(18px) scale(.96); }
    to   { opacity:1; transform:none; }
}
.modal-title { font-size:1rem; font-weight:800; color:#1e293b; margin-bottom:20px; }
.f-field { margin-bottom:14px; }
.f-label { display:block; font-size:.68rem; font-weight:700; color:#64748b; letter-spacing:.09em; text-transform:uppercase; margin-bottom:5px; }
.f-input {
    width:100%; border:1px solid #e2e8f0; border-radius:10px; padding:9px 12px;
    font-size:.88rem; font-family:inherit; color:#1e293b; background:#f8fafc;
    outline:none; transition:border .15s; box-sizing:border-box;
}
.f-input:focus { border-color:#3b82f6; background:#fff; }
.modal-actions { display:flex; gap:10px; margin-top:20px; }
.btn-modal-ok {
    flex:1; background:#3b82f6; color:#fff; border:none; border-radius:12px;
    padding:11px; font-size:.88rem; font-weight:800; cursor:pointer; font-family:inherit; transition:opacity .15s;
}
.btn-modal-ok:hover { opacity:.88; }
.btn-modal-cancel {
    flex:1; background:#f1f5f9; color:#64748b; border:none; border-radius:12px;
    padding:11px; font-size:.88rem; font-weight:800; cursor:pointer; font-family:inherit; transition:opacity .15s;
}
.btn-modal-cancel:hover { opacity:.8; }
.pw-wrap { position:relative; }
.pw-wrap .f-input { padding-right:38px; }
.pw-toggle {
    position:absolute; right:10px; top:50%; transform:translateY(-50%);
    background:none; border:none; cursor:pointer; color:#94a3b8; padding:2px;
}

/* Toast */
.toast-notif {
    position:fixed; bottom:24px; right:24px; z-index:9999;
    background:#1e293b; color:#fff; border-radius:12px;
    padding:12px 20px; font-size:.82rem; font-weight:600;
    box-shadow:0 8px 24px rgba(0,0,0,.2);
    transform:translateY(80px); opacity:0; transition:all .3s ease;
}
.toast-notif.show { transform:translateY(0); opacity:1; }
.toast-notif.success { border-left:4px solid #10b981; }
.toast-notif.error   { border-left:4px solid #ef4444; }
</style>

<div>
    {{-- Profile Header --}}
    <div class="profile-header-card">

        {{-- Avatar — klik untuk ganti foto --}}
        <div class="profile-avatar-wrap" onclick="document.getElementById('photo-input').click()" title="Klik untuk ganti foto">
            <div class="profile-avatar" id="avatar-display">
                @if($photoUrl)
                    <img src="{{ $photoUrl }}" id="avatar-img" alt="foto profil">
                @else
                    <span id="avatar-initials">{{ strtoupper(mb_substr($displayName, 0, 1)) }}</span>
                @endif
            </div>
            <div class="avatar-overlay"><i class="bi bi-camera-fill"></i></div>
            <div class="profile-avatar-badge"><i class="bi bi-check-lg"></i></div>
            <input type="file" id="photo-input" accept="image/*" onchange="uploadPhoto(this)">
        </div>

        <div class="profile-meta">
            <div class="profile-name" id="header-name">{{ $displayName }}</div>
            <div class="profile-email">{{ Auth::user()->email }}</div>
        </div>

        <div class="profile-actions">
            <button class="btn-act-outline" onclick="openModal('modal-edit')">
                <i class="bi bi-pencil-fill"></i> Edit
            </button>
            <button class="btn-act-outline" onclick="openModal('modal-password')">
                <i class="bi bi-lock-fill"></i> Ganti Password
            </button>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-act-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Profile Info --}}
    <div class="profile-info-card">
        <div class="pinfo-title">Profile Information</div>
        <div class="pinfo-bio">Kelola informasi profil akun SpinTrack kamu. Data ini digunakan untuk login dan identifikasi admin.</div>
        <hr class="pinfo-divider">

        <div class="pinfo-row">
            <span class="pinfo-label">Full Name</span>
            <span class="pinfo-value" id="display-name">{{ $displayName }}</span>
        </div>
        <div class="pinfo-row">
            <span class="pinfo-label">Email</span>
            <span class="pinfo-value" id="display-email">{{ Auth::user()->email }}</span>
        </div>
        <div class="pinfo-row">
            <span class="pinfo-label">Role</span>
            <span class="pinfo-value">
                @if(Auth::user()->is_admin)
                    <span style="background:#dbeafe;color:#1d4ed8;font-size:.72rem;font-weight:700;border-radius:4px;padding:2px 8px;">ADMIN</span>
                @else
                    <span style="background:#f1f5f9;color:#64748b;font-size:.72rem;font-weight:700;border-radius:4px;padding:2px 8px;">STAFF</span>
                @endif
            </span>
        </div>
        <div class="pinfo-row">
            <span class="pinfo-label">Bergabung</span>
            <span class="pinfo-value">{{ Auth::user()->created_at?->translatedFormat('d F Y') ?? '-' }}</span>
        </div>
    </div>
</div>

<div class="toast-notif" id="toast"></div>

{{-- Modal Edit Profile --}}
<div class="st-overlay" id="modal-edit" onclick="closeOutside(event,'modal-edit')">
<div class="st-modal">
    <div class="modal-title"><i class="bi bi-person-fill text-primary me-2"></i>Edit Profile</div>
    <div class="f-field">
        <label class="f-label">Nama Lengkap</label>
        <input class="f-input" id="edit-name" type="text" value="{{ $displayName }}">
    </div>
    <div class="f-field">
        <label class="f-label">Email</label>
        <input class="f-input" id="edit-email" type="email" value="{{ Auth::user()->email }}">
    </div>
    <div class="modal-actions">
        <button class="btn-modal-ok" onclick="submitEdit()">
            <i class="bi bi-check-circle-fill me-1"></i>Simpan
        </button>
        <button class="btn-modal-cancel" onclick="closeModal('modal-edit')">Batal</button>
    </div>
</div>
</div>

{{-- Modal Ganti Password --}}
<div class="st-overlay" id="modal-password" onclick="closeOutside(event,'modal-password')">
<div class="st-modal">
    <div class="modal-title"><i class="bi bi-lock-fill text-primary me-2"></i>Ganti Password</div>
    <div class="f-field">
        <label class="f-label">Password Lama</label>
        <div class="pw-wrap">
            <input class="f-input" id="pw-current" type="password" placeholder="Password saat ini">
            <button type="button" class="pw-toggle" onclick="togglePw('pw-current',this)">
                <i class="bi bi-eye-fill"></i>
            </button>
        </div>
    </div>
    <div class="f-field">
        <label class="f-label">Password Baru</label>
        <div class="pw-wrap">
            <input class="f-input" id="pw-new" type="password" placeholder="Min. 6 karakter">
            <button type="button" class="pw-toggle" onclick="togglePw('pw-new',this)">
                <i class="bi bi-eye-fill"></i>
            </button>
        </div>
    </div>
    <div class="f-field">
        <label class="f-label">Konfirmasi Password Baru</label>
        <div class="pw-wrap">
            <input class="f-input" id="pw-confirm" type="password" placeholder="Ulangi password baru">
            <button type="button" class="pw-toggle" onclick="togglePw('pw-confirm',this)">
                <i class="bi bi-eye-fill"></i>
            </button>
        </div>
    </div>
    <div class="modal-actions">
        <button class="btn-modal-ok" onclick="submitPassword()">
            <i class="bi bi-check-circle-fill me-1"></i>Simpan
        </button>
        <button class="btn-modal-cancel" onclick="closeModal('modal-password')">Batal</button>
    </div>
</div>
</div>

<script>
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function closeOutside(e,id) { if (e.target.id===id) closeModal(id); }

function togglePw(inputId, btn) {
    const input  = document.getElementById(inputId);
    const hidden = input.type === 'password';
    input.type = hidden ? 'text' : 'password';
    btn.querySelector('i').className = hidden ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill';
}

// ── Upload Foto ───────────────────────────────────────────────────────
function uploadPhoto(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];

    // Preview lokal dulu
    const reader = new FileReader();
    reader.onload = e => {
        const wrap = document.getElementById('avatar-display');
        wrap.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
    };
    reader.readAsDataURL(file);

    // Upload ke server
    const fd = new FormData();
    fd.append('photo', file);
    fd.append('name',  document.getElementById('edit-name').value || '{{ $displayName }}');
    fd.append('email', '{{ Auth::user()->email }}');
    fd.append('_token','{{ csrf_token() }}');

    fetch('{{ route("settings.profile") }}', { method:'POST', body: fd })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            showToast('✅ Foto profil diperbarui!', 'success');
            setTimeout(() => location.reload(), 800);
        } else {
            showToast('❌ ' + (res.message || 'Gagal upload foto.'), 'error');
        }
    })
    .catch(() => showToast('Koneksi gagal.', 'error'));
}

// ── Edit Profil ───────────────────────────────────────────────────────
function submitEdit() {
    const name  = document.getElementById('edit-name').value.trim();
    const email = document.getElementById('edit-email').value.trim();
    if (!name) { alert('Nama tidak boleh kosong!'); return; }

    const fd = new FormData();
    fd.append('name',   name);
    fd.append('email',  email);
    fd.append('_token', '{{ csrf_token() }}');

    fetch('{{ route("settings.profile") }}', { method:'POST', body: fd })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            showToast('✅ Profil berhasil diperbarui!', 'success');
            setTimeout(() => location.reload(), 800);
        } else {
            showToast('❌ ' + (res.message || 'Gagal menyimpan.'), 'error');
        }
    })
    .catch(() => showToast('Koneksi gagal.', 'error'));
}

// ── Ganti Password ────────────────────────────────────────────────────
function submitPassword() {
    const current = document.getElementById('pw-current').value;
    const nw      = document.getElementById('pw-new').value;
    const confirm = document.getElementById('pw-confirm').value;
    if (!current || !nw || !confirm) { alert('Semua field wajib diisi!'); return; }

    fetch('{{ route("settings.password") }}', {
        method: 'POST',
        headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
        body: JSON.stringify({ current_password:current, new_password:nw, confirm_password:confirm }),
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            closeModal('modal-password');
            ['pw-current','pw-new','pw-confirm'].forEach(id => document.getElementById(id).value='');
            showToast('✅ Password berhasil diganti!', 'success');
        } else {
            showToast('❌ ' + (res.message || 'Gagal.'), 'error');
        }
    })
    .catch(() => showToast('Koneksi gagal.', 'error'));
}

let toastTimer;
function showToast(msg, type='success') {
    const t = document.getElementById('toast');
    t.textContent = msg; t.className = 'toast-notif '+type+' show';
    clearTimeout(toastTimer); toastTimer = setTimeout(()=>t.classList.remove('show'), 3000);
}
</script>
@endsection