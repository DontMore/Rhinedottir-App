@extends('layout.react')
@section('title', 'Master Data Reagen')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'master-data', 'pageTitle' => 'Master Data Reagen', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'role' => auth()->user()->role, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('master-data-reagen.index'), 'addReagent' => route('management-stock.add-reagen')],
    'search' => request('search', ''),
    'role' => auth()->user()->role,
    'masters' => $reagens->getCollection()->map(fn ($master) => [
        'guid' => $master->guid,
        'catalog' => $master->noCatalog,
        'name' => $master->nameReagen,
        'brand' => $master->merk,
        'packSize' => $master->packSize,
        'adoptions' => $master->reagens_count,
        'adoptUrl' => route('master-data-reagen.adopt', $master->guid),
    ])->values(),
    'groups' => $groups->map(fn ($item) => ['guid' => $item->guid, 'name' => $item->name])->values(),
    'categories' => $categories->map(fn ($item) => ['guid' => $item->guid, 'name' => $item->name])->values(),
    'storageLocations' => $storageLocations->map(fn ($item) => ['guid' => $item->guid, 'label' => $item->code . ' - ' . $item->name])->values(),
    'organizations' => $organizations->map(fn ($item) => ['guid' => $item->guid, 'name' => $item->name])->values(),
    'pagination' => ['from' => $reagens->firstItem(), 'to' => $reagens->lastItem(), 'total' => $reagens->total(), 'links' => $reagens->linkCollection()],
    'errors' => $errors->getMessages(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush