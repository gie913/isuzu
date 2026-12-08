<?php

namespace App\Services;

use App\Repositories\Sql\SqlBrochureRepository;

class BrochureService extends BaseService
{
    protected SqlBrochureRepository $BrochureRepository;

    public function __construct(SqlBrochureRepository $BrochureRepository)
    {
        parent::__construct($BrochureRepository);
        $this->BrochureRepository = $BrochureRepository;
    }

    public function create(array $data): array
    {
        if (isset($data['file'])) {
            $data['file'] = app(\App\Services\UploadService::class)->finalizeUpload($data['file']);
        }

        return parent::create($data);
    }

    public function update(string|int $id, array $data): array
    {
        if (isset($data['file'])) {
            $data['file'] = app(\App\Services\UploadService::class)->finalizeUpload($data['file']);
        }

        return parent::update($id, $data);
    }

    public function findPublishedActive(): array
    {
        return [
            'success' => true,
            'data'    => $this->BrochureRepository->findPublishedActive(),
            'message' => 'Success',
        ];
    }

    public function findModuleCode(): string
    {
        return 'brochure';
    }

    public function findModuleName(): string
    {
        return 'Brosurs';
    }
}