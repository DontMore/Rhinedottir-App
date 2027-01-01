@extends('layout.main')

@section('container')
<div class="min-h-screen bg-[#F8FAFC] p-6 md:p-8" style="font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">

    {{-- Page Header & Action Bar --}}
    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-[22px] md:text-[24px] font-bold tracking-[-0.02em] text-[#0F172A]">
                    Organization Details
                </h1>
                <p class="mt-1 text-[13px] font-normal text-[#64748B]">
                    Informasi detail dan jumlah pengguna pada organisasi ini.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('superadmin.index') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#F1F5F9] px-4 py-2 text-sm font-semibold text-[#334155] transition-colors hover:bg-slate-200">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
                <a href="{{ route('organization.settings', $organization->guid) }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#DCFCE7] px-4 py-2 text-sm font-semibold text-[#15803D] transition-colors hover:bg-emerald-200/80">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Manage Users
                </a>
                <a href="{{ route('organization.edit', $organization->guid) }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#E0E7FF] px-4 py-2 text-sm font-semibold text-[#4338CA] transition-colors hover:bg-indigo-200/80">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
            </div>
        </div>

        {{-- Summary Stat Card: Total Users --}}
        <div class="mb-6 rounded-[20px] border border-slate-200/60 bg-white p-6"
             style="box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02);">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#DBEAFE] text-[#1D4ED8]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Total Users</p>
                        <p class="mt-0.5 text-2xl font-bold text-[#0F172A]">
                            {{ $usersCount }} <span class="text-sm font-medium text-[#64748B]">Users</span>
                        </p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#DCFCE7] px-3.5 py-1.5 text-xs font-semibold text-[#15803D]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#15803D]"></span>
                    Active Organization
                </span>
            </div>
        </div>

        {{-- Detail Information Card --}}
        <div class="rounded-[20px] border border-slate-200/60 bg-white p-6"
             style="box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02);">
            <div class="divide-y divide-slate-100">
                <div class="pb-5">
                    <label class="block text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">
                        Organization Name
                    </label>
                    <p class="mt-1.5 text-[15px] font-bold text-[#0F172A]">
                        {{ $organization->name }}
                    </p>
                </div>

                <div class="pt-5">
                    <label class="block text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">
                        Note
                    </label>
                    <p class="mt-1.5 text-[14px] leading-relaxed text-[#1E293B]">
                        {{ $organization->note ?: '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection