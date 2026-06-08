<?php

namespace App\Http\Controllers;

use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $articles = Article::query()
            ->orderByDesc('date_creation')
            ->get();

        return view('welcome', compact('articles'));
    }
}
