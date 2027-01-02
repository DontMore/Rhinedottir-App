@extends('layout.react')
@section('title', 'Logbook Report')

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
    'pageType' => 'report-logbook', 'pageTitle' => 'Logbook Report', 'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('reportDetail'), 'pdf' => route('report.logbook-pdf', $filterQuery), 'excel' => route('report.logbook-excel', $filterQuery)],
    'filters' => ['startDate' => request('start_date', now()->subDays(30)->format('Y-m-d')), 'endDate' => request('end_date', now()->format('Y-m-d')), 'reagent' => request('reagen', '')],
    'reagents' => $reagens->map(fn ($item) => ['guid' => $item->guid, 'catalog' => $item->noCatalog, 'name' => $item->nameReagen])->values(),
    'rows' => $logbooks->map(fn ($item) => ['date' => $item->created_at?->format('d M Y, H:i'), 'name' => $item->reagen?->nameReagen ?? 'Unknown', 'quantity' => $item->quantity_taken ?? 0, 'user' => $item->user?->name ?? 'System', 'note' => $item->notes ?? $item->note])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush