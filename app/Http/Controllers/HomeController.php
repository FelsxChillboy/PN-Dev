<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Post;
use App\Models\Question;
use App\Models\User;
use App\Models\Visual;

class HomeController extends Controller
{
    public function index()
    {
        $latestPosts = Post::published()->latest('published_at')->take(3)->get();
        $memberCount = Member::count();
        $visuals = Visual::pluck('value', 'key')->toArray();

        return view('home', compact('latestPosts', 'memberCount', 'visuals'));
    }

    public function dashboard()
    {
        $stats = [
            'members' => Member::count(),
            'posts' => Post::count(),
            'categories' => Category::count(),
            'questions' => Question::count(),
            'exams' => Exam::count(),
            'examAttempts' => ExamAttempt::where('status', 'completed')->count(),
            'users' => User::count(),
            'galleries' => Gallery::count(),
        ];

        $latestMembers = Member::latest()->take(5)->get();
        $recentExams = ExamAttempt::with(['exam', 'user'])
            ->where('status', 'completed')
            ->latest()
            ->take(5)
            ->get();

        $memberByStatus = [
            'Aktif' => Member::where('status', 'active')->count(),
            'Tidak Aktif' => Member::where('status', 'inactive')->count(),
        ];

        return view('admin.dashboard', compact('stats', 'latestMembers', 'recentExams', 'memberByStatus'));
    }
}
