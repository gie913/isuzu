<?php

namespace App\Services;

use App\Repositories\Sql\SqlNewsRepository;

class NewsService extends BaseService
{
    protected SqlNewsRepository $NewsRepository;

    public function __construct(SqlNewsRepository $NewsRepository)
    {
        parent::__construct($NewsRepository);
        $this->NewsRepository = $NewsRepository;
    }

    public function create(array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $uploadFields = [
            'image_small',
            'image_large',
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
        ];

        foreach ($uploadFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $uploadService->finalizeUpload($data[$field]);
            }
        }

        return parent::update($id, $data);
    }
    public function findModuleCode(): string
    {
        return 'news';
    }

    public function findModuleName(): string
    {
        return 'News';
    }
}