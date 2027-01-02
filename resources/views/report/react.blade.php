@extends('layout.react')
@section('title', 'Report Management')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'report-index',
    'pageTitle' => 'Reports',
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout')],
    'reports' => [
        ['title' => 'Logbook Report', 'description' => 'Review reagent usage activity and analyst accountability.', 'url' => route('reportDetail'), 'icon' => 'logbook', 'tone' => 'blue'],
        ['title' => 'Historical Report', 'description' => 'Analyze historical reagent receipts and usage.', 'url' => route('report.historical'), 'icon' => 'history', 'tone' => 'green'],
        ['title' => 'Reagent List', 'description' => 'Catalog, brand, pack size, and current inventory.', 'url' => route('report.reagen-list'), 'icon' => 'stock', 'tone' => 'cyan'],
        ['title' => 'Monthly Stock Report', 'description' => 'Compare reagent-in, reagent-out, and actual stock by month.', 'url' => route('report.reagen-monthly'), 'icon' => 'reports', 'tone' => 'indigo'],
        ['title' => 'Expired Reagents', 'description' => 'Find expired inventory batches and their remaining quantities.', 'url' => route('report.expired-reagen'), 'icon' => 'document', 'tone' => 'red'],
        ['title' => 'Annual Reagent Usage', 'description' => 'Review annual usage with signal words and hazard categories.', 'url' => route('report.reagen-annual-usage'), 'icon' => 'dashboard', 'tone' => 'amber'],
        ['title' => 'Stock Opname Report', 'description' => 'Inspect monthly reconciliation and stock adjustments.', 'url' => route('report.stock-opname'), 'icon' => 'opname', 'tone' => 'slate'],
    ],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush