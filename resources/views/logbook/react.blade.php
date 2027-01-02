@extends('layout.react')
@section('title', 'Reagent Logbook')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'logbook-list',
    'pageTitle' => 'Reagent Logbook',
    'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('logbook.index')],
    'keyword' => request('keyword', ''),
    'reagents' => $reagens->getCollection()->map(fn ($reagen, $index) => [
        'number' => $reagens->firstItem() + $index,
        'guid' => $reagen->guid,
        'catalog' => $reagen->noCatalog,
        'name' => $reagen->nameReagen,
        'brand' => $reagen->merk,
        'quantity' => $reagen->stockReagen->quantity ?? 0,
        'hasMsds' => (bool) $reagen->msds,
        'historyUrl' => route('data.history', ['guid' => $reagen->guid]),
        'msdsUrl' => route('management-stock.msds', ['guid' => $reagen->guid]),
        'takeUrl' => route('data.take', ['guid' => $reagen->guid]),
    ])->values(),
    'pagination' => ['from' => $reagens->firstItem(), 'to' => $reagens->lastItem(), 'total' => $reagens->total(), 'links' => $reagens->linkCollection()],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush