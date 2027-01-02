@extends('layout.react')
@section('title', 'Reagent Stock In History')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'stock-history',
    'direction' => 'in',
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout')],
    'groups' => $paginatedData->getCollection()->map(fn ($items, $date) => [
        'date' => $date,
        'items' => $items->map(fn ($item) => [
            'catalog' => $item->noCatalog,
            'name' => $item->reagen->nameReagen ?? 'Data Not Found',
            'batch' => $item->batch ?? '-',
            'quantity' => $item->quantity,
            'time' => $item->created_at?->format('H:i'),
            'url' => ($item->reagen_guid ?? $item->guid ?? null) ? route('data.view', ['guid' => $item->reagen_guid ?? $item->guid]) : null,
        ])->values(),
    ])->values(),
    'pagination' => ['from' => $paginatedData->firstItem(), 'to' => $paginatedData->lastItem(), 'total' => $paginatedData->total(), 'links' => $paginatedData->linkCollection()],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush