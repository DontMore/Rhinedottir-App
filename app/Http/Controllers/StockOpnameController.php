<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\StockReagen;
use App\Models\Reagen;
use App\Models\ReagenIn;
use App\Models\LogbookReagen;
use App\Models\StockHistory;
use App\Models\StockOpname;
use Carbon\Carbon;
use RealRashid\SweetAlert\Facades\Alert;
use PDF;
use Validator;

class StockOpnameController extends Controller
{
    private function getMonthName($monthNumber)
    {
        return Carbon::create()->month($monthNumber)->format('F');
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $yearNow = Carbon::now()->year;

        // ✅ FILTER: Ambil data StockOpname hanya untuk user dalam organisasi yang sama
        $yearData = StockOpname::where('year', $yearNow)
            ->whereHas('user', function ($q) use ($user) {
                $q->where('organization_guid', $user->organization_guid);
            })
            ->get();

        $month = $yearData->pluck('month')->toArray();
        $allMonth = range(1, 12);
        
        // Ada bulan yang tidak ada
        $missMonth = array_diff($allMonth, $month);

        // Menyimpan bulan yang kurang ke database
        foreach ($missMonth as $m) {
            StockOpname::create([
                'month' => $m,
                'year' => $yearNow,
                'user_id' => $user->id,
            ]);
        }

        // Build query with filters
        $query = StockOpname::query()
            ->whereHas('user', function ($q) use ($user) {
                $q->where('organization_guid', $user->organization_guid);
            });

        // Apply month filter if selected
        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }

        // Apply year filter if selected
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        // Get filtered data with ordering and pagination
        $data = $query->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Add month names to the collection
        $data->getCollection()->transform(function ($item) {
            $item->month_name = $this->getMonthName($item->month);
            return $item;
        });

        return view('stock-opname.so-list', compact('data'));
    }

    public function soDetail(Request $request)
    {
        $user = auth()->user();
        $month = (int) ($request->input('month') ?? Carbon::now()->format('m'));
        $year = (int) ($request->input('year') ?? Carbon::now()->format('Y'));

        // ✅ FILTER: Ambil noCatalog hanya untuk organisasi ini
        $noCatalog = StockHistory::where('year', $year)
            ->where('month', $month)
            ->where('organization_guid', $user->organization_guid)
            ->pluck('noCatalog')
            ->toArray();

        // Ambil reagen yang memiliki transaksi di organisasi ini
        $reagents = DB::table('reagens')
            ->join('reagens_in', 'reagens.noCatalog', '=', 'reagens_in.noCatalog')
            ->join('users', 'reagens_in.user_id', '=', 'users.id')
            ->where('users.organization_guid', $user->organization_guid)
            ->select('reagens.noCatalog', 'reagens.guid as reagen_guid')
            ->distinct()
            ->get();

        $missNoCatalog = $reagents->filter(function ($item) use ($noCatalog) {
            return !in_array($item->noCatalog, $noCatalog);
        });

        $previousMonth = $month == 1 ? 12 : $month - 1;
        $previousYear = $month == 1 ? $year - 1 : $year;

        foreach ($missNoCatalog as $item) {
            $noCatalogItem = $item->noCatalog;
            $reagenGuid = $item->reagen_guid;
            
            if (empty($noCatalogItem)) continue;

            $previousData = StockHistory::where('year', $previousYear)
                ->where('month', $previousMonth)
                ->where('noCatalog', $noCatalogItem)
                ->where('organization_guid', $user->organization_guid)
                ->first();

            $reagenInQuantitySum = DB::table('reagens_in')
                ->join('users', 'reagens_in.user_id', '=', 'users.id')
                ->where('users.organization_guid', $user->organization_guid)
                ->where('reagens_in.noCatalog', $noCatalogItem)
                ->whereYear('reagens_in.created_at', $year)
                ->whereMonth('reagens_in.created_at', $month)
                ->sum('reagens_in.quantity');

            $reagenOutQuantitySum = DB::table('logbook_reagens')
                ->join('users', 'logbook_reagens.user_id', '=', 'users.id')
                ->where('users.organization_guid', $user->organization_guid)
                ->where('logbook_reagens.noCatalog', $noCatalogItem)
                ->whereYear('logbook_reagens.created_at', $year)
                ->whereMonth('logbook_reagens.created_at', $month)
                ->sum('logbook_reagens.quantity_taken');

            StockHistory::updateOrCreate(
                [
                    'month' => $month,
                    'year' => $year,
                    'noCatalog' => $noCatalogItem,
                ],
                [
                    'reagen_guid' => $reagenGuid,
                    'quantity' => $previousData ? $previousData->quantity_actual : 0,
                    'quantity_in' => $reagenInQuantitySum ?? 0,
                    'quantity_out' => $reagenOutQuantitySum ?? 0,
                    'quantity_actual' => 0,
                    'stock_opname' => 0,
                    'organization_guid' => $user->organization_guid, // ✅ Simpan organization_guid
                    'updated_at' => now(),
                ]
            );
        }

        // ✅ FILTER: Ambil history hanya untuk organisasi ini
        $reagens = StockHistory::with('reagen')
            ->where('year', $year)
            ->where('month', $month)
            ->where('organization_guid', $user->organization_guid)
            ->get()
            ->filter(fn($item) => $item->reagen !== null);

        // Hitung quantity_before
        foreach ($reagens as $reagen) {
            $previousData = StockHistory::where('year', $previousYear)
                ->where('month', $previousMonth)
                ->where('noCatalog', $reagen->noCatalog)
                ->where('organization_guid', $user->organization_guid)
                ->first();
            
            $reagen->quantity_before = $previousData ? $previousData->quantity_actual : 0;
        }

        // ✅ Ambil status Stock Opname untuk organisasi/user ini
        $stockOpname = StockOpname::where('month', $month)
            ->where('year', $year)
            ->whereHas('user', function ($q) use ($user) {
                $q->where('organization_guid', $user->organization_guid);
            })
            ->first();

        return view('stock-opname.so-detail', compact('reagens', 'month', 'year', 'stockOpname'));
    }

    public function generatedSO(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = auth()->user();
            $month = (int) ($request->input('month') ?? Carbon::now()->format('m'));
            $year = (int) ($request->input('year') ?? Carbon::now()->format('Y'));
            
            $previousMonth = $month == 1 ? 12 : $month - 1;
            $previousYear = $month == 1 ? $year - 1 : $year;

            // ✅ FILTER: Ambil existing history hanya untuk organisasi ini
            $existingStockHistories = StockHistory::where('year', $year)
                ->where('month', $month)
                ->where('organization_guid', $user->organization_guid)
                ->get()
                ->keyBy('noCatalog');

            $reagents = DB::table('reagens')
                ->join('reagens_in', 'reagens.noCatalog', '=', 'reagens_in.noCatalog')
                ->join('users', 'reagens_in.user_id', '=', 'users.id')
                ->where('users.organization_guid', $user->organization_guid)
                ->select('reagens.noCatalog', 'reagens.guid as reagen_guid')
                ->distinct()
                ->get();

            foreach ($reagents as $item) {
                $noCatalogItem = $item->noCatalog;
                $reagenGuid = $item->reagen_guid;

                if (isset($existingStockHistories[$noCatalogItem]) && $existingStockHistories[$noCatalogItem]->stock_opname == 1) {
                    continue;
                }

                $previousData = StockHistory::where('year', $previousYear)
                    ->where('month', $previousMonth)
                    ->where('noCatalog', $noCatalogItem)
                    ->where('organization_guid', $user->organization_guid)
                    ->first();
                
                $quantityBefore = $previousData ? $previousData->quantity_actual : 0;

                $reagenInQuantitySum = DB::table('reagens_in')
                    ->join('users', 'reagens_in.user_id', '=', 'users.id')
                    ->where('users.organization_guid', $user->organization_guid)
                    ->where('reagens_in.noCatalog', $noCatalogItem)
                    ->whereYear('reagens_in.created_at', $year)
                    ->whereMonth('reagens_in.created_at', $month)
                    ->sum('reagens_in.quantity');

                $reagenOutQuantitySum = DB::table('logbook_reagens')
                    ->join('users', 'logbook_reagens.user_id', '=', 'users.id')
                    ->where('users.organization_guid', $user->organization_guid)
                    ->where('logbook_reagens.noCatalog', $noCatalogItem)
                    ->whereYear('logbook_reagens.created_at', $year)
                    ->whereMonth('logbook_reagens.created_at', $month)
                    ->sum('logbook_reagens.quantity_taken');

                StockHistory::updateOrCreate(
                    [
                        'month' => $month,
                        'year' => $year,
                        'noCatalog' => $noCatalogItem,
                    ],
                    [
                        'reagen_guid' => $reagenGuid,
                        'quantity' => $quantityBefore,
                        'quantity_in' => $reagenInQuantitySum ?? 0,
                        'quantity_out' => $reagenOutQuantitySum ?? 0,
                        'quantity_actual' => isset($existingStockHistories[$noCatalogItem]) ? $existingStockHistories[$noCatalogItem]->quantity_actual : 0,
                        'stock_opname' => isset($existingStockHistories[$noCatalogItem]) ? $existingStockHistories[$noCatalogItem]->stock_opname : 0,
                        'organization_guid' => $user->organization_guid, // ✅ Simpan organization_guid
                        'updated_at' => now()
                    ]
                );
            }

            DB::commit();

            $reagens = StockHistory::with('reagen')
                ->where('year', $year)
                ->where('month', $month)
                ->where('organization_guid', $user->organization_guid)
                ->get();

            Alert::success('Success!', 'Stock data has been generated successfully');
            return view('stock-opname.so-detail', compact('reagens', 'month', 'year'));

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Generate Stock Error: ' . $e->getMessage());
            Alert::error('Error!', 'Failed to generate stock data: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error generating stock data');
        }
    }

    public function generateStock(Request $request)
    {
        try {
            $user = auth()->user();
            $timezone = config('app.timezone');
            $month = (int) ($request->input('month') ?? Carbon::now()->format('m'));
            $year = (int) ($request->input('year') ?? Carbon::now()->format('Y'));

            $previousMonth = $month == 1 ? 12 : $month - 1;
            $previousYear = $month == 1 ? $year - 1 : $year;

            // ✅ FILTER: Ambil history hanya untuk organisasi ini
            $reagens = StockHistory::with('reagen')
                ->where('year', $year)
                ->where('month', $month)
                ->where('organization_guid', $user->organization_guid)
                ->get();

            $reagens->each(function ($reagen) use ($previousYear, $previousMonth, $user) {
                $previousData = StockHistory::where('year', $previousYear)
                    ->where('month', $previousMonth)
                    ->where('noCatalog', $reagen->noCatalog)
                    ->where('organization_guid', $user->organization_guid)
                    ->first();
                
                $reagen->quantity_before = $previousData ? $previousData->quantity_actual : 0;
                $reagen->expected_stock = ($reagen->quantity_before + $reagen->quantity_in) - $reagen->quantity_out;
                $reagen->difference = $reagen->quantity_actual - $reagen->expected_stock;
            });

            $data = [
                'title' => 'Report Stock Reagen',
                'month' => $month,
                'year' => $year,
                'reagens' => $reagens,
                'generated_at' => Carbon::now()->setTimezone($timezone)->format('d/m/Y H:i:s T')
            ];

            $pdf = PDF::loadView('stock-opname.stock-report', $data);
            return $pdf->stream('stock_opname_report_' . $year . '_' . $month . '.pdf');

        } catch (\Exception $e) {
            Log::error('Generate Stock Report Error: ' . $e->getMessage());
            Alert::error('Error!', 'Failed to generate stock report');
            return redirect()->back()->with('error', 'Error generating stock report');
        }
    }

    public function updateQuantities(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = auth()->user();
            $month = (int) ($request->input('month') ?? Carbon::now()->format('m'));
            $year = (int) ($request->input('year') ?? Carbon::now()->format('Y'));
            
            $quantityActualJson = $request->input('quantity_actual');
            if (!$quantityActualJson) {
                throw new \Exception('No quantity data provided');
            }

            $updatedQuantities = json_decode($quantityActualJson, true);

            foreach ($updatedQuantities as $id => $quantity) {
                // ✅ Pastikan update hanya untuk data milik organisasi ini
                $stockHistory = StockHistory::where('id', $id)
                    ->where('organization_guid', $user->organization_guid)
                    ->firstOrFail();
                    
                $stockHistory->quantity_actual = $quantity;
                $stockHistory->stock_opname = 1;
                $stockHistory->save();
            }

            // ✅ FILTER: Ambil history hanya untuk organisasi ini
            $reagens = StockHistory::where('year', $year)
                ->where('month', $month)
                ->where('organization_guid', $user->organization_guid)
                ->get();

            $totalSelisih = 0;
            foreach ($reagens as $reagen) {
                $expectedStock = ($reagen->quantity + $reagen->quantity_in) - $reagen->quantity_out;
                $actualStock = $reagen->quantity_actual;
                $selisih = $actualStock - $expectedStock;
                $totalSelisih += abs($selisih);
            }

            // Update or create stock opname record
            StockOpname::updateOrCreate(
                [
                    'month' => $month,
                    'year' => $year,
                    'user_id' => $user->id
                ],
                [
                    'status' => ($totalSelisih == 0) ? 1 : 0,
                    'updated_at' => now()
                ]
            );

            DB::commit();
            Alert::success('Success!', 'Data Stock Opname berhasil disimpan');
            return redirect()->back()->with('success', 'Stock opname updated successfully');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Stock Opname Update Error: ' . $e->getMessage());
            Alert::error('Error!', 'Terjadi kesalahan saat menyimpan data');
            return redirect()->back()->with('error', 'Error updating stock opname');
        }
    }

    public function getReagen($id, Request $request)
    {
        $user = auth()->user();
        $bulan = $request->query('bulan');
        $tahun = $request->query('tahun');

        $stockHistory = StockHistory::with('reagen')
            ->where('id', $id)
            ->where('month', $bulan)
            ->where('year', $tahun)
            ->where('organization_guid', $user->organization_guid) // ✅ Security filter
            ->first();

        if (!$stockHistory) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'stockHistory' => $stockHistory,
            'reagen' => $stockHistory->reagen
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'quantity_actual' => 'required|numeric',
            'catatan' => 'nullable|string',
            'status' => 'nullable|string',
            'user_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // ✅ Security: Pastikan update hanya untuk data milik organisasi ini
        $updateResult = DB::table('stock_histories')
            ->where('id', $request->id)
            ->where('organization_guid', $user->organization_guid)
            ->update([
                'quantity_actual' => $request->quantity_actual,
                'catatan' => $request->catatan,
                'status' => $request->status,
                'user_id' => $request->user_id,
                'stock_opname' => 1,
                'updated_at' => now(),
            ]);

        return response()->json(['success' => 'Stock history updated successfully'], 200);
    }

    public function stockAdjustment()
    {
        $user = auth()->user();
        $reagens = Reagen::where('organization_guid', $user->organization_guid)
            ->whereHas('stockReagen', function ($q) {
                $q->where('quantity', '>', 0);
            })
            ->with('stockReagen')
            ->get();

        $allUsers = User::where('organization_guid', $user->organization_guid)
            ->where('is_active', true)
            ->get();

        return view('stock-opname.stock-adjustment', compact('reagens', 'allUsers'));
    }

    public function previewStockAdjustment(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer',
            'count' => 'required|integer|min:1|max:100',
            'excluded_dates' => 'nullable|string',
            'excluded_users' => 'nullable|array',
            'reagen_guid' => 'nullable|string|exists:reagens,guid',
        ]);

        $month = $validated['month'];
        $year = $validated['year'];
        $count = $validated['count'];

        $excludedDays = [];
        if ($validated['excluded_dates']) {
            $excludedDays = array_map(function($dateStr) {
                $trimmed = trim($dateStr);
                if (str_contains($trimmed, '-')) {
                    return (int) Carbon::parse($trimmed)->format('d');
                }
                return (int) $trimmed;
            }, explode(',', $validated['excluded_dates']));
        }

        $userQuery = User::where('organization_guid', $user->organization_guid)->where('is_active', true);
        if ($validated['excluded_users']) {
            $userQuery->whereNotIn('guid', $validated['excluded_users']);
        }
        $users = $userQuery->get();

        if ($users->isEmpty()) {
            return response()->json(['error' => 'No active analysts found in your organization.'], 422);
        }

        $reagenQuery = Reagen::where('organization_guid', $user->organization_guid)
            ->whereHas('stockReagen', function ($q) {
                $q->where('quantity', '>', 0);
            })
            ->with('stockReagen');
            
        if ($validated['reagen_guid']) {
            $reagenQuery->where('guid', $validated['reagen_guid']);
        }
        $reagensWithStock = $reagenQuery->get();

        if ($reagensWithStock->isEmpty()) {
            return response()->json(['error' => 'No reagents with available stock found.'], 422);
        }

        $reagensStockMemory = [];
        foreach ($reagensWithStock as $r) {
            $reagensStockMemory[$r->guid] = StockReagen::where('reagen_guid', $r->guid)
                ->where('organization_guid', $user->organization_guid)
                ->sum('quantity');
        }

        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $previewLogs = [];
        $attempts = 0;

        for ($i = 0; $i < $count; $i++) {
            $attempts++;
            if ($attempts > 2000) break;

            $day = rand(1, $daysInMonth);
            $randomDate = Carbon::create($year, $month, $day);

            if ($randomDate->isWeekend() || in_array($day, $excludedDays)) {
                $i--;
                continue;
            }

            $availableReagents = $reagensWithStock->filter(function($r) use ($reagensStockMemory) {
                return ($reagensStockMemory[$r->guid] ?? 0) >= 1;
            });

            if ($availableReagents->isEmpty()) break;

            $reagen = $availableReagents->random();
            $randomUser = $users->random();
            $qtyToTake = 1;

            $reagensStockMemory[$reagen->guid] -= $qtyToTake;
            $previewLogs[] = [
                'reagen_guid' => $reagen->guid,
                'reagen_name' => $reagen->nameReagen,
                'noCatalog' => $reagen->noCatalog,
                'user_id' => $randomUser->id,
                'user_name' => $randomUser->name,
                'user_username' => $randomUser->username,
                'date' => $randomDate->setTime(rand(8, 16), rand(0, 59), rand(0, 59))->format('Y-m-d H:i:s'),
            ];
        }

        usort($previewLogs, function($a, $b) {
            return strcmp($a['date'], $b['date']);
        });

        return response()->json($previewLogs);
    }

    public function processStockAdjustment(Request $request)
    {
        $user = auth()->user();
        $logsJson = $request->input('logs');

        if ($logsJson) {
            $logs = json_decode($logsJson, true);
            if (empty($logs) || !is_array($logs)) {
                Alert::error('Error', 'No preview logs found to save.');
                return redirect()->back();
            }

            $month = $request->input('month');
            $year = $request->input('year');
            $generatedCount = 0;

            DB::beginTransaction();
            try {
                foreach ($logs as $logData) {
                    $reagenGuid = $logData['reagen_guid'];
                    $noCatalog = $logData['noCatalog'];
                    $userId = $logData['user_id'];
                    $logDate = Carbon::parse($logData['date']);
                    $qtyToTake = 1;

                    $currentStock = StockReagen::where('reagen_guid', $reagenGuid)
                        ->where('organization_guid', $user->organization_guid)
                        ->sum('quantity');

                    if ($currentStock < $qtyToTake) continue;

                    $stockItems = StockReagen::where('reagen_guid', $reagenGuid)
                        ->where('organization_guid', $user->organization_guid)
                        ->orderBy('created_at', 'asc')
                        ->get();

                    $remainingToTake = $qtyToTake;
                    $usedBatch = null;
                    $reagenIn = ReagenIn::where('reagen_guid', $reagenGuid)
                        ->orderBy('created_at', 'desc')
                        ->first();
                    $defaultBatch = $reagenIn ? $reagenIn->batch : 'B-'.rand(1000, 9999);

                    foreach ($stockItems as $stockItem) {
                        if ($remainingToTake <= 0) break;
                        $usedBatch = $stockItem->batch ?? $defaultBatch;
                        if ($stockItem->quantity >= $remainingToTake) {
                            $stockItem->quantity -= $remainingToTake;
                            $stockItem->save();
                            $remainingToTake = 0;
                        } else {
                            $remainingToTake -= $stockItem->quantity;
                            $stockItem->quantity = 0;
                            $stockItem->save();
                        }
                    }

                    LogbookReagen::create([
                        'reagen_guid' => $reagenGuid,
                        'noCatalog' => $noCatalog,
                        'user_id' => $userId,
                        'organization_guid' => $user->organization_guid,
                        'batch' => $usedBatch,
                        'quantity_taken' => $qtyToTake,
                        'note' => null,
                        'created_at' => $logDate,
                    ]);

                    $stockHistory = StockHistory::where('reagen_guid', $reagenGuid)
                        ->where('month', $month)
                        ->where('year', $year)
                        ->where('organization_guid', $user->organization_guid)
                        ->first();

                    if ($stockHistory) {
                        $stockHistory->increment('quantity_out', $qtyToTake);
                    } else {
                        StockHistory::create([
                            'reagen_guid' => $reagenGuid,
                            'noCatalog' => $noCatalog,
                            'month' => $month,
                            'year' => $year,
                            'quantity_out' => $qtyToTake,
                            'quantity' => 0,
                            'organization_guid' => $user->organization_guid,
                        ]);
                    }
                    $generatedCount++;
                }
                DB::commit();
                Alert::success('Success', "Successfully saved $generatedCount stock adjustment records.");
                return redirect()->route('stock.index');
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Stock Adjustment Save Error: " . $e->getMessage());
                Alert::error('Error', 'An error occurred during save: ' . $e->getMessage());
                return redirect()->back();
            }
        }

        // Fallback logic
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer',
            'count' => 'required|integer|min:1|max:100',
            'excluded_dates' => 'nullable|string',
            'excluded_users' => 'nullable|array',
            'reagen_guid' => 'nullable|string|exists:reagens,guid',
        ]);

        $month = $validated['month'];
        $year = $validated['year'];
        $count = $validated['count'];

        $excludedDays = [];
        if ($validated['excluded_dates']) {
            $excludedDays = array_map(function($dateStr) {
                $trimmed = trim($dateStr);
                if (str_contains($trimmed, '-')) {
                    return (int) Carbon::parse($trimmed)->format('d');
                }
                return (int) $trimmed;
            }, explode(',', $validated['excluded_dates']));
        }

        $userQuery = User::where('organization_guid', $user->organization_guid)->where('is_active', true);
        if ($validated['excluded_users']) {
            $userQuery->whereNotIn('guid', $validated['excluded_users']);
        }
        $users = $userQuery->get();

        if ($users->isEmpty()) {
            Alert::error('Error', 'No active users found in your organization.');
            return redirect()->back();
        }

        $reagenQuery = Reagen::where('organization_guid', $user->organization_guid)
            ->whereHas('stockReagen', function ($q) {
                $q->where('quantity', '>', 0);
            })
            ->with('stockReagen');
            
        if ($validated['reagen_guid']) {
            $reagenQuery->where('guid', $validated['reagen_guid']);
        }
        $reagensWithStock = $reagenQuery->get();

        if ($reagensWithStock->isEmpty()) {
            Alert::error('Error', 'No reagents with available stock found.');
            return redirect()->back();
        }

        $generatedCount = 0;
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        DB::beginTransaction();

        try {
            $attempts = 0;
            for ($i = 0; $i < $count; $i++) {
                $attempts++;
                if ($attempts > 2000) break;

                $day = rand(1, $daysInMonth);
                $randomDate = Carbon::create($year, $month, $day);

                if ($randomDate->isWeekend() || in_array($day, $excludedDays)) {
                    $i--;
                    continue;
                }

                $reagen = $reagensWithStock->random();
                $randomUser = $users->random();
                $qtyToTake = 1;

                $currentStock = StockReagen::where('reagen_guid', $reagen->guid)
                    ->where('organization_guid', $user->organization_guid)
                    ->sum('quantity');

                if ($currentStock < $qtyToTake) continue;

                $stockItems = StockReagen::where('reagen_guid', $reagen->guid)
                    ->where('organization_guid', $user->organization_guid)
                    ->orderBy('created_at', 'asc')
                    ->get();

                $remainingToTake = $qtyToTake;
                $usedBatch = null;
                $reagenIn = ReagenIn::where('reagen_guid', $reagen->guid)
                    ->orderBy('created_at', 'desc')
                    ->first();
                $defaultBatch = $reagenIn ? $reagenIn->batch : 'B-'.rand(1000, 9999);

                foreach ($stockItems as $stockItem) {
                    if ($remainingToTake <= 0) break;
                    $usedBatch = $stockItem->batch ?? $defaultBatch;
                    if ($stockItem->quantity >= $remainingToTake) {
                        $stockItem->quantity -= $remainingToTake;
                        $stockItem->save();
                        $remainingToTake = 0;
                    } else {
                        $remainingToTake -= $stockItem->quantity;
                        $stockItem->quantity = 0;
                        $stockItem->save();
                    }
                }

                LogbookReagen::create([
                    'reagen_guid' => $reagen->guid,
                    'noCatalog' => $reagen->noCatalog,
                    'user_id' => $randomUser->id,
                    'organization_guid' => $user->organization_guid,
                    'batch' => $usedBatch,
                    'quantity_taken' => $qtyToTake,
                    'note' => null,
                    'created_at' => $randomDate->setTime(rand(8, 16), rand(0, 59), rand(0, 59)),
                ]);

                $stockHistory = StockHistory::where('reagen_guid', $reagen->guid)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->where('organization_guid', $user->organization_guid)
                    ->first();

                if ($stockHistory) {
                    $stockHistory->increment('quantity_out', $qtyToTake);
                } else {
                    StockHistory::create([
                        'reagen_guid' => $reagen->guid,
                        'noCatalog' => $reagen->noCatalog,
                        'month' => $month,
                        'year' => $year,
                        'quantity_out' => $qtyToTake,
                        'quantity' => 0,
                        'organization_guid' => $user->organization_guid,
                    ]);
                }
                $generatedCount++;
            }
            DB::commit();
            Alert::success('Success', "Successfully generated $generatedCount stock adjustment records.");
            return redirect()->route('stock.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Stock Adjustment Error: " . $e->getMessage());
            Alert::error('Error', 'An error occurred during generation: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function getStockHistorySummary(Request $request)
    {
        $user = auth()->user();
        $month = $request->query('month');
        $year = $request->query('year');

        $history = StockHistory::with('reagen')
            ->where('month', $month)
            ->where('year', $year)
            ->where('organization_guid', $user->organization_guid) // ✅ Security filter
            ->get();

        return response()->json($history);
    }

    public function finalizeStockOpname(Request $request)
    {
        try {
            $user = auth()->user();
            $month = (int) ($request->input('month') ?? Carbon::now()->format('m'));
            $year = (int) ($request->input('year') ?? Carbon::now()->format('Y'));

            // ✅ FILTER: Ambil data hanya untuk organisasi ini
            $reagens = StockHistory::where('year', $year)
                ->where('month', $month)
                ->where('organization_guid', $user->organization_guid)
                ->get();

            $totalItems = $reagens->count();
            $completedItems = $reagens->where('stock_opname', 1)->count();

            if ($totalItems > 0 && $totalItems === $completedItems) {
                StockOpname::updateOrCreate(
                    [
                        'month' => $month,
                        'year' => $year,
                        'user_id' => $user->id
                    ],
                    [
                        'status' => 1,
                        'updated_at' => now()
                    ]
                );
                Alert::success('Success!', 'Stock Opname berhasil difinalisasi menjadi Complete.');
            } else {
                Alert::warning('Belum Lengkap', "Masih ada {$totalItems} item, baru {$completedItems} yang selesai. Silakan lengkapi dulu.");
            }

            return redirect()->back();
        } catch (\Exception $e) {
            Log::error('Finalize Error: ' . $e->getMessage());
            Alert::error('Error!', 'Terjadi kesalahan saat memfinalisasi.');
            return redirect()->back();
        }
    }
}