<?php

namespace App\Http\Controllers\Web;

use App\Facades\ModuleAccess;
use App\Http\Controllers\Controller;
use App\Services\PageContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PageContentController extends Controller
{
    protected PageContentService $pageContentService;

    public function __construct(PageContentService $pageContentService)
    {
        $this->pageContentService = $pageContentService;
    }

    /**
     * Display client-side datatable list view.
     */
    public function index(Request $request): View
    {
        if (!ModuleAccess::can($this->pageContentService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();
        $result = $this->pageContentService->all();

        return view('admin.sections.page_contents.page_contents_list', [
            'items'       => $result['data'],
            'moduleName'  => $this->pageContentService->findModuleName(),
            'moduleCode'  => $this->pageContentService->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->pageContentService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Page Contents', 'url' => route('admin.page_contents.index')],
            ],
        ]);
    }

    /**
     * Display server-side ajax datatable list view.
     */
    public function listAjaxView(Request $request): View
    {
        if (!ModuleAccess::can($this->pageContentService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();

        return view('admin.sections.page_contents.page_contents_list_ajax', [
            'moduleName'  => $this->pageContentService->findModuleName(),
            'moduleCode'  => $this->pageContentService->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->pageContentService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Page Contents', 'url' => route('admin.page_contents.index')],
                ['name' => 'Server-Side List', 'url' => route('admin.page_contents.list')],
            ],
            'ajaxEndpoint' => route('admin.page_contents.list.data'),
        ]);
    }

    /**
     * Handle Server-Side DataTable Ajax JSON request.
     */
    public function listAjaxData(Request $request): JsonResponse
    {
        if (!ModuleAccess::can($this->pageContentService->findModuleCode(), 'can_read')) {
            return response()->json(['message' => 'Unauthorized module access.'], 403);
        }

        $perPage = (int) $request->input('per_page', 15);
        $search = $request->input('search');
        $orderBy = $request->input('order_by', 'created_at');
        $orderDir = strtolower($request->input('order_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSort = array (
  0 => 't_content_id',
  1 => 't_page_id',
  2 => 'sort_number',
  3 => 'created_at',
  4 => 'is_active',
);
        if (!in_array($orderBy, $allowedSort)) {
            $orderBy = 'created_at';
        }

        $searchColumns = array (
  0 => 't_content_id',
  1 => 't_page_id',
  2 => 'sort_number',
);

        $user = Auth::user();
        $access = ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->pageContentService->findModuleCode());

        $res = $this->pageContentService->paginate($perPage, $search, $searchColumns, $orderBy, $orderDir);
        $paginator = $res['data'];

        $items = collect($paginator->items())->map(function ($item, $idx) use ($access) {
            $initials = strtoupper(substr($item->t_content_id ?? 'I', 0, 2));
            $avatarClass = 'ma-' . (($idx % 6) + 1);

            $actionsParts = [];
            if (!empty($access->can_read)) {
                $actionsParts[] = btn_detail(route('admin.page_contents.show', $item->id), 'View details');
            }
            if (!empty($access->can_update)) {
                $actionsParts[] = btn_edit(route('admin.page_contents.edit', $item->id), 'Edit Page Content');
            }
            if (!empty($access->can_delete)) {
                $actionsParts[] = btn_delete(route('admin.page_contents.destroy', $item->id), null, 'Delete Page Content', null, $item->t_content_id ?? 'Page Content');
            }

            $actionsHtml = '<div class="data-cell-actions" style="justify-content: flex-end;">'
                . implode(' ', $actionsParts)
                . '</div>';

            return [
                'id'           => $item->id,
                'short_id'     => substr($item->id, 0, 8) . '…',
                't_content_id' => $item->t_content_id ?? '-',
                't_page_id' => $item->t_page_id ?? '-',
                'sort_number' => $item->sort_number ?? '-',
                'is_active'    => (bool) $item->is_active,
                'status_html'  => $item->is_active
                    ? '<span class="badge success dot">' . __('label.active') . '</span>'
                    : '<span class="badge dot" style="color:var(--t-light)">' . __('label.inactive') . '</span>',
                'initials'     => $initials,
                'avatar_class' => $avatarClass,
                'detail_url'   => route('admin.page_contents.show', $item->id),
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
        if (!ModuleAccess::can($this->pageContentService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        return view('admin.sections.page_contents.page_contents_add', [
            'moduleName'  => $this->pageContentService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Page Contents', 'url' => route('admin.page_contents.index')],
                ['name' => 'Add Page Content', 'url' => route('admin.page_contents.add')],
            ],
        ]);
    }

    public function show(string $id): View
    {
        if (!ModuleAccess::can($this->pageContentService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->pageContentService->find($id);
        if (!$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.page_contents.page_contents_detail', [
            'item'        => $res['data'],
            'moduleName'  => $this->pageContentService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Page Contents', 'url' => route('admin.page_contents.index')],
                ['name' => 'Page Content Details', 'url' => route('admin.page_contents.show', $id)],
            ],
        ]);
    }

    public function edit(string $id): View
    {
        if (!ModuleAccess::can($this->pageContentService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->pageContentService->find($id);
        if (!$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.page_contents.page_contents_edit', [
            'item'        => $res['data'],
            'moduleName'  => $this->pageContentService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Page Contents', 'url' => route('admin.page_contents.index')],
                ['name' => 'Edit Page Content', 'url' => route('admin.page_contents.edit', $id)],
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (!ModuleAccess::can($this->pageContentService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on create
        $this->pageContentService->create($request->all());

        return redirect()->route('admin.page_contents.index')->with('success', __('message.created_success'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (!ModuleAccess::can($this->pageContentService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on update
        $this->pageContentService->update($id, $request->all());

        return redirect()->route('admin.page_contents.index')->with('success', __('message.updated_success'));
    }

    public function destroy(string $id): RedirectResponse
    {
        if (!ModuleAccess::can($this->pageContentService->findModuleCode(), 'can_delete')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->pageContentService->delete($id);
        if (!$res['success']) {
            return redirect()->route('admin.page_contents.index')->with('error', $res['message']);
        }

        return redirect()->route('admin.page_contents.index')->with('success', __('message.deleted_success'));
    }
}