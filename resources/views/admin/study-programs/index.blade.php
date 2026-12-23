@extends('layouts.admin')

@section('page-title', 'Manajemen Program Studi')

@section('content')
<div class="flex justify-end mb-5">
    <a href="{{ route('admin.study-programs.create') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">+ Tambah Program Studi</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Program Studi</th>
                    <th class="px-5 py-3">Jenjang</th>
                    <th class="px-5 py-3">Akreditasi</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($studyPrograms as $program)
                    <tr>
                        <td class="px-5 py-3">
                            <div class="font-semibold text-slate-900">{{ $program->name }}</div>
                            <div class="text-xs text-slate-400">/{{ $program->slug }}</div>
                        </td>
                        <td class="px-5 py-3 text-slate-600">{{ $program->degree_level }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $program->accreditation }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.study-programs.edit', $program) }}" class="text-indigo-600 font-semibold hover:underline">Edit</a>
                            <form action="{{ route('admin.study-programs.destroy', $program) }}" method="POST" class="inline" onsubmit="return confirm('Hapus program studi ini?')">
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
<div class="mt-4">{{ $studyPrograms->links() }}</div>
@endsection
