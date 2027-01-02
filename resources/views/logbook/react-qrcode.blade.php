@extends('layout.react')
@section('title', 'Record Reagent Usage')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'logbook-qrcode', 'pageTitle' => 'Record Usage', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'submit' => route('take.process'), 'back' => url()->previous()],
    'stock' => ['catalog' => $reagenIn->noCatalog, 'name' => $reagenIn->reagen->nameReagen ?? 'Unknown', 'brand' => $reagenIn->reagen->merk ?? 'Unknown', 'quantity' => $reagenIn->stockReagen->quantity ?? 0, 'batch' => $reagenIn->batch, 'expiredDate' => $reagenIn->expiredDate],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush