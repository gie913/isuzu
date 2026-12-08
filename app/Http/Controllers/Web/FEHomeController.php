<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BannerService;
use App\Services\ClientService;
use App\Services\NewsService;
use App\Services\PageService;
use App\Services\ProductService;
use App\Services\TestimonialService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FEHomeController extends Controller
{
    public function __construct(
        protected PageService $pageService,
        protected BannerService $bannerService,
        protected ProductService $productService,
        protected NewsService $newsService,
        protected TestimonialService $testimonialService,
        protected ClientService $clientService
    ) {}

    public function index(Request $request): View
    {
        $page = $this->pageService->findPublishedBySlug('/')['data'] ?? null;
        $contents = ($page?->pageContents ?? collect())
            ->pluck('content')
            ->filter()
            ->values();

        return view('frontend.sections.index', [
            'page'         => $page,
            'contents'     => $contents,
            'banners'      => $this->bannerService->findPublishedActive()['data'] ?? collect(),
            'products'     => $this->productService->findPublishedActive(8)['data'] ?? collect(),
            'newsList'     => $this->newsService->findPublishedActive(6)['data'] ?? collect(),
            'testimonials' => $this->testimonialService->all()['data'] ?? collect(),
            'clients'      => $this->clientService->all()['data'] ?? collect(),
        ]);
    }
}
