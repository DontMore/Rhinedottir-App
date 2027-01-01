@extends('layout.main')

@section('container')
<style>
    :root {
        /* Light Mode Palette sesuai guide-ui.md */
        --macos-window-bg: rgba(246, 246, 246, 0.75);
        --macos-sidebar-bg: rgba(235, 235, 240, 0.60);
        --macos-content-bg: #ffffff;
        --macos-border: rgba(0, 0, 0, 0.12);
        --macos-border-subtle: rgba(0, 0, 0, 0.06);

        --macos-text-primary: rgba(0, 0, 0, 0.88);
        --macos-text-secondary: rgba(0, 0, 0, 0.50);
        --macos-text-tertiary: rgba(0, 0, 0, 0.30);

        --macos-accent: #007aff;
        --macos-accent-hover: #0062cc;
        --macos-accent-active: #004fb3;

        --macos-window-shadow: 0 20px 60px rgba(0, 0, 0, 0.25), 0 0 0 0.5px var(--macos-border);
    }

    .dark {
        /* Dark Mode Palette sesuai guide-ui.md */
        --macos-window-bg: rgba(40, 40, 40, 0.75);
        --macos-sidebar-bg: rgba(30, 30, 30, 0.60);
        --macos-content-bg: #1e1e1e;
        --macos-border: rgba(255, 255, 255, 0.15);
        --macos-border-subtle: rgba(255, 255, 255, 0.08);

        --macos-text-primary: rgba(255, 255, 255, 0.90);
        --macos-text-secondary: rgba(255, 255, 255, 0.55);
        --macos-text-tertiary: rgba(255, 255, 255, 0.35);

        --macos-accent: #0a84ff;
        --macos-accent-hover: #409cff;
        --macos-accent-active: #0066d6;

        --macos-window-shadow: 0 25px 65px rgba(0, 0, 0, 0.65), 0 0 0 0.5px var(--macos-border);
    }

    /* ====== FULL SCREEN WRAPPER ======
       108px = tinggi header (±52px) + footer (±56px).
       Sesuaikan angka ini jika header/footer Anda berbeda. */
    .org-wrap {
        width: 100%;
        padding: 16px; /* Desktop Shell Margin sesuai guide-ui.md */
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        min-height: calc(100vh - 108px);
    }

    .macos-window {
        flex: 1;
        width: 100%;
        border-radius: 12px;
        box-shadow: var(--macos-window-shadow);
        border: 0.5px solid var(--macos-border);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        background-color: var(--macos-content-bg);
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "SF Pro Display", "Helvetica Neue", sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Titlebar tanpa traffic lights, judul rata kiri sesuai guide-ui.md */
    .window-titlebar {
        height: 52px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding: 0 20px;
        position: relative;
        border-bottom: 0.5px solid var(--macos-border-subtle);
        background-color: var(--macos-window-bg);
        backdrop-filter: blur(25px) saturate(190%);
        -webkit-backdrop-filter: blur(25px) saturate(190%);
        user-select: none;
    }

    .window-title {
        font-size: 13px;
        font-weight: 600;
        letter-spacing: -0.1px;
        line-height: 16px;
        color: var(--macos-text-primary);
        text-align: left;
    }

    .window-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: var(--macos-content-bg);
        overflow: hidden;
        padding: 20px;
    }

    /* Buttons */
    .macos-button {
        height: 28px;
        padding: 0 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        border: 0.5px solid var(--macos-border);
        background: var(--macos-content-bg);
        color: var(--macos-text-primary);
        box-shadow: 0 1px 1px rgba(0, 0, 0, 0.05);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        transition: background 0.15s ease-out, color 0.15s ease-out;
        text-decoration: none;
        user-select: none;
    }
    .macos-button:hover {
        background: rgba(0, 0, 0, 0.05);
    }
    .macos-button-primary {
        background: var(--macos-accent);
        color: #ffffff;
        border: none;
    }
    .macos-button-primary:hover {
        background: var(--macos-accent-hover);
    }
    .macos-button-primary:active {
        background: var(--macos-accent-active);
    }

    /* Table */
    .macos-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        letter-spacing: -0.15px;
        line-height: 20px;
        color: var(--macos-text-primary);
    }
    .macos-table th {
        text-align: left;
        padding: 8px 12px;
        font-weight: 700;
        color: var(--macos-text-secondary);
        border-bottom: 0.5px solid var(--macos-border-subtle);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        line-height: 14px;
        position: sticky;
        top: 0;
        background: var(--macos-content-bg);
    }
    .macos-table td {
        padding: 10px 12px;
        border-bottom: 0.5px solid var(--macos-border-subtle);
    }
    .macos-table tr:last-child td {
        border-bottom: none;
    }
    .macos-table tr:hover td {
        background: rgba(0, 0, 0, 0.03);
    }
    .dark .macos-table tr:hover td {
        background: rgba(255, 255, 255, 0.04);
    }

    .action-link {
        color: var(--macos-accent);
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
    }
    .action-link:hover {
        text-decoration: underline;
    }
    .action-link.danger {
        color: #ff3b30;
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
    }
    .action-link.danger:hover {
        color: #d62a1f;
        text-decoration: underline;
    }

    /* Layout Internal */
    .org-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        flex-shrink: 0;
    }
    .org-title {
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.3px;
        line-height: 28px;
        color: var(--macos-text-primary);
        margin: 0;
    }
    .org-subtitle {
        font-size: 13px;
        color: var(--macos-text-secondary);
        margin: 4px 0 0;
    }
    .org-table-card {
        flex: 1;
        display: flex;
        flex-direction: column;
        border-radius: 8px;
        border: 0.5px solid var(--macos-border-subtle);
        overflow: hidden;
        background: var(--macos-content-bg);
        min-height: 0;
    }
    .org-table-scroll {
        flex: 1;
        overflow-y: auto;
        min-height: 0;
    }

    .icon-sm { width: 16px; height: 16px; margin-right: 8px; }
    .actions-cell { text-align: right; }
    .actions-cell > a, .actions-cell > button { margin-left: 12px; }
    .cell-strong { font-weight: 500; }
    .cell-muted { color: var(--macos-text-secondary); }
    .empty-cell { text-align: center; padding: 40px 16px; color: var(--macos-text-secondary); font-size: 13px; }
    .hidden-form { display: none; }

    /* Selection & Custom Scrollbar sesuai checklist guide-ui.md */
    ::selection { background: var(--macos-accent); color: #ffffff; }
    .org-table-scroll::-webkit-scrollbar { width: 6px; }
    .org-table-scroll::-webkit-scrollbar-track { background: transparent; }
    .org-table-scroll::-webkit-scrollbar-thumb { background: rgba(0, 0, 0, 0.2); border-radius: 4px; }
    .dark .org-table-scroll::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); }
</style>

<div class="org-wrap">
    <div class="macos-window">
        <!-- Titlebar (Tanpa titik tiga, judul rata kiri) -->
        <div class="window-titlebar">
            <div class="window-title">Organization Management</div>
        </div>

        <!-- Window Body -->
        <div class="window-content">
            <div class="org-toolbar">
                <div>
                    <h1 class="org-title">Organizations</h1>
                    <p class="org-subtitle">Manage all organizations in the system</p>
                </div>
                <a href="{{ route('organization.create') }}" class="macos-button macos-button-primary">
                    <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Organization
                </a>
            </div>

            <div class="org-table-card">
                <div class="org-table-scroll">
                    <table class="macos-table">
                        <thead>
                            <tr>
                                <th>Organization</th>
                                <th>Note</th>
                                <th>Created At</th>
                                <th class="actions-cell">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($organizations as $org)
                                <tr>
                                    <td class="cell-strong">{{ $org->name }}</td>
                                    <td class="cell-muted">{{ $org->note ?? '-' }}</td>
                                    <td class="cell-muted">{{ $org->created_at->format('d M Y') }}</td>
                                    <td class="actions-cell">
                                        <a href="{{ route('organization.show', $org->guid) }}" class="action-link">View</a>
                                        <a href="{{ route('organization.settings', $org->guid) }}" class="action-link">Settings</a>
                                        <a href="{{ route('organization.edit', $org->guid) }}" class="action-link">Edit</a>
                                        <button type="button" onclick="deleteOrganization('{{ $org->guid }}')" class="action-link danger">Delete</button>
                                        <form id="delete-form-{{ $org->guid }}" action="{{ route('organization.destroy', $org->guid) }}" method="POST" class="hidden-form">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-cell">No organizations found. Click "Add Organization" to create one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function deleteOrganization(guid) {
        if (confirm('Are you sure you want to delete this organization?')) {
            document.getElementById('delete-form-' + guid).submit();
        }
    }
</script>
@endpush