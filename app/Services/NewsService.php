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
    public function findPublishedActive(?int $limit = null): array
    {
        return [
            'success' => true,
            'data'    => $this->NewsRepository->findPublishedActive($limit),
            'message' => 'Success',
        ];
    }

    public function findPublishedBySlug(string $slug, bool $trackView = false): array
    {
        $news = $this->NewsRepository->findPublishedBySlug($slug);
        if ($news && $trackView) {
            $this->NewsRepository->incrementViews($news->id);
        }

        return [
            'success' => $news !== null,
            'data'    => $news,
            'message' => $news ? 'Success' : 'News not found.',
        ];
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