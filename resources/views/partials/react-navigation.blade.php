@php
    $user = auth()->user();
@endphp

@canany(['admin', 'superadmin', 'pic'])
    @if($user->organization_guid)
        @php
            $navigation->items[] = ['label' => 'Dashboard', 'url' => route('dashboard.index'), 'icon' => 'dashboard', 'active' => request()->routeIs('dashboard.*')];
            $navigation->items[] = ['label' => 'Stock Management', 'url' => route('management-stock.index'), 'icon' => 'stock', 'active' => request()->routeIs('management-stock.*')];
            $navigation->items[] = ['label' => 'Stock Opname', 'url' => route('stock.index'), 'icon' => 'opname', 'active' => request()->routeIs('stock.*')];
            $navigation->items[] = ['label' => 'Orders', 'url' => route('order.index'), 'icon' => 'orders', 'active' => request()->routeIs('order.*')];
            $navigation->items[] = ['label' => 'Storage Location', 'url' => route('storage.index'), 'icon' => 'storage', 'active' => request()->routeIs('storage.*')];
            $navigation->items[] = ['label' => 'MSDS Documents', 'url' => route('msds.index'), 'icon' => 'document', 'active' => request()->routeIs('msds.*')];
            $navigation->items[] = ['label' => 'Reports', 'url' => route('report.index'), 'icon' => 'reports', 'active' => request()->routeIs('report.*')];
            $navigation->items[] = ['label' => 'Audit Trail', 'url' => route('audit-logs.index'), 'icon' => 'history', 'active' => request()->routeIs('audit-logs.*')];
        @endphp
    @endif
    @php
        $navigation->items[] = ['label' => 'Logbook', 'url' => route('logbook.index'), 'icon' => 'logbook', 'active' => request()->routeIs('logbook.*')];
        $navigation->items[] = ['label' => 'Master Data Reagen', 'url' => route('master-data-reagen.index'), 'icon' => 'master', 'active' => request()->routeIs('master-data-reagen.*')];
    @endphp
@endcanany

@can('superadmin')
    @php
        $navigation->items[] = ['label' => 'Dashboard All', 'url' => route('superadmin.dashboard-all'), 'icon' => 'dashboard', 'active' => request()->routeIs('superadmin.dashboard-all')];
    @endphp
@endcan

@canany(['admin', 'superadmin'])
    @if($user->organization_guid)
        @php
            $navigation->items[] = ['label' => 'Users', 'url' => route('user.index'), 'icon' => 'users', 'active' => request()->routeIs('user.*')];
        @endphp
    @endif
@endcanany