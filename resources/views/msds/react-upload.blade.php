@extends('layout.react')
@section('title', 'Upload MSDS Training Material')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'msds-upload', 'pageTitle' => 'Upload MSDS Material', 'csrfToken' => csrf_token(),
    'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('msds.index'), 'manage' => route('msds.manage', $reagen)],
    'reagent' => ['guid' => $reagen->guid, 'name' => $reagen->nameReagen, 'catalog' => $reagen->noCatalog, 'brand' => $reagen->merk, 'packSize' => $reagen->packSize, 'documentCount' => $reagen->msdsDocuments->count()],
    'old' => ['title' => old('document_title', ''), 'trainers' => old('trainers', [''])],
    'errors' => $errors->getMessages(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush