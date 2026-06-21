@extends('auth.app')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
.st { font-family:'Plus Jakarta Sans',sans-serif; }

.st-label {
    font-size:.68rem; font-weight:700; letter-spacing:.12em;
    text-transform:uppercase; color:#94a3b8; margin-bottom:10px; padding-left:2px;
}

/* ── Machine Card ── */
.mc-card {
    border:none !important; border-radius:20px !important;
    box-shadow:0 4px 20px rgba(0,0,0,.08) !important;
    background:#fff; padding:20px 16px 18px; text-align:center;
    position:relative; overflow:visible !important; transition:transform .2s,box-shadow .2s;
}
.mc-card:hover { transform:translateY(-4px); box-shadow:0 10px 32px rgba(0,0,0,.13) !important; }
.mc-nama { font-size:.78rem; font-weight:600; color:#64748b; margin-bottom:2px; }
.mc-user { font-size:1rem; font-weight:800; color:#1e293b; margin-bottom:14px; min-height:24px; }

/* Rings */
.mc-ring { width:76px; height:76px; transform:rotate(-90deg); display:block; margin:0 auto 6px; }
.ring-track { fill:none; stroke:#e9ecef; stroke-width:7; }
.ring-prog  { fill:none; stroke-width:7; stroke-linecap:round; transition:stroke-dashoffset 1.2s ease; }
.ring-blue   { stroke:#3b82f6; }
.ring-orange { stroke:#f97316; }
.ring-green  { stroke:#10b981; }
.ring-red    { stroke:#ef4444; }

/* Badges */
.mc-badge {
    display:inline-block; border-radius:999px; padding:5px 22px;
    font-size:.72rem; font-weight:800; letter-spacing:.07em;
}
.mc-badge.washing  { background:#3b82f6; color:#fff; }
.mc-badge.drying   { background:#f97316; color:#fff; }
.mc-badge.ready    { background:#10b981; color:#fff; }
.mc-badge.idle     { background:#10b981; color:#fff; }
.mc-badge.finished {
    background:#ef4444; color:#fff; width:100%; border:none;
    cursor:pointer; transition:.2s; border-radius:999px; padding:7px 22px; font-size:.72rem; font-weight:800;
}
.mc-badge.finished:hover { background:#dc2626; }

/* Bell */
.mc-bell {
    position:absolute; top:-10px; right:-10px; width:34px; height:34px;
    border-radius:50%; background:#ef4444; display:flex; align-items:center;
    justify-content:center; box-shadow:0 3px 12px rgba(239,68,68,.5); z-index:5;
    animation:bell-rock .5s ease-in-out infinite alternate;
}
.mc-bell i { color:#fff; font-size:15px; }
@keyframes bell-rock {
    from { transform:rotate(-14deg) scale(1); }
    to   { transform:rotate(14deg)  scale(1.1); }
}

/* ── Queue Card ── */
.queue-card {
    background:#fff; border-radius:20px;
    box-shadow:0 4px 18px rgba(0,0,0,.07); padding:22px 24px;
}
.queue-header {
    display:flex; align-items:center; justify-content:space-between;
    flex-wrap:wrap; gap:10px; margin-bottom:18px;
}
.queue-title { font-size:1rem; font-weight:800; color:#1e293b; }

.q-search {
    display:flex; align-items:center; gap:6px;
    background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:6px 12px;
}
.q-search input {
    border:none; background:transparent; outline:none;
    font-size:.82rem; color:#1e293b; width:140px; font-family:inherit;
}

.btn-st {
    border:none; border-radius:10px; padding:7px 16px;
    font-size:.78rem; font-weight:700; cursor:pointer;
    font-family:inherit; transition:opacity .15s,transform .1s;
}
.btn-st:active { transform:scale(.97); }
.btn-st:hover  { opacity:.88; }
.btn-assign { background:#10b981; color:#fff; }
.btn-addq   { background:#3b82f6; color:#fff; }

/* Mode toggle */
.mode-toggle-wrap {
    display:flex; align-items:center; gap:2px;
    background:#f1f5f9; border-radius:10px; padding:3px;
}
.mode-btn {
    border:none; border-radius:7px; padding:5px 12px;
    font-size:.75rem; font-weight:700; cursor:pointer;
    font-family:inherit; transition:all .15s; background:transparent; color:#64748b;
}
.mode-btn.active { background:#fff; color:#1e293b; box-shadow:0 2px 6px rgba(0,0,0,.1); }
.mode-badge { font-size:.65rem; font-weight:800; border-radius:999px; padding:2px 8px; }
.mode-badge.auto   { background:#d1fae5; color:#065f46; }
.mode-badge.manual { background:#dbeafe; color:#1e40af; }

/* Table */
.q-table { width:100%; border-collapse:collapse; }
.q-table thead th {
    font-size:.68rem; font-weight:700; letter-spacing:.1em;
    text-transform:uppercase; color:#94a3b8; padding:0 10px 10px; text-align:left;
}
.q-table tbody tr { border-top:1px solid #f1f5f9; transition:background .1s; }
.q-table tbody tr:hover { background:#f8fafc; }
.q-table td { padding:11px 10px; vertical-align:middle; }

.q-avatar {
    width:38px; height:38px; border-radius:50%;
    display:inline-flex; align-items:center; justify-content:center;
    font-size:.73rem; font-weight:800; flex-shrink:0;
}
.q-avatar.member { background:#ede9fe; color:#6d28d9; }
.q-avatar.guest  { background:#fef3c7; color:#92400e; }
.q-name { font-size:.85rem; font-weight:700; color:#1e293b; }

.pill-member { background:#7c3aed; color:#fff; font-size:.58rem; font-weight:700; border-radius:4px; padding:1px 5px; margin-left:4px; }
.pill-guest  { background:#f59e0b; color:#fff; font-size:.58rem; font-weight:700; border-radius:4px; padding:1px 5px; margin-left:4px; }

.qs { display:inline-block; border-radius:999px; padding:3px 12px; font-size:.72rem; font-weight:700; }
.qs.done    { background:#d1fae5; color:#065f46; }
.qs.washing { background:#dbeafe; color:#1e40af; }
.qs.drying  { background:#ffedd5; color:#9a3412; }
.qs.waiting { background:#f1f5f9; color:#64748b; }

.q-time { font-size:.85rem; font-weight:700; font-variant-numeric:tabular-nums; color:#334155; }
.q-legend { display:flex; gap:18px; margin-top:14px; padding-top:12px; border-top:1px solid #f1f5f9; flex-wrap:wrap; }
.q-legend-dot { width:8px; height:8px; border-radius:50%; }

/* ── Modal ── */
.st-overlay {
    display:none; position:fixed; inset:0; z-index:1050;
    background:rgba(15,23,42,.45); align-items:center; justify-content:center;
}
.st-overlay.open { display:flex; }
.st-modal {
    background:#fff; border-radius:20px; box-shadow:0 24px 60px rgba(0,0,0,.2);
    padding:28px 28px 22px; width:100%; max-width:500px;
    max-height:90vh; overflow-y:auto; animation:modal-pop .22s ease;
}
@keyframes modal-pop {
    from { opacity:0; transform:translateY(18px) scale(.96); }
    to   { opacity:1; transform:none; }
}
.modal-title { font-size:1rem; font-weight:800; color:#1e293b; margin-bottom:20px; }

.f-field { margin-bottom:14px; }
.f-label { display:block; font-size:.68rem; font-weight:700; color:#64748b; letter-spacing:.09em; text-transform:uppercase; margin-bottom:5px; }
.f-input, .f-select, .f-textarea {
    width:100%; border:1px solid #e2e8f0; border-radius:10px;
    padding:9px 12px; font-size:.88rem; font-family:inherit;
    color:#1e293b; background:#f8fafc; outline:none; transition:border .15s; box-sizing:border-box;
}
.f-input:focus, .f-select:focus, .f-textarea:focus { border-color:#3b82f6; background:#fff; }

.toggle-row { display:flex; gap:8px; flex-wrap:wrap; }
.toggle-pill {
    flex:1; min-width:80px; padding:9px 8px; border-radius:10px;
    border:2px solid #e2e8f0; background:#f8fafc; font-size:.8rem;
    font-weight:700; color:#64748b; cursor:pointer; text-align:center;
    font-family:inherit; transition:all .15s;
}
.toggle-pill.on { border-color:#3b82f6; background:#eff6ff; color:#1d4ed8; }

.item-row { display:flex; align-items:center; gap:7px; margin-bottom:8px; }
.item-row .f-input { flex:1; }
.item-row .f-input.w-qty   { width:70px;  flex:none; }
.item-row .f-input.w-price { width:110px; flex:none; }
.btn-del { background:none; border:none; color:#ef4444; font-size:1.1rem; cursor:pointer; }
.btn-add-item {
    width:100%; margin-top:2px; border:1px dashed #cbd5e1; border-radius:8px;
    padding:7px; font-size:.78rem; font-weight:600; color:#64748b;
    background:none; cursor:pointer; font-family:inherit; transition:all .15s;
}
.btn-add-item:hover { border-color:#3b82f6; color:#3b82f6; }

.summary-box { background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:14px 16px; margin-top:4px; }
.sum-row { display:flex; justify-content:space-between; font-size:.82rem; color:#64748b; margin-bottom:6px; }
.sum-row:last-child { font-weight:800; color:#1e293b; font-size:.9rem; margin-bottom:0; }
.sum-divider { border:none; border-top:1px solid #e2e8f0; margin:10px 0; }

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

/* Assign manual */
.assign-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:16px; }
.assign-machine {
    border:2px solid #e2e8f0; border-radius:12px; padding:12px;
    background:#f8fafc; cursor:pointer; text-align:center; font-family:inherit; transition:all .15s;
}
.assign-machine:not(:disabled):hover { border-color:#3b82f6; background:#eff6ff; }
.assign-machine.picked { border-color:#3b82f6; background:#dbeafe; }
.assign-machine:disabled { opacity:.45; cursor:not-allowed; }
.am-nama { font-size:.75rem; font-weight:600; color:#64748b; }
.am-status-ok   { font-size:.7rem; font-weight:700; color:#10b981; }
.am-status-busy { font-size:.7rem; font-weight:700; color:#ef4444; }

.assign-queue-scroll { max-height:220px; overflow-y:auto; }
.assign-q-item {
    display:flex; align-items:center; gap:10px; padding:9px 10px; border-radius:10px;
    cursor:pointer; margin-bottom:4px; border:2px solid transparent; transition:background .1s,border-color .1s;
}
.assign-q-item:hover  { background:#f1f5f9; }
.assign-q-item.picked { background:#eff6ff; border-color:#3b82f6; }
.aq-name { font-size:.85rem; font-weight:700; color:#1e293b; }
.aq-info { font-size:.72rem; color:#94a3b8; }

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

<div class="st">

{{-- ══ Mesin Cuci ══ --}}
<p class="st-label">Mesin Cuci</p>
<div class="row g-3 mb-4">
@foreach ($mesinCuci as $m)
    @php
        $r    = 34;
        $circ = 2 * M_PI * $r;
        $pct  = match($m['status']) {
            'washing'           => $m['durasi'] > 0 ? (($m['durasi'] - $m['sisa_detik']) / $m['durasi']) : 0,
            'ready','finished'  => 1,
            default             => 0,
        };
        $offset   = $circ * (1 - $pct);
        // Mesin cuci: biru saat washing, merah saat finished, hijau sisanya
        $ringColor = match($m['status']) {
            'washing'  => 'ring-blue',
            'finished' => 'ring-red',
            default    => 'ring-green',
        };
    @endphp
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="mc-card card h-100">
            @if($m['status'] === 'finished')
                <div class="mc-bell"><i class="bi bi-bell-fill"></i></div>
            @endif
            <div class="mc-nama">{{ $m['nama'] }}</div>
            <div class="mc-user">{{ $m['user'] ?? '—' }}</div>
            <svg class="mc-ring" viewBox="0 0 80 80">
                <circle class="ring-track" cx="40" cy="40" r="{{ $r }}"/>
                <circle class="ring-prog {{ $ringColor }}"
                    cx="40" cy="40" r="{{ $r }}"
                    stroke-dasharray="{{ number_format($circ,4,'.','') }}"
                    stroke-dashoffset="{{ number_format($offset,4,'.','') }}"/>
            </svg>
            <div class="mc-timer">{{ $m['sisa_waktu'] ?? '00:00' }}</div>
            @if($m['status'] === 'finished')
                <button type="button" class="mc-badge finished w-100" onclick="ambilBaju(event,'{{ $m['id'] }}')">
                    ✅ FINISHED! SILAHKAN AMBIL BAJU
                </button>
            @else
                <span class="mc-badge {{ $m['status'] }}">
                    {{ $m['status'] === 'idle' ? 'READY' : strtoupper($m['status']) }}
                </span>
            @endif
        </div>
    </div>
@endforeach
</div>

{{-- ══ Mesin Pengering ══ --}}
<p class="st-label">Mesin Pengering</p>
<div class="row g-3 mb-4">
@foreach ($mesinPengering as $m)
    @php
        $r    = 34;
        $circ = 2 * M_PI * $r;
        $pct  = match($m['status']) {
            'washing'           => $m['durasi'] > 0 ? (($m['durasi'] - $m['sisa_detik']) / $m['durasi']) : 0,
            'ready','finished'  => 1,
            default             => 0,
        };
        $offset   = $circ * (1 - $pct);
        // Mesin pengering: ORANYE saat aktif (washing di DB = drying visual), merah saat finished, hijau sisanya
        $ringColor = match($m['status']) {
            'washing'  => 'ring-orange',
            'finished' => 'ring-red',
            default    => 'ring-green',
        };
    @endphp
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="mc-card card h-100">
            @if($m['status'] === 'finished')
                <div class="mc-bell"><i class="bi bi-bell-fill"></i></div>
            @endif
            <div class="mc-nama">{{ $m['nama'] }}</div>
            <div class="mc-user">{{ $m['user'] ?? '—' }}</div>
            <svg class="mc-ring" viewBox="0 0 80 80">
                <circle class="ring-track" cx="40" cy="40" r="{{ $r }}"/>
                <circle class="ring-prog {{ $ringColor }}"
                    cx="40" cy="40" r="{{ $r }}"
                    stroke-dasharray="{{ number_format($circ,4,'.','') }}"
                    stroke-dashoffset="{{ number_format($offset,4,'.','') }}"/>
            </svg>
            <div class="mc-timer">{{ $m['sisa_waktu'] ?? '00:00' }}</div>
            @if($m['status'] === 'finished')
                <button type="button" class="mc-badge finished w-100" onclick="ambilBaju(event,'{{ $m['id'] }}')">
                    ✅ FINISHED! SILAHKAN AMBIL BAJU
                </button>
            @else
                <span class="mc-badge {{ $m['status'] === 'washing' ? 'drying' : $m['status'] }}">
                    @if($m['status'] === 'idle') READY
                    @elseif($m['status'] === 'washing') DRYING
                    @else {{ strtoupper($m['status']) }}
                    @endif
                </span>
            @endif
        </div>
    </div>
@endforeach
</div>

{{-- ══ Queue Card ══ --}}
<div class="queue-card">
    <div class="queue-header">
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <span class="queue-title">Queue</span>
            <span class="mode-badge auto" id="mode-badge">AUTO</span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <div class="mode-toggle-wrap">
                <button class="mode-btn active" id="btn-mode-auto"   onclick="setMode('auto')">⚡ Auto</button>
                <button class="mode-btn"         id="btn-mode-manual" onclick="setMode('manual')">🖐 Manual</button>
            </div>
            <div class="q-search">
                <i class="bi bi-search" style="font-size:.8rem;color:#94a3b8;"></i>
                <input type="text" placeholder="Cari pelanggan..." oninput="filterQueue(this.value)">
            </div>
            <button class="btn-st btn-assign" id="btn-assign" onclick="handleAssign()">
                <i class="bi bi-lightning-fill me-1"></i><span id="assign-label">Auto Assign</span>
            </button>
            <button class="btn-st btn-addq" onclick="openAddModal()">
                <i class="bi bi-plus-lg me-1"></i>Add Queue
            </button>
        </div>
    </div>

    <table class="q-table">
        <thead>
            <tr>
                <th>Pengguna</th>
                <th>Layanan</th>
                <th>Status</th>
                <th>Waktu</th>
                <th style="text-align:right;padding-right:20px;">Aksi</th>
            </tr>
        </thead>
        <tbody id="q-tbody">
        @forelse ($antrian as $a)
            @php
                $namaUser  = $a->user->name      ?? '—';
                $isMember  = $a->user->is_member ?? false;
                $phoneUser = $a->user->phone     ?? '-';
            @endphp
            <tr class="q-row" data-name="{{ strtolower($namaUser) }}" data-phone="{{ $phoneUser }}">
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="q-avatar {{ $isMember ? 'member' : 'guest' }}">
                            {{ strtoupper(mb_substr($namaUser,0,1)) }}
                        </div>
                        <div>
                            <div class="q-name">
                                {{ $namaUser }}
                                @if($isMember) <span class="pill-member">MEMBER</span>
                                @else <span class="pill-guest">TAMU</span>
                                @endif
                            </div>
                            @if($phoneUser && $phoneUser !== '-')
                                <div style="font-size:.72rem;color:#94a3b8;">{{ $phoneUser }}</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td style="font-size:.78rem;color:#64748b;white-space:nowrap;">
                    @if(($a->tipe_layanan ?? 'kg') === 'kg')
                        ⚖️ {{ $a->berat_kg ?? '—' }} kg
                    @else
                        📦 {{ $a->total_item ?? '—' }} item
                    @endif
                    <br><span style="font-size:.7rem;color:#94a3b8;">{{ ucfirst(str_replace('_',' ',$a->layanan ?? '')) }}</span>
                </td>
                <td><span class="qs {{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                <td class="q-time">{{ \Carbon\Carbon::parse($a->jadwal)->format('H:i') }}</td>
                <td style="text-align:right;padding-right:15px;">
                    <button onclick="deleteQueue({{ $a->id }}, this)"
                        style="background:none;border:none;color:#ef4444;font-weight:700;font-size:.8rem;cursor:pointer;font-family:inherit;transition:.2s;padding:4px 8px;border-radius:6px;"
                        onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='none'">
                        <i class="bi bi-trash3-fill me-1"></i>Hapus
                    </button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:28px;font-size:.85rem;color:#94a3b8;">
                    Belum ada antrian
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="q-legend">
        <div style="display:flex;align-items:center;gap:6px;font-size:.72rem;color:#94a3b8;">
            <div class="q-legend-dot" style="background:#7c3aed;"></div> Member (Prioritas)
        </div>
        <div style="display:flex;align-items:center;gap:6px;font-size:.72rem;color:#94a3b8;">
            <div class="q-legend-dot" style="background:#f59e0b;"></div> Tamu
        </div>
        <div style="display:flex;align-items:center;gap:6px;font-size:.72rem;color:#94a3b8;">
            <div class="q-legend-dot" style="background:#3b82f6;"></div> Washing
        </div>
        <div style="display:flex;align-items:center;gap:6px;font-size:.72rem;color:#94a3b8;">
            <div class="q-legend-dot" style="background:#f97316;"></div> Drying
        </div>
    </div>
</div>
</div>

{{-- Toast --}}
<div class="toast-notif" id="toast"></div>

{{-- ══ MODAL: ADD QUEUE ══ --}}
<div class="st-overlay" id="modal-add" onclick="closeOutside(event,'modal-add')">
<div class="st-modal">
    <div class="modal-title"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Tambah Antrian</div>
    {{-- Member selector --}}
    <div class="f-field">
        <label class="f-label">Tipe Pelanggan</label>
        <div class="toggle-row">
            <button class="toggle-pill on" id="ctype-member" onclick="setCtype('member')">⭐ Pilih Member</button>
            <button class="toggle-pill"    id="ctype-guest"  onclick="setCtype('guest')">👤 Tamu Baru</button>
        </div>
    </div>
    {{-- Member dropdown (default) --}}
    <div id="sec-member">
        <div class="f-field">
            <label class="f-label">Pilih Member</label>
            <select class="f-select" id="aq-member-select" onchange="onMemberSelect(this)">
                <option value="">— Pilih member —</option>
                @foreach(\App\Models\User::where('is_admin',false)->where('is_member',true)->orderBy('name')->get() as $mu)
                    <option value="{{ $mu->id }}"
                        data-name="{{ $mu->name }}"
                        data-phone="{{ $mu->phone }}">
                        {{ $mu->name }}{{ $mu->phone && $mu->phone !== '-' ? ' · '.$mu->phone : '' }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    {{-- Guest / manual input --}}
    <div id="sec-guest" style="display:none;">
        <div class="row g-2">
            <div class="col-8">
                <div class="f-field">
                    <label class="f-label">Nama Pelanggan</label>
                    <input class="f-input" id="aq-nama-guest" type="text" placeholder="Nama lengkap" oninput="liveSum()">
                </div>
            </div>
            <div class="col-4">
                <div class="f-field">
                    <label class="f-label">Telepon</label>
                    <input class="f-input" id="aq-tlp" type="text" placeholder="08xx">
                </div>
            </div>
        </div>
    </div>
    {{-- Hidden fields used by liveSum / submitQueue --}}
    <input type="hidden" id="aq-nama" oninput="liveSum()">
    <input type="hidden" id="aq-member-id" value="">
    <div class="f-field">
        <label class="f-label">Jenis Layanan</label>
        <div class="toggle-row">
            <button class="toggle-pill on" id="svc-cuci"      onclick="setSvc('cuci')">🫧 Cuci</button>
            <button class="toggle-pill"    id="svc-pengering"  onclick="setSvc('pengering')">🌬️ Pengering</button>
            <button class="toggle-pill"    id="svc-keduanya"   onclick="setSvc('keduanya')">✨ Cuci + Kering</button>
        </div>
    </div>
    <div class="f-field">
        <label class="f-label">Tipe Harga</label>
        <div class="toggle-row">
            <button class="toggle-pill on" id="tp-kg"   onclick="setTipe('kg')">⚖️ Per Kilogram</button>
            <button class="toggle-pill"    id="tp-item" onclick="setTipe('item')">📦 Per Item</button>
        </div>
    </div>
    <div id="sec-kg">
        <div class="row g-2">
            <div class="col-6">
                <div class="f-field">
                    <label class="f-label">Berat (KG)</label>
                    <input class="f-input" id="aq-berat" type="number" min=".5" step=".5" placeholder="2.5" oninput="liveSum()">
                </div>
            </div>
            <div class="col-6">
                <div class="f-field">
                    <label class="f-label">Harga / KG <span id="aq-harga-badge" style="font-weight:500;color:#3b82f6;font-size:.65rem;text-transform:none;letter-spacing:0;"></span></label>
                    <input class="f-input" id="aq-harga" type="number" readonly
                        style="background:#f1f5f9;color:#475569;cursor:default;" tabindex="-1">
                    <div id="aq-harga-info" style="font-size:.68rem;color:#94a3b8;margin-top:3px;"></div>
                </div>
            </div>
        </div>
    </div>
    <div id="sec-item" style="display:none;">
        <div class="f-field">
            <label class="f-label">Daftar Item</label>
            <div id="item-list">
                <div class="item-row">
                    <input class="f-input" type="text" placeholder="Nama item">
                    <input class="f-input w-qty" type="number" min="1" value="1" oninput="liveSum()">
                    <input class="f-input w-price" type="number" value="1000" oninput="liveSum()">
                    <button class="btn-del" onclick="delRow(this)">×</button>
                </div>
            </div>
            <button class="btn-add-item" onclick="addRow()">+ Tambah Item</button>
        </div>
    </div>
    <div class="f-field">
        <label class="f-label">Metode Pembayaran</label>
        <select class="f-select" id="aq-pay" onchange="liveSum()">
            <option value="cash">Cash</option>
            <option value="qris">QRIS</option>
            <option value="transfer">Transfer Bank</option>
        </select>
    </div>
    <div class="f-field">
        <label class="f-label">Catatan (opsional)</label>
        <textarea class="f-textarea" id="aq-note" rows="2" placeholder="Misal: alergi pewangi tertentu..."></textarea>
    </div>
    <div class="summary-box">
        <div class="sum-row"><span>Nama</span><span id="s-nama">—</span></div>
        <div class="sum-row" id="s-row-kg"><span>Berat</span><span id="s-berat">—</span></div>
        <div class="sum-row" id="s-row-item" style="display:none;"><span>Total Item</span><span id="s-items">—</span></div>
        <div class="sum-row"><span>Layanan</span><span id="s-layanan">Cuci</span></div>
        <div class="sum-row"><span>Pembayaran</span><span id="s-pay">Cash</span></div>
        <hr class="sum-divider">
        <div class="sum-row" id="s-row-diskon" style="display:none;color:#10b981;">
            <span>Diskon Member</span><span id="s-diskon">-Rp 0</span>
        </div>
        <div class="sum-row"><span><b>Total Bayar</b></span><span id="s-total" style="font-weight:800;color:#1e293b;">Rp 0</span></div>
    </div>
    <div class="modal-actions">
        <button class="btn-modal-ok" onclick="submitQueue()">
            <i class="bi bi-check-circle-fill me-1"></i>Bayar & Tambah
        </button>
        <button class="btn-modal-cancel" onclick="closeModal('modal-add')">Batal</button>
    </div>
</div>
</div>

{{-- ══ MODAL: MANUAL ASSIGN ══ --}}
<div class="st-overlay" id="modal-assign" onclick="closeOutside(event,'modal-assign')">
<div class="st-modal">
    <div class="modal-title"><i class="bi bi-hand-index-fill text-primary me-2"></i>Manual Assign</div>
    <p class="st-label" style="margin-bottom:10px;">Pilih Mesin Tersedia</p>
    <div class="assign-grid">
        @foreach($mesinCuci as $m)
        @php $avail = in_array($m['status'],['ready','idle']); @endphp
        <button class="assign-machine" data-id="{{ $m['id'] }}" data-machine-type="cuci"
            onclick="pickMachine(this,'{{ $m['id'] }}','cuci')" {{ !$avail ? 'disabled' : '' }}>
            <div class="am-nama">{{ $m['nama'] }}</div>
            <div class="{{ $avail ? 'am-status-ok' : 'am-status-busy' }}">
                {{ $avail ? '✓ Tersedia' : '✗ '.ucfirst($m['status']) }}
            </div>
        </button>
        @endforeach
        @foreach($mesinPengering as $m)
        @php $avail = in_array($m['status'],['ready','idle']); @endphp
        <button class="assign-machine" data-id="{{ $m['id'] }}" data-machine-type="pengering"
            onclick="pickMachine(this,'{{ $m['id'] }}','pengering')" {{ !$avail ? 'disabled' : '' }}>
            <div class="am-nama">{{ $m['nama'] }}</div>
            <div class="{{ $avail ? 'am-status-ok' : 'am-status-busy' }}">
                {{ $avail ? '✓ Tersedia' : '✗ '.ucfirst($m['status']) }}
            </div>
        </button>
        @endforeach
    </div>
    <p class="st-label" style="margin-bottom:8px;">Pilih Antrian <span style="font-weight:500;color:#7c3aed;">(Member duluan)</span></p>
    <div class="assign-queue-scroll">
        @forelse($antrian->where('status','waiting')->sortByDesc(fn($a) => $a->user->is_member ?? false) as $a)
            @php
                $n    = $a->user->name      ?? '—';
                $im   = $a->user->is_member ?? false;
                $ll   = ucfirst(str_replace('_',' ',$a->layanan ?? 'cuci'));
                // fase: keduanya yg mesin_id-nya null = sudah selesai cuci, tunggu pengering
                // fase di DB diset controller saat cuci selesai (keduanya)
                $fase = ($a->layanan === 'keduanya' && $a->fase === 'drying') ? 'drying' : 'cuci';
                $faseLabel = $fase === 'drying' ? '🌬️ Menunggu Pengering' : '';
            @endphp
            <div class="assign-q-item" onclick="pickQueue(this,'{{ $a->id }}','{{ $fase }}')">
                <div class="q-avatar {{ $im ? 'member' : 'guest' }}" style="width:34px;height:34px;font-size:.68rem;flex-shrink:0;">
                    {{ strtoupper(mb_substr($n,0,1)) }}
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="aq-name">
                        {{ $n }}
                        @if($im) <span class="pill-member">MEMBER</span>
                        @else <span class="pill-guest">TAMU</span>
                        @endif
                        @if($faseLabel) <span style="font-size:.6rem;background:#fff7ed;color:#c2410c;border-radius:4px;padding:1px 5px;font-weight:700;">{{ $faseLabel }}</span> @endif
                    </div>
                    <div class="aq-info">
                        @if(($a->tipe_layanan ?? 'kg') === 'kg') ⚖️ {{ $a->berat_kg }} kg
                        @else 📦 {{ $a->total_item }} item
                        @endif
                        · {{ $ll }} · {{ \Carbon\Carbon::parse($a->jadwal)->format('H:i') }}
                    </div>
                </div>
            </div>
        @empty
            <p style="font-size:.82rem;color:#94a3b8;text-align:center;padding:18px 0;">Tidak ada antrian yang menunggu.</p>
        @endforelse
    </div>
    <div class="modal-actions" style="margin-top:16px;">
        <button class="btn-modal-ok" onclick="doManualAssign()">
            <i class="bi bi-check-circle-fill me-1"></i>Assign Sekarang
        </button>
        <button class="btn-modal-cancel" onclick="closeModal('modal-assign')">Batal</button>
    </div>
</div>
</div>

<script>
// ─── State ────────────────────────────────────────────────────────────
let svcActive  = 'cuci', tipeActive = 'kg';
let assignMode = localStorage.getItem('spintrack_mode') || 'auto';
let pickedMesin = null, pickedMesinType = null, pickedQueue = null, pickedQueueService = null;

// ─── Init ─────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    applyMode(assignMode, false);
    startTimers();
});

// ─── Timer ────────────────────────────────────────────────────────────
function startTimers() {
    const cuci      = @json($mesinCuci);
    const pengering = @json($mesinPengering);
    const all       = [...cuci, ...pengering];
    const timers    = document.querySelectorAll('.mc-timer');
    const rings     = document.querySelectorAll('.ring-prog');

    const iv = setInterval(() => {
        const habisIds = []; // semua mesin yang habis di tick ini

        all.forEach((m, i) => {
            if (m.status !== 'washing') return;
            if (m.sisa_detik > 0) {
                m.sisa_detik--;
                const mm = String(Math.floor(m.sisa_detik / 60)).padStart(2, '0');
                const ss = String(m.sisa_detik % 60).padStart(2, '0');
                if (timers[i]) timers[i].textContent = `${mm}:${ss}`;
                if (rings[i] && m.durasi > 0) {
                    const circ = 2 * Math.PI * 34;
                    rings[i].style.strokeDashoffset = circ * (1 - (m.durasi - m.sisa_detik) / m.durasi);
                }
            } else {
                m.status = 'finished';
                habisIds.push(m.id);
            }
        });

        if (habisIds.length > 0) {
            clearInterval(iv);
            // Hit semua mesin selesai sekaligus
            // - cuci biasa / pengering biasa → server set 'finished', reload → muncul tombol ambil baju
            // - keduanya (cuci selesai) → server langsung pindah ke pengering, reload → timer pengering jalan
            Promise.allSettled(
                habisIds.map(id =>
                    fetch(`/mesin/selesai/${id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                    }).then(r => r.json())
                )
            ).finally(() => setTimeout(() => location.reload(), 600));
        }
    }, 1000);
}

// ─── Mode ─────────────────────────────────────────────────────────────
function setMode(mode) {
    assignMode = mode;
    localStorage.setItem('spintrack_mode', mode);
    applyMode(mode, true);
}
function applyMode(mode, toast) {
    const isAuto = mode === 'auto';
    document.getElementById('btn-mode-auto').classList.toggle('active', isAuto);
    document.getElementById('btn-mode-manual').classList.toggle('active', !isAuto);
    const badge = document.getElementById('mode-badge');
    badge.textContent = isAuto ? 'AUTO' : 'MANUAL';
    badge.className   = 'mode-badge ' + (isAuto ? 'auto' : 'manual');
    document.getElementById('assign-label').textContent = isAuto ? 'Auto Assign' : 'Manual Assign';
    if (toast) showToast(isAuto ? '⚡ Mode Auto aktif — sistem pilih mesin terbaik.' : '🖐 Mode Manual aktif — pilih sendiri.', 'success');
}

// ─── Assign handler ───────────────────────────────────────────────────
function handleAssign() {
    if (assignMode === 'auto') doAutoAssign();
    else openManualModal();
}

function doAutoAssign() {
    const btn = document.getElementById('btn-assign');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Memproses...';
    fetch('{{ route("queue.auto-assign") }}', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            showToast('✅ ' + (res.message || 'Berhasil!'), 'success');
            setTimeout(() => location.reload(), 900);
        } else {
            showToast('⚠️ ' + (res.message || 'Gagal.'), 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-lightning-fill me-1"></i>Auto Assign';
        }
    })
    .catch(() => { showToast('Koneksi gagal.','error'); btn.disabled=false; btn.innerHTML='<i class="bi bi-lightning-fill me-1"></i>Auto Assign'; });
}

function openManualModal() {
    pickedMesin=null; pickedMesinType=null; pickedQueue=null; pickedQueueService=null;
    document.querySelectorAll('.assign-machine').forEach(b => { b.classList.remove('picked'); b.style.opacity='1'; });
    document.querySelectorAll('.assign-q-item').forEach(e => { e.classList.remove('picked'); e.style.opacity='1'; });
    document.getElementById('modal-assign').classList.add('open');
}

// ─── Modal helpers ────────────────────────────────────────────────────
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id){ document.getElementById(id).classList.remove('open'); }
function closeOutside(e,id){ if (e.target.id===id) closeModal(id); }

function openAddModal() {
    resetAddForm();
    openModal('modal-add');
}

let ctypeActive = 'member';

function setCtype(t) {
    ctypeActive = t;
    document.getElementById('ctype-member').classList.toggle('on', t==='member');
    document.getElementById('ctype-guest').classList.toggle('on',  t==='guest');
    document.getElementById('sec-member').style.display = t==='member' ? '' : 'none';
    document.getElementById('sec-guest').style.display  = t==='guest'  ? '' : 'none';
    document.getElementById('aq-nama').value      = '';
    document.getElementById('aq-member-id').value = '';
    if (t==='guest') {
        const g = document.getElementById('aq-nama-guest'); if(g) g.value='';
        const p = document.getElementById('aq-tlp'); if(p) p.value='';
    } else {
        const s = document.getElementById('aq-member-select'); if(s) s.value='';
    }
    liveSum();
}

function onMemberSelect(sel) {
    const opt = sel.options[sel.selectedIndex];
    document.getElementById('aq-nama').value      = opt.dataset.name || '';
    document.getElementById('aq-member-id').value = sel.value        || '';
    liveSum(); // harga akan auto-update sesuai status member
}

function resetAddForm() {
    ctypeActive = 'member';
    ['aq-nama','aq-tlp','aq-note','aq-berat','aq-harga'].forEach(id => {
        const el = document.getElementById(id); if (el) el.value = '';
    });
    const gEl = document.getElementById('aq-nama-guest'); if(gEl) gEl.value='';
    const mEl = document.getElementById('aq-member-id');  if(mEl) mEl.value='';
    const mSel= document.getElementById('aq-member-select'); if(mSel) mSel.value='';
    document.getElementById('sec-member').style.display = '';
    document.getElementById('sec-guest').style.display  = 'none';
    document.getElementById('ctype-member').classList.add('on');
    document.getElementById('ctype-guest').classList.remove('on');
    document.getElementById('aq-pay').value = 'cash';
    svcActive = 'cuci'; tipeActive = 'kg';
    ['cuci','pengering','keduanya'].forEach((s,i) =>
        document.getElementById('svc-'+s).classList.toggle('on', i===0));
    document.getElementById('tp-kg').classList.add('on');
    document.getElementById('tp-item').classList.remove('on');
    document.getElementById('sec-kg').style.display   = '';
    document.getElementById('sec-item').style.display = 'none';
    document.getElementById('s-row-kg').style.display   = '';
    document.getElementById('s-row-item').style.display = 'none';
    document.getElementById('item-list').innerHTML = `
        <div class="item-row">
            <input class="f-input" type="text" placeholder="Nama item">
            <input class="f-input w-qty" type="number" min="1" value="1" oninput="liveSum()">
            <input class="f-input w-price" type="number" value="1000" oninput="liveSum()">
            <button class="btn-del" onclick="delRow(this)">×</button>
        </div>`;
    liveSum();
}

function setSvc(t) {
    svcActive = t;
    ['cuci','pengering','keduanya'].forEach(s =>
        document.getElementById('svc-'+s).classList.toggle('on', s===t));
    document.getElementById('s-layanan').textContent =
        t==='cuci' ? 'Cuci' : t==='pengering' ? 'Pengering' : 'Cuci + Kering';
    liveSum(); // liveSum sudah memanggil autoFillHarga di dalamnya
}
function setTipe(t) {
    tipeActive = t;
    document.getElementById('tp-kg').classList.toggle('on', t==='kg');
    document.getElementById('tp-item').classList.toggle('on', t==='item');
    document.getElementById('sec-kg').style.display   = t==='kg'   ? '' : 'none';
    document.getElementById('sec-item').style.display = t==='item' ? '' : 'none';
    document.getElementById('s-row-kg').style.display   = t==='kg'   ? '' : 'none';
    document.getElementById('s-row-item').style.display = t==='item' ? '' : 'none';
    liveSum();
}
function addRow() {
    const row = document.createElement('div'); row.className='item-row';
    row.innerHTML=`<input class="f-input" type="text" placeholder="Nama item">
        <input class="f-input w-qty" type="number" min="1" value="1" oninput="liveSum()">
        <input class="f-input w-price" type="number" value="${HARGA_ITEM}" oninput="liveSum()">
        <button class="btn-del" onclick="delRow(this)">×</button>`;
    document.getElementById('item-list').appendChild(row);
    liveSum();
}
function delRow(btn) {
    if (document.querySelectorAll('#item-list .item-row').length > 1) { btn.closest('.item-row').remove(); liveSum(); }
}
// ─── Tarif & diskon ──────────────────────────────────────────────────
const TARIF = {
    cuci:      { normal: 6000, member: 5000 },  // diskon 1000/kg
    pengering: { normal: 3000, member: 2000 },  // diskon 1000/kg
    keduanya:  { normal: 9000, member: 7000 },  // diskon 2000/kg (cuci+pengering)
};
const HARGA_ITEM = 1000; // harga satuan per item (flat, tidak ada diskon)

function isMemberActive() {
    if (ctypeActive === 'member') {
        return !!(document.getElementById('aq-member-id')?.value);
    }
    return false; // tamu tidak dapat diskon
}

function getHargaKg() {
    const member = isMemberActive();
    return TARIF[svcActive]?.[member ? 'member' : 'normal'] ?? 0;
}

function autoFillHarga() {
    const harga  = getHargaKg();
    const member = isMemberActive();
    const el     = document.getElementById('aq-harga');
    const badge  = document.getElementById('aq-harga-badge');
    const info   = document.getElementById('aq-harga-info');
    if (!el) return;
    el.value = harga;

    // Label badge
    if (badge) {
        badge.textContent = member ? '✨ Harga Member' : 'Harga Normal';
        badge.style.color = member ? '#7c3aed' : '#94a3b8';
    }

    // Info hint
    if (info) {
        const normal = TARIF[svcActive]?.normal ?? 0;
        if (member && harga < normal) {
            const disc = normal - harga;
            info.textContent = `Hemat Rp ${disc.toLocaleString('id-ID')}/kg dari harga normal Rp ${normal.toLocaleString('id-ID')}`;
            info.style.color = '#10b981';
        } else {
            info.textContent = '';
        }
    }
}

function liveSum() {
    // Sync aq-nama hidden field from active input source
    if (ctypeActive === 'guest') {
        const gEl = document.getElementById('aq-nama-guest');
        if (gEl) document.getElementById('aq-nama').value = gEl.value;
    }
    const nama = document.getElementById('aq-nama')?.value.trim() || '—';
    const pay  = document.getElementById('aq-pay')?.value || 'cash';
    document.getElementById('s-nama').textContent = nama;
    document.getElementById('s-pay').textContent  = pay.toUpperCase();

    let subtotal = 0, diskon = 0;

    if (tipeActive === 'kg') {
        autoFillHarga(); // isi otomatis harga/kg
        const b      = parseFloat(document.getElementById('aq-berat').value) || 0;
        const harga  = getHargaKg();
        const normal = TARIF[svcActive]?.normal ?? harga;
        subtotal = b * harga;
        diskon   = isMemberActive() ? b * (normal - harga) : 0;
        document.getElementById('s-berat').textContent = b ? b + ' kg' : '—';
    } else {
        // Per item — harga flat, tidak ada diskon member
        let ti = 0;
        document.querySelectorAll('#item-list .item-row').forEach(r => {
            const ins = r.querySelectorAll('input');
            subtotal += (parseInt(ins[1].value) || 0) * (parseFloat(ins[2].value) || HARGA_ITEM);
            ti       += parseInt(ins[1].value) || 0;
        });
        document.getElementById('s-items').textContent = ti ? ti + ' item' : '—';
        diskon = 0; // tidak ada diskon per item
    }

    const total = subtotal; // subtotal sudah harga setelah diskon (harga member langsung lebih murah)
    // Tampilkan baris diskon hanya jika ada (untuk info saja, total sudah benar)
    const rowDiskon = document.getElementById('s-row-diskon');
    if (rowDiskon) {
        rowDiskon.style.display = diskon > 0 ? '' : 'none';
        document.getElementById('s-diskon').textContent = '-Rp ' + diskon.toLocaleString('id-ID');
    }
    document.getElementById('s-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function submitQueue() {
    // Resolve nama & user_id based on ctype
    let nama, userId, telepon;
    if (ctypeActive === 'member') {
        userId = document.getElementById('aq-member-id').value;
        nama   = document.getElementById('aq-nama').value.trim();
        if (!userId || !nama) { alert('Pilih member terlebih dahulu!'); return; }
        telepon = '';
    } else {
        nama    = document.getElementById('aq-nama-guest').value.trim();
        telepon = document.getElementById('aq-tlp').value.trim();
        userId  = '';
        if (!nama) { alert('Nama pelanggan wajib diisi!'); return; }
    }
    if (tipeActive === 'kg') {
        if (!(parseFloat(document.getElementById('aq-berat').value) > 0)) { alert('Masukkan berat yang valid!'); return; }
        // harga diisi otomatis, tidak perlu validasi manual
    }
    const payload = {
        nama, telepon, user_id: userId || null,
        layanan: svcActive, tipe_layanan: tipeActive,
        payment: document.getElementById('aq-pay').value,
        catatan: document.getElementById('aq-note').value,
        auto_assign: assignMode==='auto',
    };
    if (tipeActive === 'kg') {
        payload.berat_kg = document.getElementById('aq-berat').value;
        payload.harga_kg = getHargaKg(); // otomatis dari tarif + status member
    } else {
        payload.items = [];
        document.querySelectorAll('#item-list .item-row').forEach(r => {
            const ins=r.querySelectorAll('input');
            payload.items.push({nama:ins[0].value, qty:ins[1].value, harga:ins[2].value});
        });
    }
    fetch('{{ route("queue.store") }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify(payload),
    })
    .then(r=>r.json())
    .then(res => {
        if (res.success) {
            closeModal('modal-add');
            showToast(assignMode==='auto' ? '✅ Antrian ditambah & langsung di-assign!' : '✅ Antrian berhasil ditambahkan!','success');
            setTimeout(() => location.reload(), 900);
        } else alert('Gagal: '+(res.message||'Terjadi kesalahan'));
    })
    .catch(() => alert('Koneksi gagal.'));
}

// ─── Manual Assign ────────────────────────────────────────────────────
// pickedQueueService sekarang berisi 'fase': 'cuci' atau 'drying'
function needsPengering(fase) { return fase === 'drying' || fase === 'pengering'; }

function pickMachine(btn, id, type) {
    if (pickedQueueService) {
        const butuhPengering = needsPengering(pickedQueueService);
        if (butuhPengering && type !== 'pengering') { alert('Antrian ini sedang menunggu Mesin Pengering!'); return; }
        if (!butuhPengering && type !== 'cuci')     { alert('Antrian ini butuh Mesin Cuci!'); return; }
    }
    document.querySelectorAll('.assign-machine').forEach(b => b.classList.remove('picked'));
    btn.classList.add('picked'); pickedMesin=id; pickedMesinType=type;
}
function pickQueue(el, id, fase) {
    if (pickedMesinType) {
        const butuhPengering = needsPengering(fase);
        if (butuhPengering && pickedMesinType !== 'pengering') { alert('Antrian ini sedang menunggu Mesin Pengering!'); return; }
        if (!butuhPengering && pickedMesinType !== 'cuci')     { alert('Antrian ini butuh Mesin Cuci!'); return; }
    }
    document.querySelectorAll('.assign-q-item').forEach(e => e.classList.remove('picked'));
    el.classList.add('picked'); pickedQueue=id; pickedQueueService=fase;
    document.querySelectorAll('.assign-machine').forEach(btn => {
        const mt = btn.dataset.machineType;
        const butuhPengering = needsPengering(fase);
        btn.style.opacity = (butuhPengering ? mt!=='pengering' : mt!=='cuci') ? '0.3' : '1';
    });
}
function doManualAssign() {
    if (!pickedMesin) { alert('Pilih mesin terlebih dahulu!'); return; }
    if (!pickedQueue) { alert('Pilih antrian terlebih dahulu!'); return; }
    fetch('{{ route("queue.assign") }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({mesin_id:pickedMesin, reservasi_id:pickedQueue}),
    })
    .then(r=>r.json())
    .then(res => {
        if (res.success) { closeModal('modal-assign'); showToast('✅ Berhasil di-assign!','success'); setTimeout(()=>location.reload(),900); }
        else alert('Gagal: '+(res.message||'Error'));
    })
    .catch(()=>alert('Koneksi gagal.'));
}

// ─── Delete Queue (cascade reset mesin jika aktif) ────────────────────
function deleteQueue(id, btn) {
    if (!confirm('Hapus antrian ini? Jika sedang berjalan, mesin akan direset ke idle.')) return;
    btn.disabled=true; btn.style.opacity='0.5';
    fetch(`/queue/delete/${id}`, {
        method:'DELETE',
        headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
    })
    .then(r=>r.json())
    .then(res => {
        if (res.success) { showToast('🗑️ Antrian dihapus.','success'); setTimeout(()=>location.reload(),700); }
        else { alert('Gagal: '+(res.message||'')); btn.disabled=false; btn.style.opacity='1'; }
    })
    .catch(()=>location.reload());
}

// ─── Ambil Baju ───────────────────────────────────────────────────────
function ambilBaju(event, mesinId) {
    const btn=event.target; const awal=btn.textContent;
    btn.textContent='⏳ Memproses...'; btn.style.opacity='0.7'; btn.disabled=true;
    fetch(`/mesin/selesai/${mesinId}`, {
        method:'POST',
        headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({ auto: assignMode === 'auto' }), // kirim mode ke server
    })
    .then(r=>r.json())
    .then(d => {
        if (d.success) location.reload();
        else { alert('Gagal.'); btn.textContent=awal; btn.style.opacity='1'; btn.disabled=false; }
    })
    .catch(()=>location.reload());
}

// ─── Toast ────────────────────────────────────────────────────────────
let toastTimer;
function showToast(msg, type='success') {
    const t=document.getElementById('toast');
    t.textContent=msg; t.className='toast-notif '+type+' show';
    clearTimeout(toastTimer); toastTimer=setTimeout(()=>t.classList.remove('show'),3000);
}

// ─── Filter ───────────────────────────────────────────────────────────
function filterQueue(val) {
    const v=val.toLowerCase();
    document.querySelectorAll('#q-tbody .q-row').forEach(tr => {
        tr.style.display=(tr.dataset.name?.includes(v)||tr.dataset.phone?.includes(v)) ? '' : 'none';
    });
}
</script>
@endsection