@extends('layout.react')
@section('title', 'Stock Opname List')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'stock-opname-list',
    'pageTitle' => 'Stock Opname',
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('stock.index')],
    'filters' => ['month' => request('month', ''), 'year' => request('year', '')],
    'months' => collect(range(1, 12))->map(fn ($month) => ['value' => $month, 'label' => \Carbon\Carbon::create()->month($month)->format('F')]),
    'years' => range(date('Y'), date('Y') - 5),
    'periods' => $data->getCollection()->map(fn ($item) => [
        'month' => $item->month,
        'monthName' => $item->month_name,
        'year' => $item->year,
        'complete' => (bool) $item->status,
        'url' => route('stock.detail', ['month' => $item->month, 'year' => $item->year]),
    ])->values(),
    'pagination' => ['from' => $data->firstItem(), 'to' => $data->lastItem(), 'total' => $data->total(), 'links' => $data->linkCollection()],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush