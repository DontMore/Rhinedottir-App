@extends('layout.react')
@section('title', 'Reagent Details')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
$latestMsdsDoc = $reagenMsdsDocuments->where('is_latest', true)->first();
echo json_encode([
    'pageType' => 'reagent-detail',
    'pageTitle' => 'Reagent Details',
    'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'back' => url()->previous(), 'edit' => route('data.edit', $data->guid), 'toggle' => route('reagen.toggle-status', $data->guid), 'addStock' => route('reagen.addstock', $data->guid)],
    'reagent' => [
        'guid' => $data->guid,
        'active' => (bool) $data->is_active,
        'catalog' => $data->noCatalog,
        'name' => $data->nameReagen,
        'brand' => $data->merk,
        'packSize' => $data->packSize,
        'buffer' => $data->buffer_stock,
        'group' => $data->group->name ?? null,
        'category' => $data->category->name ?? null,
        'price' => $data->price,
        'storage' => $data->storageLocation ? $data->storageLocation->code . ' - ' . $data->storageLocation->name : null,
        'recommendedStorage' => $data->recommended_storage_location,
        'signalWord' => $data->signal_word,
        'hazards' => array_values($hazardOptions),
        'quantity' => $data->stockReagen->quantity ?? 0,
    ],
    'hazardImages' => ['Toxic' => asset('images/toxic.png'), 'Corrosive' => asset('images/corrosive.png'), 'Explosive' => asset('images/explosive.png'), 'Carcinogen' => asset('images/carcinogen.png'), 'Environment' => asset('images/Environmental-Hazard.png'), 'Flammable' => asset('images/flammable.png'), 'Irritant' => asset('images/irritant.png'), 'Oxidising' => asset('images/oxidising.png')],
    'latestReview' => $latestMsdsDoc ? ['needsReview' => $latestMsdsDoc->needsReview(), 'version' => $latestMsdsDoc->version, 'revisionDate' => $latestMsdsDoc->revision_date?->format('d M Y')] : null,
    'documents' => $reagenMsdsDocuments->map(fn ($doc) => [
        'id' => $doc->id,
        'name' => $doc->file_name,
        'version' => $doc->version,
        'revisionDate' => $doc->revision_date?->format('d M Y'),
        'latest' => (bool) $doc->is_latest,
        'needsReview' => $doc->needsReview(),
        'yearsSinceRevision' => $doc->getYearsSinceRevision(),
        'reviewStatus' => $doc->review_status,
        'reviewedAt' => $doc->reviewed_at?->format('d M Y'),
        'reviewNote' => $doc->review_note,
        'viewUrl' => route('reagen.msds.document.view', $doc->id),
    ])->values(),
    'batches' => $reagenInPaginated->getCollection()->map(fn ($item) => [
        'guid' => $item->guid,
        'date' => $item->created_at?->format('d M Y'),
        'batch' => $item->batch,
        'quantity' => $item->quantity,
        'expiredDate' => $item->expiredDate ? \Carbon\Carbon::parse($item->expiredDate)->format('d M Y') : null,
        'expired' => $item->expiredDate ? \Carbon\Carbon::parse($item->expiredDate)->isPast() : false,
        'daysUntilExpired' => $item->expiredDate ? \Carbon\Carbon::parse($item->expiredDate)->diffInDays(now(), false) : null,
        'coaUrl' => $item->coa ? route('management-stock.coa', $item->guid) : null,
        'labelUrl' => route('management-stock.print-label', $item->guid),
        'deleteUrl' => route('management-stock.delete-stock', $item->guid),
    ])->values(),
    'pagination' => ['from' => $reagenInPaginated->firstItem(), 'to' => $reagenInPaginated->lastItem(), 'total' => $reagenInPaginated->total(), 'links' => $reagenInPaginated->linkCollection()],
    'monthlyHistory' => $data->stockHistories->map(fn ($history) => ['month' => $history->month, 'year' => $history->year, 'in' => $history->quantity_in, 'out' => $history->quantity_out, 'remaining' => $history->quantity])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush