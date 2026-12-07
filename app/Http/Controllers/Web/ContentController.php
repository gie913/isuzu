<?php

namespace App\Http\Controllers\Web;

use App\Facades\ModuleAccess;
use App\Http\Controllers\Controller;
use App\Services\ContentDtlService;
use App\Services\ContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContentController extends Controller
{
    protected ContentService $contentService;
    protected ContentDtlService $contentDtlService;

    public function __construct(ContentService $contentService, ContentDtlService $contentDtlService)
    {
        $this->contentService = $contentService;
        $this->contentDtlService = $contentDtlService;
    }

    /**
     * Display client-side datatable list view.
     */
    public function index(Request $request): View
    {
        if (!ModuleAccess::can($this->contentService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();
        $result = $this->contentService->all();

        return view('admin.sections.contents.contents_list', [
            'items'       => $result['data'],
            'moduleName'  => $this->contentService->findModuleName(),
            'moduleCode'  => $this->contentService->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->contentService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Contents', 'url' => route('admin.contents.index')],
            ],
        ]);
    }

    /**
     * Display server-side ajax datatable list view.
     */
    public function listAjaxView(Request $request): View
    {
        if (!ModuleAccess::can($this->contentService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();

        return view('admin.sections.contents.contents_list_ajax', [
            'moduleName'  => $this->contentService->findModuleName(),
            'moduleCode'  => $this->contentService->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->contentService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Contents', 'url' => route('admin.contents.index')],
                ['name' => 'Server-Side List', 'url' => route('admin.contents.list')],
            ],
            'ajaxEndpoint' => route('admin.contents.list.data'),
        ]);
    }

    /**
     * Handle Server-Side DataTable Ajax JSON request.
     */
    public function listAjaxData(Request $request): JsonResponse
    {
        if (!ModuleAccess::can($this->contentService->findModuleCode(), 'can_read')) {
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
  9 => 'activity_datetime',
  10 => 'is_published',
  11 => 'published_at',
  12 => 'published_by',
  13 => 'published_by_name',
  14 => 'redirect_to',
  15 => 'location',
  16 => 'show_as_banner',
  17 => 'total_views',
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
  9 => 'activity_datetime',
  10 => 'is_published',
  11 => 'published_at',
  12 => 'published_by',
  13 => 'published_by_name',
  14 => 'redirect_to',
  15 => 'location',
  16 => 'show_as_banner',
  17 => 'total_views',
);

        $user = Auth::user();
        $access = ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->contentService->findModuleCode());

        $res = $this->contentService->paginate($perPage, $search, $searchColumns, $orderBy, $orderDir);
        $paginator = $res['data'];

        $items = collect($paginator->items())->map(function ($item, $idx) use ($access) {
            $initials = strtoupper(substr($item->slug ?? 'I', 0, 2));
            $avatarClass = 'ma-' . (($idx % 6) + 1);

            $actionsParts = [];
            if (!empty($access->can_read)) {
                $actionsParts[] = btn_detail(route('admin.contents.show', $item->id), 'View details');
            }
            if (!empty($access->can_update)) {
                $actionsParts[] = btn_edit(route('admin.contents.edit', $item->id), 'Edit Content');
            }
            if (!empty($access->can_delete)) {
                $actionsParts[] = btn_delete(route('admin.contents.destroy', $item->id), null, 'Delete Content', null, $item->slug ?? 'Content');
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
                'activity_datetime' => $item->activity_datetime ?? '-',
                'is_published' => (bool) $item->is_published,
                'is_published_html' => $item->is_published
                    ? '<span class="badge success dot">' . (__('general.published') ?? 'Published') . '</span>'
                    : '<span class="badge dot" style="color:var(--t-light)">' . (__('general.draft') ?? 'Draft') . '</span>',
                'published_at' => $item->published_at ? \Illuminate\Support\Carbon::parse($item->published_at)->format('Y-m-d H:i') : '-',
                'published_by' => $item->published_by ?? '-',
                'published_by_name' => $item->published_by_name ?? '-',
                'redirect_to' => $item->redirect_to ?? '-',
                'location' => $item->location ?? '-',
                'show_as_banner' => $item->show_as_banner ?? '-',
                'total_views' => $item->total_views ?? '-',
                'is_active'    => (bool) $item->is_active,
                'status_html'  => $item->is_active
                    ? '<span class="badge success dot">' . __('label.active') . '</span>'
                    : '<span class="badge dot" style="color:var(--t-light)">' . __('label.inactive') . '</span>',
                'initials'     => $initials,
                'avatar_class' => $avatarClass,
                'detail_url'   => route('admin.contents.show', $item->id),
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
        if (!ModuleAccess::can($this->contentService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        return view('admin.sections.contents.contents_add', [
            'moduleName'  => $this->contentService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Contents', 'url' => route('admin.contents.index')],
                ['name' => 'Add Content', 'url' => route('admin.contents.add')],
            ],
        ]);
    }

    public function show(string $id): View
    {
        if (!ModuleAccess::can($this->contentService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->contentService->find($id);
        if (!$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.contents.contents_detail', [
            'item'        => $res['data'],
            'moduleName'  => $this->contentService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Contents', 'url' => route('admin.contents.index')],
                ['name' => 'Content Details', 'url' => route('admin.contents.show', $id)],
            ],
        ]);
    }

    public function edit(string $id): View
    {
        if (!ModuleAccess::can($this->contentService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->contentService->find($id);
        if (!$res['success']) {
            abort(404, 'Record not found.');
        }

        $user = Auth::user();
        $contentAccess = ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->contentService->findModuleCode());
        $detailAccess = ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->contentDtlService->findModuleCode()) ?? $contentAccess;

        return view('admin.sections.contents.contents_edit', [
            'item'         => $res['data'],
            'details'      => $res['data']->details ?? collect(),
            'detailAccess' => $detailAccess,
            'moduleName'   => $this->contentService->findModuleName(),
            'breadcrumbs'  => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Contents', 'url' => route('admin.contents.index')],
                ['name' => 'Edit Content', 'url' => route('admin.contents.edit', $id)],
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (!ModuleAccess::can($this->contentService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on create
        $res = $this->contentService->create($request->except('save_and_continue'));

        if ($request->input('save_and_continue') == '1' && !empty($res['data']->id)) {
            return redirect()
                ->to(route('admin.contents.edit', $res['data']->id) . '#content-details')
                ->with('success', __('message.created_success'));
        }

        return redirect()->route('admin.contents.index')->with('success', __('message.created_success'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (!ModuleAccess::can($this->contentService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on update
        $this->contentService->update($id, $request->all());

        return redirect()->route('admin.contents.index')->with('success', __('message.updated_success'));
    }

    public function destroy(string $id): RedirectResponse
    {
        if (!ModuleAccess::can($this->contentService->findModuleCode(), 'can_delete')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->contentService->delete($id);
        if (!$res['success']) {
            return redirect()->route('admin.contents.index')->with('error', $res['message']);
        }

        return redirect()->route('admin.contents.index')->with('success', __('message.deleted_success'));
    }

    /**
     * Store a new ContentDtl belonging to a Content record.
     */
    public function storeDetail(Request $request, string $contentId): RedirectResponse
    {
        if (
            !ModuleAccess::can($this->contentService->findModuleCode(), 'can_update')
            && !ModuleAccess::can($this->contentDtlService->findModuleCode(), 'can_create')
        ) {
            abort(403, 'Unauthorized module access.');
        }

        $data = $request->all();
        $data['t_content_id'] = $contentId;

        $this->contentDtlService->create($data);

        return redirect()
            ->to(route('admin.contents.edit', $contentId) . '#content-details')
            ->with('success', __('message.created_success'));
    }

    /**
     * Update an existing ContentDtl belonging to a Content record.
     */
    public function updateDetail(Request $request, string $contentId, string $detailId): RedirectResponse
    {
        if (
            !ModuleAccess::can($this->contentService->findModuleCode(), 'can_update')
            && !ModuleAccess::can($this->contentDtlService->findModuleCode(), 'can_update')
        ) {
            abort(403, 'Unauthorized module access.');
        }

        $data = $request->all();
        $data['t_content_id'] = $contentId;

        $this->contentDtlService->update($detailId, $data);

        return redirect()
            ->to(route('admin.contents.edit', $contentId) . '#content-details')
            ->with('success', __('message.updated_success'));
    }

    /**
     * Soft-delete a ContentDtl belonging to a Content record.
     */
    public function destroyDetail(string $contentId, string $detailId): RedirectResponse
    {
        if (
            !ModuleAccess::can($this->contentService->findModuleCode(), 'can_update')
            && !ModuleAccess::can($this->contentDtlService->findModuleCode(), 'can_delete')
        ) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->contentDtlService->delete($detailId);
        if (!$res['success']) {
            return redirect()
                ->to(route('admin.contents.edit', $contentId) . '#content-details')
                ->with('error', $res['message']);
        }

        return redirect()
            ->to(route('admin.contents.edit', $contentId) . '#content-details')
            ->with('success', __('message.deleted_success'));
    }
}