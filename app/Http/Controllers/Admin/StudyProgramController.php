<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}

    public function index(): View
    {
        $studyPrograms = StudyProgram::orderBy('id')->paginate(10);

        return view('admin.study-programs.index', compact('studyPrograms'));
    }

    public function create(): View
    {
        return view('admin.study-programs.form', ['program' => new StudyProgram(['degree_level' => 'S1', 'accreditation' => 'Baik Sekali'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('study_programs', 'slug')],
            'degree_level' => ['required', 'string', 'max:20'],
            'accreditation' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string'],
            'career_prospects' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['slug'] = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : StudyProgram::generateUniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->media->store($request->file('image'), 'study-programs');
        }

        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', ['program' => $studyProgram]);
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('study_programs', 'slug')->ignore($studyProgram->id)],
            'degree_level' => ['required', 'string', 'max:20'],
            'accreditation' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string'],
            'career_prospects' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['slug'] = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : StudyProgram::generateUniqueSlug($data['name'], $studyProgram->id);

        if ($request->hasFile('image')) {
            $this->media->delete($studyProgram->image);
            $data['image'] = $this->media->store($request->file('image'), 'study-programs');
        }

        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->media->delete($studyProgram->image);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
