@extends('layout.react')
@section('title', 'Annual Reagent Usage Report')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'report-annual', 'pageTitle' => 'Annual Reagent Usage Report', 'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('report.reagen-annual-usage')],
    'filters' => ['year' => $year, 'signalWord' => $selectedSignalWord, 'sortBy' => $sortBy, 'direction' => $direction],
    'years' => range(date('Y') - 2, date('Y') + 1),
    'rows' => $report->map(fn ($item) => [
        'guid' => $item['reagen']->guid,
        'catalog' => $item['reagen']->noCatalog,
        'name' => $item['reagen']->nameReagen,
        'brand' => $item['reagen']->merk,
        'signalWord' => $item['signal_word'],
        'hazards' => $item['hazards'],
        'msdsUrl' => $item['reagen']->msds ? route('management-stock.msds', ['guid' => $item['reagen']->guid]) : null,
        'usage' => $item['usage_total'],
    ])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush