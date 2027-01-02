@extends('layout.react')
@section('title', 'New Order')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'order-form', 'mode' => 'new', 'pageTitle' => 'New Order Form', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'submit' => route('orders.store'), 'cancel' => route('order.index'), 'index' => route('order.index'), 'new' => route('order.new'), 'existing' => route('order.eksisting')],
    'values' => ['noCatalog' => old('noCatalog', request('catalog', '')), 'name' => old('nameReagen', ''), 'brand' => old('merk', ''), 'packSize' => old('packSize', ''), 'quantity' => old('quantity', '')],
    'errors' => $errors->getMessages(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush