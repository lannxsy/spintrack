@extends('auth.app')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
* { font-family: 'Plus Jakarta Sans', sans-serif; }

/* ── Filter Pills ── */
.filter-bar { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:24px; }
.filter-pill {
    border:1.5px solid #e2e8f0; border-radius:10px; padding:7px 20px;
    font-size:.82rem; font-weight:700; color:#64748b; background:#fff;
    cursor:pointer; font-family:inherit; transition:all .15s;
}
.filter-pill:hover  { border-color:#4a90e2; color:#4a90e2; }
.filter-pill.active { background:#4a90e2; border-color:#4a90e2; color:#fff; box-shadow:0 4px 12px rgba(74,144,226,.3); }

/* ── Date Picker Card ── */
.date-card {
    background:#4a90e2; border-radius:20px; padding:22px 24px;
    color:#fff; height:100%;
}
.date-label { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.75; margin-bottom:8px; }
.date-display { font-size:1.9rem; font-weight:800; letter-spacing:-.5px; display:flex; align-items:center; gap:10px; }
.date-edit-btn {
    width:32px; height:32px; border-radius:50%; border:none;
    background:rgba(255,255,255,.2); color:#fff; cursor:pointer;
    display:flex; align-items:center; justify-content:center; flex-shrink:0; transition:.15s;
}
.date-edit-btn:hover { background:rgba(255,255,255,.35); }
.date-period { font-size:.8rem; opacity:.8; margin-top:6px; }

/* Hidden date input */
#date-input-hidden { position:absolute; opacity:0; pointer-events:none; width:0; height:0; }

/* ── Riwayat Card ── */
.riwayat-card {
    background:#fff; border-radius:20px;
    box-shadow:0 4px 18px rgba(0,0,0,.07); padding:22px 24px; height:100%;
}
.riwayat-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; flex-wrap:wrap; gap:8px; }
.riwayat-title { font-size:.95rem; font-weight:800; color:#1e293b; }
.riwayat-periode { font-size:.72rem; color:#94a3b8; display:flex; align-items:center; gap:4px; }

.trx-group-label { font-size:.65rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#94a3b8; margin:14px 0 8px; }
.trx-item {
    display:flex; align-items:center; gap:12px;
    padding:10px 0; border-bottom:1px solid #f1f5f9;
}
.trx-item:last-child { border-bottom:none; }
.trx-icon {
    width:36px; height:36px; border-radius:50%; background:#d1fae5;
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
}
.trx-icon i { color:#10b981; font-size:.9rem; }
.trx-name { font-size:.85rem; font-weight:700; color:#1e293b; }
.trx-date { font-size:.7rem; color:#94a3b8; }
.trx-amount { margin-left:auto; font-size:.88rem; font-weight:800; color:#10b981; white-space:nowrap; }

.empty-state { text-align:center; padding:32px 0; color:#94a3b8; font-size:.85rem; }

/* ── Stats Cards ── */
.stat-big {
    background:#fff; border-radius:20px;
    box-shadow:0 4px 18px rgba(0,0,0,.07); padding:24px;
    display:flex; flex-direction:column; align-items:center; text-align:center; gap:12px;
}
.stat-big-icon {
    width:52px; height:52px; border-radius:14px; background:#4a90e2;
    display:flex; align-items:center; justify-content:center;
}
.stat-big-icon i { color:#fff; font-size:1.2rem; }
.stat-big-label { font-size:.78rem; color:#94a3b8; font-weight:600; }
.stat-big-period { font-size:.68rem; color:#b0bec5; }
.stat-big-val { font-size:1.35rem; font-weight:800; color:#1e293b; margin-top:4px; }

/* ── Chart Card ── */
.chart-card {
    background:#fff; border-radius:20px;
    box-shadow:0 4px 18px rgba(0,0,0,.07); padding:24px;
}
.chart-title { font-size:.95rem; font-weight:800; color:#1e293b; margin-bottom:20px; }
.chart-legend { display:flex; gap:20px; margin-top:16px; }
.chart-legend-item { display:flex; align-items:center; gap:6px; font-size:.75rem; color:#64748b; font-weight:600; }
.chart-legend-dot { width:10px; height:10px; border-radius:50%; }
</style>

<div>

    {{-- Filter Bar --}}
    <div class="filter-bar">
        @foreach(['today' => 'Hari ini', 'week' => 'Mingguan', 'month' => 'Bulanan', 'all' => 'Semua'] as $key => $label)
            <button class="filter-pill {{ $filter === $key ? 'active' : '' }}"
                onclick="setFilter('{{ $key }}')">
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Date + Riwayat Row --}}
    <div class="row g-3 mb-4">

        {{-- Date Picker --}}
        <div class="col-12 col-md-5 col-lg-4">
            <div class="date-card">
                <div class="date-label">Select Date</div>
                <div class="date-display">
                    <span id="date-display-text">{{ \Carbon\Carbon::parse($date)->translatedFormat('D, d M') }}</span>
                    <button class="date-edit-btn" onclick="document.getElementById('date-input-hidden').showPicker()">
                        <i class="bi bi-pencil-fill" style="font-size:.75rem;"></i>
                    </button>
                    <input type="date" id="date-input-hidden" value="{{ $date }}" onchange="onDateChange(this.value)">
                </div>
                <div class="date-period">{{ $labelPeriode }}</div>
            </div>
        </div>

        {{-- Riwayat Transaksi --}}
        <div class="col-12 col-md-7 col-lg-8">
            <div class="riwayat-card">
                <div class="riwayat-header">
                    <span class="riwayat-title">Riwayat Transaksi</span>
                    <span class="riwayat-periode">
                        <i class="bi bi-calendar3"></i> {{ $labelPeriode }}
                    </span>
                </div>

                @php
                    // Group by date
                    $grouped = $transaksi->groupBy(fn($t) => \Carbon\Carbon::parse($t->selesai_at)->toDateString());
                @endphp

                @if($transaksi->isEmpty())
                    <div class="empty-state">
                        <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px;"></i>
                        Belum ada transaksi pada periode ini.
                    </div>
                @else
                    <div style="max-height:280px;overflow-y:auto;">
                        @foreach($grouped as $tgl => $items)
                            @php
                                $tglCarbon = \Carbon\Carbon::parse($tgl);
                                $isToday     = $tglCarbon->isToday();
                                $isYesterday = $tglCarbon->isYesterday();
                                $groupLabel  = $isToday ? 'HARI INI' : ($isYesterday ? 'KEMARIN' : strtoupper($tglCarbon->translatedFormat('d M Y')));
                            @endphp
                            <div class="trx-group-label">{{ $groupLabel }}</div>
                            @foreach($items as $trx)
                                <div class="trx-item">
                                    <div class="trx-icon">
                                        <i class="bi bi-arrow-up-circle-fill"></i>
                                    </div>
                                    <div>
                                        <div class="trx-name">{{ $trx->user->name ?? '—' }}</div>
                                        <div class="trx-date">
                                            {{ \Carbon\Carbon::parse($trx->selesai_at)->translatedFormat('d M Y, H:i') }}
                                            · {{ ucfirst(str_replace('_',' ',$trx->layanan ?? '')) }}
                                        </div>
                                    </div>
                                    <div class="trx-amount">+Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Stats Row --}}
    @php
        $periodeLabel = match($filter) {
            'today' => 'Hari ini',
            'week'  => 'Minggu ini',
            'month' => 'Bulan ini',
            default => 'Semua waktu',
        };
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-4">
            <div class="stat-big">
                <div class="stat-big-icon"><i class="bi bi-wallet2"></i></div>
                <div>
                    <div class="stat-big-label">Pendapatan</div>
                    <div class="stat-big-period">{{ $periodeLabel }}</div>
                </div>
                <div class="stat-big-val">+Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="stat-big">
                <div class="stat-big-icon"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="stat-big-label">Pelanggan</div>
                    <div class="stat-big-period">{{ $periodeLabel }}</div>
                </div>
                <div class="stat-big-val">{{ $totalPelanggan }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="stat-big">
                <div class="stat-big-icon"><i class="bi bi-receipt"></i></div>
                <div>
                    <div class="stat-big-label">Order</div>
                    <div class="stat-big-period">{{ $periodeLabel }}</div>
                </div>
                <div class="stat-big-val">{{ $totalOrder }}</div>
            </div>
        </div>
    </div>

    {{-- Chart --}}
    <div class="chart-card">
        <div class="chart-title">Tren Orderan & Pelanggan (12 Bulan Terakhir)</div>
        <canvas id="trendChart" height="90"></canvas>
        <div class="chart-legend">
            <div class="chart-legend-item">
                <div class="chart-legend-dot" style="background:#7c3aed;"></div> Orderan
            </div>
            <div class="chart-legend-item">
                <div class="chart-legend-dot" style="background:#10b981;"></div> Pelanggan
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ── Filter & Date ────────────────────────────────────────────────────
let currentFilter = '{{ $filter }}';
let currentDate   = '{{ $date }}';

function setFilter(f) {
    currentFilter = f;
    reload();
}

function onDateChange(val) {
    currentDate = val;
    // Update display text
    const d = new Date(val);
    const days  = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
    const months= ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    document.getElementById('date-display-text').textContent =
        days[d.getDay()] + ', ' + String(d.getDate()).padStart(2,'0') + ' ' + months[d.getMonth()];
    reload();
}

function reload() {
    const url = new URL(window.location.href);
    url.searchParams.set('filter', currentFilter);
    url.searchParams.set('date',   currentDate);
    window.location.href = url.toString();
}

// ── Chart ─────────────────────────────────────────────────────────────
const chartData = @json($chartData);

const ctx = document.getElementById('trendChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: chartData.map(d => d.label),
        datasets: [
            {
                label: 'Orderan',
                data: chartData.map(d => d.orderan),
                borderColor: '#7c3aed',
                backgroundColor: 'rgba(124,58,237,.08)',
                borderWidth: 3,
                pointBackgroundColor: '#7c3aed',
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.45,
                fill: true,
            },
            {
                label: 'Pelanggan',
                data: chartData.map(d => d.pelanggan),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,.08)',
                borderWidth: 3,
                pointBackgroundColor: '#10b981',
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.45,
                fill: true,
            },
        ],
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + ctx.dataset.label + ': ' + ctx.parsed.y,
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { font: { size: 11, family: 'Plus Jakarta Sans' }, color: '#94a3b8' },
            },
            y: {
                beginAtZero: true,
                min: 0,
                max: 10,
                grid: { color: '#f1f5f9' },
                ticks: {
                    stepSize: 1,
                    font: { size: 11, family: 'Plus Jakarta Sans' }, color: '#94a3b8',
                },
            },
        },
    },
});
</script>

@endsection