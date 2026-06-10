@extends('layouts.app')

@section('title', 'Nouvel article')

@push('styles')
<style>
    .article-form {
        max-width: 700px;
        margin: 3rem auto 4rem;
        padding: 0 2.5rem;
    }

    .article-form h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        color: var(--cream);
        margin-bottom: 2rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.4rem;
        color: var(--muted);
        font-size: 0.85rem;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.7rem 1rem;
        background: var(--dark2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        color: var(--cream);
        font-family: inherit;
    }

    .form-group textarea {
        min-height: 200px;
        resize: vertical;
    }

    .form-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }
</style>
@endpush

@section('content')
<nav>
    <a href="{{ route('admin.dashboard') }}" class="nav-logo">Mon<span>Blog</span></a>
    <div class="nav-links">
        <a href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </div>
</nav>

<div class="article-form">
    <h1>Nouvel article</h1>

    <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="titre">Titre</label>
            <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required>
            @error('titre')<span style="color: #e88; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="contenu">Contenu</label>
            <textarea name="contenu" id="contenu" required>{{ old('contenu') }}</textarea>
            @error('contenu')<span style="color: #e88; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="date_creation">Date de publication</label>
            <input type="date" name="date_creation" id="date_creation" value="{{ old('date_creation', date('Y-m-d')) }}" required>
            @error('date_creation')<span style="color: #e88; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="image">Image (optionnel)</label>
            <input type="file" name="image" id="image" accept="image/*">
            @error('image')<span style="color: #e88; font-size: 0.8rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn" style="border: none; cursor: pointer;">Publier</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
@endsection
