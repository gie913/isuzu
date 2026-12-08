<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\PageService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FEServiceController extends Controller
{
    public function __construct(protected PageService $pageService) {}

    public function index(Request $request): View
    {
        $page = $this->pageService->findPublishedBySlug('layanan')['data'] ?? null;
        $contents = ($page?->pageContents ?? collect())
            ->pluck('content')
            ->filter()
            ->values();

        return view('frontend.sections.layanan', [
            'page'          => $page,
            'contents'      => $contents,
            'activeContent' => null,
        ]);
    }

    public function detail(Request $request, string $content_slug): View
    {
        $page = $this->pageService->findPublishedBySlug('layanan')['data'] ?? null;
        $contents = ($page?->pageContents ?? collect())
            ->pluck('content')
            ->filter()
            ->values();
        $activeContent = $contents->firstWhere('slug', $content_slug);

        return view('frontend.sections.layanan', [
            'page'          => $page,
            'contents'      => $contents,
            'activeContent' => $activeContent,
        ]);
    }
}
