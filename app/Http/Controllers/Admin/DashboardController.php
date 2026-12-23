<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use App\Models\Tag;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'projects' => StudentProject::count(),
            'tags' => Tag::count(),
            'news' => News::count(),
            'announcements' => Announcement::count(),
            'study_programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
            'users' => User::count(),
        ];

        $recentProjects = StudentProject::with(['tags', 'studyProgram'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentProjects'));
    }
}
