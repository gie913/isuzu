<?php

namespace App\Services;

use App\Helpers\GeneralHelper;
use App\Repositories\Sql\SqlPageRepository;

class PageService extends BaseService
{
    protected SqlPageRepository $PageRepository;

    public function __construct(SqlPageRepository $PageRepository)
    {
        parent::__construct($PageRepository);
        $this->PageRepository = $PageRepository;
    }

    public function create(array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $uploadFields = [
            'background',
        ];

        foreach ($uploadFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $uploadService->finalizeUpload($data[$field]);
            }
        }

        if (array_key_exists('resource_class', $data)) {
            $data['resource_class'] = $data['resource_class'] !== null && trim((string) $data['resource_class']) !== ''
                ? trim((string) $data['resource_class'])
                : null;
        }

        $result = parent::create($data);
        if (!empty($result['success'])) {
            GeneralHelper::generateDynamicWebRoutes();
        }

        return $result;
    }

    public function update(string|int $id, array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $uploadFields = [
            'background',
        ];

        foreach ($uploadFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $uploadService->finalizeUpload($data[$field]);
            }
        }

        if (array_key_exists('resource_class', $data)) {
            $data['resource_class'] = $data['resource_class'] !== null && trim((string) $data['resource_class']) !== ''
                ? trim((string) $data['resource_class'])
                : null;
        }

        $result = parent::update($id, $data);
        if (!empty($result['success'])) {
            GeneralHelper::generateDynamicWebRoutes();
        }

        return $result;
    }

    public function delete(string|int $id): array
    {
        $result = parent::delete($id);
        if (!empty($result['success'])) {
            GeneralHelper::generateDynamicWebRoutes();
        }

        return $result;
    }
    public function findPublishedBySlug(string $slug): array
    {
        $page = $this->PageRepository->findPublishedBySlug($slug);

        return [
            'success' => $page !== null,
            'data'    => $page,
            'message' => $page ? 'Success' : 'Page not found.',
        ];
    }

    public function findModuleCode(): string
    {
        return 'page';
    }

    public function findModuleName(): string
    {
        return 'halamen';
    }
}