@extends('layouts.admin')

@section('page-title', 'Manajemen Tag Proyek')

@section('content')
<div class="flex justify-end mb-5">
    <a href="{{ route('admin.tags.create') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">+ Tambah Tag</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Nama Tag</th>
                    <th class="px-5 py-3">Slug</th>
                    <th class="px-5 py-3">Jumlah Proyek</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($tags as $tag)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-slate-900">#{{ $tag->name }}</td>
                        <td class="px-5 py-3 text-slate-500">{{ $tag->slug }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $tag->student_projects_count }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.tags.edit', $tag) }}" class="text-indigo-600 font-semibold hover:underline">Edit</a>
                            <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tag ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $tags->links() }}</div>
@endsection
