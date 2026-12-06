<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Program;
use Illuminate\Contracts\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'programCount' => Program::query()->count(),
            'articleCount' => Article::query()->count(),
            'publishedArticleCount' => Article::query()->where('status', 'published')->count(),
            'contactMessageCount' => ContactMessage::query()->count(),
        ]);
    }
}
