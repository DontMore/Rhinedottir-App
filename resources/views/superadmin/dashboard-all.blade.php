@extends('layout.main')

@section('container')
<style>
    :root{
        --macos-window-bg:rgba(246,246,246,.75);
        --macos-content-bg:#ffffff;
        --macos-border:rgba(0,0,0,.12);
        --macos-border-subtle:rgba(0,0,0,.06);
        --macos-text-primary:rgba(0,0,0,.88);
        --macos-text-secondary:rgba(0,0,0,.50);
        --macos-text-tertiary:rgba(0,0,0,.30);
        --macos-accent:#007aff;
        --macos-accent-hover:#0062cc;
        --macos-danger:#ff3b30;
        --macos-warning:#ff9500;
        --macos-success:#34c759;
        --macos-window-shadow:0 20px 60px rgba(0,0,0,.15),0 0 0 .5px var(--macos-border);
    }
    .macos-window{border-radius:12px;box-shadow:var(--macos-window-shadow);border:.5px solid var(--macos-border);
        overflow:hidden;display:flex;flex-direction:column;background:var(--macos-content-bg);
        font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text","Helvetica Neue",sans-serif;
        -webkit-font-smoothing:antialiased;}
    .window-titlebar{height:52px;display:flex;align-items:center;padding:0 16px;position:relative;
        border-bottom:.5px solid var(--macos-border-subtle);background:var(--macos-window-bg);
        backdrop-filter:blur(25px) saturate(190%);-webkit-backdrop-filter:blur(25px) saturate(190%);user-select:none;}
    .traffic-lights{display:flex;gap:8px;}
    .traffic-light{width:12px;height:12px;border-radius:50%;border:.5px solid rgba(0,0,0,.2);}
    .traffic-light.close{background:#ff5f56;border-color:#e0443e;}
    .traffic-light.minimize{background:#ffbd2e;border-color:#dea123;}
    .traffic-light.maximize{background:#27c93f;border-color:#1aab29;}
    .window-title{position:absolute;left:50%;transform:translateX(-50%);font-size:13px;font-weight:600;color:var(--macos-text-primary);}
    .window-content{flex:1;background:var(--macos-content-bg);overflow-y:auto;padding:20px;}

    /* KPI Cards */
    .kpi-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:20px;}
    .kpi-card{background:var(--macos-content-bg);border:.5px solid var(--macos-border-subtle);
        border-radius:10px;padding:16px;display:flex;flex-direction:column;gap:6px;
        transition:transform .15s ease-out,box-shadow .15s ease-out;}
    .kpi-card:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,.08);}
    .kpi-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--macos-text-secondary);}
    .kpi-value{font-size:22px;font-weight:700;color:var(--macos-text-primary);}
    .kpi-icon{width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#fff;}
    .kpi-icon.blue{background:var(--macos-accent);}
    .kpi-icon.green{background:var(--macos-success);}
    .kpi-icon.orange{background:var(--macos-warning);}
    .kpi-icon.red{background:var(--macos-danger);}

    /* Tables */
    .macos-table{width:100%;border-collapse:collapse;font-size:13px;color:var(--macos-text-primary);}
    .macos-table th{text-align:left;padding:8px 12px;font-weight:600;color:var(--macos-text-secondary);
        border-bottom:.5px solid var(--macos-border-subtle);font-size:12px;text-transform:uppercase;letter-spacing:.5px;
        position:sticky;top:0;background:var(--macos-content-bg);}
    .macos-table td{padding:10px 12px;border-bottom:.5px solid var(--macos-border-subtle);}
    .macos-table tr:last-child td{border-bottom:none;}
    .macos-table tr:hover td{background:rgba(0,0,0,.03);}
    .table-card{border-radius:8px;border:.5px solid var(--macos-border-subtle);overflow:hidden;background:var(--macos-content-bg);}

    /* Filter bar */
    .filter-bar{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:16px;}
    .macos-select,.macos-input{height:28px;padding:0 10px;border-radius:6px;font-size:13px;
        border:.5px solid var(--macos-border);background:var(--macos-content-bg);color:var(--macos-text-primary);outline:none;}
    .macos-select:focus,.macos-input:focus{border-color:var(--macos-accent);}
    .macos-button{height:28px;padding:0 12px;border-radius:6px;font-size:13px;font-weight:500;
        border:.5px solid var(--macos-border);background:var(--macos-content-bg);color:var(--macos-text-primary);
        cursor:pointer;display:inline-flex;align-items:center;transition:all .15s ease-out;text-decoration:none;}
    .macos-button:hover{background:rgba(0,0,0,.05);}
    .macos-button-primary{background:var(--macos-accent);color:#fff;border:none;}
    .macos-button-primary:hover{background:var(--macos-accent-hover);}

    /* Badge */
    .badge{display:inline-block;padding:2px 8px;border-radius:10px;font-size:11px;font-weight:600;}
    .badge-danger{background:rgba(255,59,48,.15);color:var(--macos-danger);}
    .badge-success{background:rgba(52,199,89,.15);color:var(--macos-success);}

    /* Layout */
    .org-wrap{width:100%;padding:16px;box-sizing:border-box;display:flex;flex-direction:column;min-height:calc(100vh - 108px);}
    .section-title{font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;
        color:var(--macos-text-secondary);margin:20px 0 10px;}
    .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
    @media(max-width:768px){.grid-2{grid-template-columns:1fr;}}

    /* Scrollbar */
    ::-webkit-scrollbar{width:8px;height:8px;}
    ::-webkit-scrollbar-thumb{background:rgba(0,0,0,.2);border-radius:4px;}
    ::selection{background:var(--macos-accent);color:#fff;}

    /* Chart container */
    .chart-container{position:relative;height:260px;padding:12px;}
</style>

<div class="org-wrap">
    <div class="macos-window">
        <!-- Titlebar -->
        <div class="window-titlebar">
            <div class="traffic-lights">
                <div class="traffic-light close"></div>
                <div class="traffic-light minimize"></div>
                <div class="traffic-light maximize"></div>
            </div>
            <div class="window-title">Reagent Dashboard — All Organizations</div>
        </div>

        <!-- Body -->
        <div class="window-content">

            <!-- Filter Bar -->
            <form method="GET" action="{{ route('superadmin.dashboard-all') }}" class="filter-bar">
                <label style="font-size:13px;color:var(--macos-text-secondary);">Periode:</label>
                <select name="month" class="macos-select">
                    @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                            {{ Carbon\Carbon::createFromDate(null, $m, 1)->format('F') }}
                        </option>
                    @endforeach
                </select>
                <select name="year" class="macos-select">
                    @foreach(range(now()->year - 2, now()->year + 1) as $y)
                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button type="submit" class="macos-button macos-button-primary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:6px;">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    Apply
                </button>
            </form>

            <!-- KPI Cards -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-label">Total Organizations</div>
                    <div class="kpi-value">{{ number_format($kpi['total_organizations']) }}</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-label">Total Reagents</div>
                    <div class="kpi-value">{{ number_format($kpi['total_reagents']) }}</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-label">Stock Masuk ({{ $month }}/{{ $year }})</div>
                    <div class="kpi-value">{{ number_format($kpi['total_stock_masuk']) }}</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-label">Stock Keluar ({{ $month }}/{{ $year }})</div>
                    <div class="kpi-value">{{ number_format($kpi['total_stock_keluar']) }}</div>
                </div>
                <div class="kpi-card" style="border-color:rgba(255,59,48,.3);">
                    <div class="kpi-label">⚠ Low Stock Alerts</div>
                    <div class="kpi-value" style="color:var(--macos-danger);">{{ number_format($kpi['low_stock_count']) }}</div>
                </div>
            </div>

            <!-- Breakdown per Organization -->
            <div class="section-title">Breakdown per Organization</div>
            <div class="table-card">
                <table class="macos-table">
                    <thead>
                        <tr>
                            <th>Organization GUID</th>
                            <th>Organization Name</th>
                            <th>Users</th>
                            <th>Reagents</th>
                            <th>Total Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($perOrg as $org)
                        <tr>
                            <td style="font-family:monospace;font-size:12px;color:var(--macos-text-secondary);">
                                {{ Str::limit($org->organization_guid, 8, '...') }}
                            </td>
                            <td class="font-medium">{{ $org->org_name ?? '-' }}</td>
                            <td>{{ $org->total_users }}</td>
                            <td>{{ $org->total_reagents }}</td>
                            <td>
                                <span class="badge {{ $org->total_stock <= 0 ? 'badge-danger' : 'badge-success' }}">
                                    {{ number_format($org->total_stock) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" style="text-align:center;padding:24px;color:var(--macos-text-secondary);">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Chart + Critical Stock -->
            <div class="grid-2" style="margin-top:20px;">
                <!-- Chart -->
                <div>
                    <div class="section-title">Stock Movement (6 Months)</div>
                    <div class="table-card">
                        <div class="chart-container">
                            <canvas id="movementChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Critical Stock -->
                <div>
                    <div class="section-title">⚠ Top 10 Critical Stock</div>
                    <div class="table-card" style="max-height:340px;overflow-y:auto;">
                        <table class="macos-table">
                            <thead>
                                <tr>
                                    <th>Reagent</th>
                                    <th>Org</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($criticalStock as $r)
                                <tr>
                                    <td class="font-medium">{{ $r->name }}</td>
                                    <td style="font-size:12px;color:var(--macos-text-secondary);">{{ Str::limit($r->org_name ?? '-', 15) }}</td>
                                    <td><span class="badge badge-danger">{{ $r->current_stock }}</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="3" style="text-align:center;padding:24px;color:var(--macos-text-secondary);">No critical stock 🎉</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('movementChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Stock Masuk',
                    data: @json($chartMasuk),
                    borderColor: '#34c759',
                    backgroundColor: 'rgba(52,199,89,.15)',
                    fill: true, tension: .35, borderWidth: 2
                },
                {
                    label: 'Stock Keluar',
                    data: @json($chartKeluar),
                    borderColor: '#ff3b30',
                    backgroundColor: 'rgba(255,59,48,.15)',
                    fill: true, tension: .35, borderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } },
            scales: {
                y: { beginAtZero: true, ticks: { font: { size: 11 } } },
                x: { ticks: { font: { size: 11 } } }
            }
        }
    });
</script>
@endpush