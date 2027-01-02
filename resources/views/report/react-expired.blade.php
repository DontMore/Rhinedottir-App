@extends('layout.react')
@section('title', 'Expired Reagent Report')

@php
    $navigation = (object) ['items' => []];
    $filterQuery = request()->query();
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'report-expired', 'pageTitle' => 'Expired Reagent Report', 'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('report.expired-reagen'), 'pdf' => route('report.expired-pdf', $filterQuery), 'excel' => route('report.expired-excel', $filterQuery)],
    'status' => request('expired_status', ''),
    'rows' => $reagents->map(fn ($item) => [
        'catalog' => $item->noCatalog,
        'name' => $item->reagen->nameReagen ?? 'Unknown',
        'batch' => $item->batch,
        'date' => $item->expiredDate ? \Carbon\Carbon::parse($item->expiredDate)->format('d/m/Y') : '—',
        'expired' => $item->expiredDate ? \Carbon\Carbon::parse($item->expiredDate)->isPast() : false,
        'remainingDays' => $item->expiredDate ? now()->diffInDays(\Carbon\Carbon::parse($item->expiredDate), false) : null,
    ])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush