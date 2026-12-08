<?php

namespace App\Services;

use App\Repositories\Sql\SqlBannerRepository;

class BannerService extends BaseService
{
    protected SqlBannerRepository $BannerRepository;

    public function __construct(SqlBannerRepository $BannerRepository)
    {
        parent::__construct($BannerRepository);
        $this->BannerRepository = $BannerRepository;
    }

    public function create(array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $uploadFields = [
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
            'image_large',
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
            'data'    => $this->BannerRepository->findPublishedActive(),
            'message' => 'Success',
        ];
    }

    public function findModuleCode(): string
    {
        return 'banner';
    }

    public function findModuleName(): string
    {
        return 'Banners';
    }
}