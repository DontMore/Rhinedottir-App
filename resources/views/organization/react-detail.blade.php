@extends('layout.react')
@section('title', 'Organization Details')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'organization-detail', 'pageTitle' => 'Organization Details', 'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => route('settings.index')],
    'urls' => ['logout' => route('logout'), 'index' => route('superadmin.index'), 'settings' => route('organization.settings', $organization->guid), 'edit' => route('organization.edit', $organization->guid)],
    'organization' => ['guid' => $organization->guid, 'name' => $organization->name, 'note' => $organization->note, 'usersCount' => $usersCount, 'createdAt' => $organization->created_at?->format('d M Y')],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush