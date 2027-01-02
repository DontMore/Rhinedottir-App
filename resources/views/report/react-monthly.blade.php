@extends('layout.react')
@section('title', 'Monthly Reagent Report')

@php
    $navigation = (object) ['items' => []];
    $exportQuery = ['year' => $year];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'report-monthly', 'pageTitle' => 'Monthly Reagent Report', 'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('report.reagen-monthly'), 'pdf' => route('report.reagen-monthly-pdf', $exportQuery), 'excel' => route('report.reagen-monthly-excel', $exportQuery)],
    'year' => (int) $year,
    'years' => range(date('Y') - 2, date('Y') + 1),
    'rows' => $data->map(fn ($row) => [
        'catalog' => $row['reagen']->noCatalog,
        'name' => $row['reagen']->nameReagen,
        'months' => array_values($row['months']),
    ])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush