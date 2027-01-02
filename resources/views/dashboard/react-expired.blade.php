@extends('layout.react')
@section('title', 'Expired Reagents')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'dashboard-expired', 'pageTitle' => 'Expired Reagents', 'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('reagen.expired')],
    'search' => request('search', ''),
    'rows' => $reagenExpired->getCollection()->map(fn ($item, $index) => [
        'number' => $reagenExpired->firstItem() + $index,
        'catalog' => $item->noCatalog,
        'name' => $item->reagen?->nameReagen ?? 'Unknown',
        'brand' => $item->reagen?->merk ?? 'Unknown',
        'quantity' => $item->quantity,
        'date' => $item->expiredDate ? \Carbon\Carbon::parse($item->expiredDate)->format('d M Y') : '—',
        'status' => $item->status,
        'statusColor' => $item->status_color,
        'days' => $item->days_until_expired,
    ])->values(),
    'pagination' => ['from' => $reagenExpired->firstItem(), 'to' => $reagenExpired->lastItem(), 'total' => $reagenExpired->total(), 'links' => $reagenExpired->linkCollection()],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush