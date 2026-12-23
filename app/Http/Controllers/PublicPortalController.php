<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function home(): View
    {
        $setting = SiteSetting::first();
        $studyPrograms = StudyProgram::orderBy('id')->take(3)->get();
        $featuredProjects = StudentProject::with(['tags', 'studyProgram'])
            ->published()
            ->orderByDesc('is_featured')
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->take(3)
            ->get();
        $latestNews = News::published()->orderByDesc('published_at')->orderByDesc('id')->take(3)->get();
        $latestAnnouncements = Announcement::published()->orderByDesc('published_at')->orderByDesc('id')->take(3)->get();
        $facilities = Facility::orderBy('id')->take(4)->get();

        return view('public.home', compact(
            'setting',
            'studyPrograms',
            'featuredProjects',
            'latestNews',
            'latestAnnouncements',
            'facilities'
        ));
    }

    public function profile(): View
    {
        $setting = SiteSetting::first();

        return view('public.profile', compact('setting'));
    }

    public function studyPrograms(): View
    {
        $studyPrograms = StudyProgram::orderBy('id')->paginate(9);

        return view('public.study-programs.index', compact('studyPrograms'));
    }

    public function studyProgramDetail(string $slug): View
    {
        $program = StudyProgram::where('slug', $slug)->firstOrFail();
        $projects = StudentProject::with('tags')
            ->published()
            ->where('study_program_id', $program->id)
            ->orderByDesc('year')
            ->take(3)
            ->get();

        return view('public.study-programs.show', compact('program', 'projects'));
    }

    public function facilities(): View
    {
        $facilities = Facility::orderBy('id')->paginate(9);

        return view('public.facilities.index', compact('facilities'));
    }

    public function facilityDetail(string $slug): View
    {
        $facility = Facility::where('slug', $slug)->firstOrFail();

        return view('public.facilities.show', compact('facility'));
    }

    public function news(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $news = News::published()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.news.index', compact('news', 'search'));
    }

    public function newsDetail(string $slug): View
    {
        $article = News::published()->where('slug', $slug)->firstOrFail();
        $recentNews = News::published()->where('id', '!=', $article->id)->orderByDesc('published_at')->take(3)->get();

        return view('public.news.show', compact('article', 'recentNews'));
    }

    public function announcements(): View
    {
        $announcements = Announcement::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('public.announcements.index', compact('announcements'));
    }

    public function announcementDetail(string $slug): View
    {
        $announcement = Announcement::published()->where('slug', $slug)->firstOrFail();

        return view('public.announcements.show', compact('announcement'));
    }

    public function portfolio(Request $request): View
    {
        $activeTag = trim((string) $request->query('tag', ''));
        $search = trim((string) $request->query('q', ''));

        $tags = Tag::withCount(['studentProjects' => fn ($q) => $q->where('is_published', true)])
            ->orderBy('name')
            ->get();

        $projects = StudentProject::with(['tags', 'studyProgram'])
            ->published()
            ->when($activeTag !== '', function ($q) use ($activeTag) {
                $q->whereHas('tags', fn ($tq) => $tq->where('slug', $activeTag));
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('title', 'like', "%{$search}%")
                        ->orWhere('student_name', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.portfolio.index', compact('projects', 'tags', 'activeTag', 'search'));
    }

    public function portfolioDetail(string $slug): View
    {
        $project = StudentProject::with(['tags', 'studyProgram'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProjects = StudentProject::with(['tags', 'studyProgram'])
            ->published()
            ->where('id', '!=', $project->id)
            ->when($project->tags->isNotEmpty(), function ($q) use ($project) {
                $tagIds = $project->tags->pluck('id');
                $q->whereHas('tags', fn ($tq) => $tq->whereIn('tags.id', $tagIds));
            })
            ->take(3)
            ->get();

        return view('public.portfolio.show', compact('project', 'relatedProjects'));
    }
}
