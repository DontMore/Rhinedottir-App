@extends('layout.react')
@section('title', 'Organizations')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'organization-list', 'pageTitle' => 'Organizations', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => route('settings.index')],
    'urls' => ['logout' => route('logout'), 'create' => route('organization.create')],
    'organizations' => $organizations->map(fn ($item) => ['guid' => $item->guid, 'name' => $item->name, 'note' => $item->note, 'createdAt' => $item->created_at?->format('d M Y'), 'viewUrl' => route('organization.show', $item->guid), 'settingsUrl' => route('organization.settings', $item->guid), 'editUrl' => route('organization.edit', $item->guid), 'deleteUrl' => route('organization.destroy', $item->guid)])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush