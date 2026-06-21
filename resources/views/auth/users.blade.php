@extends('auth.app')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
.st { font-family:'Plus Jakarta Sans',sans-serif; }

.stat-card {
    background:#fff; border-radius:16px; box-shadow:0 4px 18px rgba(0,0,0,.06);
    padding:18px 22px; display:flex; align-items:center; gap:14px;
}
.stat-icon {
    width:44px; height:44px; border-radius:12px;
    display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0;
}
.stat-val { font-size:1.4rem; font-weight:800; color:#1e293b; line-height:1; }
.stat-lbl { font-size:.72rem; color:#94a3b8; font-weight:600; margin-top:2px; }

.users-card {
    background:#fff; border-radius:20px; box-shadow:0 4px 18px rgba(0,0,0,.07); padding:22px 24px;
}
.users-header {
    display:flex; align-items:center; justify-content:space-between;
    flex-wrap:wrap; gap:10px; margin-bottom:18px;
}
.page-title { font-size:1rem; font-weight:800; color:#1e293b; }
.page-sub   { font-size:.78rem; color:#94a3b8; font-weight:500; }

.q-search {
    display:flex; align-items:center; gap:6px;
    background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:6px 12px;
}
.q-search input {
    border:none; background:transparent; outline:none;
    font-size:.82rem; color:#1e293b; width:180px; font-family:inherit;
}

.btn-st {
    border:none; border-radius:10px; padding:7px 16px; font-size:.78rem; font-weight:700;
    cursor:pointer; font-family:inherit; transition:opacity .15s,transform .1s;
}
.btn-st:active { transform:scale(.97); }
.btn-st:hover  { opacity:.88; }
.btn-add { background:#3b82f6; color:#fff; }

.u-table { width:100%; border-collapse:collapse; }
.u-table thead th {
    font-size:.68rem; font-weight:700; letter-spacing:.1em;
    text-transform:uppercase; color:#94a3b8; padding:0 12px 12px; text-align:left;
}
.u-table tbody tr { border-top:1px solid #f1f5f9; transition:background .1s; }
.u-table tbody tr:hover { background:#f8fafc; }
.u-table td { padding:12px; vertical-align:middle; }

.u-avatar {
    width:40px; height:40px; border-radius:50%;
    display:inline-flex; align-items:center; justify-content:center;
    font-size:.78rem; font-weight:800; flex-shrink:0;
}
.u-avatar.member { background:#ede9fe; color:#6d28d9; }
.u-avatar.guest  { background:#fef3c7; color:#92400e; }
.u-name  { font-size:.88rem; font-weight:700; color:#1e293b; }
.u-email { font-size:.72rem; color:#94a3b8; }

.pill-member { background:#7c3aed; color:#fff; font-size:.58rem; font-weight:700; border-radius:4px; padding:1px 6px; }
.pill-guest  { background:#f59e0b; color:#fff; font-size:.58rem; font-weight:700; border-radius:4px; padding:1px 6px; }

.btn-act {
    border:none; background:none; cursor:pointer; font-size:.78rem;
    font-weight:700; padding:4px 8px; border-radius:6px; transition:.15s; font-family:inherit;
}
.btn-edit { color:#3b82f6; }
.btn-edit:hover { background:#eff6ff; }
.btn-del  { color:#ef4444; }
.btn-del:hover  { background:#fee2e2; }

/* Modal */
.st-overlay {
    display:none; position:fixed; inset:0; z-index:1050;
    background:rgba(15,23,42,.45); align-items:center; justify-content:center;
}
.st-overlay.open { display:flex; }
.st-modal {
    background:#fff; border-radius:20px; box-shadow:0 24px 60px rgba(0,0,0,.2);
    padding:28px 28px 22px; width:100%; max-width:440px; animation:modal-pop .22s ease;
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
    flex:1; background:#10b981; color:#fff; border:none; border-radius:12px;
    padding:11px; font-size:.88rem; font-weight:800; cursor:pointer; font-family:inherit; transition:opacity .15s;
}
.btn-modal-ok:hover { opacity:.88; }
.btn-modal-cancel {
    flex:1; background:#fee2e2; color:#ef4444; border:none; border-radius:12px;
    padding:11px; font-size:.88rem; font-weight:800; cursor:pointer; font-family:inherit; transition:opacity .15s;
}
.btn-modal-cancel:hover { opacity:.88; }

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



    {{-- Table --}}
    <div class="users-card">
        <div class="users-header">
            <div>
                <div class="page-title">Daftar Pelanggan</div>
                <div class="page-sub">Kelola pelanggan & status keanggotaan</div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <div class="q-search">
                    <i class="bi bi-search" style="font-size:.8rem;color:#94a3b8;"></i>
                    <input type="text" placeholder="Cari nama / telepon..." oninput="filterUsers(this.value)">
                </div>
                <button class="btn-st btn-add" onclick="openModal('modal-add')">
                    <i class="bi bi-person-plus-fill me-1"></i>Tambah Pelanggan
                </button>
            </div>
        </div>

        <table class="u-table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Telepon</th>
                    <th>Transaksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="u-tbody">
            @forelse($users as $u)
                <tr class="u-row" data-name="{{ strtolower($u->name ?? '') }}" data-phone="{{ $u->phone }}">
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div class="u-avatar {{ $u->is_member ? 'member' : 'guest' }}">
                                {{ strtoupper(mb_substr($u->name ?? 'G', 0, 1)) }}
                            </div>
                            <div>
                                <div class="u-name">
                                    {{ $u->name ?? '-' }}
                                    @if($u->is_member)
                                        <span class="pill-member">MEMBER</span>
                                    @else
                                        <span class="pill-guest">GUEST</span>
                                    @endif
                                </div>
                                <div class="u-email">{{ $u->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:.85rem;color:#475569;">{{ $u->phone ?? '-' }}</td>
                    <td style="font-size:.85rem;font-weight:700;color:#1e293b;">{{ $u->reservasis_count }}</td>
                    <td>
                        <button class="btn-act btn-edit"
                            onclick="openEdit({{ $u->id }},'{{ addslashes($u->name) }}','{{ $u->phone }}',{{ $u->is_member ? 'true' : 'false' }})">
                            <i class="bi bi-pencil-fill me-1"></i>Edit
                        </button>
                        <button class="btn-act btn-del" onclick="deleteUser({{ $u->id }}, this)">
                            <i class="bi bi-trash3-fill me-1"></i>Hapus
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;padding:32px;font-size:.85rem;color:#94a3b8;">
                        Belum ada pelanggan terdaftar.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="toast-notif" id="toast"></div>

{{-- Modal Tambah --}}
<div class="st-overlay" id="modal-add" onclick="closeOutside(event,'modal-add')">
<div class="st-modal">
    <div class="modal-title"><i class="bi bi-person-plus-fill text-primary me-2"></i>Tambah Pelanggan</div>
    <div class="f-field">
        <label class="f-label">Nama Lengkap</label>
        <input class="f-input" id="add-nama" type="text" placeholder="Nama pelanggan">
    </div>
    <div class="f-field">
        <label class="f-label">Nomor Telepon</label>
        <input class="f-input" id="add-tlp" type="text" placeholder="08xx (opsional)">
    </div>
    <div class="f-field">
        <label class="f-label">Email (opsional)</label>
        <input class="f-input" id="add-email" type="email" placeholder="email@contoh.com">
    </div>
    <div class="modal-actions">
        <button class="btn-modal-ok" onclick="submitAdd()"><i class="bi bi-check-circle-fill me-1"></i>Simpan & Jadikan Member</button>
        <button class="btn-modal-cancel" onclick="closeModal('modal-add')">Batal</button>
    </div>
</div>
</div>

{{-- Modal Edit --}}
<div class="st-overlay" id="modal-edit" onclick="closeOutside(event,'modal-edit')">
<div class="st-modal">
    <div class="modal-title"><i class="bi bi-pencil-fill text-primary me-2"></i>Edit Pelanggan</div>
    <input type="hidden" id="edit-id">
    <div class="f-field">
        <label class="f-label">Nama Lengkap</label>
        <input class="f-input" id="edit-nama" type="text">
    </div>
    <div class="f-field">
        <label class="f-label">Nomor Telepon</label>
        <input class="f-input" id="edit-tlp" type="text">
    </div>
    <div class="modal-actions">
        <button class="btn-modal-ok" onclick="submitEdit()"><i class="bi bi-check-circle-fill me-1"></i>Simpan</button>
        <button class="btn-modal-cancel" onclick="closeModal('modal-edit')">Batal</button>
    </div>
</div>
</div>

<script>
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function closeOutside(e,id) { if (e.target.id===id) closeModal(id); }

function filterUsers(val) {
    const v = val.toLowerCase();
    document.querySelectorAll('#u-tbody .u-row').forEach(tr => {
        tr.style.display = (tr.dataset.name?.includes(v) || tr.dataset.phone?.includes(v)) ? '' : 'none';
    });
}

function submitAdd() {
    const nama = document.getElementById('add-nama').value.trim();
    if (!nama) { alert('Nama wajib diisi!'); return; }
    fetch('{{ route("users.store") }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({
            name:      nama,
            phone:     document.getElementById('add-tlp').value.trim(),
            email:     document.getElementById('add-email').value.trim(),
            is_member: true,
        }),
    })
    .then(r=>r.json())
    .then(res => {
        if (res.success) { closeModal('modal-add'); showToast('✅ Pelanggan ditambahkan!','success'); setTimeout(()=>location.reload(),700); }
        else alert('Gagal: '+(res.message||''));
    })
    .catch(()=>alert('Koneksi gagal.'));
}

function openEdit(id, nama, phone, isMember) {
    document.getElementById('edit-id').value   = id;
    document.getElementById('edit-nama').value = nama;
    document.getElementById('edit-tlp').value  = phone==='-' ? '' : phone;
    openModal('modal-edit');
}

function submitEdit() {
    const id   = document.getElementById('edit-id').value;
    const nama = document.getElementById('edit-nama').value.trim();
    if (!nama) { alert('Nama wajib diisi!'); return; }
    fetch(`/users/${id}`, {
        method:'PUT',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({
            name:      nama,
            phone:     document.getElementById('edit-tlp').value.trim(),
            is_member: true,
        }),
    })
    .then(r=>r.json())
    .then(res => {
        if (res.success) { closeModal('modal-edit'); showToast('✅ Data disimpan!','success'); setTimeout(()=>location.reload(),700); }
        else alert('Gagal: '+(res.message||''));
    })
    .catch(()=>alert('Koneksi gagal.'));
}

function deleteUser(id, btn) {
    if (!confirm('Hapus pelanggan ini?\n\nSemua antrian aktif akan dibatalkan dan mesin akan direset ke idle.')) return;
    btn.disabled=true; btn.style.opacity='0.5';
    fetch(`/users/${id}`, {
        method:'DELETE',
        headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
    })
    .then(r=>r.json())
    .then(res => {
        if (res.success) { showToast('🗑️ Pelanggan dihapus & mesin direset.','success'); setTimeout(()=>location.reload(),700); }
        else { alert('Gagal: '+(res.message||'')); btn.disabled=false; btn.style.opacity='1'; }
    })
    .catch(()=>location.reload());

    
}

let toastTimer;
function showToast(msg, type='success') {
    const t=document.getElementById('toast');
    t.textContent=msg; t.className='toast-notif '+type+' show';
    clearTimeout(toastTimer); toastTimer=setTimeout(()=>t.classList.remove('show'),3000);
}
</script>
@endsection