@extends('layout.main')

@section('title', 'Master Data Reagen')

@section('container')
<div class="min-h-screen bg-[#F8FAFC] p-6 md:p-8" style="font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">

    {{-- Page Header & Action Bar --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] md:text-[24px] font-bold tracking-[-0.02em] text-[#0F172A]">
                Master Data Reagen
            </h1>
            <p class="mt-1 text-[13px] font-normal text-[#64748B]">
                Kelola katalog reagen global dan salin ke masing-masing organisasi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('management-stock.add-reagen') }}"
               class="inline-flex items-center gap-2 rounded-full bg-[#10B981] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#059669]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add Reagen
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="mb-5 flex items-center gap-2 rounded-full border border-[#86EFAC] bg-[#DCFCE7] px-5 py-2.5 text-[13px] font-medium text-[#15803D]">
            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 flex items-center gap-2 rounded-full border border-red-200 bg-[#FEE2E2] px-5 py-2.5 text-[13px] font-medium text-[#DC2626]">
            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Filter Card --}}
    <div class="mb-6 rounded-[20px] border border-slate-200/60 bg-white p-5"
         style="box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02);">
        <form method="GET" class="flex flex-col gap-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div class="relative md:col-span-2">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#94A3B8]"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                    </svg>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search catalog, reagent name, or brand..."
                           class="w-full rounded-full border border-[#E2E8F0] bg-[#F8FAFC] py-2.5 pl-10 pr-4 text-sm text-[#0F172A] placeholder-[#94A3B8] outline-none transition focus:border-[#2563EB] focus:bg-white focus:ring-2 focus:ring-[#2563EB]/20">
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full bg-[#2563EB] px-5 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#1D4ED8]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                    </svg>
                    Apply Filter
                </button>
                <a href="{{ url()->current() }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#F1F5F9] px-5 py-2 text-sm font-semibold text-[#334155] transition-colors hover:bg-slate-200">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Data Table Card --}}
    <div class="overflow-hidden rounded-[20px] border border-slate-200/60 bg-white px-6 py-4"
         style="box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02);">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="px-3 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Catalog</th>
                        <th class="px-3 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Nama</th>
                        <th class="px-3 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Merk</th>
                        <th class="px-3 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Pack Size</th>
                        <th class="px-3 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Adopsi</th>
                        <th class="px-3 py-3 text-right text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px] md:text-[14px] text-[#1E293B]">
                    @forelse($reagens as $master)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-3 py-4 font-medium text-[#64748B]">
                                {{ $master->noCatalog }}
                            </td>
                            <td class="px-3 py-4 font-bold text-[#0F172A]">
                                {{ $master->nameReagen }}
                            </td>
                            <td class="px-3 py-4 text-[#64748B]">
                                {{ $master->merk ?? '-' }}
                            </td>
                            <td class="px-3 py-4 text-[#64748B]">
                                {{ $master->packSize ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#DCFCE7] px-3 py-1 text-xs font-semibold text-[#15803D]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#15803D]"></span>
                                    {{ $master->reagens_count }} organisasi
                                </span>
                            </td>
                            <td class="px-3 py-4">
                                @if(in_array(auth()->user()->role, ['PIC', 'Admin', 'superadmin'], true))
                                    <form method="POST" action="{{ route('master-data-reagen.adopt', $master->guid) }}" class="flex flex-wrap items-center justify-end gap-2">
                                        @csrf
                                        @if(auth()->user()->role === 'superadmin')
                                            <select name="organization_guid" required
                                                    class="rounded-full border border-[#E2E8F0] bg-[#F1F5F9] px-3 py-1.5 text-xs font-medium text-[#1E293B] outline-none focus:border-[#2563EB] focus:bg-white">
                                                <option value="">Pilih Organisasi</option>
                                                @foreach($organizations as $organization)
                                                    <option value="{{ $organization->guid }}">{{ $organization->name }}</option>
                                                @endforeach
                                            </select>
                                        @endif
                                        <input type="number" step="0.01" name="price" value="0" required placeholder="Price"
                                               class="w-24 rounded-full border border-[#E2E8F0] bg-[#F1F5F9] px-3 py-1.5 text-xs font-medium text-[#1E293B] outline-none focus:border-[#2563EB] focus:bg-white">
                                        <input type="number" step="0.01" name="buffer_stock" value="0" required placeholder="Buffer"
                                               class="w-24 rounded-full border border-[#E2E8F0] bg-[#F1F5F9] px-3 py-1.5 text-xs font-medium text-[#1E293B] outline-none focus:border-[#2563EB] focus:bg-white">
                                        <select name="group_guid"
                                                class="rounded-full border border-[#E2E8F0] bg-[#F1F5F9] px-3 py-1.5 text-xs font-medium text-[#1E293B] outline-none focus:border-[#2563EB] focus:bg-white">
                                            <option value="">Group</option>
                                            @foreach($groups as $group)
                                                <option value="{{ $group->guid }}">{{ $group->name }}</option>
                                            @endforeach
                                        </select>
                                        <select name="category_guid"
                                                class="rounded-full border border-[#E2E8F0] bg-[#F1F5F9] px-3 py-1.5 text-xs font-medium text-[#1E293B] outline-none focus:border-[#2563EB] focus:bg-white">
                                            <option value="">Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->guid }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <select name="storage_location_guid"
                                                class="rounded-full border border-[#E2E8F0] bg-[#F1F5F9] px-3 py-1.5 text-xs font-medium text-[#1E293B] outline-none focus:border-[#2563EB] focus:bg-white">
                                            <option value="">Lokasi</option>
                                            @foreach($storageLocations as $location)
                                                <option value="{{ $location->guid }}">{{ $location->code }} - {{ $location->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 rounded-full bg-[#DCFCE7] px-3.5 py-1.5 text-xs font-semibold text-[#15803D] transition-colors hover:bg-[#BBF7D0]">
                                            + Salin
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-[#64748B]">
                                Belum ada master data reagen.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reagens->hasPages())
            <div class="mt-4 border-t border-slate-100 pt-4">
                {{ $reagens->links() }}
            </div>
        @endif
    </div>
</div>
@endsection