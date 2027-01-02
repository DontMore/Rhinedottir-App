@extends('layout.react')
@section('title', isset($formMode) && $formMode === 'user' ? 'Add Organization User' : (isset($formMode) && $formMode === 'edit' ? 'Edit Organization' : 'Create Organization'))

@php
    $navigation = (object) ['items' => []];
    $organizationValues = isset($organization) ? ['guid' => $organization->guid, 'name' => $organization->name, 'note' => $organization->note] : null;
    $pageTitle = $formMode === 'user' ? 'Add User to Organization' : ($formMode === 'edit' ? 'Edit Organization' : 'Create Organization');
    $formUrl = $formMode === 'user' ? route('organization.storeuser', $organization->guid) : ($formMode === 'edit' ? route('organization.update', $organization->guid) : route('organization.store'));
    $backUrl = $formMode === 'user' ? route('organization.settings', $organization->guid) : route('superadmin.index');
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'organization-form', 'formMode' => $formMode, 'pageTitle' => $pageTitle, 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => route('settings.index')],
    'urls' => ['logout' => route('logout'), 'submit' => $formUrl, 'back' => $backUrl, 'method' => $formMode === 'edit' ? 'PUT' : 'POST'],
    'organization' => $organizationValues,
    'values' => ['name' => old('name', $organizationValues['name'] ?? ''), 'note' => old('note', $organizationValues['note'] ?? ''), 'username' => old('username', ''), 'email' => old('email', ''), 'role' => old('role', '')],
    'errors' => $errors->getMessages(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush