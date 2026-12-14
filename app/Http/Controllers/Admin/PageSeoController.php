<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use App\Support\MediaUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageSeoController extends Controller
{
    public function index(): View
    {
        PageSeo::ensureDefaults();

        return view('admin.seo.index', [
            'pages' => PageSeo::query()->orderBy('id')->get(),
        ]);
    }

    public function edit(PageSeo $pageSeo): View
    {
        return view('admin.seo.edit', [
            'pageSeo' => $pageSeo,
            'robotsOptions' => PageSeo::ROBOTS_OPTIONS,
        ]);
    }

    public function update(Request $request, PageSeo $pageSeo): RedirectResponse
    {
        $validated = $request->validate([
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'og_image_file' => ['nullable', 'image', 'max:4096'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'robots' => ['required', 'string', Rule::in(array_keys(PageSeo::ROBOTS_OPTIONS))],
        ]);

        $ogImage = MediaUrl::storeUpload(
            $request->file('og_image_file'),
            'seo',
            $pageSeo->og_image,
            $validated['og_image'] ?? null,
        );

        $pageSeo->update([
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] ?? null,
            'og_title' => $validated['og_title'] ?? null,
            'og_description' => $validated['og_description'] ?? null,
            'og_image' => $ogImage,
            'canonical_url' => $validated['canonical_url'] ?? null,
            'robots' => $validated['robots'],
        ]);

        return redirect()
            ->route('admin.seo.index')
            ->with('success', 'SEO settings updated for '.$pageSeo->page_name.'.');
    }
}
