@extends('layouts.app')

@section('title', $article->titre)

@push('styles')
<style>
    .article-page {
        max-width: 720px;
        margin: 0 auto;
        padding: 3rem 2.5rem 4rem;
    }

    .article-page .meta {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--muted);
        margin-bottom: 1rem;
    }

    .article-page h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(2rem, 5vw, 3rem);
        line-height: 1.15;
        color: var(--cream);
        margin-bottom: 1.5rem;
    }

    .article-page .cover {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: var(--radius);
        margin-bottom: 2rem;
    }

    .article-page .content {
        color: var(--cream);
        line-height: 1.8;
        font-size: 1rem;
        white-space: pre-wrap;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 2.5rem;
        font-size: 0.85rem;
        color: var(--orange);
    }
</style>
@endpush

@section('content')
<nav>
    <a href="{{ route('home') }}" class="nav-logo">Mon<span>Blog</span></a>
    <div class="nav-links">
        <a href="{{ route('home') }}">Articles</a>
        @auth
            <a href="{{ route('admin.dashboard') }}">Admin</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline">Connexion</a>
        @endauth
    </div>
</nav>

<article class="article-page">
    <span class="meta">{{ $article->date_creation->format('d M Y') }}</span>
    <h1>{{ $article->titre }}</h1>

    @if ($article->image)
        <img class="cover" src="{{ $article->image_url }}" alt="{{ $article->titre }}">
    @endif

    <div class="content">{{ $article->contenu }}</div>

    <a class="back-link" href="{{ route('home') }}">
        ← Retour aux articles
    </a>
</article>
@endsection
