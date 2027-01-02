@extends('layout.react')
@section('title', 'MSDS Training Materials')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
$withMaterials = $reagens->filter(fn ($item) => $item->msds_documents_count > 0)->count();
$fileCount = $reagens->sum('msds_documents_count');
echo json_encode([
    'pageType' => 'msds-list', 'pageTitle' => 'MSDS Training Materials',
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout')],
    'stats' => ['reagents' => $reagens->total(), 'withMaterials' => $withMaterials, 'withoutMaterials' => max(0, $reagens->total() - $withMaterials), 'files' => $fileCount],
    'reagents' => $reagens->getCollection()->map(fn ($item) => [
        'guid' => $item->guid,
        'name' => $item->nameReagen,
        'catalog' => $item->noCatalog,
        'count' => $item->msds_documents_count,
        'latest' => $item->latestMsds ? ['title' => $item->latestMsds->title, 'size' => $item->latestMsds->formatted_size, 'type' => strtoupper($item->latestMsds->file_type), 'icon' => $item->latestMsds->file_icon] : null,
        'uploadUrl' => route('msds.create', $item),
        'manageUrl' => route('msds.manage', $item),
    ])->values(),
    'pagination' => ['from' => $reagens->firstItem(), 'to' => $reagens->lastItem(), 'total' => $reagens->total(), 'links' => $reagens->linkCollection()],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush