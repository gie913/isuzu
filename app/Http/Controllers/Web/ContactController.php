<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\MessageService;
use App\Services\PageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(
        protected PageService $pageService,
        protected MessageService $messageService
    ) {}

    public function index(Request $request): View
    {
        $page = $this->pageService->findPublishedBySlug('kontak')['data'] ?? null;
        $contents = ($page?->pageContents ?? collect())
            ->pluck('content')
            ->filter()
            ->values();

        return view('frontend.sections.kontak', [
            'page'     => $page,
            'contents' => $contents,
        ]);
    }

    public function detail(Request $request, string $content_slug): View
    {
        return $this->index($request);
    }

    public function submit(Request $request): RedirectResponse
    {
        $this->messageService->create($request->all());

        return redirect()->back()->with('success', __('message.created_success'));
    }
}
