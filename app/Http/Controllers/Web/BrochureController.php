<?php

namespace App\Http\Controllers\Web;

use App\Facades\ModuleAccess;
use App\Http\Controllers\Controller;
use App\Services\BrochureService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BrochureController extends Controller
{
    protected BrochureService $brochureService;

    public function __construct(BrochureService $brochureService)
    {
        $this->brochureService = $brochureService;
    }

    /**
     * Display client-side datatable list view.
     */
    public function index(Request $request): View
    {
        if (!ModuleAccess::can($this->brochureService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();
        $result = $this->brochureService->all();

        return view('admin.sections.brochures.brochures_list', [
            'items'       => $result['data'],
            'moduleName'  => $this->brochureService->findModuleName(),
            'moduleCode'  => $this->brochureService->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->brochureService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Brosurs', 'url' => route('admin.brochures.index')],
            ],
        ]);
    }

    /**
     * Display server-side ajax datatable list view.
     */
    public function listAjaxView(Request $request): View
    {
        if (!ModuleAccess::can($this->brochureService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();

        return view('admin.sections.brochures.brochures_list_ajax', [
            'moduleName'  => $this->brochureService->findModuleName(),
            'moduleCode'  => $this->brochureService->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->brochureService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Brosurs', 'url' => route('admin.brochures.index')],
                ['name' => 'Server-Side List', 'url' => route('admin.brochures.list')],
            ],
            'ajaxEndpoint' => route('admin.brochures.list.data'),
        ]);
    }

    /**
     * Handle Server-Side DataTable Ajax JSON request.
     */
    public function listAjaxData(Request $request): JsonResponse
    {
        if (!ModuleAccess::can($this->brochureService->findModuleCode(), 'can_read')) {
            return response()->json(['message' => 'Unauthorized module access.'], 403);
        }

        $perPage = (int) $request->input('per_page', 15);
        $search = $request->input('search');
        $orderBy = $request->input('order_by', 'created_at');
        $orderDir = strtolower($request->input('order_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSort = array (
  0 => 'title',
  1 => 'description',
  2 => 'file',
  3 => 'brochure_date',
  4 => 'total_downloads',
  5 => 'is_published',
  6 => 'published_at',
  7 => 'published_by',
  8 => 'published_by_name',
  9 => 'created_at',
  10 => 'is_active',
);
        if (!in_array($orderBy, $allowedSort)) {
            $orderBy = 'created_at';
        }

        $searchColumns = array (
  0 => 'title',
  1 => 'description',
  2 => 'file',
  3 => 'brochure_date',
  4 => 'total_downloads',
  5 => 'is_published',
  6 => 'published_at',
  7 => 'published_by',
  8 => 'published_by_name',
);

        $user = Auth::user();
        $access = ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->brochureService->findModuleCode());

        $res = $this->brochureService->paginate($perPage, $search, $searchColumns, $orderBy, $orderDir);
        $paginator = $res['data'];

        $items = collect($paginator->items())->map(function ($item, $idx) use ($access) {
            $initials = strtoupper(substr($item->title ?? 'I', 0, 2));
            $avatarClass = 'ma-' . (($idx % 6) + 1);

            $actionsParts = [];
            if (!empty($access->can_read)) {
                $actionsParts[] = btn_detail(route('admin.brochures.show', $item->id), 'View details');
            }
            if (!empty($access->can_update)) {
                $actionsParts[] = btn_edit(route('admin.brochures.edit', $item->id), 'Edit Brosur');
            }
            if (!empty($access->can_delete)) {
                $actionsParts[] = btn_delete(route('admin.brochures.destroy', $item->id), null, 'Delete Brosur', null, $item->title ?? 'Brosur');
            }

            $actionsHtml = '<div class="data-cell-actions" style="justify-content: flex-end;">'
                . implode(' ', $actionsParts)
                . '</div>';

            return [
                'id'           => $item->id,
                'short_id'     => substr($item->id, 0, 8) . '…',
                'title' => $item->title ?? '-',
                'description' => $item->description ?? '-',
                'file' => $item->file ?? '-',
                'brochure_date' => $item->brochure_date ?? '-',
                'total_downloads' => $item->total_downloads ?? '-',
                'is_published' => (bool) $item->is_published,
                'can_update' => !empty($access->can_update),
                'toggle_publish_url' => route('admin.brochures.toggle_publish', $item->id),
                'published_at' => $item->published_at ?? '-',
                'published_by' => $item->published_by ?? '-',
                'published_by_name' => $item->published_by_name ?? '-',
                'is_active'    => (bool) $item->is_active,
                'status_html'  => $item->is_active
                    ? '<span class="badge success dot">' . __('label.active') . '</span>'
                    : '<span class="badge dot" style="color:var(--t-light)">' . __('label.inactive') . '</span>',
                'initials'     => $initials,
                'avatar_class' => $avatarClass,
                'detail_url'   => route('admin.brochures.show', $item->id),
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
        if (!ModuleAccess::can($this->brochureService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        return view('admin.sections.brochures.brochures_add', [
            'moduleName'  => $this->brochureService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Brosurs', 'url' => route('admin.brochures.index')],
                ['name' => 'Add Brosur', 'url' => route('admin.brochures.add')],
            ],
        ]);
    }

    public function show(string $id): View
    {
        if (!ModuleAccess::can($this->brochureService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->brochureService->find($id);
        if (!$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.brochures.brochures_detail', [
            'item'        => $res['data'],
            'moduleName'  => $this->brochureService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Brosurs', 'url' => route('admin.brochures.index')],
                ['name' => 'Brosur Details', 'url' => route('admin.brochures.show', $id)],
            ],
        ]);
    }

    public function edit(string $id): View
    {
        if (!ModuleAccess::can($this->brochureService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->brochureService->find($id);
        if (!$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.brochures.brochures_edit', [
            'item'        => $res['data'],
            'moduleName'  => $this->brochureService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Brosurs', 'url' => route('admin.brochures.index')],
                ['name' => 'Edit Brosur', 'url' => route('admin.brochures.edit', $id)],
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (!ModuleAccess::can($this->brochureService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on create
        $this->brochureService->create($request->all());

        return redirect()->route('admin.brochures.index')->with('success', __('message.created_success'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (!ModuleAccess::can($this->brochureService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on update
        $this->brochureService->update($id, $request->all());

        return redirect()->route('admin.brochures.index')->with('success', __('message.updated_success'));
    }

    public function togglePublish(Request $request, string $id): JsonResponse
    {
        if (!ModuleAccess::can($this->brochureService->findModuleCode(), 'can_update')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized module access.'], 403);
        }

        $isPublished = $request->boolean('is_published') ? 1 : 0;
        $res = $this->brochureService->update($id, ['is_published' => $isPublished]);

        if (!$res['success']) {
            return response()->json(['success' => false, 'message' => $res['message'] ?? 'Failed to update status.'], 422);
        }

        $updated = $res['data'];

        return response()->json([
            'success'           => true,
            'is_published'      => (bool) ($updated->is_published ?? $isPublished),
            'published_at'      => $updated->published_at ?? '-',
            'published_by'      => $updated->published_by ?? '-',
            'published_by_name' => $updated->published_by_name ?? '-',
            'message'           => __('message.updated_success'),
        ]);
    }

    public function destroy(string $id): RedirectResponse
    {
        if (!ModuleAccess::can($this->brochureService->findModuleCode(), 'can_delete')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->brochureService->delete($id);
        if (!$res['success']) {
            return redirect()->route('admin.brochures.index')->with('error', $res['message']);
        }

        return redirect()->route('admin.brochures.index')->with('success', __('message.deleted_success'));
    }
}