<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\PageService;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FEProductController extends Controller
{
    public function __construct(
        protected PageService $pageService,
        protected ProductService $productService
    ) {}

    public function index(Request $request): View
    {
        $page = $this->pageService->findPublishedBySlug('produk')['data'] ?? null;
        $contents = ($page?->pageContents ?? collect())
            ->pluck('content')
            ->filter()
            ->values();

        return view('frontend.sections.produk', [
            'page'     => $page,
            'contents' => $contents,
            'products' => $this->productService->findPublishedActive()['data'] ?? collect(),
        ]);
    }

    public function detail(Request $request, ?string $content_slug = null): View
    {
        $page = $this->pageService->findPublishedBySlug('produk')['data'] ?? null;
        $product = null;

        if ($content_slug !== null && $content_slug !== '') {
            $res = $this->productService->findPublishedBySlug($content_slug, true);
            if (!$res['success']) {
                abort(404, 'Product not found.');
            }
            $product = $res['data'];
        }

        return view('frontend.sections.detail_produk', [
            'page'            => $page,
            'product'         => $product,
            'relatedProducts' => $this->productService->findPublishedActive(4)['data'] ?? collect(),
        ]);
    }
}
