<?php

namespace App\Http\Controllers\Web;

use App\Facades\ModuleAccess;
use App\Http\Controllers\Controller;
use App\Services\ProductApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProductApplicationController extends Controller
{
    protected ProductApplicationService $productApplicationService;

    public function __construct(ProductApplicationService $productApplicationService)
    {
        $this->productApplicationService = $productApplicationService;
    }

    /**
     * Display client-side datatable list view.
     */
    public function index(Request $request): View
    {
        if (!ModuleAccess::can($this->productApplicationService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();
        $result = $this->productApplicationService->all();

        return view('admin.sections.product_applications.product_applications_list', [
            'items'       => $result['data'],
            'moduleName'  => $this->productApplicationService->findModuleName(),
            'moduleCode'  => $this->productApplicationService->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->productApplicationService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Aplikasi Produks', 'url' => route('admin.product_applications.index')],
            ],
        ]);
    }

    /**
     * Display server-side ajax datatable list view.
     */
    public function listAjaxView(Request $request): View
    {
        if (!ModuleAccess::can($this->productApplicationService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();

        return view('admin.sections.product_applications.product_applications_list_ajax', [
            'moduleName'  => $this->productApplicationService->findModuleName(),
            'moduleCode'  => $this->productApplicationService->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->productApplicationService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Aplikasi Produks', 'url' => route('admin.product_applications.index')],
                ['name' => 'Server-Side List', 'url' => route('admin.product_applications.list')],
            ],
            'ajaxEndpoint' => route('admin.product_applications.list.data'),
        ]);
    }

    /**
     * Handle Server-Side DataTable Ajax JSON request.
     */
    public function listAjaxData(Request $request): JsonResponse
    {
        if (!ModuleAccess::can($this->productApplicationService->findModuleCode(), 'can_read')) {
            return response()->json(['message' => 'Unauthorized module access.'], 403);
        }

        $perPage = (int) $request->input('per_page', 15);
        $search = $request->input('search');
        $orderBy = $request->input('order_by', 'created_at');
        $orderDir = strtolower($request->input('order_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSort = array (
  0 => 'm_product_id',
  1 => 'product_application_name',
  2 => 'product_application_code',
  3 => 'created_at',
  4 => 'is_active',
);
        if (!in_array($orderBy, $allowedSort)) {
            $orderBy = 'created_at';
        }

        $searchColumns = array (
  0 => 'm_product_id',
  1 => 'product_application_name',
  2 => 'product_application_code',
);

        $user = Auth::user();
        $access = ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->productApplicationService->findModuleCode());

        $res = $this->productApplicationService->paginate($perPage, $search, $searchColumns, $orderBy, $orderDir);
        $paginator = $res['data'];

        $items = collect($paginator->items())->map(function ($item, $idx) use ($access) {
            $initials = strtoupper(substr($item->m_product_id ?? 'I', 0, 2));
            $avatarClass = 'ma-' . (($idx % 6) + 1);

            $actionsParts = [];
            if (!empty($access->can_read)) {
                $actionsParts[] = btn_detail(route('admin.product_applications.show', $item->id), 'View details');
            }
            if (!empty($access->can_update)) {
                $actionsParts[] = btn_edit(route('admin.product_applications.edit', $item->id), 'Edit Aplikasi Produk');
            }
            if (!empty($access->can_delete)) {
                $actionsParts[] = btn_delete(route('admin.product_applications.destroy', $item->id), null, 'Delete Aplikasi Produk', null, $item->m_product_id ?? 'Aplikasi Produk');
            }

            $actionsHtml = '<div class="data-cell-actions" style="justify-content: flex-end;">'
                . implode(' ', $actionsParts)
                . '</div>';

            return [
                'id'           => $item->id,
                'short_id'     => substr($item->id, 0, 8) . '…',
                'm_product_id' => $item->m_product_id ?? '-',
                'product_application_name' => $item->product_application_name ?? '-',
                'product_application_code' => $item->product_application_code ?? '-',
                'is_active'    => (bool) $item->is_active,
                'status_html'  => $item->is_active
                    ? '<span class="badge success dot">' . __('label.active') . '</span>'
                    : '<span class="badge dot" style="color:var(--t-light)">' . __('label.inactive') . '</span>',
                'initials'     => $initials,
                'avatar_class' => $avatarClass,
                'detail_url'   => route('admin.product_applications.show', $item->id),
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
        if (!ModuleAccess::can($this->productApplicationService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        return view('admin.sections.product_applications.product_applications_add', [
            'moduleName'  => $this->productApplicationService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Aplikasi Produks', 'url' => route('admin.product_applications.index')],
                ['name' => 'Add Aplikasi Produk', 'url' => route('admin.product_applications.add')],
            ],
        ]);
    }

    public function show(string $id): View
    {
        if (!ModuleAccess::can($this->productApplicationService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->productApplicationService->find($id);
        if (!$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.product_applications.product_applications_detail', [
            'item'        => $res['data'],
            'moduleName'  => $this->productApplicationService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Aplikasi Produks', 'url' => route('admin.product_applications.index')],
                ['name' => 'Aplikasi Produk Details', 'url' => route('admin.product_applications.show', $id)],
            ],
        ]);
    }

    public function edit(string $id): View
    {
        if (!ModuleAccess::can($this->productApplicationService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->productApplicationService->find($id);
        if (!$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.product_applications.product_applications_edit', [
            'item'        => $res['data'],
            'moduleName'  => $this->productApplicationService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Aplikasi Produks', 'url' => route('admin.product_applications.index')],
                ['name' => 'Edit Aplikasi Produk', 'url' => route('admin.product_applications.edit', $id)],
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (!ModuleAccess::can($this->productApplicationService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on create
        $this->productApplicationService->create($request->all());

        return redirect()->route('admin.product_applications.index')->with('success', __('message.created_success'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (!ModuleAccess::can($this->productApplicationService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on update
        $this->productApplicationService->update($id, $request->all());

        return redirect()->route('admin.product_applications.index')->with('success', __('message.updated_success'));
    }

    public function destroy(string $id): RedirectResponse
    {
        if (!ModuleAccess::can($this->productApplicationService->findModuleCode(), 'can_delete')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->productApplicationService->delete($id);
        if (!$res['success']) {
            return redirect()->route('admin.product_applications.index')->with('error', $res['message']);
        }

        return redirect()->route('admin.product_applications.index')->with('success', __('message.deleted_success'));
    }
}