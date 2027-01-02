@extends('layout.react-auth')
@section('title', 'Create Account · Rhinedottir')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'auth', 'mode' => 'guest-register', 'csrfToken' => csrf_token(),
    'urls' => ['submit' => route('user.store'), 'login' => route('login')],
    'values' => ['name' => old('name', ''), 'username' => old('username', ''), 'email' => old('email', '')],
    'errors' => $errors->getMessages(),
    'error' => session('error'),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush