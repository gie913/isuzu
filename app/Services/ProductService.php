<?php

namespace App\Services;

use App\Models\GeneralData;
use App\Models\ProductApplication;
use App\Repositories\Sql\SqlProductRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductService extends BaseService
{
    protected SqlProductRepository $ProductRepository;

    public function __construct(SqlProductRepository $ProductRepository)
    {
        parent::__construct($ProductRepository);
        $this->ProductRepository = $ProductRepository;
    }

    public function create(array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $fileFields = [
            'image1_src',
            'image2_src',
            'image3_src',
            'image4_src',
            'image5_src',
            'file',
        ];

        foreach ($fileFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $uploadService->finalizeUpload($data[$field]);
            }
        }

        $productApplications = $data['product_applications'] ?? null;
        unset($data['product_applications']);

        $result = parent::create($data);

        if ($result['success'] && isset($result['data'])) {
            $productId = $result['data']->id;
            $this->syncProductApplications($productId, $productApplications);
        }

        return $result;
    }

    public function update(string|int $id, array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $fileFields = [
            'image1_src',
            'image2_src',
            'image3_src',
            'image4_src',
            'image5_src',
            'file',
        ];

        foreach ($fileFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $uploadService->finalizeUpload($data[$field]);
            }
        }

        $productApplications = $data['product_applications'] ?? null;
        unset($data['product_applications']);

        $result = parent::update($id, $data);

        if ($result['success'] && isset($result['data'])) {
            $this->syncProductApplications($id, $productApplications);
        }

        return $result;
    }

    /**
     * Delete existing product_applications and insert new ones.
     */
    public function syncProductApplications(string|int $productId, ?array $selectedIds): void
    {
        // Delete all existing applications for this product
        ProductApplication::where('m_product_id', $productId)->delete();

        if (empty($selectedIds)) {
            return;
        }

        // Fetch general data records matching the selected IDs
        $generalDataList = GeneralData::where('group_', 'product_application')
            ->whereIn('id', $selectedIds)
            ->get();

        $userId = Auth::check() ? (string) Auth::id() : null;

        foreach ($generalDataList as $item) {
            ProductApplication::create([
                'id' => (string) Str::uuid(),
                'm_product_id' => (string) $productId,
                'product_application_name' => $item->list_data,
                'product_application_code' => $item->code,
                'is_active' => true,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        }
    }

    public function findPublishedActive(?int $limit = null): array
    {
        return [
            'success' => true,
            'data'    => $this->ProductRepository->findPublishedActive($limit),
            'message' => 'Success',
        ];
    }

    public function findPublishedBySlug(string $slug, bool $trackView = false): array
    {
        $product = $this->ProductRepository->findPublishedBySlug($slug);
        if ($product && $trackView) {
            $this->ProductRepository->incrementViews($product->id);
        }

        return [
            'success' => $product !== null,
            'data'    => $product,
            'message' => $product ? 'Success' : 'Product not found.',
        ];
    }

    public function findModuleCode(): string
    {
        return 'product';
    }

    public function findModuleName(): string
    {
        return 'product';
    }
}