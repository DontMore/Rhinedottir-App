@extends('layout.react')
@section('title', 'User Management')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'user-list', 'pageTitle' => 'User Management', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('user.index'), 'register' => route('user.register')],
    'filters' => ['search' => request('search', ''), 'role' => request('role', 'all'), 'status' => request('status', 'all')],
    'users' => $users->getCollection()->map(fn ($item, $index) => [
        'guid' => $item->guid,
        'number' => ($users->currentPage() - 1) * $users->perPage() + $index + 1,
        'username' => $item->username,
        'name' => $item->name,
        'email' => $item->email,
        'role' => $item->role,
        'active' => (bool) $item->is_active,
        'editUrl' => route('user.edit', $item->guid),
        'toggleUrl' => route('user.toggle-status', $item->guid),
        'deleteUrl' => route('user.delete', $item->guid),
    ])->values(),
    'pagination' => ['from' => $users->firstItem(), 'to' => $users->lastItem(), 'total' => $users->total(), 'links' => $users->linkCollection()],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush