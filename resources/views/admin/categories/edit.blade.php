@extends('layouts.admin')
@section('title', 'Edit Kategori - Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.categories.index') }}" class="text-indigo-600 font-bold">&larr; Kembali ke daftar kategori</a>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-8">
        <h3 class="font-black text-xl mb-4">Edit Kategori</h3>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-600 mb-2">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                    class="w-full border rounded-xl px-4 py-3" placeholder="Nama kategori">
                @error('name') <p class="text-rose-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-600 mb-2">Slug Otomatis</label>
                <input type="text" value="{{ $category->slug }}" readonly
                    class="w-full border rounded-xl px-4 py-3 bg-slate-50 text-slate-500">
            </div>

            <div class="text-right">
                <button type="submit"
                    class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg hover:bg-indigo-700 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection