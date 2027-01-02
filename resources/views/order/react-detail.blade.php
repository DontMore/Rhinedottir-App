@extends('layout.react')
@section('title', 'Order Detail')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'order-detail', 'pageTitle' => 'Order Detail', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('order.index'), 'update' => route('order.update', $order->guid)],
    'order' => ['catalog' => $order->noCatalog, 'name' => $order->nameReagen, 'brand' => $order->merk, 'packSize' => $order->packSize, 'quantity' => $order->quantity, 'status' => (int) $order->status, 'createdAt' => $order->created_at?->format('d M Y, H:i'), 'daysPassed' => $daysPassed],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush