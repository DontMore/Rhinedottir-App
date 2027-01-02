@extends('layout.react')
@section('title', 'Dashboard')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'dashboard',
    'pageTitle' => 'Dashboard',
    'navigation' => $navigation->items,
    'user' => ['name' => $user->name, 'email' => $user->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => $user->can('admin') ? route('settings.index') : null],
    'urls' => [
        'logout' => route('logout'),
        'reagentList' => url('/reagent-list'),
        'inflow' => url('/chart-data'),
        'outflow' => url('/logbook-chart-data'),
        'deviation' => url('/deviation-chart-data'),
        'expiry' => url('/batch-expiry-data'),
        'orders' => route('order.index'),
        'expired' => route('reagen.expired'),
    ],
    'stats' => [
        ['title' => 'Total Reagent', 'value' => $totalQuantity ?? 0, 'sub' => 'Current stock', 'tone' => 'green'],
        ['title' => 'Reagent In', 'value' => $totalQuantityIn ?? 0, 'sub' => 'This month', 'tone' => 'blue'],
        ['title' => 'Reagent Taken', 'value' => $totalQuantityOut ?? 0, 'sub' => 'This month', 'tone' => 'amber'],
        ['title' => 'Reagent Variants', 'value' => $totalReagen ?? 0, 'sub' => 'Unique types', 'tone' => 'cyan'],
    ],
    'zeroStock' => $zeroStockReagen->map(fn ($item) => ['name' => $item->reagen->nameReagen, 'catalog' => $item->noCatalog, 'quantity' => $item->quantity])->values(),
    'orders' => $reagenOrder->map(fn ($item) => ['name' => $item->nameReagen, 'catalog' => $item->noCatalog, 'quantity' => $item->quantity])->values(),
    'expiring' => $reagenED->map(fn ($item) => ['name' => $item->reagen?->nameReagen ?? 'Unknown', 'catalog' => $item->noCatalog, 'date' => $item->expiredDate ? \Carbon\Carbon::parse($item->expiredDate)->format('d M Y') : '—'])->values(),
    'monthlyUsage' => $monthlyActualUsage ?? [],
    'monthLabels' => $monthLabels ?? [],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush