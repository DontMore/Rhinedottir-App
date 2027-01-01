@extends('layout.main')

@section('container')
<style>
    :root {
        /* Light Mode Palette sesuai guide-ui_2.md */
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
        /* Dark Mode Palette sesuai guide-ui_2.md */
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

    .org-wrap {
        width: 100%;
        padding: 16px; /* Desktop Shell Margin */
        box-sizing: border-box;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: calc(100vh - 108px);
    }

    .macos-window {
        width: 100%;
        max-width: 720px;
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

    /* Titlebar tanpa traffic lights, judul rata kiri */
    .window-titlebar {
        height: 52px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding: 0 20px;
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
        padding: 20px;
        background: var(--macos-content-bg);
    }

    /* Header Internal */
    .org-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 0.5px solid var(--macos-border-subtle);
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

    /* Form Controls */
    .macos-form-group {
        margin-bottom: 16px;
    }

    .macos-label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: var(--macos-text-primary);
        margin-bottom: 6px;
        user-select: none;
    }

    .macos-input,
    .macos-textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 8px 12px;
        font-size: 14px;
        letter-spacing: -0.15px;
        line-height: 20px;
        color: var(--macos-text-primary);
        background: var(--macos-content-bg);
        border: 0.5px solid var(--macos-border);
        border-radius: 6px;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.04);
        outline: none;
        transition: border-color 0.15s ease-out, box-shadow 0.15s ease-out;
        font-family: inherit;
    }

    .dark .macos-input,
    .dark .macos-textarea {
        background: rgba(255, 255, 255, 0.04);
        box-shadow: none;
    }

    .macos-input:focus,
    .macos-textarea:focus {
        border-color: var(--macos-accent);
        box-shadow: 0 0 0 3px rgba(0, 122, 255, 0.25);
    }

    .macos-textarea {
        resize: vertical;
        min-height: 88px;
    }

    /* Buttons */
    .macos-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 24px;
        padding-top: 16px;
        border-top: 0.5px solid var(--macos-border-subtle);
    }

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

    .dark .macos-button:hover {
        background: rgba(255, 255, 255, 0.08);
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

    .icon-sm {
        width: 15px;
        height: 15px;
        margin-right: 6px;
    }

    /* Selection Color */
    ::selection {
        background: var(--macos-accent);
        color: #ffffff;
    }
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
                    <h1 class="org-title">Create Organization</h1>
                    <p class="org-subtitle">Add a new organization to the system</p>
                </div>
                <a href="{{ route('superadmin.index') }}" class="macos-button" title="Back to list">
                    <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
            </div>

            <form action="{{ route('organization.store') }}" method="POST">
                @csrf
                <div class="macos-form-group">
                    <label for="name" class="macos-label">Organization Name</label>
                    <input type="text" name="name" id="name" class="macos-input" placeholder="Enter organization name" required>
                </div>

                <div class="macos-form-group">
                    <label for="note" class="macos-label">Note</label>
                    <textarea name="note" id="note" rows="3" class="macos-textarea" placeholder="Optional description or notes..."></textarea>
                </div>

                <div class="macos-form-actions">
                    <a href="{{ route('superadmin.index') }}" class="macos-button">Cancel</a>
                    <button type="submit" class="macos-button macos-button-primary">
                        Create Organization
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection