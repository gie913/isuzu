<?php

namespace App\Services;

use App\Repositories\Sql\SqlContentRepository;

class ContentService extends BaseService
{
    protected SqlContentRepository $ContentRepository;

    public function __construct(SqlContentRepository $ContentRepository)
    {
        parent::__construct($ContentRepository);
        $this->ContentRepository = $ContentRepository;
    }

    public function create(array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $uploadFields = [
            'image_small',
            'image_large',
            'file',
        ];

        foreach ($uploadFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $uploadService->finalizeUpload($data[$field]);
            }
        }

        return parent::create($data);
    }

    public function update(string|int $id, array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $uploadFields = [
            'image_small',
            'image_large',
            'file',
        ];

        foreach ($uploadFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $uploadService->finalizeUpload($data[$field]);
            }
        }

        return parent::update($id, $data);
    }
    public function findPublishedActive(): array
    {
        return [
            'success' => true,
            'data'    => $this->ContentRepository->findPublishedActive(),
            'message' => 'Success',
        ];
    }

    public function findModuleCode(): string
    {
        return 'content';
    }

    public function findModuleName(): string
    {
        return 'Contents';
    }
}