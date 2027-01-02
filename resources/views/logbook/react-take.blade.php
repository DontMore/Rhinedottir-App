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
    'pageType' => 'logbook-take', 'mode' => 'user', 'pageTitle' => 'Record Usage', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'back' => url()->previous(), 'submit' => route('take.process'), 'admin' => auth()->user()->can('admin') ? route('take-admin', ['guid' => $reagen->guid]) : null],
    'reagent' => ['guid' => $reagen->guid, 'catalog' => $reagen->noCatalog, 'name' => $reagen->nameReagen, 'brand' => $reagen->merk, 'stock' => $reagen->stockReagen?->quantity ?? 0],
    'batches' => $reagen->reagenIn->map(fn ($item) => ['batch' => $item->batch, 'expiry' => $item->expiredDate ? \Carbon\Carbon::parse($item->expiredDate)->format('d M Y') : null])->values(),
    'old' => ['batch' => old('batch', ''), 'quantity' => old('quantity_taken', ''), 'note' => old('note', '')],
    'errors' => $errors->getMessages(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush