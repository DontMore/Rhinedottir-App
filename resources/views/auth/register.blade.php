@extends('layout.main')
@section('title', 'Register New User')
@section('container')
<div class="min-h-screen bg-[#F8FAFC] p-6 md:p-8" style="font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">

    <div class="mx-auto max-w-4xl">
        {{-- Page Header & Action Bar --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-[22px] md:text-[24px] font-bold tracking-[-0.02em] text-[#0F172A]">
                    Register New User
                </h1>
                <p class="mt-1 text-[13px] font-normal text-[#64748B]">
                    Create a new account and assign access role.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ url()->previous() }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#F1F5F9] px-4 py-2 text-sm font-semibold text-[#334155] transition-colors hover:bg-slate-200">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
            </div>
        </div>

        {{-- Success Alert --}}
        @if(session('success'))
            <div class="mb-5 flex items-center gap-2.5 rounded-full border border-[#86EFAC] bg-[#DCFCE7] px-5 py-2.5 text-[13px] font-medium text-[#15803D]">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Error Summary Alert --}}
        @if($errors->any() || session('error'))
            <div class="mb-5 rounded-[20px] border border-red-200 bg-[#FEE2E2] px-5 py-4 text-[#DC2626]">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="text-[13px]">
                        <p class="font-bold">Registrasi gagal. Periksa kembali data yang Anda masukkan:</p>
                        @if($errors->any())
                            <ul class="mt-1.5 list-inside list-disc space-y-0.5 font-medium">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-1 font-medium">{{ session('error') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Form Card --}}
        <div class="overflow-hidden rounded-[20px] border border-slate-200/60 bg-white"
             style="box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02);">

            {{-- Card Header --}}
            <div class="flex items-center gap-3.5 border-b border-slate-100 px-6 py-5">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#DBEAFE] text-[#1D4ED8]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-[15px] font-bold text-[#0F172A]">User Information</h2>
                    <p class="text-[12px] text-[#64748B]">
                        Fields marked <span class="font-semibold text-[#DC2626]">*</span> are required
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('user.store') }}" class="space-y-6 p-6">
                @csrf

                <div class="grid gap-5 md:grid-cols-2">
                    {{-- Full Name --}}
                    <div>
                        <label for="name" class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">
                            Full Name <span class="text-[#DC2626]">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               placeholder="Enter full name"
                               class="w-full rounded-full border {{ $errors->has('name') ? 'border-red-400 bg-red-50/40' : 'border-[#E2E8F0] bg-[#F8FAFC]' }} px-4 py-2.5 text-sm text-[#0F172A] placeholder-[#94A3B8] outline-none transition focus:border-[#2563EB] focus:bg-white focus:ring-2 focus:ring-[#2563EB]/20">
                        @error('name')
                            <p class="mt-1.5 pl-2 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Username --}}
                    <div>
                        <label for="username" class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">
                            Username <span class="text-[#DC2626]">*</span>
                        </label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required
                               placeholder="Choose a username"
                               class="w-full rounded-full border {{ $errors->has('username') ? 'border-red-400 bg-red-50/40' : 'border-[#E2E8F0] bg-[#F8FAFC]' }} px-4 py-2.5 text-sm text-[#0F172A] placeholder-[#94A3B8] outline-none transition focus:border-[#2563EB] focus:bg-white focus:ring-2 focus:ring-[#2563EB]/20">
                        @error('username')
                            <p class="mt-1.5 pl-2 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">
                        Email <span class="text-[#DC2626]">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           placeholder="Enter email address"
                           class="w-full rounded-full border {{ $errors->has('email') ? 'border-red-400 bg-red-50/40' : 'border-[#E2E8F0] bg-[#F8FAFC]' }} px-4 py-2.5 text-sm text-[#0F172A] placeholder-[#94A3B8] outline-none transition focus:border-[#2563EB] focus:bg-white focus:ring-2 focus:ring-[#2563EB]/20">
                    @error('email')
                        <p class="mt-1.5 pl-2 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    {{-- Password --}}
                    <div>
                        <label for="password" class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">
                            Password <span class="text-[#DC2626]">*</span>
                        </label>
                        <input type="password" id="password" name="password" required
                               placeholder="Minimum 6 characters"
                               class="w-full rounded-full border {{ $errors->has('password') ? 'border-red-400 bg-red-50/40' : 'border-[#E2E8F0] bg-[#F8FAFC]' }} px-4 py-2.5 text-sm text-[#0F172A] placeholder-[#94A3B8] outline-none transition focus:border-[#2563EB] focus:bg-white focus:ring-2 focus:ring-[#2563EB]/20">
                        @error('password')
                            <p class="mt-1.5 pl-2 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="repassword" class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">
                            Confirm Password <span class="text-[#DC2626]">*</span>
                        </label>
                        <input type="password" id="repassword" name="repassword" required
                               placeholder="Re-enter password"
                               class="w-full rounded-full border {{ $errors->has('repassword') ? 'border-red-400 bg-red-50/40' : 'border-[#E2E8F0] bg-[#F8FAFC]' }} px-4 py-2.5 text-sm text-[#0F172A] placeholder-[#94A3B8] outline-none transition focus:border-[#2563EB] focus:bg-white focus:ring-2 focus:ring-[#2563EB]/20">
                        @error('repassword')
                            <p class="mt-1.5 pl-2 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Role (Hanya Admin, PIC, Analyst) --}}
                <div>
                    <label for="role" class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.06em] text-[#94A3B8]">
                        Role <span class="text-[#DC2626]">*</span>
                    </label>
                    <select id="role" name="role" required
                            class="w-full rounded-full border {{ $errors->has('role') ? 'border-red-400 bg-red-50/40' : 'border-[#E2E8F0] bg-[#F8FAFC]' }} px-4 py-2.5 text-sm text-[#0F172A] outline-none transition focus:border-[#2563EB] focus:bg-white focus:ring-2 focus:ring-[#2563EB]/20">
                        <option value="">Select a role</option>
                        <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="PIC" {{ old('role') == 'PIC' ? 'selected' : '' }}>PIC</option>
                        <option value="Analis" {{ old('role') == 'Analis' ? 'selected' : '' }}>Analyst</option>
                    </select>
                    @error('role')
                        <p class="mt-1.5 pl-2 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                    @enderror

                    {{-- Role Description Chips (Soft Pastel) --}}
                    <div class="mt-4 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl bg-[#DBEAFE]/60 px-4 py-3">
                            <p class="text-xs font-bold text-[#1D4ED8]">Admin</p>
                            <p class="mt-0.5 text-[11px] text-[#1D4ED8]/80">Full management of stock & users</p>
                        </div>
                        <div class="rounded-2xl bg-[#FEF3C7]/70 px-4 py-3">
                            <p class="text-xs font-bold text-[#B45309]">PIC</p>
                            <p class="mt-0.5 text-[11px] text-[#B45309]/80">Person in charge — approval & monitoring</p>
                        </div>
                        <div class="rounded-2xl bg-[#DCFCE7]/70 px-4 py-3">
                            <p class="text-xs font-bold text-[#15803D]">Analyst</p>
                            <p class="mt-0.5 text-[11px] text-[#15803D]/80">Logbook & reagent usage</p>
                        </div>
                    </div>
                </div>

                {{-- Submit Action --}}
                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ url()->previous() }}"
                       class="inline-flex items-center rounded-full bg-[#F1F5F9] px-5 py-2.5 text-sm font-semibold text-[#334155] transition-colors hover:bg-slate-200">
                        Cancel
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-full bg-[#2563EB] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#2563EB]/30">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Register User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection