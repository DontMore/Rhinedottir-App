@extends('layout.react')
@section('title', 'Audit Trail Log')

@php
    $navigation = (object) ['items' => []];
@endphp
@include('partials.react-navigation')

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'pageType' => 'audit-list', 'pageTitle' => 'Audit Trail Log', 'navigation' => $navigation->items,
    'user' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'profileUrl' => route('settings.profile'), 'settingsUrl' => auth()->user()->can('admin') ? route('settings.index') : null],
    'urls' => ['logout' => route('logout'), 'index' => route('audit-logs.index')],
    'filters' => ['model' => request('model', ''), 'event' => request('event', ''), 'userId' => request('user_id', '')],
    'models' => $models->map(fn ($model) => ['value' => $model, 'label' => class_basename($model)])->values(),
    'events' => $events->values(),
    'users' => $users->map(fn ($name, $guid) => ['guid' => $guid, 'name' => $name])->values(),
    'audits' => $audits->getCollection()->map(function ($audit, $index) use ($audits) {
        $old = is_array($audit->old_values) ? $audit->old_values : json_decode($audit->old_values ?? '{}', true);
        $new = is_array($audit->new_values) ? $audit->new_values : json_decode($audit->new_values ?? '{}', true);
        $fields = array_values(array_diff(array_unique(array_merge(array_keys($old ?? []), array_keys($new ?? []))), ['updated_at', 'created_at', 'guid']));
        return [
            'id' => $audit->id,
            'number' => $audits->firstItem() + $index,
            'time' => $audit->created_at?->format('d M Y, H:i'),
            'user' => $audit->user?->name ?? 'System / API',
            'model' => class_basename($audit->auditable_type),
            'recordId' => (string) $audit->auditable_id,
            'event' => $audit->event,
            'changes' => array_slice(array_map(fn ($field) => ['field' => $field, 'old' => $old[$field] ?? null, 'new' => $new[$field] ?? null], $fields), 0, 3),
            'changeCount' => count($fields),
            'ip' => $audit->ip_address,
            'userAgent' => $audit->user_agent,
            'url' => $audit->url,
            'detailUrl' => route('audit-logs.show', $audit->id),
        ];
    })->values(),
    'pagination' => ['from' => $audits->firstItem(), 'to' => $audits->lastItem(), 'total' => $audits->total(), 'links' => $audits->linkCollection()],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush