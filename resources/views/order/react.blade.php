@extends('layout.react')
@section('title', 'Order Management')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'order-list',
    'pageTitle' => 'Order Management',
    'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('order.index'), 'new' => route('order.new'), 'existing' => route('order.eksisting')],
    'recommendations' => $recommendations->map(fn ($item) => [
        'catalog' => $item->noCatalog,
        'name' => $item->nameReagen,
        'brand' => $item->merk,
        'packSize' => $item->packSize,
        'stock' => $item->stockReagen->quantity ?? 0,
        'buffer' => $item->buffer_stock ?? 0,
        'reason' => $item->recommendation_reason,
        'url' => route('order.eksisting', ['catalog' => $item->noCatalog]),
    ])->values(),
    'orders' => $orders->map(fn ($order) => [
        'guid' => $order->guid,
        'catalog' => $order->noCatalog,
        'name' => $order->nameReagen,
        'quantity' => $order->quantity,
        'status' => (int) $order->status,
        'date' => $order->created_at?->format('d M Y'),
        'viewUrl' => route('order.view', $order->guid),
        'deleteUrl' => route('order.delete', $order->guid),
    ])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush