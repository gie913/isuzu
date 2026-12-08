<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\NewsService;
use App\Services\PageService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FENewsController extends Controller
{
    public function __construct(
        protected PageService $pageService,
        protected NewsService $newsService
    ) {}

    public function index(Request $request): View
    {
        $page = $this->pageService->findPublishedBySlug('berita')['data'] ?? null;
        $contents = ($page?->pageContents ?? collect())
            ->pluck('content')
            ->filter()
            ->values();

        return view('frontend.sections.news', [
            'page'       => $page,
            'contents'   => $contents,
            'newsList'   => $this->newsService->findPublishedActive()['data'] ?? collect(),
            'newsDetail' => null,
        ]);
    }

    public function detail(Request $request, string $content_slug): View
    {
        $page = $this->pageService->findPublishedBySlug('berita')['data'] ?? null;
        $res = $this->newsService->findPublishedBySlug($content_slug, true);
        if (!$res['success']) {
            abort(404, 'News not found.');
        }

        return view('frontend.sections.news', [
            'page'       => $page,
            'contents'   => ($page?->pageContents ?? collect())->pluck('content')->filter()->values(),
            'newsList'   => $this->newsService->findPublishedActive(6)['data'] ?? collect(),
            'newsDetail' => $res['data'],
        ]);
    }
}
