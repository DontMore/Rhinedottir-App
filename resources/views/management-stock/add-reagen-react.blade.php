@extends('layout.react')
@section('title', 'Add New Reagent')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'reagent-form',
    'pageTitle' => 'Add Reagent',
    'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['submit' => route('management-stock.add-reagen.store'), 'cancel' => route('management-stock.index'), 'logout' => route('logout')],
    'mode' => 'create',
    'values' => [
        'noCatalog' => old('noCatalog', ''),
        'nameReagen' => old('nameReagen', ''),
        'merk' => old('merk', ''),
        'packSize' => old('packSize', ''),
        'groupGuid' => old('group_guid', ''),
        'categoryGuid' => old('category_guid', ''),
        'reagentForm' => old('reagent_form', ''),
        'signalWord' => old('signal_word', ''),
        'storageGuid' => old('storage_location_guid', ''),
        'price' => old('price', ''),
        'bufferStock' => old('buffer_stock', 5),
        'reviewAction' => old('review_action', ''),
        'reviewNote' => old('review_no_update_note', ''),
    ],
    'hazardOptions' => old('hazardOptions', []),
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
    'errors' => $errors->getMessages(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush