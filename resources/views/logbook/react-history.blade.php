@extends('layout.react')
@section('title', 'Reagent Log History')

@php
    $navigation = (object) ['items' => []];
    $canDeleteHistory = auth()->check() && in_array(auth()->user()->role, ['superadmin', 'Admin'], true);
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'logbook-history', 'pageTitle' => 'Reagent History', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'back' => url()->previous(), 'msds' => $reagen->msds ? route('management-stock.msds', ['guid' => $reagen->guid]) : null],
    'canDelete' => $canDeleteHistory,
    'reagent' => ['guid' => $reagen->guid, 'catalog' => $reagen->noCatalog, 'name' => $reagen->nameReagen, 'brand' => $reagen->merk, 'stock' => $reagen->stockReagen?->quantity ?? 0, 'hazards' => array_values(array_filter(array_map('trim', explode(',', $reagen->hazardOptions ?? ''))))],
    'hazardImages' => ['Toxic' => asset('images/toxic.png'), 'Corrosive' => asset('images/corrosive.png'), 'Explosive' => asset('images/explosive.png'), 'Carcinogen' => asset('images/carcinogen.png'), 'Environment' => asset('images/Environmental-Hazard.png'), 'Flammable' => asset('images/flammable.png'), 'Irritant' => asset('images/irritant.png'), 'Oxidising' => asset('images/oxidising.png')],
    'batches' => $reagen->reagenIn->map(fn ($item) => ['batch' => $item->batch, 'expiry' => $item->expiredDate ? \Carbon\Carbon::parse($item->expiredDate)->format('d M Y') : null])->values(),
    'history' => $logbookReagens->getCollection()->map(fn ($item) => ['guid' => $item->guid, 'date' => $item->created_at?->format('d M Y'), 'quantity' => $item->quantity_taken, 'user' => $item->user?->name ?? 'System', 'note' => $item->note, 'deleteUrl' => route('logbook-history.delete', $item->guid)])->values(),
    'pagination' => ['from' => $logbookReagens->firstItem(), 'to' => $logbookReagens->lastItem(), 'total' => $logbookReagens->total(), 'links' => $logbookReagens->linkCollection()],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush