@extends('layout.react')
@section('title', 'Edit Reagent')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
$latestMsdsForReview = $reagenMsdsDocuments->where('is_latest', true)->first();
echo json_encode([
    'pageType' => 'reagent-form',
    'pageTitle' => 'Edit Reagent',
    'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['submit' => route('data.update', $data->guid), 'cancel' => url()->previous(), 'logout' => route('logout')],
    'mode' => 'edit',
    'method' => 'PUT',
    'values' => [
        'noCatalog' => old('noCatalog', $data->noCatalog),
        'nameReagen' => old('nameReagen', $data->nameReagen),
        'merk' => old('merk', $data->merk),
        'packSize' => old('packSize', $data->packSize),
        'groupGuid' => old('group_guid', $data->group_guid),
        'categoryGuid' => old('category_guid', $data->category_guid),
        'reagentForm' => old('reagent_form', $data->reagent_form),
        'signalWord' => old('signal_word', $data->signal_word),
        'storageGuid' => old('storage_location_guid', $data->storage_location_guid),
        'price' => old('price', $data->price),
        'bufferStock' => old('buffer_stock', $data->buffer_stock),
        'reviewAction' => old('review_action', ''),
        'reviewNote' => old('review_no_update_note', ''),
    ],
    'hazardOptions' => old('hazardOptions', $hazardOptions),
    'groups' => $groups->map(fn ($item) => ['guid' => $item->guid, 'name' => $item->name])->values(),
    'categories' => $categories->map(fn ($item) => ['guid' => $item->guid, 'name' => $item->name])->values(),
    'storageLocations' => $storageLocations->map(fn ($item) => ['guid' => $item->guid, 'label' => $item->code . ' - ' . $item->name . ' (' . $item->state_type . ')'])->values(),
    'hazards' => [
        ['name' => 'Toxic', 'image' => asset('images/toxic.png')],
        ['name' => 'Corrosive', 'image' => asset('images/corrosive.png')],
        ['name' => 'Explosive', 'image' => asset('images/explosive.png')],
        ['name' => 'Carcinogen', 'image' => asset('images/carcinogen.png')],
        ['name' => 'Environment', 'image' => asset('images/Environmental-Hazard.png')],
        ['name' => 'Flammable', 'image' => asset('images/flammable.png')],
        ['name' => 'Irritant', 'image' => asset('images/irritant.png')],
        ['name' => 'Oxidising', 'image' => asset('images/oxidising.png')],
    ],
    'documents' => $reagenMsdsDocuments->map(fn ($doc) => [
        'id' => $doc->id,
        'name' => $doc->file_name,
        'version' => $doc->version,
        'revisionDate' => $doc->revision_date?->format('d M Y'),
        'notes' => $doc->notes,
        'latest' => (bool) $doc->is_latest,
        'viewUrl' => route('reagen.msds.document.view', $doc->id),
        'deleteUrl' => route('reagen.msds.document.delete', $doc->id),
    ])->values(),
    'review' => $latestMsdsForReview ? [
        'needsReview' => $latestMsdsForReview->needsReview(),
        'version' => $latestMsdsForReview->version,
        'revisionDate' => $latestMsdsForReview->revision_date?->format('d M Y'),
        'years' => $latestMsdsForReview->getYearsSinceRevision(),
        'status' => $latestMsdsForReview->review_status,
        'reviewedAt' => $latestMsdsForReview->reviewed_at?->format('d M Y'),
        'note' => $latestMsdsForReview->review_note,
    ] : null,
    'errors' => $errors->getMessages(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush