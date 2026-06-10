@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<nav>
    <a href="{{ route('home') }}" class="nav-logo">Mon<span>Blog</span></a>
</nav>

<div style="max-width: 400px; margin: 5rem auto; padding: 0 2rem;">
    <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; margin-bottom: 1.5rem; color: var(--cream);">
        Connexion admin
    </h1>

    @if ($errors->any())
        <div style="background: rgba(232,121,26,0.15); border: 1px solid var(--orange); padding: 1rem; border-radius: var(--radius); margin-bottom: 1rem; color: var(--cream);">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" style="display: flex; flex-direction: column; gap: 1rem;">
        @csrf

        <div>
            <label for="                                                      " style="display: block; margin-bottom: 0.4rem; color: var(--muted); font-size: 0.85rem;">
                Nom d'utilisateur
            </label>
            <input
                type="text"
                name="username"
                id="username"
                value="{{ old('username') }}"
                required
                style="width: 100%; padding: 0.7rem 1rem; background: var(--dark2); border: 1px solid var(--border); border-radius: var(--radius); color: var(--cream);"
            >
        </div>

        <div>
            <label for="password" style="display: block; margin-bottom: 0.4rem; color: var(--muted); font-size: 0.85rem;">
                Mot de passe
            </label>
            <input
                type="password"
                name="password"
                id="password"
                required
                style="width: 100%; padding: 0.7rem 1rem; background: var(--dark2); border: 1px solid var(--border); border-radius: var(--radius); color: var(--cream);"
            >
        </div>

        <button type="submit" class="btn" style="margin-top: 0.5rem; border: none; cursor: pointer;">
            Se connecter
        </button>
    </form>
</div>
@endsection
