<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OwenIt\Auditing\Models\Audit;
use Illuminate\Support\Str;
use App\Models\User;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = auth()->user();

        // Query dasar dengan relasi user
        $query = Audit::with('user')->latest('created_at');

        // ✅ FILTER: Superadmin bisa lihat semua, user lain hanya lihat organisasinya
        if ($currentUser->role !== 'superadmin' && !empty($currentUser->organization_guid)) {
            $query->whereHas('user', function ($q) use ($currentUser) {
                $q->where('organization_guid', $currentUser->organization_guid);
            });
        }

        // 🔍 Filter berdasarkan Model
        if ($request->filled('model')) {
            $query->where('auditable_type', $request->model);
        }

        // 🔍 Filter berdasarkan Event
        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        // 🔍 Filter berdasarkan User (guid)
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $audits = $query->paginate(25)->withQueryString();

        // ✅ FILTER dropdown Model & Event agar hanya dari organisasi ini
        $baseOrgQuery = Audit::whereHas('user', function ($q) use ($currentUser) {
            if ($currentUser->role !== 'superadmin' && !empty($currentUser->organization_guid)) {
                $q->where('organization_guid', $currentUser->organization_guid);
            }
        });

        $models = (clone $baseOrgQuery)->distinct()->pluck('auditable_type')->filter()->values();
        $events = (clone $baseOrgQuery)->distinct()->pluck('event')->filter()->values();

        // ✅ FILTER daftar user untuk dropdown agar hanya dari organisasi ini
        $userIds = (clone $baseOrgQuery)->distinct()->pluck('user_id')->filter();

        $usersQuery = User::whereIn('guid', $userIds);
        if ($currentUser->role !== 'superadmin' && !empty($currentUser->organization_guid)) {
            $usersQuery->where('organization_guid', $currentUser->organization_guid);
        }
        $users = $usersQuery->pluck('name', 'guid');

        return view('audit-logs.react', compact('audits', 'models', 'events', 'users'));
    }

    /**
     * ✅ AMAN: Detail audit log dengan validasi organisasi
     */
    public function show($id)
    {
        $currentUser = auth()->user();

        $query = Audit::with('user')->where('id', $id);

        // ✅ Filter: non-superadmin hanya boleh buka audit milik organisasinya
        if ($currentUser->role !== 'superadmin' && !empty($currentUser->organization_guid)) {
            $query->whereHas('user', function ($q) use ($currentUser) {
                $q->where('organization_guid', $currentUser->organization_guid);
            });
        }

        $audit = $query->first();

        if (!$audit) {
            abort(403, 'Anda tidak memiliki akses ke audit log ini.');
        }

        return view('audit-logs.react-detail', compact('audit'));
    }
}