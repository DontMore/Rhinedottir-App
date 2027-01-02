@extends('layout.react-auth')
@section('title', 'Register User · Rhinedottir')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'auth', 'mode' => 'register', 'csrfToken' => csrf_token(),
    'urls' => ['submit' => route('user.store'), 'back' => url()->previous(), 'login' => route('login')],
    'values' => ['name' => old('name', ''), 'username' => old('username', ''), 'email' => old('email', ''), 'role' => old('role', '')],
    'roles' => ['Admin', 'PIC', 'Analis'],
    'errors' => $errors->getMessages(),
    'status' => session('success'),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush