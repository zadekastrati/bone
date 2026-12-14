<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSitePageRequest;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SitePageController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', SitePage::class);

        $pages = SitePage::query()->orderBy('key')->get();

        return view('admin.site-pages.index', compact('pages'));
    }

    public function edit(SitePage $sitePage): View
    {
        $this->authorize('update', $sitePage);

        return view('admin.site-pages.edit', ['page' => $sitePage]);
    }

    public function update(UpdateSitePageRequest $request, SitePage $sitePage): RedirectResponse
    {
        $this->authorize('update', $sitePage);

        $sitePage->update($request->validated());

        return redirect()->route('admin.site-pages.index')->with('success', 'Page updated.');
    }
}
