@extends('layout.react')
@section('title', 'Admin Reagent Usage')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'logbook-take', 'mode' => 'admin', 'pageTitle' => 'Admin Usage Record', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => route('settings.index')],
    'urls' => ['logout' => route('logout'), 'back' => url()->previous(), 'submit' => url('/take-process-admin'), 'admin' => null],
    'reagent' => ['guid' => $reagen->guid, 'catalog' => $reagen->noCatalog, 'name' => $reagen->nameReagen, 'brand' => $reagen->merk, 'stock' => $reagen->stockReagen?->quantity ?? 0],
    'batches' => $reagen->reagenIn->map(fn ($item) => ['batch' => $item->batch, 'expiry' => $item->expiredDate ? \Carbon\Carbon::parse($item->expiredDate)->format('d M Y') : null])->values(),
    'analysts' => collect($analisList)->map(fn ($name, $id) => ['id' => $id, 'name' => $name])->values(),
    'old' => ['date' => old('date', now()->format('Y-m-d')), 'batch' => old('batch', ''), 'quantity' => old('quantity_taken', ''), 'analyst' => old('analis', ''), 'note' => old('note', '')],
    'errors' => $errors->getMessages(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush