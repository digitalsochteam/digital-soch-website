<?php

namespace App\Http\Controllers;

use App\Models\PageSeo;
use Illuminate\Http\Request;

class PageSeoController extends Controller
{
    public function index()
    {
        // Make sure every managed page has a row, even on a fresh database
        foreach (array_keys(PageSeo::PAGES) as $page) {
            PageSeo::firstOrCreate(['page' => $page]);
        }

        $pages = PageSeo::whereIn('page', array_keys(PageSeo::PAGES))->get()
            ->sortBy(fn($seo) => array_search($seo->page, array_keys(PageSeo::PAGES)));

        return view('backend.page-seo.list', compact('pages'));
    }

    public function edit(PageSeo $pageSeo)
    {
        return view('backend.page-seo.edit', ['detail' => $pageSeo]);
    }

    public function update(Request $request, PageSeo $pageSeo)
    {
        $data = $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_tags' => 'nullable|string',
        ]);

        $pageSeo->update($data);

        return redirect()->route('page-seo.index')->with('success', $pageSeo->label() . ' SEO updated.');
    }
}
