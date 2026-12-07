<?php

namespace App\Services;

use App\Repositories\Sql\SqlContentDtlRepository;

class ContentDtlService extends BaseService
{
    protected SqlContentDtlRepository $ContentDtlRepository;

    public function __construct(SqlContentDtlRepository $ContentDtlRepository)
    {
        parent::__construct($ContentDtlRepository);
        $this->ContentDtlRepository = $ContentDtlRepository;
    }

    public function create(array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $uploadFields = [
            'image',
            'background',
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
            'image',
            'background',
            'file',
        ];

        foreach ($uploadFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $uploadService->finalizeUpload($data[$field]);
            }
        }

        return parent::update($id, $data);
    }
    public function findByContentId(string $contentId): array
    {
        $items = $this->ContentDtlRepository->findByContentId($contentId);

        return [
            'success' => true,
            'data'    => $items,
            'message' => 'Success',
        ];
    }

    public function findModuleCode(): string
    {
        return 'content_dtl';
    }

    public function findModuleName(): string
    {
        return 'Content details';
    }
}