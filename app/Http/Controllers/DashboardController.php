<?php

namespace App\Http\Controllers;

use App\Models\Article;

class DashboardController extends Controller
{
    public function index()
    {
        $articles = Article::query()
            ->orderByDesc('date_creation')
            ->get();

        return view('admin.dashboard', compact('articles'));
    }
}
