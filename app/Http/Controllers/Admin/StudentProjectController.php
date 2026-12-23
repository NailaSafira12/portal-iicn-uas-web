<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use App\Models\Tag;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentProjectController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $projects = StudentProject::with(['tags', 'studyProgram'])
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('student_name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.projects.index', compact('projects', 'search'));
    }

    public function create(): View
    {
        $studyPrograms = StudyProgram::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.projects.form', [
            'project' => new StudentProject(['year' => (int) date('Y'), 'is_published' => true]),
            'studyPrograms' => $studyPrograms,
            'tags' => $tags,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);
        $data['slug'] = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : StudentProject::generateUniqueSlug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->media->store($request->file('thumbnail'), 'projects');
        }

        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $project = StudentProject::create($data);
        $project->tags()->sync($tagIds);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Portofolio proyek mahasiswa berhasil ditambahkan.');
    }

    public function edit(StudentProject $project): View
    {
        $project->load('tags');
        $studyPrograms = StudyProgram::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.projects.form', compact('project', 'studyPrograms', 'tags'));
    }

    public function update(Request $request, StudentProject $project): RedirectResponse
    {
        $data = $this->validateProject($request, $project->id);
        $data['slug'] = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : StudentProject::generateUniqueSlug($data['title'], $project->id);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('thumbnail')) {
            $this->media->delete($project->thumbnail);
            $data['thumbnail'] = $this->media->store($request->file('thumbnail'), 'projects');
        }

        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $project->update($data);
        $project->tags()->sync($tagIds);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Portofolio proyek mahasiswa berhasil diperbarui.');
    }

    public function destroy(StudentProject $project): RedirectResponse
    {
        $this->media->delete($project->thumbnail);
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Portofolio proyek mahasiswa berhasil dihapus.');
    }

    private function validateProject(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('student_projects', 'slug')->ignore($ignoreId)],
            'student_name' => ['required', 'string', 'max:150'],
            'student_nim' => ['required', 'string', 'max:30'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'repo_url' => ['nullable', 'url', 'max:255'],
            'year' => ['required', 'integer', 'min:2015', 'max:2035'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);
    }
}
