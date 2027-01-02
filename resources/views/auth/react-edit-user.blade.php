@extends('layout.react')
@section('title', 'Edit User')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'user-edit', 'pageTitle' => 'Edit User', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'update' => route('user.update', ['id' => $user->guid]), 'back' => url()->previous()],
    'canChangeRole' => auth()->user()->can('admin'),
    'roles' => ['Admin', 'Analis', 'PIC', 'superadmin'],
    'profile' => ['name' => old('name', $user->name), 'username' => old('username', $user->username), 'email' => old('email', $user->email), 'organization' => $user->organization?->name ?? 'Not assigned', 'role' => old('role', $user->role), 'active' => (bool) old('is_active', $user->is_active)],
    'errors' => $errors->getMessages(),
    'error' => session('error'),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush