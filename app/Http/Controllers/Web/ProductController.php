<?php

namespace App\Http\Controllers\Web;

use App\Facades\ModuleAccess;
use App\Http\Controllers\Controller;
use App\Repositories\Sql\SqlGeneralDataRepository;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProductController extends Controller
{
    protected ProductService $productService;

    protected SqlGeneralDataRepository $generalDataRepository;

    public function __construct(
        ProductService $productService,
        SqlGeneralDataRepository $generalDataRepository
    ) {
        $this->productService = $productService;
        $this->generalDataRepository = $generalDataRepository;
    }

    /**
     * Display client-side datatable list view.
     */
    public function index(Request $request): View
    {
        if (! ModuleAccess::can($this->productService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();
        $result = $this->productService->all();

        return view('admin.sections.products.products_list', [
            'items' => $result['data'],
            'moduleName' => $this->productService->findModuleName(),
            'moduleCode' => $this->productService->findModuleCode(),
            'access' => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->productService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Products', 'url' => route('admin.products.index')],
            ],
        ]);
    }

    /**
     * Display server-side ajax datatable list view.
     */
    public function listAjaxView(Request $request): View
    {
        if (! ModuleAccess::can($this->productService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $user = Auth::user();

        return view('admin.sections.products.products_list_ajax', [
            'moduleName' => $this->productService->findModuleName(),
            'moduleCode' => $this->productService->findModuleCode(),
            'access' => ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->productService->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Products', 'url' => route('admin.products.index')],
                ['name' => 'Server-Side List', 'url' => route('admin.products.list')],
            ],
            'ajaxEndpoint' => route('admin.products.list.data'),
        ]);
    }

    /**
     * Handle Server-Side DataTable Ajax JSON request.
     */
    public function listAjaxData(Request $request): JsonResponse
    {
        if (! ModuleAccess::can($this->productService->findModuleCode(), 'can_read')) {
            return response()->json(['message' => 'Unauthorized module access.'], 403);
        }

        $perPage = (int) $request->input('per_page', 15);
        $search = $request->input('search');
        $orderBy = $request->input('order_by', 'created_at');
        $orderDir = strtolower($request->input('order_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSort = [
            0 => 'slug',
            1 => 'meta_description',
            2 => 'name',
            3 => 'product_type',
            4 => 'product_category',
            5 => 'wheel_configuration_id',
            6 => 'load_capacity_id',
            7 => 'wheelbase_id',
            8 => 'horse_power_id',
            9 => 'seating_capacity_id',
            10 => 'production_year',
            11 => 'price',
            12 => 'description',
            13 => 'image1_src',
            14 => 'image2_src',
            15 => 'image3_src',
            16 => 'image4_src',
            17 => 'image5_src',
            18 => 'file',
            19 => 'tag',
            20 => 'is_published',
            21 => 'published_at',
            22 => 'published_by',
            23 => 'published_by_name',
            24 => 'show_as_banner',
            25 => 'total_views',
            26 => 'created_at',
            27 => 'is_active',
        ];
        if (! in_array($orderBy, $allowedSort)) {
            $orderBy = 'created_at';
        }

        $searchColumns = [
            0 => 'slug',
            1 => 'meta_description',
            2 => 'name',
            3 => 'product_type',
            4 => 'product_category',
            5 => 'wheel_configuration_id',
            6 => 'load_capacity_id',
            7 => 'wheelbase_id',
            8 => 'horse_power_id',
            9 => 'seating_capacity_id',
            10 => 'production_year',
            11 => 'price',
            12 => 'description',
            13 => 'image1_src',
            14 => 'image2_src',
            15 => 'image3_src',
            16 => 'image4_src',
            17 => 'image5_src',
            18 => 'file',
            19 => 'tag',
            20 => 'is_published',
            21 => 'published_at',
            22 => 'published_by',
            23 => 'published_by_name',
            24 => 'show_as_banner',
            25 => 'total_views',
        ];

        $user = Auth::user();
        $access = ModuleAccess::findByMRoleIdByMCMSModuleCode($user?->m_role_id, $this->productService->findModuleCode());

        $res = $this->productService->paginate($perPage, $search, $searchColumns, $orderBy, $orderDir);
        $paginator = $res['data'];

        $items = collect($paginator->items())->map(function ($item, $idx) use ($access) {
            $initials = strtoupper(substr($item->slug ?? 'I', 0, 2));
            $avatarClass = 'ma-'.(($idx % 6) + 1);

            $actionsParts = [];
            if (! empty($access->can_read)) {
                $actionsParts[] = btn_detail(route('admin.products.show', $item->id), 'View details');
            }
            if (! empty($access->can_update)) {
                $actionsParts[] = btn_edit(route('admin.products.edit', $item->id), 'Edit Product');
            }
            if (! empty($access->can_delete)) {
                $actionsParts[] = btn_delete(route('admin.products.destroy', $item->id), null, 'Delete Product', null, $item->name ?? 'Product');
            }

            $actionsHtml = '<div class="data-cell-actions" style="justify-content: flex-end;">'.implode(' ', $actionsParts).'</div>';

            return [
                'id' => $item->id,
                'short_id' => substr($item->id, 0, 8).'…',
                'slug' => $item->slug ?? '-',
                'meta_description' => $item->meta_description ?? '-',
                'name' => $item->name ?? '-',
                'product_type' => $item->product_type ?? '-',
                'product_category' => $item->product_category ?? '-',
                'wheel_configuration_id' => $item->wheel_configuration_id ?? '-',
                'load_capacity_id' => $item->load_capacity_id ?? '-',
                'wheelbase_id' => $item->wheelbase_id ?? '-',
                'horse_power_id' => $item->horse_power_id ?? '-',
                'seating_capacity_id' => $item->seating_capacity_id ?? '-',
                'production_year' => $item->production_year ?? '-',
                'price' => $item->price ?? '-',
                'description' => $item->description ?? '-',
                'image1_src' => $item->image1_src ?? '-',
                'image2_src' => $item->image2_src ?? '-',
                'image3_src' => $item->image3_src ?? '-',
                'image4_src' => $item->image4_src ?? '-',
                'image5_src' => $item->image5_src ?? '-',
                'file' => $item->file ?? '-',
                'tag' => $item->tag ?? '-',
                'is_published' => $item->is_published ?? '-',
                'published_at' => $item->published_at ?? '-',
                'published_by' => $item->published_by ?? '-',
                'published_by_name' => $item->published_by_name ?? '-',
                'show_as_banner' => $item->show_as_banner ?? '-',
                'total_views' => $item->total_views ?? '-',
                'is_active' => (bool) $item->is_active,
                'status_html' => $item->is_active
                    ? '<span class="badge success dot">'.__('label.active').'</span>'
                    : '<span class="badge dot" style="color:var(--t-light)">'.__('label.inactive').'</span>',
                'initials' => $initials,
                'avatar_class' => $avatarClass,
                'detail_url' => route('admin.products.show', $item->id),
                'created_at' => $item->created_at ? $item->created_at->format('M d · H:i') : '-',
                'actions' => $actionsHtml,
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $paginator->total(),
            'recordsFiltered' => $paginator->total(),
            'data' => $items,
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'from' => $paginator->firstItem() ?? 0,
            'to' => $paginator->lastItem() ?? 0,
            'total' => $paginator->total(),
        ]);
    }

    public function add(): View
    {
        if (! ModuleAccess::can($this->productService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        return view('admin.sections.products.products_add', array_merge([
            'moduleName' => $this->productService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Products', 'url' => route('admin.products.index')],
                ['name' => 'Add Products', 'url' => route('admin.products.add')],
            ],
        ], $this->getProductFormOptions()));
    }

    public function show(string $id): View
    {
        if (! ModuleAccess::can($this->productService->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->productService->find($id);
        if (! $res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.products.products_detail', array_merge([
            'item' => $res['data'],
            'moduleName' => $this->productService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Products', 'url' => route('admin.products.index')],
                ['name' => 'Products Details', 'url' => route('admin.products.show', $id)],
            ],
        ], $this->getProductFormOptions()));
    }

    public function edit(string $id): View
    {
        if (! ModuleAccess::can($this->productService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->productService->find($id);
        if (! $res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.products.products_edit', array_merge([
            'item' => $res['data'],
            'moduleName' => $this->productService->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'Products', 'url' => route('admin.products.index')],
                ['name' => 'Edit Products', 'url' => route('admin.products.edit', $id)],
            ],
        ], $this->getProductFormOptions()));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! ModuleAccess::can($this->productService->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        $data = $request->all();
        if (isset($data['m_product_type_id']) && ! isset($data['product_type'])) {
            $data['product_type'] = $data['m_product_type_id'];
        }
        if (isset($data['m_product_category_id']) && ! isset($data['product_category'])) {
            $data['product_category'] = $data['m_product_category_id'];
        }
        if (isset($data['product_category_id']) && ! isset($data['product_category'])) {
            $data['product_category'] = $data['product_category_id'];
        }

        // ponytail: no validation on create
        $this->productService->create($data);

        return redirect()->route('admin.products.index')->with('success', __('message.created_success'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (! ModuleAccess::can($this->productService->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        $data = $request->all();
        if (isset($data['m_product_type_id']) && ! isset($data['product_type'])) {
            $data['product_type'] = $data['m_product_type_id'];
        }
        if (isset($data['m_product_category_id']) && ! isset($data['product_category'])) {
            $data['product_category'] = $data['m_product_category_id'];
        }
        if (isset($data['product_category_id']) && ! isset($data['product_category'])) {
            $data['product_category'] = $data['product_category_id'];
        }

        // ponytail: no validation on update
        $this->productService->update($id, $data);

        return redirect()->route('admin.products.index')->with('success', __('message.updated_success'));
    }

    /**
     * Load general data options grouped by group key for product forms.
     */
    protected function getProductFormOptions(): array
    {
        $groups = $this->generalDataRepository->getByGroups([
            'product_type',
            'product_category',
            'product_application',
            'wheel_configuration',
            'load_capacity',
            'wheelbase',
            'horse_power',
            'seating_capacity',
            'tag',
        ]);

        return [
            'productTypes' => $groups->get('product_type', collect()),
            'productCategories' => $groups->get('product_category', collect()),
            'productApplications' => $groups->get('product_application', collect()),
            'wheelConfigurations' => $groups->get('wheel_configuration', collect()),
            'loadCapacities' => $groups->get('load_capacity', collect()),
            'wheelbases' => $groups->get('wheelbase', collect()),
            'horsePowers' => $groups->get('horse_power', collect()),
            'seatingCapacities' => $groups->get('seating_capacity', collect()),
            'tags' => $groups->get('tag', collect()),
        ];
    }

    public function destroy(string $id): RedirectResponse
    {
        if (! ModuleAccess::can($this->productService->findModuleCode(), 'can_delete')) {
            abort(403, 'Unauthorized module access.');
        }

        $res = $this->productService->delete($id);
        if (! $res['success']) {
            return redirect()->route('admin.products.index')->with('error', $res['message']);
        }

        return redirect()->route('admin.products.index')->with('success', __('message.deleted_success'));
    }
}
