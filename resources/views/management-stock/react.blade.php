@extends('layout.react')
@section('title', 'Management Stock')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
@endpush

@php
    $navigation = [];
    $user = auth()->user();
@endphp

@canany(['admin', 'superadmin', 'pic'])
    @if($user->organization_guid)
        @php
            $navigation[] = ['label' => 'Dashboard', 'url' => route('dashboard.index'), 'icon' => 'dashboard', 'active' => request()->routeIs('dashboard.*')];
            $navigation[] = ['label' => 'Stock Management', 'url' => route('management-stock.index'), 'icon' => 'stock', 'active' => request()->routeIs('management-stock.*')];
            $navigation[] = ['label' => 'Stock Opname', 'url' => route('stock.index'), 'icon' => 'opname', 'active' => request()->routeIs('stock.*')];
            $navigation[] = ['label' => 'Orders', 'url' => route('order.index'), 'icon' => 'orders', 'active' => request()->routeIs('order.*')];
            $navigation[] = ['label' => 'Storage Location', 'url' => route('storage.index'), 'icon' => 'storage', 'active' => request()->routeIs('storage.*')];
            $navigation[] = ['label' => 'MSDS Documents', 'url' => route('msds.index'), 'icon' => 'document', 'active' => request()->routeIs('msds.*')];
            $navigation[] = ['label' => 'Reports', 'url' => route('report.index'), 'icon' => 'reports', 'active' => request()->routeIs('report.*')];
            $navigation[] = ['label' => 'Audit Trail', 'url' => route('audit-logs.index'), 'icon' => 'history', 'active' => request()->routeIs('audit-logs.*')];
        @endphp
    @endif
    @php
        $navigation[] = ['label' => 'Logbook', 'url' => route('logbook.index'), 'icon' => 'logbook', 'active' => request()->routeIs('logbook.*')];
        $navigation[] = ['label' => 'Master Data Reagen', 'url' => route('master-data-reagen.index'), 'icon' => 'master', 'active' => request()->routeIs('master-data-reagen.*')];
    @endphp
@endcanany

@can('superadmin')
    @php
        $navigation[] = ['label' => 'Dashboard All', 'url' => route('superadmin.dashboard-all'), 'icon' => 'dashboard', 'active' => request()->routeIs('superadmin.dashboard-all')];
    @endphp
@endcan

@canany(['admin', 'superadmin'])
    @if($user->organization_guid)
        @php
            $navigation[] = ['label' => 'Users', 'url' => route('user.index'), 'icon' => 'users', 'active' => request()->routeIs('user.*')];
        @endphp
    @endif
@endcanany

@section('container')
<div id="react-app-root"></div>
<script id="react-app-props" type="application/json">
@php
echo json_encode([
    'csrfToken' => csrf_token(),
    'filters' => [
        'keyword' => request('keyword', ''),
        'groupGuid' => request('group_guid', ''),
        'categoryGuid' => request('category_guid', ''),
        'status' => request('status', 'active'),
    ],
    'groups' => $groups->map(fn ($group) => ['guid' => $group->guid, 'name' => $group->name])->values(),
    'categories' => $categories->map(fn ($category) => ['guid' => $category->guid, 'name' => $category->name])->values(),
    'reagents' => $reagens->getCollection()->map(fn ($reagen) => [
        'guid' => $reagen->guid,
        'active' => (bool) $reagen->is_active,
        'catalog' => $reagen->noCatalog,
        'name' => $reagen->nameReagen,
        'brand' => $reagen->merk,
        'quantity' => $reagen->stockReagen->quantity ?? 0,
        'msdsStatus' => !$reagen->latestReagenMsds ? 'missing' : ($reagen->latestReagenMsds->needsReview() ? 'review' : 'ok'),
        'urls' => [
            'toggle' => route('reagen.toggle-status', $reagen->guid),
            'view' => route('data.view', $reagen->guid),
            'edit' => route('data.edit', $reagen->guid),
            'stock' => route('reagen.addstock', $reagen->guid),
            'delete' => route('data.delete', $reagen->guid),
        ],
    ])->values(),
    'pagination' => [
        'from' => $reagens->firstItem(),
        'to' => $reagens->lastItem(),
        'total' => $reagens->total(),
        'links' => $reagens->linkCollection()->map(fn ($link) => [
            'url' => $link['url'],
            'label' => $link['label'],
            'active' => $link['active'],
        ])->values(),
    ],
    'urls' => [
        'index' => route('management-stock.index'),
        'groupStore' => route('group.store'),
        'categoryStore' => route('category.store'),
        'stockIn' => route('data.reagenin'),
        'stockOut' => route('data.reagenout'),
        'logout' => route('logout'),
    ],
    'user' => [
        'name' => $user->name,
        'email' => $user->email,
        'profileUrl' => route('settings.profile'),
        'settingsUrl' => $user->can('admin') ? route('settings.index') : null,
    ],
    'navigation' => $navigation,
    'validationError' => $errors->first('name'),
    'oldFormType' => old('form_type'),
    'oldName' => old('name', ''),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp
</script>
@endsection

@push('scripts')
@vite('resources/js/app.js')
@endpush