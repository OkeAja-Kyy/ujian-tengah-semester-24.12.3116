@extends('layouts.admin')
@section('title', 'Tambah Partner - Admin')
@section('page_title', 'Kelola Partner')
@section('page_subtitle', 'Tambah partner baru ke sistem.')

@section('content')
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 bg-slate-50/50 border-b">
            <a href="{{ route('admin.partners.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl font-bold text-indigo-600 hover:bg-indigo-50 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        <form action="{{ route('admin.partners.store') }}" method="POST" class="px-8 py-8">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Partner</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-5 py-3 rounded-xl border-slate-200 border bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
                @error('name')
                    <div class="text-rose-600 text-sm font-bold mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Logo URL</label>
                <input type="text" name="logo_url" value="{{ old('logo_url') }}" required placeholder="https://placehold.co/200x200"
                       class="w-full px-5 py-3 rounded-xl border-slate-200 border bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
                @error('logo_url')
                    <div class="text-rose-600 text-sm font-bold mt-2">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 active:scale-95 transition">
                Simpan Partner
            </button>
        </form>
    </div>
@endsection

