<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function show(Article $article): View
    {
        return view('articles.show', compact('article'));
    }

    public function create(): View
    {
        return view('articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'contenu' => ['required', 'string'],
            'date_creation' => ['required', 'date'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['image'] = $this->storeImage($request);

        Article::create($data);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Article créé avec succès.');
    }

    public function edit(Article $article): View
    {
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'contenu' => ['required', 'string'],
            'date_creation' => ['required', 'date'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($article->image);
            $data['image'] = $this->storeImage($request);
        } else {
            unset($data['image']);
        }

        $article->update($data);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Article modifié avec succès.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->deleteImage($article->image);
        $article->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Article supprimé.');
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $uploadPath = public_path('uploads');

        if (! is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $file = $request->file('image');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move($uploadPath, $filename);

        return $filename;
    }

    private function deleteImage(?string $image): void
    {
        if ($image && file_exists(public_path('uploads/'.$image))) {
            unlink(public_path('uploads/'.$image));
        }
    }
}
