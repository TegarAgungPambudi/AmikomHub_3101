@extends('layouts.admin')
@section('title', 'Kelola Kategori - Admin')

@section('content')
    <div class="mb-6 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <form method="GET" class="w-full md:max-w-md">
            <label class="block text-sm font-bold text-slate-500 mb-2">Cari Kategori</label>
            <div class="flex gap-3">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nama atau slug kategori..."
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none">
                <button type="submit" class="px-5 py-3 rounded-2xl bg-slate-900 text-white font-bold hover:bg-slate-800 transition">Cari</button>
            </div>
        </form>

        <a href="{{ route('admin.categories.create') }}"
            class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 active:scale-95 transition text-center">
            + Tambah Kategori Baru
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                    <tr>
                        <th class="px-8 py-4 w-16">No</th>
                        <th class="px-8 py-4">Nama</th>
                        <th class="px-8 py-4">Slug</th>
                        <th class="px-8 py-4">Dibuat</th>
                        <th class="px-8 py-4">Diperbarui</th>
                        <th class="px-8 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y border-t">
                    @forelse($categories as $index => $category)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-8 py-6 font-bold text-slate-400">{{ $categories->firstItem() + $index }}</td>
                            <td class="px-8 py-6 font-black text-slate-800">{{ $category->name }}</td>
                            <td class="px-8 py-6 text-slate-500">{{ $category->slug }}</td>
                            <td class="px-8 py-6 text-slate-500">{{ optional($category->created_at)->format('d M Y H:i') }}</td>
                            <td class="px-8 py-6 text-slate-500">{{ optional($category->updated_at)->format('d M Y H:i') }}</td>
                            <td class="px-8 py-6">
                                <div class="flex gap-2">
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 00-2 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-10 text-center text-slate-500">Belum ada kategori yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-8 py-6 bg-slate-50/50 border-t items-center">
            {{ $categories->links() }}
        </div>
    </div>
@endsection