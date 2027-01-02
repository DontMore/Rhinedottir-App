@extends('layout.react')
@section('title', 'Reagent List Report')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'report-reagen-list', 'pageTitle' => 'Reagent List Report', 'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'excel' => route('report.reagen-list.export')],
    'rows' => $reagens->map(fn ($item, $index) => ['number' => $index + 1, 'catalog' => $item->noCatalog, 'name' => $item->nameReagen, 'brand' => $item->merk, 'packSize' => $item->packSize, 'stock' => $item->total_quantity ?? 0])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush