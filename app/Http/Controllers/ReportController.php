<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockReagen;
use App\Models\StockOpname;
use App\Models\Reagen;
use App\Models\StockHistory;
use App\Models\LogbookReagen;
use App\Models\User;
use App\Models\ReagenIn;
use Carbon\Carbon;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LogbookExport;
use App\Exports\HistoricalExport;
use App\Exports\StockOpnameExport;
use App\Exports\ExpiredReagenExport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exports\ReagenMonthlyReportExport;
use App\Exports\ReagenListExport;

class ReportController extends Controller
{
    /**
     * ✅ DIPERBAIKI: Filter StockOpname berdasarkan organization_guid
     */
    public function index()
    {
        $user = auth()->user();
        
        $report = StockOpname::whereHas('user', function ($q) use ($user) {
            $q->where('organization_guid', $user->organization_guid);
        })->get();
        
        return view('report.report', compact('report'));
    }

    public function reagenMonthlyReport(Request $request)
    {
        $user = auth()->user();
        $year = (int) ($request->input('year') ?? Carbon::now()->format('Y'));
        
        $reagens = Reagen::where('organization_guid', $user->organization_guid)
            ->orderBy('nameReagen')
            ->get(['guid', 'nameReagen', 'noCatalog', 'merk', 'packSize']);
        
        $reagenGuids = $reagens->pluck('guid');

        // reagen in: from reagens_in table
        $reagenIn = ReagenIn::select(
            'reagen_guid',
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(quantity) as qty_in')
        )
        ->whereYear('created_at', $year)
        ->whereIn('reagen_guid', $reagenGuids)
        ->groupBy('reagen_guid', DB::raw('MONTH(created_at)'))
        ->get()
        ->groupBy('reagen_guid');

        // reagen out: from logbook_reagens table
        $reagenOut = LogbookReagen::select(
            'reagen_guid',
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(quantity_taken) as qty_out')
        )
        ->whereYear('created_at', $year)
        ->whereIn('reagen_guid', $reagenGuids)
        ->groupBy('reagen_guid', DB::raw('MONTH(created_at)'))
        ->get()
        ->groupBy('reagen_guid');

        // stock actual: from stock_histories table (uses stored month/year columns)
        $stockActual = StockHistory::select(
            'reagen_guid',
            'month',
            'year',
            DB::raw('SUM(quantity_actual) as qty_actual')
        )
        ->where('year', $year)
        ->whereIn('reagen_guid', $reagenGuids)
        ->groupBy('reagen_guid', 'month', 'year')
        ->get()
        ->groupBy('reagen_guid');

        // Normalize to arrays Jan-Dec for each reagen
        $data = $reagens->map(function ($reagen) use ($reagenIn, $reagenOut, $stockActual) {
            $inMonths = $reagenIn->get($reagen->guid, collect());
            $outMonths = $reagenOut->get($reagen->guid, collect());
            $stockMonths = $stockActual->get($reagen->guid, collect());
            
            $inByMonth = $inMonths->keyBy('month')->toArray();
            $outByMonth = $outMonths->keyBy('month')->toArray();
            $stockByMonth = $stockMonths->keyBy('month')->toArray();

            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $months[$m] = [
                    'in' => isset($inByMonth[$m]) ? (float) $inByMonth[$m]['qty_in'] : 0,
                    'out' => isset($outByMonth[$m]) ? (float) $outByMonth[$m]['qty_out'] : 0,
                    'stock' => isset($stockByMonth[$m]) ? (float) $stockByMonth[$m]['qty_actual'] : 0,
                ];
            }

            return [
                'reagen' => $reagen,
                'months' => $months,
            ];
        });

        return view('report.reagen-monthly-report', compact('data', 'year'));
    }

    public function exportReagenMonthlyExcel(Request $request)
    {
        $user = auth()->user();
        $year = (int) ($request->input('year') ?? Carbon::now()->format('Y'));
        $filename = "reagen_monthly_report_{$user->organization_guid}_{$year}.xlsx";
        
        return Excel::download(
            new ReagenMonthlyReportExport($year, $user->organization_guid),
            $filename
        );
    }

    public function generateReagenMonthlyPDF(Request $request)
    {
        $user = auth()->user();
        $year = (int) ($request->input('year') ?? Carbon::now()->format('Y'));
        
        $reagens = Reagen::where('organization_guid', $user->organization_guid)
            ->orderBy('nameReagen')
            ->get(['guid', 'nameReagen', 'noCatalog']);
        
        $reagenGuids = $reagens->pluck('guid');

        $reagenIn = ReagenIn::select(
            'reagen_guid',
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(quantity) as qty_in')
        )
        ->whereYear('created_at', $year)
        ->whereIn('reagen_guid', $reagenGuids)
        ->groupBy('reagen_guid', DB::raw('MONTH(created_at)'))
        ->get()
        ->groupBy('reagen_guid');

        $reagenOut = LogbookReagen::select(
            'reagen_guid',
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(quantity_taken) as qty_out')
        )
        ->whereYear('created_at', $year)
        ->whereIn('reagen_guid', $reagenGuids)
        ->groupBy('reagen_guid', DB::raw('MONTH(created_at)'))
        ->get()
        ->groupBy('reagen_guid');

        $stockActual = StockHistory::select(
            'reagen_guid',
            'month',
            'year',
            DB::raw('SUM(quantity_actual) as qty_actual')
        )
        ->where('year', $year)
        ->whereIn('reagen_guid', $reagenGuids)
        ->groupBy('reagen_guid', 'month', 'year')
        ->get()
        ->groupBy('reagen_guid');

        $data = $reagens->map(function ($reagen) use ($reagenIn, $reagenOut, $stockActual) {
            $inMonths = $reagenIn->get($reagen->guid, collect());
            $outMonths = $reagenOut->get($reagen->guid, collect());
            $stockMonths = $stockActual->get($reagen->guid, collect());
            
            $inByMonth = $inMonths->keyBy('month')->toArray();
            $outByMonth = $outMonths->keyBy('month')->toArray();
            $stockByMonth = $stockMonths->keyBy('month')->toArray();

            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $months[$m] = [
                    'in' => isset($inByMonth[$m]) ? (float) $inByMonth[$m]['qty_in'] : 0,
                    'out' => isset($outByMonth[$m]) ? (float) $outByMonth[$m]['qty_out'] : 0,
                    'stock' => isset($stockByMonth[$m]) ? (float) $stockByMonth[$m]['qty_actual'] : 0,
                ];
            }

            return [
                'reagen' => $reagen,
                'months' => $months,
            ];
        });

        $dataForPdf = [
            'data' => $data,
            'year' => $year,
            'generated_at' => Carbon::now()->format('d/m/Y H:i:s'),
        ];

        $pdf = PDF::loadView('report.reagen-monthly-report-pdf', $dataForPdf)->setPaper('a3', 'landscape');
        return $pdf->stream("reagen_monthly_report_{$year}.pdf");
    }

    public function reportDetail(Request $request)
    {
        $user = auth()->user();
        
        $query = LogbookReagen::with(['reagen', 'user'])
            ->whereHas('user', function ($q) use ($user) {
                $q->where('organization_guid', $user->organization_guid);
            });

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('reagen')) {
            $query->where('reagen_guid', $request->reagen);
        }

        $logbooks = $query->orderBy('created_at', 'desc')->get();
        
        $reagens = Reagen::where('organization_guid', $user->organization_guid)
            ->orderBy('nameReagen')
            ->get();

        return view('report.report-detail', compact('logbooks', 'reagens'));
    }

    /**
     * ✅ DIPERBAIKI: Filter StockHistory berdasarkan organization_guid
     */
    public function generatePDF(Request $request)
    {
        $user = auth()->user();
        $timezone = config('app.timezone');
        $month = $request->input('month') ?? Carbon::now()->format('m');
        $currentMonth = $request->input('month') ?? Carbon::now()->format('m');
        $carbonMonth = Carbon::createFromFormat('m', $currentMonth);
        $formattedMonth = $carbonMonth->format('F');
        $year = $request->input('year') ?? Carbon::now()->format('Y');
        
        // ✅ FILTER: Tambahkan whereHas untuk organization_guid
        $reagens = StockHistory::with('reagen')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->whereHas('reagen', function ($q) use ($user) {
                $q->where('organization_guid', $user->organization_guid);
            })
            ->get();

        $data = [
            'title' => 'Report Stock Reagen',
            'month' => $formattedMonth,
            'year' => $year,
            'reagens' => $reagens,
        ];

        $pdf = PDF::loadView('report.pdf', $data);
        return $pdf->stream('laporan.pdf');
    }

    public function generateLogbookPDF(Request $request)
    {
        $user = auth()->user();
        
        $query = LogbookReagen::with(['reagen', 'user'])
            ->whereHas('user', function ($q) use ($user) {
                $q->where('organization_guid', $user->organization_guid);
            });

        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->has('reagen') && $request->reagen) {
            $query->where('reagen_guid', $request->reagen);
        }

        $logbooks = $query->orderBy('created_at', 'desc')->get();

        $data = [
            'title' => 'Logbook Report',
            'start_date' => $request->start_date ?? 'All time',
            'end_date' => $request->end_date ?? 'All time',
            'reagen_filter' => $request->reagen ? Reagen::where('guid', $request->reagen)->first()->nameReagen : 'All reagens',
            'logbooks' => $logbooks,
            'generated_at' => Carbon::now()->format('d/m/Y H:i:s')
        ];

        $pdf = PDF::loadView('report.logbook-pdf', $data);
        return $pdf->stream('logbook_report.pdf');
    }

    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        $filename = 'logbook_report_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        
        return Excel::download(
            new LogbookExport(
                $request->start_date,
                $request->end_date,
                $request->reagen,
                $user->organization_guid // ✅ Tambahkan organization_guid
            ),
            $filename
        );
    }

    public function historicalReport(Request $request)
    {
        $user = auth()->user();
        
        // Get Reagen In data
        $reagenInQuery = ReagenIn::with(['reagen'])
            ->join('users', 'reagens_in.user_id', '=', 'users.id')
            ->where('users.organization_guid', $user->organization_guid)
            ->select(
                'reagens_in.created_at',
                'reagens_in.reagen_guid',
                'reagens_in.Id',
                DB::raw('CAST(reagens_in.quantity AS SIGNED) as quantity'),
                DB::raw('NULL as description'),
                'users.name as user_name',
                DB::raw("'in' as transaction_type")
            );

        // Get Logbook (Reagen Out) data
        $reagenOutQuery = LogbookReagen::with(['reagen'])
            ->join('users', 'logbook_reagens.user_id', '=', 'users.id')
            ->where('users.organization_guid', $user->organization_guid)
            ->select(
                'logbook_reagens.created_at',
                'logbook_reagens.reagen_guid',
                'logbook_reagens.id as Id',
                DB::raw('CAST(logbook_reagens.quantity_taken AS SIGNED) as quantity'),
                'logbook_reagens.note as description',
                'users.name as user_name',
                DB::raw("'out' as transaction_type")
            );

        // Apply filters
        if ($request->filled('start_date')) {
            $reagenInQuery->whereDate('reagens_in.created_at', '>=', $request->start_date);
            $reagenOutQuery->whereDate('logbook_reagens.created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $reagenInQuery->whereDate('reagens_in.created_at', '<=', $request->end_date);
            $reagenOutQuery->whereDate('logbook_reagens.created_at', '<=', $request->end_date);
        }
        if ($request->filled('reagen')) {
            $reagenInQuery->where('reagens_in.reagen_guid', $request->reagen);
            $reagenOutQuery->where('logbook_reagens.reagen_guid', $request->reagen);
        }

        $histories = $reagenInQuery->union($reagenOutQuery)
            ->orderBy('created_at', 'desc')
            ->get();

        // FIX: Buang baris yang relasi reagen-nya NULL
        $histories = $histories->filter(function ($item) {
            return $item->reagen !== null;
        })->values();

        // Summary
        $summary = [
            'total_in' => $histories->where('transaction_type', 'in')->sum('quantity'),
            'total_out' => $histories->where('transaction_type', 'out')->sum('quantity'),
            'per_reagen' => $histories->groupBy(function ($item) {
                return $item->reagen->guid . '|' . $item->reagen->nameReagen;
            })
            ->map(function ($group) {
                $first = $group->first();
                return [
                    'no_catalog' => $first->reagen->noCatalog ?? '-',
                    'name' => $first->reagen->nameReagen,
                    'in' => $group->where('transaction_type', 'in')->sum('quantity'),
                    'out' => $group->where('transaction_type', 'out')->sum('quantity'),
                ];
            })->values(),
        ];

        $reagens = Reagen::where('organization_guid', $user->organization_guid)
            ->orderBy('nameReagen')
            ->get();

        return view('report.historical-report', compact('histories', 'reagens', 'summary'));
    }

    public function reagenList()
    {
        $user = auth()->user();
        
        $reagens = Reagen::select('guid as reagen_guid', 'noCatalog', 'nameReagen', 'merk', 'packSize')
            ->where('organization_guid', $user->organization_guid)
            ->withSum('stocks as total_quantity', 'quantity')
            ->orderBy('nameReagen')
            ->get();

        return view('report.reagen-list', compact('reagens'));
    }

    public function exportReagenListExcel()
    {
        $user = auth()->user();
        $filename = 'reagen_list_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        
        return Excel::download(new ReagenListExport($user->organization_guid), $filename);
    }

    public function generateHistoricalPDF(Request $request)
    {
        $user = auth()->user();
        
        // Get Reagen In data
        $reagenInQuery = ReagenIn::with(['reagen'])
            ->join('users', 'reagens_in.user_id', '=', 'users.id')
            ->where('users.organization_guid', $user->organization_guid)
            ->select(
                'reagens_in.created_at',
                'reagens_in.reagen_guid',
                'reagens_in.Id',
                DB::raw('CAST(reagens_in.quantity AS SIGNED) as quantity'),
                DB::raw('NULL as description'),
                'users.name as user_name',
                DB::raw("'in' as transaction_type")
            );

        // Get Logbook (Reagen Out) data
        $reagenOutQuery = LogbookReagen::with(['reagen'])
            ->join('users', 'logbook_reagens.user_id', '=', 'users.id')
            ->where('users.organization_guid', $user->organization_guid)
            ->select(
                'logbook_reagens.created_at',
                'logbook_reagens.reagen_guid',
                'logbook_reagens.id as Id',
                DB::raw('CAST(logbook_reagens.quantity_taken AS SIGNED) as quantity'),
                'logbook_reagens.note as description',
                'users.name as user_name',
                DB::raw("'out' as transaction_type")
            );

        // Apply filters
        if ($request->has('start_date')) {
            $reagenInQuery->whereDate('reagens_in.created_at', '>=', $request->start_date);
            $reagenOutQuery->whereDate('logbook_reagens.created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $reagenInQuery->whereDate('reagens_in.created_at', '<=', $request->end_date);
            $reagenOutQuery->whereDate('logbook_reagens.created_at', '<=', $request->end_date);
        }
        if ($request->has('reagen') && $request->reagen) {
            $reagenInQuery->where('reagens_in.reagen_guid', $request->reagen);
            $reagenOutQuery->where('logbook_reagens.reagen_guid', $request->reagen);
        }

        $histories = $reagenInQuery->union($reagenOutQuery)
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate summary data
        $summary = [
            'total_in' => $histories->where('transaction_type', 'in')->sum('quantity'),
            'total_out' => $histories->where('transaction_type', 'out')->sum('quantity'),
            'per_reagen' => $histories->groupBy(function ($item) {
                return $item->reagen->guid . '|' . $item->reagen->nameReagen;
            })
            ->map(function ($group) {
                $first = $group->first();
                return [
                    'no_catalog' => $first->reagen->noCatalog ?? '-',
                    'name' => $first->reagen->nameReagen,
                    'in' => $group->where('transaction_type', 'in')->sum('quantity'),
                    'out' => $group->where('transaction_type', 'out')->sum('quantity'),
                ];
            })->values(),
        ];

        $data = [
            'histories' => $histories,
            'summary' => $summary,
            'start_date' => $request->start_date ?? 'All time',
            'end_date' => $request->end_date ?? 'All time',
            'generated_at' => now()->format('d/m/Y H:i:s')
        ];

        $pdf = PDF::loadView('report.historical-pdf', $data)->setPaper('a4', 'landscape');
        return $pdf->stream('historical_report.pdf');
    }

    public function exportHistoricalExcel(Request $request)
    {
        $user = auth()->user();
        $filename = 'historical_report_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        
        return Excel::download(
            new HistoricalExport(
                $request->start_date,
                $request->end_date,
                $request->reagen,
                $user->organization_guid // ✅ Tambahkan organization_guid
            ),
            $filename
        );
    }

    /**
     * ✅ DIPERBAIKI: Filter StockHistory berdasarkan organization_guid
     */
    public function stockOpnameReport(Request $request)
    {
        $user = auth()->user();
        $month = $request->input('month') ?? Carbon::now()->format('m');
        $year = $request->input('year') ?? Carbon::now()->format('Y');
        
        // ✅ FILTER: Tambahkan whereHas untuk organization_guid
        $stocks = StockHistory::with('reagen')
            ->where('month', $month)
            ->where('year', $year)
            ->whereHas('reagen', function ($q) use ($user) {
                $q->where('organization_guid', $user->organization_guid);
            })
            ->get();

        return view('report.stock-opname-report', compact('stocks', 'month', 'year'));
    }

    /**
     * ✅ DIPERBAIKI: Filter StockHistory berdasarkan organization_guid
     */
    public function generateStockOpnamePDF(Request $request)
    {
        $user = auth()->user();
        $month = $request->input('month') ?? Carbon::now()->format('m');
        $year = $request->input('year') ?? Carbon::now()->format('Y');
        
        // ✅ FILTER: Tambahkan whereHas untuk organization_guid
        $stocks = StockHistory::with('reagen')
            ->where('month', $month)
            ->where('year', $year)
            ->whereHas('reagen', function ($q) use ($user) {
                $q->where('organization_guid', $user->organization_guid);
            })
            ->get();

        $data = [
            'stocks' => $stocks,
            'month' => Carbon::createFromFormat('m', $month)->format('F'),
            'year' => $year,
            'generated_at' => Carbon::now()->format('d/m/Y H:i:s')
        ];

        $pdf = PDF::loadView('report.stock-opname-pdf', $data);
        return $pdf->stream('stock_opname_report.pdf');
    }

    public function exportStockOpnameExcel(Request $request)
    {
        $user = auth()->user();
        $month = $request->input('month') ?? Carbon::now()->format('m');
        $year = $request->input('year') ?? Carbon::now()->format('Y');
        $filename = "stock_opname_report_{$year}_{$month}.xlsx";
        
        return Excel::download(
            new StockOpnameExport($month, $year, $user->organization_guid), // ✅ Tambahkan organization_guid
            $filename
        );
    }

    public function expiredReagen(Request $request)
    {
        $user = auth()->user();
        
        $query = ReagenIn::with(['reagen'])
            ->whereNotNull('expiredDate')
            ->where(function ($q) {
                $q->whereDate('expiredDate', '<=', now()->addMonths(3))
                  ->orWhereDate('expiredDate', '<', now());
            });

        // Filter by organization_guid
        $query->whereHas('user', function ($q) use ($user) {
            $q->where('organization_guid', $user->organization_guid);
        });

        if ($request->has('expired_status')) {
            if ($request->expired_status === 'expired') {
                $query->whereDate('expiredDate', '<', now());
            } elseif ($request->expired_status === 'near') {
                $query->whereDate('expiredDate', '>', now())
                      ->whereDate('expiredDate', '<=', now()->addMonths(3));
            }
        }

        $reagents = $query->orderBy('expiredDate')->get();

        return view('report.expired-reagen', compact('reagents'));
    }

    public function exportExpiredPDF(Request $request)
    {
        $user = auth()->user();
        
        $query = ReagenIn::with(['reagen'])
            ->whereNotNull('expiredDate')
            ->where(function ($q) {
                $q->whereDate('expiredDate', '<=', now()->addMonths(3))
                  ->orWhereDate('expiredDate', '<', now());
            });

        // Filter by organization_guid
        $query->whereHas('user', function ($q) use ($user) {
            $q->where('organization_guid', $user->organization_guid);
        });

        if ($request->has('expired_status')) {
            if ($request->expired_status === 'expired') {
                $query->whereDate('expiredDate', '<', now());
            } elseif ($request->expired_status === 'near') {
                $query->whereDate('expiredDate', '>', now())
                      ->whereDate('expiredDate', '<=', now()->addMonths(3));
            }
        }

        $reagents = $query->orderBy('expiredDate')->get();

        $data = [
            'reagents' => $reagents,
            'status_filter' => $request->expired_status ?? 'all',
            'generated_at' => now()->format('d/m/Y H:i:s')
        ];

        $pdf = PDF::loadView('report.expired-pdf', $data)->setPaper('a4', 'landscape');
        return $pdf->stream('expired_reagen_report.pdf');
    }

    public function exportExpiredExcel(Request $request)
    {
        $user = auth()->user();
        $filename = 'expired_reagen_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        
        return Excel::download(
            new ExpiredReagenExport($request->expired_status, $user->organization_guid), // ✅ Tambahkan organization_guid
            $filename
        );
    }

    public function generateReagenListPDF()
    {
        $user = auth()->user();
        
        $reagens = Reagen::select('guid as reagen_guid', 'noCatalog', 'nameReagen', 'merk', 'packSize')
            ->where('organization_guid', $user->organization_guid)
            ->withCount(['stocks as total_quantity' => function ($query) {
                $query->select(DB::raw('SUM(quantity)'));
            }])
            ->get();

        $pdf = PDF::loadView('report.reagen-list-pdf', compact('reagens'))->setPaper('a4', 'landscape');
        return $pdf->stream('reagen_list.pdf');
    }

    public function annualReagenUsageReport(Request $request)
    {
        $user = auth()->user();
        $selectedSignalWord = $request->input('signal_word');
        $sortBy = $request->input('sort_by', 'name');
        $direction = $request->input('direction', 'asc');
        $year = (int) ($request->input('year') ?? Carbon::now()->year);

        $query = Reagen::where('organization_guid', $user->organization_guid);

        if ($selectedSignalWord && in_array($selectedSignalWord, ['Danger', 'Warning', 'None'], true)) {
            $query->where('signal_word', $selectedSignalWord);
        }

        $reagens = $query->orderBy('nameReagen')->get();

        $report = $reagens->map(function ($reagen) use ($year) {
            $usage = LogbookReagen::where('reagen_guid', $reagen->guid)
                ->whereYear('created_at', $year)
                ->sum('quantity_taken');

            $hazards = array_values(array_filter(array_map(function ($hazard) {
                return trim($hazard);
            }, explode(',', $reagen->hazardOptions ?? ''))));

            return [
                'reagen' => $reagen,
                'signal_word' => $reagen->signal_word ?? 'None',
                'hazards' => $hazards,
                'usage_total' => (float) $usage,
            ];
        })->values();

        if ($sortBy === 'usage') {
            $report = $report->sortBy(function ($item) {
                return $item['usage_total'];
            }, SORT_REGULAR, $direction === 'desc');
        } else {
            $report = $report->sortBy(function ($item) {
                return strtolower($item['reagen']->nameReagen ?? '');
            }, SORT_REGULAR, $direction === 'desc');
        }

        return view('report.reagen-annual-usage', compact('report', 'year', 'selectedSignalWord', 'sortBy', 'direction'));
    }
}