@extends('layout.react')
@section('title', 'Stock Opname Detail')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
$monthNumber = (int) $month;
$yearNumber = (int) $year;
echo json_encode([
    'pageType' => 'stock-opname-detail',
    'pageTitle' => 'Stock Opname Detail',
    'csrfToken' => csrf_token(),
    'userId' => auth()->id(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('stock.index'), 'generate' => route('stock.generatedSO'), 'update' => route('stock.update'), 'finalize' => route('stock.finalize')],
    'month' => $monthNumber,
    'year' => $yearNumber,
    'period' => \Carbon\Carbon::createFromDate($yearNumber, $monthNumber, 1)->format('F Y'),
    'complete' => (bool) ($stockOpname->status ?? 0),
    'reagents' => $reagens->map(fn ($item) => [
        'id' => $item->id,
        'catalog' => $item->noCatalog,
        'name' => $item->reagen->nameReagen ?? '-',
        'brand' => $item->reagen->merk ?? '-',
        'packSize' => $item->reagen->packSize ?? '-',
        'before' => $item->quantity_before ?? $item->quantity ?? 0,
        'in' => $item->quantity_in ?? 0,
        'out' => $item->quantity_out ?? 0,
        'actual' => $item->quantity_actual ?? 0,
        'current' => $item->stock_opname ? $item->quantity_actual : (($item->quantity_in + ($item->quantity_before ?? $item->quantity ?? 0)) - $item->quantity_out),
        'status' => $item->status,
        'counted' => (bool) $item->stock_opname,
        'expected' => (($item->quantity_before ?? $item->quantity ?? 0) + $item->quantity_in) - $item->quantity_out,
    ])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush