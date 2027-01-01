@extends('layout.main')

@section('container')
<div class="min-h-screen bg-[#F8FAFC] p-6 md:p-8" style="font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">

    {{-- Page Header & Action Bar --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] md:text-[24px] font-bold tracking-[-0.02em] text-[#0F172A]">
                Organizations
            </h1>
            <p class="mt-1 text-[13px] font-normal text-[#64748B]">
                Manage all organizations in the system.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('organization.create') }}"
               class="inline-flex items-center gap-2 rounded-full bg-[#2563EB] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#1D4ED8]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add Organization
            </a>
        </div>
    </div>

    {{-- Data Table Card --}}
    <div class="overflow-hidden rounded-[20px] border border-slate-200/60 bg-white px-6 py-4"
         style="box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02);">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="px-3 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Organization</th>
                        <th class="px-3 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Note</th>
                        <th class="px-3 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Created At</th>
                        <th class="px-3 py-3 text-right text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px] md:text-[14px] text-[#1E293B]">
                    @forelse($organizations as $org)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-3 py-4 font-bold text-[#0F172A]">
                                {{ $org->name }}
                            </td>
                            <td class="px-3 py-4 text-[#64748B]">
                                {{ $org->note ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-[#64748B]">
                                {{ $org->created_at->format('d M Y') }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- View (Blue Soft) --}}
                                    <a href="{{ route('organization.show', $org->guid) }}"
                                       class="inline-flex items-center gap-1.5 rounded-full bg-[#DBEAFE] px-3 py-1.5 text-xs font-semibold text-[#1D4ED8] transition-colors hover:bg-blue-200/80">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </a>

                                    {{-- Settings (Green Soft) --}}
                                    <a href="{{ route('organization.settings', $org->guid) }}"
                                       class="inline-flex items-center gap-1.5 rounded-full bg-[#DCFCE7] px-3 py-1.5 text-xs font-semibold text-[#15803D] transition-colors hover:bg-emerald-200/80">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        Settings
                                    </a>

                                    {{-- Edit (Indigo Soft) --}}
                                    <a href="{{ route('organization.edit', $org->guid) }}"
                                       class="inline-flex items-center gap-1.5 rounded-full bg-[#E0E7FF] px-3 py-1.5 text-xs font-semibold text-[#4338CA] transition-colors hover:bg-indigo-200/80">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>

                                    {{-- Delete (Red Soft Icon Button) --}}
                                    <button type="button"
                                            onclick="deleteOrganization('{{ $org->guid }}')"
                                            title="Delete"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#FEE2E2] text-[#DC2626] transition-colors hover:bg-red-200/80">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>

                                    <form id="delete-form-{{ $org->guid }}" action="{{ route('organization.destroy', $org->guid) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center text-sm text-[#64748B]">
                                No organizations found. Click "Add Organization" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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