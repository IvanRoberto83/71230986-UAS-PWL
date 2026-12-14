@extends('layouts.app')
@section('title', 'Data Peralatan | Sistem Akademik')
@section('page-heading', 'Data Peralatan')
@section('page-description', 'Daftar peralatan yang terdaftar dalam sistem.')

@section('content')
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-semibold text-slate-900">Daftar Peralatan</h2>
            <p class="mt-1 text-sm text-slate-500">Informasi kode, nama, dan kondisi peralatan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('peralatan.cari') }}"
               class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-xs transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari Peralatan
            </a>
            <a href="{{ route('peralatan.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                + Tambah Peralatan
            </a>
        </div>
    </div>

    @if (session('success'))
        <div role="alert" class="mx-5 mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div role="alert" class="mx-5 mt-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3">Kode Peralatan</th>
                    <th class="px-5 py-3">Nama Peralatan</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($data as $d)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="whitespace-nowrap px-5 py-4 align-middle font-medium text-slate-700">
                            {{ $d->kodePeralatan }}
                        </td>
                        <td class="px-5 py-4 align-middle text-slate-700">
                            {{ $d->namaPeralatan }}
                        </td>
                        <td class="whitespace-nowrap px-5 py-4 text-right align-middle">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a href="{{ route('peralatan.edit', $d->kodePeralatan) }}"
                                   class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:border-indigo-200 hover:bg-indigo-50">
                                    Edit
                                </a>
                                <form action="{{ route('peralatan.destroy', $d->kodePeralatan) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data peralatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-slate-500">
                            Belum ada data peralatan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection