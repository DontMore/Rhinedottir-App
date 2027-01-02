@extends('layout.react')
@section('title', 'Manage MSDS Training Materials')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'msds-manage', 'pageTitle' => 'Manage MSDS Materials', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('msds.index'), 'upload' => route('msds.create', $reagen)],
    'reagent' => ['guid' => $reagen->guid, 'name' => $reagen->nameReagen, 'catalog' => $reagen->noCatalog],
    'documents' => $documents->map(fn ($doc) => [
        'id' => $doc->id,
        'title' => $doc->title,
        'size' => $doc->formatted_size,
        'type' => strtoupper($doc->file_type),
        'icon' => $doc->file_icon,
        'trainers' => $doc->trainers ?? [],
        'createdAt' => $doc->created_at?->diffForHumans(),
        'viewUrl' => route('msds.show', $doc),
        'deleteUrl' => route('msds.destroy', $doc),
    ])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush