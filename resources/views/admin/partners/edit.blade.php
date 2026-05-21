@extends('layouts.admin')
@section('title', 'Edit Partner - Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.partners.index') }}" class="text-indigo-600 font-bold">&larr; Kembali ke daftar Partner</a>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-8">
        <h3 class="font-black text-xl mb-4">Edit Partner</h3>

        <form action="{{ route('admin.partners.update', $partner->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-600 mb-2">Nama Partner</label>
                <input type="text" name="name" value="{{ old('name', $partner->name) }}" required
                    class="w-full border rounded-xl px-4 py-3" placeholder="Nama partner">
                @error('name') <p class="text-rose-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-600 mb-2">Logo URL</label>
                <input type="url" name="logo_url" value="{{ old('logo_url', $partner->logo_url) }}"
                    class="w-full border rounded-xl px-4 py-3" placeholder="https://placehold.co/200x200">
                @error('logo_url') <p class="text-rose-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="text-right">
                <button type="submit"
                    class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg hover:bg-indigo-700 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
