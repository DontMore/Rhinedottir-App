@extends('layout.react')
@section('title', 'Audit Trail Detail')

@php
    $navigation = (object) ['items' => []];
    $oldValues = is_array($audit->old_values) ? $audit->old_values : json_decode($audit->old_values ?? '{}', true);
    $newValues = is_array($audit->new_values) ? $audit->new_values : json_decode($audit->new_values ?? '{}', true);
    $fields = array_values(array_unique(array_merge(array_keys($oldValues ?? []), array_keys($newValues ?? []))));
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'audit-detail', 'pageTitle' => 'Audit Trail Detail', 'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('audit-logs.index')],
    'audit' => ['time' => $audit->created_at?->format('d M Y, H:i:s'), 'user' => $audit->user?->name ?? 'System / API', 'model' => class_basename($audit->auditable_type), 'recordId' => $audit->auditable_id, 'event' => $audit->event, 'ip' => $audit->ip_address, 'userAgent' => $audit->user_agent, 'url' => $audit->url],
    'changes' => array_map(fn ($field) => ['field' => $field, 'old' => $oldValues[$field] ?? null, 'new' => $newValues[$field] ?? null], $fields),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush