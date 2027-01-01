@extends('layout.main')

@section('title', 'Master Data Reagen')

@section('container')
<div class="p-6">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Master Data Reagen</h1>
            <p class="mt-1 text-sm text-slate-500">Katalog reagen global untuk seluruh organisasi.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="mb-4 text-lg font-bold text-slate-800">Tambah Master Reagen</h2>
        <form method="POST" action="{{ route('master-data-reagen.store') }}" class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-semibold">Catalog Number</label>
                <input name="noCatalog" value="{{ old('noCatalog') }}" required class="w-full rounded-lg border px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Nama Reagen</label>
                <input name="nameReagen" value="{{ old('nameReagen') }}" required class="w-full rounded-lg border px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Merk</label>
                <input name="merk" value="{{ old('merk') }}" class="w-full rounded-lg border px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Pack Size</label>
                <input name="packSize" value="{{ old('packSize') }}" class="w-full rounded-lg border px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Bentuk Reagen</label>
                <select name="reagent_form" class="w-full rounded-lg border px-3 py-2">
                    <option value="">-- Pilih --</option>
                    @foreach(['liquid' => 'Liquid', 'solid' => 'Solid', 'crystal' => 'Crystal'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('reagent_form') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Signal Word</label>
                <select name="signal_word" class="w-full rounded-lg border px-3 py-2">
                    <option value="">-- Pilih --</option>
                    @foreach(['Danger', 'Warning', 'None'] as $value)
                        <option value="{{ $value }}" @selected(old('signal_word') === $value)>{{ $value }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Legacy MSDS</label>
                <input name="msds" value="{{ old('msds') }}" class="w-full rounded-lg border px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Status</label>
                <select name="is_active" class="w-full rounded-lg border px-3 py-2">
                    <option value="1">Aktif</option>
                    <option value="0" @selected(old('is_active') === '0')>Tidak Aktif</option>
                </select>
            </div>

            @if(auth()->user()->role === 'superadmin')
                <div>
                    <label class="mb-1 block text-sm font-semibold">Organisasi Tujuan</label>
                    <select name="organization_guid" class="w-full rounded-lg border px-3 py-2">
                        <option value="">-- Pilih Organisasi --</option>
                        @foreach($organizations as $organization)
                            <option value="{{ $organization->guid }}" @selected(old('organization_guid') === $organization->guid)>{{ $organization->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 lg:col-span-4">
                    <label class="flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="adopt_to_my_organization" value="1">
                        Langsung salin ke organisasi pilihan
                    </label>
                </div>
            @elseif(in_array(auth()->user()->role, ['PIC', 'Admin'], true) && auth()->user()->organization_guid)
                <div class="md:col-span-2 lg:col-span-4">
                    <label class="flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="adopt_to_my_organization" value="1">
                        Langsung salin ke organisasi saya
                    </label>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold">Price</label>
                    <input type="number" step="0.01" name="price" value="0" class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold">Buffer Stock</label>
                    <input type="number" step="0.01" name="buffer_stock" value="0" class="w-full rounded-lg border px-3 py-2">
                </div>
            @endif

            <div class="md:col-span-2 lg:col-span-4">
                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-bold text-white">Simpan Master</button>
            </div>
        </form>
    </div>

    <form method="GET" class="mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor katalog, nama, atau merk" class="w-full max-w-md rounded-lg border px-3 py-2">
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3">Catalog</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Merk</th>
                    <th class="px-4 py-3">Pack Size</th>
                    <th class="px-4 py-3">Adopsi</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reagens as $master)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-semibold">{{ $master->noCatalog }}</td>
                        <td class="px-4 py-3">{{ $master->nameReagen }}</td>
                        <td class="px-4 py-3">{{ $master->merk ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $master->packSize ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $master->reagens_count }} organisasi</td>
                        <td class="px-4 py-3">
                            @if(in_array(auth()->user()->role, ['PIC', 'Admin', 'superadmin'], true))
                                <form method="POST" action="{{ route('master-data-reagen.adopt', $master->guid) }}" class="flex flex-wrap items-end gap-2">
                                    @csrf
                                    @if(auth()->user()->role === 'superadmin')
                                        <select name="organization_guid" required class="rounded border px-2 py-1">
                                            <option value="">Pilih Organisasi</option>
                                            @foreach($organizations as $organization)
                                                <option value="{{ $organization->guid }}">{{ $organization->name }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                    <input type="number" step="0.01" name="price" value="0" required class="w-24 rounded border px-2 py-1" placeholder="Price">
                                    <input type="number" step="0.01" name="buffer_stock" value="0" required class="w-24 rounded border px-2 py-1" placeholder="Buffer">
                                    <select name="group_guid" class="rounded border px-2 py-1">
                                        <option value="">Group</option>
                                        @foreach($groups as $group)
                                            <option value="{{ $group->guid }}">{{ $group->name }}</option>
                                        @endforeach
                                    </select>
                                    <select name="category_guid" class="rounded border px-2 py-1">
                                        <option value="">Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->guid }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <select name="storage_location_guid" class="rounded border px-2 py-1">
                                        <option value="">Lokasi</option>
                                        @foreach($storageLocations as $location)
                                            <option value="{{ $location->guid }}">{{ $location->code }} - {{ $location->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white">Salin</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada master data reagen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $reagens->links() }}</div>
</div>
@endsection
