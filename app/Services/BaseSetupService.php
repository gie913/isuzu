<?php

namespace App\Services;

use App\Repositories\Sql\SqlBaseSetupRepository;

class BaseSetupService extends BaseService
{
    protected SqlBaseSetupRepository $BaseSetupRepository;

    public function __construct(SqlBaseSetupRepository $BaseSetupRepository)
    {
        parent::__construct($BaseSetupRepository);
        $this->BaseSetupRepository = $BaseSetupRepository;
    }

    public function findModuleCode(): string
    {
        return 'base_setup';
    }

    public function findModuleName(): string
    {
        return 'Base Setups';
    }

    public function create(array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $imageFields = [
            'primary_image_src',
            'secondary_image_src',
            'alternative_image_src',
            'alternative1_image_src',
            'alternative2_image_src',
            'x_icon_src',
        ];

        foreach ($imageFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $uploadService->finalizeUpload($data[$field]);
            }
        }

        return parent::create($data);
    }

    public function update(string|int $id, array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $imageFields = [
            'primary_image_src',
            'secondary_image_src',
            'alternative_image_src',
            'alternative1_image_src',
            'alternative2_image_src',
            'x_icon_src',
        ];

        foreach ($imageFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $uploadService->finalizeUpload($data[$field]);
            }
        }

        return parent::update($id, $data);
    }

    /**
     * Get default language configured in active base setup.
     *
     * @return string|null
     */
    public function getDefaultLanguage(): ?string
    {
        $setup = $this->BaseSetupRepository->findFirstActive();
        return $setup?->default_lang;
    }
}