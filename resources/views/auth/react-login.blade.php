@extends('layout.react-auth')
@section('title', 'Login · Rhinedottir')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'auth', 'mode' => 'login', 'csrfToken' => csrf_token(),
    'urls' => ['login' => url('/login'), 'sso' => route('sso.qc.login'), 'forgot' => url('/kirim-email'), 'register' => route('register.guest'), 'guest' => route('logbook.index')],
    'values' => ['username' => old('username', '')],
    'error' => session('loginError') ?? $errors->first('username'),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush