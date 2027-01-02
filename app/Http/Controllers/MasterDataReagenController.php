<?php

namespace App\Http\Controllers;

use App\Models\MasterDataReagen;
use App\Models\Reagen;
use App\Models\ReagenGroup;
use App\Models\ReagenCategory;
use App\Models\StorageLocation;
use App\Models\Organization;
use App\Models\ReagenMsds;
use App\Models\MsdsDocument;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MasterDataReagenController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeManager();

        $user = auth()->user();
        $query = MasterDataReagen::query()->withCount('reagens');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('noCatalog', 'like', '%' . $search . '%')
                    ->orWhere('nameReagen', 'like', '%' . $search . '%')
                    ->orWhere('merk', 'like', '%' . $search . '%');
            });
        }

        $reagens = $query->orderBy('nameReagen')->paginate(20)->withQueryString();
        $groups = collect();
        $categories = collect();
        $storageLocations = collect();
        $organizations = collect();

        if ($user->role === 'superadmin') {
            $organizations = Organization::orderBy('name')->get(['guid', 'name']);
        }

        if (in_array($user->role, ['PIC', 'Admin'], true) && $user->organization_guid) {
            $groups = ReagenGroup::where('organization_guid', $user->organization_guid)->orderBy('name')->get();
            $categories = ReagenCategory::where('organization_guid', $user->organization_guid)->orderBy('name')->get();
            $storageLocations = StorageLocation::where('organization_guid', $user->organization_guid)->orderBy('code')->get();
        }

        return view('master-data-reagen.react', compact(
            'reagens', 'groups', 'categories', 'storageLocations', 'organizations'
        ));
    }

    public function store(Request $request)
    {
        $this->authorizeManager();

        $validated = $request->validate([
            'noCatalog' => ['required', 'string', 'max:255', 'unique:master_data_reagen,noCatalog'],
            'nameReagen' => ['required', 'string', 'max:255'],
            'merk' => ['nullable', 'string', 'max:255'],
            'packSize' => ['nullable', 'string', 'max:255'],
            'hazardOptions' => ['nullable', 'array'],
            'msds' => ['nullable', 'string', 'max:255'],
            'signal_word' => ['nullable', Rule::in(['Danger', 'Warning', 'None'])],
            'reagent_form' => ['nullable', Rule::in(['liquid', 'solid', 'crystal'])],
            'is_active' => ['nullable', 'boolean'],
            'adopt_to_my_organization' => ['nullable', 'boolean'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'buffer_stock' => ['nullable', 'numeric', 'min:0'],
            'group_guid' => ['nullable', 'uuid'],
            'category_guid' => ['nullable', 'uuid'],
            'storage_location_guid' => ['nullable', 'uuid'],
            'recommended_storage_location' => ['nullable', 'string', 'max:255'],
            'organization_guid' => ['nullable', 'uuid', 'exists:organizations,guid'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $master = MasterDataReagen::create([
                'noCatalog' => $validated['noCatalog'],
                'nameReagen' => $validated['nameReagen'],
                'merk' => $validated['merk'] ?? null,
                'packSize' => $validated['packSize'] ?? null,
                'hazardOptions' => isset($validated['hazardOptions'])
                    ? implode(',', $validated['hazardOptions'])
                    : null,
                'msds' => $validated['msds'] ?? null,
                'signal_word' => $validated['signal_word'] ?? null,
                'reagent_form' => $validated['reagent_form'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            if ($request->boolean('adopt_to_my_organization')
                && in_array(auth()->user()->role, ['PIC', 'Admin', 'superadmin'], true)) {
                $this->adoptMasterForOrganization($master, $validated);
            }
        });

        return redirect()->route('master-data-reagen.index')
            ->with('success', 'Master data reagen berhasil ditambahkan.');
    }

    public function adopt(Request $request, string $guid)
    {
        $this->authorizeOrganizationMember();

        $validated = $request->validate([
            'price' => ['required', 'numeric', 'min:0'],
            'buffer_stock' => ['required', 'numeric', 'min:0'],
            'group_guid' => ['nullable', 'uuid', 'exists:reagen_groups,guid'],
            'category_guid' => ['nullable', 'uuid', 'exists:reagen_categories,guid'],
            'storage_location_guid' => ['nullable', 'uuid', 'exists:storage_locations,guid'],
            'recommended_storage_location' => ['nullable', 'string', 'max:255'],
            'organization_guid' => ['nullable', 'uuid', 'exists:organizations,guid'],
        ]);

        $master = MasterDataReagen::findOrFail($guid);
        $this->adoptMasterForOrganization($master, $validated);

        return redirect()->route('management-stock.index')
            ->with('success', 'Reagen berhasil disalin ke organisasi Anda.');
    }

    private function adoptMasterForOrganization(MasterDataReagen $master, array $validated): Reagen
    {
        $user = auth()->user();
        $organizationGuid = $user->role === 'superadmin'
            ? ($validated['organization_guid'] ?? null)
            : $user->organization_guid;

        if (!$organizationGuid) {
            abort(422, 'Organisasi tujuan belum dipilih.');
        }

        $exists = Reagen::where('organization_guid', $organizationGuid)
            ->where(function ($query) use ($master) {
                $query->where('master_data_reagen_guid', $master->guid)
                    ->orWhere('noCatalog', $master->noCatalog);
            })
            ->exists();

        if ($exists) {
            abort(422, 'Reagen master ini sudah ada di organisasi Anda.');
        }

        $hazards = $master->hazardOptions
            ? array_filter(array_map('trim', explode(',', $master->hazardOptions)))
            : [];

        $sourceReagens = Reagen::where('master_data_reagen_guid', $master->guid)->get(['guid']);

        $reagen = Reagen::create([
            'master_data_reagen_guid' => $master->guid,
            'noCatalog' => $master->noCatalog,
            'nameReagen' => $master->nameReagen,
            'merk' => $master->merk,
            'packSize' => $master->packSize,
            'hazardOptions' => $master->hazardOptions,
            'msds' => $master->msds,
            'signal_word' => $master->signal_word,
            'reagent_form' => $master->reagent_form,
            'is_active' => $master->is_active,
            'organization_guid' => $organizationGuid,
            'price' => $validated['price'] ?? 0,
            'buffer_stock' => $validated['buffer_stock'] ?? 0,
            'group_guid' => $validated['group_guid'] ?? null,
            'category_guid' => $validated['category_guid'] ?? null,
            'storage_location_guid' => $validated['storage_location_guid'] ?? null,
            'recommended_storage_location' => $validated['recommended_storage_location']
                ?? Reagen::getRecommendedStorage($hazards, $organizationGuid),
        ]);

        $this->copyMsdsDocuments($sourceReagens, $reagen, $organizationGuid, $user);

        return $reagen;
    }

    private function copyMsdsDocuments($sourceReagens, Reagen $targetReagen, string $organizationGuid, $user): void
    {
        foreach ($sourceReagens as $sourceReagen) {
            if ($sourceReagen->guid === $targetReagen->guid) {
                continue;
            }

            $documents = ReagenMsds::where('reagen_guid', $sourceReagen->guid)->get();
            foreach ($documents as $document) {
                $copiedPath = $this->copyStoredFile($document->file_path, $targetReagen->guid);

                ReagenMsds::create([
                    'reagen_guid' => $targetReagen->guid,
                    'file_name' => $document->file_name,
                    'file_path' => $copiedPath ?? $document->file_path,
                    'version' => $document->version,
                    'revision_date' => $document->revision_date,
                    'notes' => $document->notes,
                    'is_latest' => $document->is_latest,
                    'organization_guid' => $organizationGuid,
                    'uploaded_by' => $user->id,
                    'review_status' => $document->review_status,
                    'review_note' => $document->review_note,
                    'reviewed_at' => $document->reviewed_at,
                    'reviewed_by' => $document->reviewed_by,
                ]);
            }

            $legacyDocuments = MsdsDocument::where('reagen_guid', $sourceReagen->guid)->get();
            foreach ($legacyDocuments as $document) {
                $copiedPath = $this->copyStoredFile($document->file_path, $targetReagen->guid);

                MsdsDocument::create([
                    'reagen_guid' => $targetReagen->guid,
                    'file_path' => $copiedPath ?? $document->file_path,
                    'file_name' => $document->file_name,
                    'file_size' => $document->file_size,
                    'file_type' => $document->file_type,
                    'title' => $document->title,
                    'trainers' => $document->trainers,
                    'uploaded_by' => $user->id,
                ]);
            }

            if ($documents->isNotEmpty() || $legacyDocuments->isNotEmpty()) {
                break;
            }
        }

        $copiedCount = ReagenMsds::where('reagen_guid', $targetReagen->guid)->count()
            + MsdsDocument::where('reagen_guid', $targetReagen->guid)->count();

        if ($copiedCount === 0) {
            $this->copyLegacyMasterMsds($targetReagen, $organizationGuid, $user);
        }
    }

    private function copyStoredFile(?string $filePath, string $targetReagenGuid): ?string
    {
        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            return null;
        }

        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $baseName = pathinfo($filePath, PATHINFO_BASENAME);
        $targetPath = 'reagen_msds/' . $targetReagenGuid . '/copied_' . time() . '_' . $baseName;

        if (Storage::disk('public')->copy($filePath, $targetPath)) {
            return $targetPath;
        }

        return null;
    }

    private function copyLegacyMasterMsds(Reagen $targetReagen, string $organizationGuid, $user): void
    {
        if (!$targetReagen->msds) {
            return;
        }

        ReagenMsds::create([
            'reagen_guid' => $targetReagen->guid,
            'file_name' => basename(parse_url($targetReagen->msds, PHP_URL_PATH) ?: 'msds'),
            'file_path' => $targetReagen->msds,
            'is_latest' => true,
            'organization_guid' => $organizationGuid,
            'uploaded_by' => $user->id,
        ]);
    }

    private function authorizeManager(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['superadmin', 'Admin', 'PIC'], true), 403);
    }

    private function authorizeOrganizationMember(): void
    {
        abort_unless(
            in_array(auth()->user()?->role, ['Admin', 'PIC', 'superadmin'], true)
            && (
                auth()->user()?->role === 'superadmin'
                || auth()->user()?->organization_guid
            ),
            403
        );
    }
}
