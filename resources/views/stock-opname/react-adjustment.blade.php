@extends('layout.react')
@section('title', 'Stock Adjustment')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'stock-adjustment', 'pageTitle' => 'Stock Adjustment', 'csrfToken' => csrf_token(), 'userId' => auth()->id(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('stock.index'), 'preview' => route('stock.stock-adjustment.preview'), 'process' => route('stock.stock-adjustment.process'), 'summary' => route('stock.history-summary')],
    'reagents' => $reagens->map(fn ($item) => ['guid' => $item->guid, 'catalog' => $item->noCatalog, 'name' => $item->nameReagen, 'stock' => $item->stockReagen->quantity ?? 0])->values(),
    'users' => $allUsers->map(fn ($item) => ['guid' => $item->guid, 'id' => $item->id, 'name' => $item->name, 'username' => $item->username])->values(),
    'old' => ['month' => old('month', date('n')), 'year' => old('year', date('Y')), 'count' => old('count', 20), 'reagent' => old('reagen_guid', ''), 'excludedDates' => old('excluded_dates', ''), 'excludedUsers' => old('excluded_users', [])],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush