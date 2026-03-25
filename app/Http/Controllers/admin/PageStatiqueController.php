<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageStatique;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageStatiqueController extends Controller
{
    public function index()
    {
        $pages = PageStatique::orderBy('titre')->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:pages_statiques',
            'contenu' => 'required',
            'est_active' => 'boolean'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['titre']);
        }

        $validated['est_active'] = $request->has('est_active');

        PageStatique::create($validated);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page créée avec succès');
    }

    public function show(PageStatique $page)
    {
        return view('admin.pages.show', compact('page'));
    }

    public function edit(PageStatique $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, PageStatique $page)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:pages_statiques,slug,' . $page->id,
            'contenu' => 'required',
            'est_active' => 'boolean'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['titre']);
        }

        $validated['est_active'] = $request->has('est_active');

        $page->update($validated);

        return redirect()->route('admin.pages.show', $page->id)
            ->with('success', 'Page mise à jour avec succès');
    }

    public function destroy(PageStatique $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')
            ->with('success', 'Page supprimée avec succès');
    }
}
