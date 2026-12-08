<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BrochureService;
use App\Services\PageService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FEBrochureController extends Controller
{
    public function __construct(
        protected PageService $pageService,
        protected BrochureService $brochureService
    ) {}

    public function index(Request $request): View
    {
        $page = $this->pageService->findPublishedBySlug('brosur')['data'] ?? null;
        $contents = ($page?->pageContents ?? collect())
            ->pluck('content')
            ->filter()
            ->values();

        return view('frontend.sections.brosur', [
            'page'      => $page,
            'contents'  => $contents,
            'brochures' => $this->brochureService->findPublishedActive()['data'] ?? collect(),
        ]);
    }

    public function detail(Request $request, string $content_slug): View
    {
        return $this->index($request);
    }
}
