@extends('layout.react')
@section('title', 'Storage Locations')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'storage-list', 'pageTitle' => 'Storage Locations', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'store' => route('storage.store'), 'index' => route('storage.index')],
    'hazardOptions' => $hazardOptions,
    'locations' => $locations->getCollection()->map(fn ($item) => [
        'guid' => $item->guid,
        'code' => $item->code,
        'name' => $item->name,
        'stateType' => $item->state_type,
        'hazards' => $item->allowed_hazards ?? [],
        'capacity' => $item->capacity,
        'usage' => $item->reagen_in_count,
        'description' => $item->description,
        'updateUrl' => route('storage.update', $item->guid),
        'deleteUrl' => route('storage.delete', $item->guid),
    ])->values(),
    'stats' => ['solid' => $locations->where('state_type', 'solid')->count(), 'liquid' => $locations->where('state_type', 'liquid')->count(), 'used' => $locations->sum('reagen_in_count'), 'capacity' => $locations->sum('capacity')],
    'pagination' => ['from' => $locations->firstItem(), 'to' => $locations->lastItem(), 'total' => $locations->total(), 'links' => $locations->linkCollection()],
    'errors' => $errors->getMessages(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush