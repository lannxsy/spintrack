<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\User;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->input('filter', 'today');
        $date   = $request->input('date', now()->toDateString());

        [$startDate, $endDate, $labelPeriode] = $this->getRange($filter, $date);

        // ── Transaksi dalam range ──
        $transaksi = Reservasi::with('user')
            ->where('status', 'done')
            ->whereBetween('selesai_at', [$startDate, $endDate])
            ->orderByDesc('selesai_at')
            ->get();

        // ── Stats ──
        $pendapatan    = $transaksi->sum('total_harga');
        $totalPelanggan= $transaksi->pluck('user_id')->unique()->count();
        $totalOrder    = $transaksi->count();

        // ── Chart data: Jan-Des tahun ini, bulan belum datang = 0 ──
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $bulan = Carbon::createFromDate(now()->year, $i, 1);
            $sudahLewat = $i <= now()->month;

            $rows = $sudahLewat
                ? Reservasi::where('status', 'done')
                    ->whereYear('selesai_at',  now()->year)
                    ->whereMonth('selesai_at', $i)
                    ->get()
                : collect();

            $chartData[] = [
                'label'     => $bulan->format('M'),
                'orderan'   => $rows->count(),
                'pelanggan' => $rows->pluck('user_id')->unique()->count(),
            ];
        }

        return view('auth.reports', compact(
            'transaksi', 'pendapatan', 'totalPelanggan', 'totalOrder',
            'filter', 'date', 'labelPeriode', 'chartData'
        ));
    }

    private function getRange(string $filter, string $date): array
    {
        switch ($filter) {
            case 'today':
                $start = Carbon::parse($date)->startOfDay();
                $end   = Carbon::parse($date)->endOfDay();
                $label = Carbon::parse($date)->translatedFormat('D, d M Y');
                break;
            case 'week':
                $start = Carbon::parse($date)->startOfWeek();
                $end   = Carbon::parse($date)->endOfWeek();
                $label = $start->format('d M') . ' – ' . $end->format('d M Y');
                break;
            case 'month':
                $start = Carbon::parse($date)->startOfMonth();
                $end   = Carbon::parse($date)->endOfMonth();
                $label = Carbon::parse($date)->translatedFormat('F Y');
                break;
            default: // semua
                $start = Carbon::createFromDate(2000, 1, 1)->startOfDay();
                $end   = now()->endOfDay();
                $label = 'Semua Waktu';
        }

        return [$start, $end, $label];
    }
}