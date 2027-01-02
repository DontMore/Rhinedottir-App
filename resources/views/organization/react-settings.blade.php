@extends('layout.react')
@section('title', 'Organization Settings')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'organization-settings', 'pageTitle' => 'Organization Settings', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => route('settings.index')],
    'urls' => ['logout' => route('logout'), 'index' => route('superadmin.index'), 'addUser' => route('organization.adduser', $organization->guid), 'delete' => route('organization.destroy', $organization->guid)],
    'organization' => ['guid' => $organization->guid, 'name' => $organization->name],
    'users' => $users->map(fn ($item) => ['guid' => $item->guid, 'name' => $item->name, 'username' => $item->username, 'email' => $item->email, 'role' => $item->role])->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush