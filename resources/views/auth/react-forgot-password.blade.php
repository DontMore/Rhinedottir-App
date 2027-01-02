@extends('layout.react-auth')
@section('title', 'Forgot Password · Rhinedottir')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'auth', 'mode' => 'forgot', 'csrfToken' => csrf_token(),
    'urls' => ['submit' => route('forgot.password'), 'login' => route('login')],
    'status' => session('status'), 'errors' => $errors->getMessages(), 'values' => ['email' => old('email', '')],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush