<?php

namespace App\Http\Controllers;

use App\Models\Reagen;
use App\Models\ReagenIn;
use App\Models\LogbookReagen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DashboardAllOrganizationController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Hanya superadmin yang dapat mengakses halaman ini.');
        }

        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        $reagenTable   = (new Reagen())->getTable();
        $reagenInTable = (new ReagenIn())->getTable();
        $logbookTable  = (new LogbookReagen())->getTable();
        $qtyInColumn   = 'quantity';
        $qtyOutColumn  = 'quantity_taken';

        // ─── DETEKSI DI MANA KOLOM STOK BERADA ───────────────────────────
        $stockTable      = $reagenTable;       // default: tabel reagen itu sendiri
        $currentStockCol = 'current_stock';
        $minStockCol     = 'min_stock';

        if (Schema::hasTable('stock_reagens') && Schema::hasColumn('stock_reagens', 'current_stock')) {
            // ✅ Kasus 1: ada tabel stock_reagens terpisah
            $stockTable = 'stock_reagens';
        } elseif (!Schema::hasColumn($reagenTable, 'current_stock')) {
            // ✅ Kasus 2: tidak ada kolom current_stock sama sekali
            $currentStockCol = null; // tandai bahwa stok tidak tersedia
        }

        // ─── 1. KPI GLOBAL ───────────────────────────────────────────────
        $totalMasuk = (int) DB::table($reagenInTable)
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->sum($qtyInColumn);

        $totalKeluar = (int) DB::table($logbookTable)
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->sum($qtyOutColumn);

        // Hitung low_stock_count — adaptif
        if ($currentStockCol && Schema::hasColumn($stockTable, $minStockCol)) {
            $lowStockCount = DB::table($stockTable)
                ->whereColumn($currentStockCol, '<=', $minStockCol)
                ->count();
        } else {
            // Fallback: hitung dari sum(in) - sum(out) yang ≤ 0
            $lowStockCount = DB::table($reagenInTable)
                ->select('reagen_guid', DB::raw('COALESCE(SUM(quantity),0) - ' .
                    '(SELECT COALESCE(SUM(l.quantity_taken),0) FROM ' . $logbookTable . ' l WHERE l.reagen_guid = ' . $reagenInTable . '.reagen_guid) as net_stock'))
                ->groupBy('reagen_guid')
                ->get()
                ->filter(fn($row) => $row->net_stock <= 10) // threshold 10 unit
                ->count();
        }

        $kpi = [
            'total_organizations' => DB::table('users')
                ->whereNotNull('organization_guid')
                ->distinct('organization_guid')
                ->count('organization_guid'),
            'total_reagents'     => Reagen::count(),
            'total_stock_masuk'  => $totalMasuk,
            'total_stock_keluar' => $totalKeluar,
            'low_stock_count'    => $lowStockCount,
        ];

        // ─── 2. BREAKDOWN PER ORGANISASI (ADAPTIF) ──────────────────────
        if ($currentStockCol) {
            // Jika kolom current_stock tersedia
            $perOrg = DB::table('users')
                ->select(
                    'organization_guid',
                    DB::raw('MIN(name) as org_name'),
                    DB::raw('COUNT(DISTINCT u.id) as total_users'),
                    DB::raw('COUNT(DISTINCT r.guid) as total_reagents'),
                    DB::raw("COALESCE(SUM(s.$currentStockCol),0) as total_stock")
                )
                ->from('users as u')
                ->leftJoin($reagenTable . ' as r', 'r.organization_guid', '=', 'u.organization_guid')
                ->leftJoin($stockTable . ' as s', 's.reagen_guid', '=', 'r.guid') // join ke stock
                ->whereNotNull('u.organization_guid')
                ->groupBy('u.organization_guid')
                ->orderBy('total_stock', 'desc')
                ->get();
        } else {
            // Fallback: hitung total stock dari (sum in - sum out) per organisasi
            $perOrg = DB::table('users')
                ->select(
                    'users.organization_guid',
                    DB::raw('MIN(users.name) as org_name'),
                    DB::raw('COUNT(DISTINCT users.id) as total_users'),
                    DB::raw('COUNT(DISTINCT r.guid) as total_reagents'),
                    DB::raw("COALESCE(SUM(i_sum.total_in),0) - COALESCE(SUM(o_sum.total_out),0) as total_stock")
                )
                ->leftJoin($reagenTable . ' as r', 'r.organization_guid', '=', 'users.organization_guid')
                ->leftJoin(
                    DB::raw("(SELECT reagen_guid, SUM($qtyInColumn) as total_in FROM $reagenInTable GROUP BY reagen_guid) as i_sum"),
                    'i_sum.reagen_guid', '=', 'r.guid'
                )
                ->leftJoin(
                    DB::raw("(SELECT reagen_guid, SUM($qtyOutColumn) as total_out FROM $logbookTable GROUP BY reagen_guid) as o_sum"),
                    'o_sum.reagen_guid', '=', 'r.guid'
                )
                ->whereNotNull('users.organization_guid')
                ->groupBy('users.organization_guid')
                ->orderBy('total_stock', 'desc')
                ->get();
        }

        // ─── 3. TOP 10 REAGEN STOK KRITIS (ADAPTIF) ──────────────────────
        if ($currentStockCol && Schema::hasColumn($stockTable, $minStockCol)) {
            $criticalStock = DB::table($reagenTable)
                ->select($reagenTable . '.*', 'users.name as org_name')
                ->leftJoin('users', 'users.organization_guid', '=', $reagenTable . '.organization_guid')
                ->leftJoin($stockTable . ' as s', 's.reagen_guid', '=', $reagenTable . '.guid')
                ->whereColumn('s.' . $currentStockCol, '<=', 's.' . $minStockCol)
                ->orderBy('s.' . $currentStockCol, 'asc')
                ->limit(10)
                ->get();
        } else {
            // Fallback: reagen dengan stok paling sedikit
            $criticalStock = DB::table($reagenInTable)
                ->select(
                    $reagenInTable . '.reagen_guid as guid',
                    DB::raw("COALESCE(SUM($qtyInColumn),0) - COALESCE((SELECT SUM($qtyOutColumn) FROM $logbookTable WHERE reagen_guid = $reagenInTable.reagen_guid),0) as current_stock"),
                    DB::raw("'10' as min_stock")
                )
                ->groupBy($reagenInTable . '.reagen_guid')
                ->havingRaw('current_stock <= 10')
                ->limit(10)
                ->get()
                ->map(function ($r) use ($reagenTable) {
                    $reagen = DB::table($reagenTable)->where('guid', $r->guid)->first();
                    $r->name = $reagen->name ?? $r->guid;
                    $r->org_name = '-';
                    return $r;
                });
        }

        // ─── 4. GRAFIK 6 BULAN ───────────────────────────────────────────
        $chartLabels = [];
        $chartMasuk  = [];
        $chartKeluar = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $chartLabels[] = $date->format('M Y');
            $chartMasuk[] = (int) DB::table($reagenInTable)
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum($qtyInColumn);
            $chartKeluar[] = (int) DB::table($logbookTable)
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum($qtyOutColumn);
        }

        return view('superadmin.dashboard-all', compact(
            'kpi', 'perOrg', 'criticalStock',
            'chartLabels', 'chartMasuk', 'chartKeluar',
            'month', 'year'
        ));
    }
}