@extends('layout.react')
@section('title', 'Add Stock Reagent')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'stock-add',
    'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'reagent' => ['catalog' => $reagen->noCatalog ?? '', 'name' => $reagen->nameReagen ?? '', 'brand' => $reagen->merk ?? ''],
    'urls' => ['submit' => route('reagen.addstockreagen'), 'cancel' => route('management-stock.index'), 'logout' => route('logout')],
    'old' => ['batch' => old('batch', ''), 'quantity' => old('quantity', ''), 'expiredDate' => old('expiredDate', ''), 'note' => old('note', '')],
    'errors' => $errors->getMessages(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush