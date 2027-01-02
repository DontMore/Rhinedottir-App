@extends('layout.react')
@section('title', 'Historical Report')

@php
    $navigation = (object) ['items' => []];
    $exportQuery = request()->query();
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'report-historical', 'pageTitle' => 'Historical Report', 'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('report.historical'), 'pdf' => route('report.historical-pdf', $exportQuery), 'excel' => route('report.historical-excel', $exportQuery)],
    'filters' => ['startDate' => request('start_date', now()->subDays(30)->format('Y-m-d')), 'endDate' => request('end_date', now()->format('Y-m-d')), 'reagent' => request('reagen', '')],
    'reagents' => $reagens->map(fn ($item) => ['guid' => $item->guid, 'name' => $item->nameReagen])->values(),
    'summary' => $summary,
    'rows' => $histories->map(fn ($item) => [
        'date' => isset($item->created_at) ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') : '—',
        'type' => $item->transaction_type,
        'name' => $item->reagen->nameReagen ?? '—',
        'quantity' => $item->quantity ?? 0,
        'user' => $item->user_name ?? '—',
        'description' => $item->description,
    ])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush