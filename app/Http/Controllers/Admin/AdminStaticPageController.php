<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaticPage;
use Illuminate\Http\Request;

class AdminStaticPageController extends Controller
{
    public function index()
    {
        $pages = StaticPage::all();
        return view('admin.static-pages.index', compact('pages'));
    }

    public function edit(int $id)
    {
        $page = StaticPage::findOrFail($id);
        return view('admin.static-pages.edit', compact('page'));
    }

    public function update(Request $request, int $id)
    {
        $page = StaticPage::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $page->update($validated);

        return redirect()->route('admin.static-pages.index')->with('success', 'Page content updated.');
    }
}
