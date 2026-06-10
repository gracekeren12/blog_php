@extends('layouts.app')

@section('title', 'Dashboard admin')

@push('styles')
<style>
    .dashboard {
        max-width: 900px;
        margin: 0 auto;
        padding: 3rem 2.5rem 4rem;
    }

    .dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .dashboard-header h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        color: var(--cream);
    }

    .dashboard-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .btn-danger {
        background: transparent;
        border: 1px solid #c44;
        color: #e88;
        padding: 0.4rem 0.9rem;
        border-radius: var(--radius);
        font-size: 0.8rem;
        cursor: pointer;
    }

    .btn-danger:hover { background: rgba(204, 68, 68, 0.15); }

    .btn-sm {
        padding: 0.4rem 0.9rem;
        font-size: 0.8rem;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        background: var(--dark2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }

    .admin-table th,
    .admin-table td {
        padding: 1rem 1.2rem;
        text-align: left;
        border-bottom: 1px solid var(--border);
    }

    .admin-table th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--muted);
        background: var(--dark3);
    }

    .admin-table td {
        font-size: 0.9rem;
        color: var(--cream);
    }

    .admin-table tr:last-child td { border-bottom: none; }

    .article-title-cell {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .table-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .empty-dashboard {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--muted);
        background: var(--dark2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
    }

    .logout-form { display: inline; }
</style>
@endpush

@section('content')
<nav>
    <a href="{{ route('home') }}" class="nav-logo">Mon<span>Blog</span></a>
    <div class="nav-links">
        <a href="{{ route('home') }}">Voir le site</a>
        <span style="color: var(--muted); font-size: 0.85rem;">{{ auth()->user()->username }}</span>
    </div>
</nav>

<div class="dashboard">
    @if (session('success'))
        <div style="background: rgba(232,121,26,0.15); border: 1px solid var(--orange); padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem; color: var(--cream);">
            {{ session('success') }}
        </div>
    @endif

    <div class="dashboard-header">
        <h1>Dashboard admin</h1>
        <div class="dashboard-actions">
            <a href="{{ route('articles.create') }}" class="btn">+ Nouvel article</a>
            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline" style="cursor: pointer; border: none;">Déconnexion</button>
            </form>
        </div>
    </div>

    @if ($articles->isEmpty())
        <div class="empty-dashboard">
            <p style="margin-bottom: 1rem;">Aucun article pour le moment.</p>
            <a href="{{ route('articles.create') }}" class="btn">Écrire le premier article</a>
        </div>
    @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                    <tr>
                        <td class="article-title-cell">{{ $article->titre }}</td>
                        <td>{{ $article->date_creation->format('d/m/Y') }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('articles.show', $article) }}" class="btn btn-outline btn-sm">Voir</a>
                                <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm">Modifier</a>
                                <form method="POST" action="{{ route('articles.destroy', $article) }}" onsubmit="return confirm('Supprimer cet article ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
