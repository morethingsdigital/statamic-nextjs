<?php

namespace Morethingsdigital\StatamicNextjs\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Morethingsdigital\StatamicNextjs\Services\SiteService;
use Morethingsdigital\StatamicNextjs\Services\TagService;
use Statamic\Facades\Collection;
use Statamic\Facades\GlobalSet;
use Statamic\Facades\Nav;
use Statamic\Facades\User;
use Statamic\Http\Controllers\CP\CpController;

class IndexController extends CpController
{
    public function __construct(
        private readonly SiteService $siteService,
        private readonly TagService $tagService
    ) {}

    public function index(): Response
    {
        abort_unless(User::current()->can('view nextjs'), 403);

        $selectedSite = $this->siteService->currenteSite()->handle();

        $collections = collect($this->tagService->findCollectionTags(selectedSite: $selectedSite))
            ->map(fn (string $handle) => Collection::findByHandle($handle))
            ->filter()
            ->map(fn ($collection) => ['handle' => $collection->handle(), 'title' => $collection->title()])
            ->values();

        $navigations = $this->tagService->findNavigationTags(selectedSite: $selectedSite)
            ? Nav::all()->map(fn ($nav) => ['handle' => $nav->handle(), 'title' => $nav->title()])->values()
            : collect();

        $globals = $this->tagService->findGlobalsTags(selectedSite: $selectedSite)
            ? GlobalSet::all()->map(fn ($set) => ['handle' => $set->handle(), 'title' => $set->title()])->values()
            : collect();

        $sections = collect([
            ['type' => $this->tagService->getCollectionsHandle(), 'title' => __('Collections'), 'items' => $collections],
            ['type' => $this->tagService->getNavigationHandle(), 'title' => __('Navigation'), 'items' => $navigations],
            ['type' => $this->tagService->getGlobalsHandle(), 'title' => __('Globals'), 'items' => $globals],
        ])->filter(fn (array $section) => $section['items']->isNotEmpty())->values();

        return Inertia::render('nextjs::Index', [
            'title' => 'Statamic x Next.js',
            'invalidateUrl' => cp_route('nextjs.invalidate'),
            'sections' => $sections,
        ]);
    }
}
