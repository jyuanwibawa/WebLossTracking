<?php

namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // --- 1. Ambil tanggal dari request (GET), kalau kosong pakai default 30 hari terakhir ---
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');

        if (!$startDate || !$endDate) {
            // Default: 30 hari terakhir
            $startDate = Carbon::now()->subDays(30)->format('Y-m-d');
            $endDate   = Carbon::now()->format('Y-m-d');
        }

        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate   = Carbon::parse($endDate)->endOfDay();

        // --- 2. KPI CARDS ---
        $totalProductionToday = ProductionOrder::whereDate('basic_start_date', $endDate)
            ->sum('confirmed_yield_quantity');

        $averageVariance = ProductionOrder::whereBetween('basic_start_date', [$startDate, $endDate])
            ->avg(DB::raw('confirmed_yield_quantity - order_quantity')) ?? 0;

        // --- KODE YANG DIPERBARUI ---
        // Definisikan semua kategori masalah yang ingin dihitung
        $allTroubleCategories = [
            'AB_PROBLEM_AIRBAG',
            'BA_PROBLEM_BLADDER',
            'BL_DEVIASI_OUTPUT',
            'MD_PROBLEM_MOULD',
            'MD_SUPPLY_WIP',
            'MP_PROBLEM_MP',
            'PE_PROBLEM_PROCESS',
            'QL_PROBLEM_QUALITY',
            'RD_PROBLEM_RISET',
            'TM_PROBLEM_MESIN',
            'TM_PROBLEM_TOOLS',
            'TP_PROBLEM_PLANNING',
            'TQ_QUALITY_WIP',
            'TS_PROBLEM_SUPPORT',
            'UT_PROBLEM_UTILITY'
        ];

        // Gunakan whereIn untuk menghitung semua kasus dari kategori di atas
        // Nama variabel juga diubah agar lebih sesuai
        $totalIssuesCount = ProductionOrder::whereBetween('basic_start_date', [$startDate, $endDate])
            ->whereIn('trouble_category', $allTroubleCategories)
            ->count();
        // --- AKHIR KODE YANG DIPERBARUI ---


        // --- 3. MAIN BAR CHART ---
        $varianceData = ProductionOrder::select(
            DB::raw('DATE(basic_start_date) as date'),
            DB::raw('SUM(confirmed_yield_quantity - order_quantity) as daily_variance')
        )
            ->whereBetween('basic_start_date', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $varianceChartData = [
            'labels' => $varianceData->map(fn($item) => Carbon::parse($item->date)->format('d M')),
            'data'   => $varianceData->pluck('daily_variance'),
        ];

        // --- 4. DOUGHNUT CHART ---
        $troubleCategoryData = ProductionOrder::select('trouble_category', DB::raw('count(*) as total'))
            ->whereNotNull('trouble_category')
            ->where('trouble_category', '!=', '')
            ->whereBetween('basic_start_date', [$startDate, $endDate])
            ->groupBy('trouble_category')
            ->get();

        $troubleChartData = [
            'labels' => $troubleCategoryData->pluck('trouble_category'),
            'data'   => $troubleCategoryData->pluck('total'),
        ];

        // --- 5. TABEL AKTIVITAS ---
        $recentActivities = ProductionOrder::select(
            'order_number',
            'basic_start_date',
            DB::raw('(confirmed_yield_quantity - order_quantity) as variance')
        )
            ->whereBetween('basic_start_date', [$startDate, $endDate])
            ->whereNotNull('confirmed_yield_quantity')
            ->orderBy(DB::raw('ABS(confirmed_yield_quantity - order_quantity)'), 'desc')
            ->limit(5)
            ->get();

        // --- 6. Kirim data ke view ---
        return view('layouts.dashboard', compact(
            'totalProductionToday',
            'averageVariance',
            'totalIssuesCount', // Menggunakan variabel baru
            'varianceChartData',
            'troubleChartData',
            'recentActivities',
            'startDate',
            'endDate'
        ));
    }
}
