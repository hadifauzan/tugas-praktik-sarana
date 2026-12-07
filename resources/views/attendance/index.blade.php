@extends('layouts.app')

@section('content')
    @php
        $selectedEmployeeId = old('employee_id', session('selected_employee_id'));
    @endphp

    {{-- Alert Notifications --}}
    @if (session('success'))
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <div class="text-sm font-medium">{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-900 shadow-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
            <div class="text-sm font-medium">{{ session('error') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-900 shadow-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            <ul class="list-disc pl-4 text-sm font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Summary Statistics --}}
    <section aria-label="Ringkasan Kehadiran Hari Ini" class="mb-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Total Karyawan OS</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $employees->count() }}</p>
            <p class="mt-1 text-xs text-slate-500">Aktif terdaftar</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Lokasi Penempatan</p>
            <p class="mt-1 text-2xl font-bold text-indigo-600">{{ $sites->count() }}</p>
            <p class="mt-1 text-xs text-slate-500">Site aktif</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Absen Masuk Hari Ini</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $todayPresentCount }}</p>
            <p class="mt-1 text-xs text-slate-500">Dari {{ $employees->count() }} karyawan</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Absen Pulang Hari Ini</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $todayCheckedOutCount }}</p>
            <p class="mt-1 text-xs text-slate-500">Selesai shift hari ini</p>
        </div>
    </section>

    {{-- Main Two-Column Grid: Attendance Form + Employee Directory --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Attendance Form --}}
        <section class="lg:col-span-5">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
                <div class="mb-4 border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-slate-900 sm:text-lg">Form Absensi Karyawan</h2>
                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                        Pilih karyawan dari daftar lalu tekan tombol Absen Masuk atau Absen Pulang.
                    </p>
                </div>

                <form method="POST" action="{{ route('attendance.check-in') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="employee_id" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Pilih Karyawan
                        </label>
                        <select
                            id="employee_id"
                            name="employee_id"
                            required
                            class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 shadow-2xs transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
                        >
                            <option value="">-- Pilih ID &amp; Nama Karyawan --</option>
                            @foreach ($employees as $employee)
                                <option
                                    value="{{ $employee->id }}"
                                    @selected((string) $selectedEmployeeId === (string) $employee->id)
                                >
                                    [{{ $employee->employee_code }}] {{ $employee->name }} &mdash; {{ $employee->site }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Selected Employee Live Status Card --}}
                    <div id="employee-preview" class="hidden rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-xs font-semibold tracking-wide text-indigo-600 uppercase" id="preview-code"></p>
                                <p class="text-sm font-bold text-slate-900" id="preview-name"></p>
                                <p class="mt-0.5 text-xs text-slate-600" id="preview-site"></p>
                            </div>
                            <span id="preview-badge" class="inline-flex shrink-0 items-center rounded-full px-2.5 py-1 text-xs font-semibold"></span>
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-2 border-t border-slate-200/80 pt-3 text-xs">
                            <div>
                                <span class="text-slate-500">Jam Masuk:</span>
                                <span id="preview-in" class="ml-1 font-semibold text-slate-800">-</span>
                            </div>
                            <div>
                                <span class="text-slate-500">Jam Pulang:</span>
                                <span id="preview-out" class="ml-1 font-semibold text-slate-800">-</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <button
                            type="submit"
                            formaction="{{ route('attendance.check-in') }}"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 focus:outline-none active:scale-[0.99]"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            <span>Absen Masuk</span>
                        </button>

                        <button
                            type="submit"
                            formaction="{{ route('attendance.check-out') }}"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-amber-600 px-4 py-3.5 text-sm font-semibold text-white shadow-xs transition hover:bg-amber-700 focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:outline-none active:scale-[0.99]"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Absen Pulang</span>
                        </button>
                    </div>

                    <p class="rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-500">
                        Tanggal dan waktu absensi dicatat secara otomatis oleh sistem. Karyawan hanya dapat melakukan 1x absen masuk dan 1x absen pulang per hari.
                    </p>
                </form>
            </div>
        </section>

        {{-- Employee Directory --}}
        <section class="lg:col-span-7">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
                <div class="mb-4 flex flex-col gap-1 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 sm:text-lg">Data Karyawan Outsourcing</h2>
                        <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                            Daftar karyawan terdaftar beserta lokasi penempatan (site) dan status hari ini.
                        </p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                        {{ $employees->count() }} Karyawan
                    </span>
                </div>

                {{-- Desktop Employee Table --}}
                <div class="hidden overflow-x-auto sm:block">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead>
                            <tr class="text-xs font-semibold tracking-wider text-slate-500 uppercase">
                                <th class="py-2.5 pr-3">ID Karyawan</th>
                                <th class="px-3 py-2.5">Nama Lengkap</th>
                                <th class="px-3 py-2.5">Lokasi Penempatan (Site)</th>
                                <th class="py-2.5 pl-3 text-right">Status Hari Ini</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($employees as $employee)
                                @php
                                    $todayRecord = $employee->todayAttendance;
                                @endphp
                                <tr class="transition hover:bg-slate-50">
                                    <td class="py-3 pr-3 font-mono text-xs font-semibold text-indigo-700">
                                        {{ $employee->employee_code }}
                                    </td>
                                    <td class="px-3 py-3 font-medium text-slate-900">
                                        <button
                                            type="button"
                                            data-select-employee="{{ $employee->id }}"
                                            class="cursor-pointer text-left hover:text-indigo-600 hover:underline"
                                            title="Pilih {{ $employee->name }} pada form absensi"
                                        >
                                            {{ $employee->name }}
                                        </button>
                                    </td>
                                    <td class="px-3 py-3 text-xs text-slate-600">
                                        {{ $employee->site }}
                                    </td>
                                    <td class="py-3 pl-3 text-right">
                                        @if ($todayRecord?->check_out_at)
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                                Sudah Pulang
                                            </span>
                                        @elseif ($todayRecord?->check_in_at)
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                                Sudah Masuk
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                                                Belum Absen
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Employee Cards --}}
                <div class="space-y-2.5 sm:hidden">
                    @foreach ($employees as $employee)
                        @php
                            $todayRecord = $employee->todayAttendance;
                        @endphp
                        <button
                            type="button"
                            data-select-employee="{{ $employee->id }}"
                            class="flex w-full items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3 text-left transition active:bg-indigo-50"
                        >
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-bold text-indigo-700">{{ $employee->employee_code }}</span>
                                    <span class="truncate text-sm font-semibold text-slate-900">{{ $employee->name }}</span>
                                </div>
                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $employee->site }}</p>
                            </div>
                            @if ($todayRecord?->check_out_at)
                                <span class="shrink-0 rounded-full bg-slate-200 px-2.5 py-1 text-[11px] font-semibold text-slate-700">
                                    Sudah Pulang
                                </span>
                            @elseif ($todayRecord?->check_in_at)
                                <span class="shrink-0 rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-800">
                                    Sudah Masuk
                                </span>
                            @else
                                <span class="shrink-0 rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-semibold text-amber-800">
                                    Belum Absen
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    {{-- Attendance History & Recap Section --}}
    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
        <div class="flex flex-col gap-4 border-b border-slate-100 pb-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900 sm:text-lg">Riwayat &amp; Rekap Absensi</h2>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                    Menampilkan catatan kehadiran karyawan beserta filter tanggal dan lokasi penempatan (site).
                </p>
            </div>

            {{-- Filter Bar --}}
            <form method="GET" action="{{ route('attendance.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:flex lg:items-end">
                <div>
                    <label for="filter_date" class="mb-1 block text-xs font-semibold text-slate-600">
                        Filter Tanggal
                    </label>
                    <input
                        id="filter_date"
                        type="date"
                        name="date"
                        value="{{ $dateFilter ?? '' }}"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="filter_site" class="mb-1 block text-xs font-semibold text-slate-600">
                        Filter Site
                    </label>
                    <select
                        id="filter_site"
                        name="site"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
                    >
                        <option value="">Semua Site</option>
                        @foreach ($sites as $site)
                            <option value="{{ $site }}" @selected($siteFilter === $site)>
                                {{ $site }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 focus:outline-none lg:flex-none"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span>Terapkan</span>
                    </button>

                    @if ($dateFilter !== null || $siteFilter !== null)
                        <a
                            href="{{ route('attendance.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Active Filter Summary Pill --}}
        @if ($dateFilter !== null || $siteFilter !== null)
            <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                <span class="font-semibold">Filter aktif:</span>
                @if ($dateFilter !== null)
                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 font-medium text-indigo-700">
                        Tanggal: {{ \Illuminate\Support\Carbon::parse($dateFilter)->locale('id')->translatedFormat('d M Y') }}
                    </span>
                @endif
                @if ($siteFilter !== null)
                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 font-medium text-indigo-700">
                        Site: {{ $siteFilter }}
                    </span>
                @endif
                <span class="text-slate-500">({{ $attendances->total() }} data ditemukan)</span>
            </div>
        @endif

        @if ($attendances->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-10 text-center">
                <p class="text-sm font-semibold text-slate-700">Belum ada data riwayat absensi</p>
                <p class="mt-1 text-xs text-slate-500">
                    @if ($dateFilter !== null || $siteFilter !== null)
                        Tidak ditemukan data absensi untuk kombinasi tanggal dan site yang dipilih.
                    @else
                        Silakan pilih karyawan di atas dan lakukan Absen Masuk untuk mencatat kehadiran.
                    @endif
                </p>
            </div>
        @else
            {{-- Desktop Attendance History Table --}}
            <div class="mt-4 hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                            <th class="rounded-l-lg px-3 py-3">ID</th>
                            <th class="px-3 py-3">Nama Karyawan</th>
                            <th class="px-3 py-3">Site Penempatan</th>
                            <th class="px-3 py-3">Tanggal</th>
                            <th class="px-3 py-3">Jam Masuk</th>
                            <th class="px-3 py-3">Jam Pulang</th>
                            <th class="rounded-r-lg px-3 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($attendances as $attendance)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-3 py-3.5 font-mono text-xs font-semibold text-indigo-700">
                                    {{ $attendance->employee->employee_code }}
                                </td>
                                <td class="px-3 py-3.5 font-semibold text-slate-900">
                                    {{ $attendance->employee->name }}
                                </td>
                                <td class="px-3 py-3.5 text-xs text-slate-600">
                                    {{ $attendance->employee->site }}
                                </td>
                                <td class="px-3 py-3.5 text-slate-700">
                                    {{ $attendance->attendance_date->locale('id')->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-3 py-3.5 font-mono text-xs font-semibold text-emerald-700">
                                    {{ $attendance->check_in_at ? $attendance->check_in_at->format('H:i:s') . ' WIB' : '-' }}
                                </td>
                                <td class="px-3 py-3.5 font-mono text-xs font-semibold text-amber-700">
                                    {{ $attendance->check_out_at ? $attendance->check_out_at->format('H:i:s') . ' WIB' : '-' }}
                                </td>
                                <td class="px-3 py-3.5 text-right">
                                    @if ($attendance->check_out_at)
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                            Sedang Bertugas
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Attendance History Cards --}}
            <div class="mt-4 space-y-3 md:hidden">
                @foreach ($attendances as $attendance)
                    <article class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-bold text-indigo-700">
                                        {{ $attendance->employee->employee_code }}
                                    </span>
                                    <h3 class="text-sm font-bold text-slate-900">
                                        {{ $attendance->employee->name }}
                                    </h3>
                                </div>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    {{ $attendance->employee->site }}
                                </p>
                            </div>
                            @if ($attendance->check_out_at)
                                <span class="shrink-0 rounded-full bg-slate-200 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                                    Selesai
                                </span>
                            @else
                                <span class="shrink-0 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-800">
                                    Sedang Bertugas
                                </span>
                            @endif
                        </div>

                        <div class="mt-3 grid grid-cols-3 gap-2 border-t border-slate-200/80 pt-3 text-xs">
                            <div>
                                <p class="text-[11px] text-slate-500">Tanggal</p>
                                <p class="font-semibold text-slate-800">
                                    {{ $attendance->attendance_date->locale('id')->translatedFormat('d M Y') }}
                                </p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-500">Jam Masuk</p>
                                <p class="font-mono font-semibold text-emerald-700">
                                    {{ $attendance->check_in_at ? $attendance->check_in_at->format('H:i:s') : '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-500">Jam Pulang</p>
                                <p class="font-mono font-semibold text-amber-700">
                                    {{ $attendance->check_out_at ? $attendance->check_out_at->format('H:i:s') : '-' }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($attendances->hasPages())
                <div class="mt-5 border-t border-slate-100 pt-4">
                    {{ $attendances->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const employeeStatuses = @json($employeeStatuses);
            const selectEl = document.getElementById('employee_id');
            const previewEl = document.getElementById('employee-preview');
            const previewCode = document.getElementById('preview-code');
            const previewName = document.getElementById('preview-name');
            const previewSite = document.getElementById('preview-site');
            const previewBadge = document.getElementById('preview-badge');
            const previewIn = document.getElementById('preview-in');
            const previewOut = document.getElementById('preview-out');

            function updateEmployeePreview() {
                const selectedId = selectEl ? selectEl.value : '';
                const info = selectedId ? employeeStatuses[selectedId] : null;

                if (!info || !previewEl) {
                    if (previewEl) {
                        previewEl.classList.add('hidden');
                    }
                    return;
                }

                previewCode.textContent = info.code;
                previewName.textContent = info.name;
                previewSite.textContent = info.site;
                previewIn.textContent = info.check_in_time ? info.check_in_time + ' WIB' : '-';
                previewOut.textContent = info.check_out_time ? info.check_out_time + ' WIB' : '-';

                previewBadge.className = 'inline-flex shrink-0 items-center rounded-full px-2.5 py-1 text-xs font-semibold';
                if (info.has_checked_out) {
                    previewBadge.classList.add('bg-slate-200', 'text-slate-700');
                    previewBadge.textContent = 'Sudah Pulang';
                } else if (info.has_checked_in) {
                    previewBadge.classList.add('bg-emerald-100', 'text-emerald-800');
                    previewBadge.textContent = 'Sudah Masuk';
                } else {
                    previewBadge.classList.add('bg-amber-100', 'text-amber-800');
                    previewBadge.textContent = 'Belum Absen';
                }

                previewEl.classList.remove('hidden');
            }

            if (selectEl) {
                selectEl.addEventListener('change', updateEmployeePreview);
                updateEmployeePreview();
            }

            document.querySelectorAll('[data-select-employee]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const id = button.getAttribute('data-select-employee');
                    if (selectEl && id) {
                        selectEl.value = id;
                        updateEmployeePreview();
                        selectEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            });

            const clockEl = document.getElementById('live-clock');
            if (clockEl) {
                setInterval(function () {
                    const now = new Date();
                    const formatted = now.toLocaleTimeString('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        hour12: false,
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                    }).replace(/\./g, ':');
                    clockEl.textContent = formatted;
                }, 1000);
            }
        })();
    </script>
@endpush
