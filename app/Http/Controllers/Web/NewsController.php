<?php

namespace App\Http\Controllers\Web;

use App\Facades\ModuleAccess;
use App\Http\Controllers\Controller;
use App\Services\NewsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NewsController extends Controller
{
    protected NewsService $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->newsService = $newsService;
    }

    /**
     * Display client-side datatable list view.
     */
    public function index(Request $request): View
    {
        if (!ModuleAccess::can($this->newsService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();
        $result = $this->newsService->all();

        return view('admin.sections.news.news_list', [
            'items'       => $result['data'],
            'moduleName'  => $this->newsService->findModuleName(),
            'moduleCode'  => $this->newsService->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->newsService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'News', 'url' => route('admin.news.index')],
            ],
        ]);
    }

    /**
     * Display server-side ajax datatable list view.
     */
    public function listAjaxView(Request $request): View
    {
        if (!ModuleAccess::can($this->newsService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();

        return view('admin.sections.news.news_list_ajax', [
            'moduleName'  => $this->newsService->findModuleName(),
            'moduleCode'  => $this->newsService->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->newsService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'News', 'url' => route('admin.news.index')],
                ['name' => 'Server-Side List', 'url' => route('admin.news.list')],
            ],
            'ajaxEndpoint' => route('admin.news.list.data'),
        ]);
    }

    /**
     * Handle Server-Side DataTable Ajax JSON request.
     */
    public function listAjaxData(Request $request): JsonResponse
    {
        if (!ModuleAccess::can($this->newsService->findModuleCode(), 'can_read')) {
            return response()->json(['message' => 'Unauthorized module access.'], 403);
        }

        $perPage = (int) $request->input('per_page', 15);
        $search = $request->input('search');
        $orderBy = $request->input('order_by', 'created_at');
        $orderDir = strtolower($request->input('order_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSort = array (
  0 => 'slug',
  1 => 'meta_description',
  2 => 'title',
  3 => 'subtitle',
  4 => 'description',
  5 => 'image_description',
  6 => 'image_large',
  7 => 'image_small',
  8 => 'file',
  9 => 'news_datetime',
  10 => 'redirect_to',
  11 => 'location',
  12 => 'show_as_banner',
  13 => 'total_views',
  14 => 'is_published',
  15 => 'published_at',
  16 => 'published_by',
  17 => 'published_by_name',
  18 => 'created_at',
  19 => 'is_active',
);
        if (!in_array($orderBy, $allowedSort)) {
            $orderBy = 'created_at';
        }

        $searchColumns = array (
  0 => 'slug',
  1 => 'meta_description',
  2 => 'title',
  3 => 'subtitle',
  4 => 'description',
  5 => 'image_description',
  6 => 'image_large',
  7 => 'image_small',
  8 => 'file',
  9 => 'news_datetime',
  10 => 'redirect_to',
  11 => 'location',
  12 => 'show_as_banner',
  13 => 'total_views',
  14 => 'is_published',
  15 => 'published_at',
  16 => 'published_by',
  17 => 'published_by_name',
);

        $user = Auth::user();
        $access = ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->newsService->findModuleCode());

        $res = $this->newsService->paginate($perPage, $search, $searchColumns, $orderBy, $orderDir);
        $paginator = $res['data'];

        $items = collect($paginator->items())->map(function ($item, $idx) use ($access) {
            $initials = strtoupper(substr($item->slug ?? 'I', 0, 2));
            $avatarClass = 'ma-' . (($idx % 6) + 1);

            $actionsParts = [];
            if (!empty($access->can_read)) {
                $actionsParts[] = btn_detail(route('admin.news.show', $item->id), 'View details');
            }
            if (!empty($access->can_update)) {
                $actionsParts[] = btn_edit(route('admin.news.edit', $item->id), 'Edit News');
            }
            if (!empty($access->can_delete)) {
                $actionsParts[] = btn_delete(route('admin.news.destroy', $item->id), null, 'Delete News', null, $item->slug ?? 'News');
            }

            $actionsHtml = '<div class="data-cell-actions" style="justify-content: flex-end;">'
                . implode(' ', $actionsParts)
                . '</div>';

            return [
                'id'           => $item->id,
                'short_id'     => substr($item->id, 0, 8) . '…',
                'slug' => $item->slug ?? '-',
                'meta_description' => $item->meta_description ?? '-',
                'title' => $item->title ?? '-',
                'subtitle' => $item->subtitle ?? '-',
                'description' => $item->description ?? '-',
                'image_description' => $item->image_description ?? '-',
                'image_large' => $item->image_large ?? '-',
                'image_large_html' => show_image($item->image_large, 50, 50),
                'image_small' => $item->image_small ?? '-',
                'image_small_html' => show_image($item->image_small, 50, 50),
                'file' => $item->file ?? '-',
                'news_datetime' => $item->news_datetime ?? '-',
                'redirect_to' => $item->redirect_to ?? '-',
                'location' => $item->location ?? '-',
                'show_as_banner' => $item->show_as_banner ?? '-',
                'total_views' => $item->total_views ?? '-',
                'is_published' => (bool) $item->is_published,
                'is_published_html' => $item->is_published
                    ? '<span class="badge success dot">' . (__('general.published') ?? 'Published') . '</span>'
                    : '<span class="badge dot" style="color:var(--t-light)">' . (__('general.draft') ?? 'Draft') . '</span>',
                'published_at' => $item->published_at ? \Illuminate\Support\Carbon::parse($item->published_at)->format('Y-m-d H:i') : '-',
                'published_by' => $item->published_by ?? '-',
                'published_by_name' => $item->published_by_name ?? '-',
                'is_active'    => (bool) $item->is_active,
                'status_html'  => $item->is_active
                    ? '<span class="badge success dot">' . __('label.active') . '</span>'
                    : '<span class="badge dot" style="color:var(--t-light)">' . __('label.inactive') . '</span>',
                'initials'     => $initials,
                'avatar_class' => $avatarClass,
                'detail_url'   => route('admin.news.show', $item->id),
                'created_at'   => $item->created_at ? $item->created_at->format('M d · H:i') : '-',
                'actions'      => $actionsHtml,
            ];
        });

        return response()->json([
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $paginator->total(),
            'recordsFiltered' => $paginator->total(),
            'data'            => $items,
            'current_page'    => $paginator->currentPage(),
            'last_page'       => $paginator->lastPage(),
            'per_page'        => $paginator->perPage(),
            'from'            => $paginator->firstItem() ?? 0,
            'to'              => $paginator->lastItem() ?? 0,
            'total'           => $paginator->total(),
        ]);
    }

    public function add(): View
    {
        if (!ModuleAccess::can($this->newsService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        return view('admin.sections.news.news_add', [
            'moduleName'  => $this->newsService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'News', 'url' => route('admin.news.index')],
                ['name' => 'Add News', 'url' => route('admin.news.add')],
            ],
        ]);
    }

    public function show(string $id): View
    {
        if (!ModuleAccess::can($this->newsService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->newsService->find($id);
        if (!$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.news.news_detail', [
            'item'        => $res['data'],
            'moduleName'  => $this->newsService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'News', 'url' => route('admin.news.index')],
                ['name' => 'News Details', 'url' => route('admin.news.show', $id)],
            ],
        ]);
    }

    public function edit(string $id): View
    {
        if (!ModuleAccess::can($this->newsService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->newsService->find($id);
        if (!$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.news.news_edit', [
            'item'        => $res['data'],
            'moduleName'  => $this->newsService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'News', 'url' => route('admin.news.index')],
                ['name' => 'Edit News', 'url' => route('admin.news.edit', $id)],
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (!ModuleAccess::can($this->newsService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on create
        $this->newsService->create($request->all());

        return redirect()->route('admin.news.index')->with('success', __('message.created_success'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (!ModuleAccess::can($this->newsService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on update
        $this->newsService->update($id, $request->all());

        return redirect()->route('admin.news.index')->with('success', __('message.updated_success'));
    }

    public function destroy(string $id): RedirectResponse
    {
        if (!ModuleAccess::can($this->newsService->findModuleCode(), 'can_delete')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->newsService->delete($id);
        if (!$res['success']) {
            return redirect()->route('admin.news.index')->with('error', $res['message']);
        }

        return redirect()->route('admin.news.index')->with('success', __('message.deleted_success'));
    }
}