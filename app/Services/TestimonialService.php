<?php

namespace App\Services;

use App\Repositories\Sql\SqlTestimonialRepository;

class TestimonialService extends BaseService
{
    protected SqlTestimonialRepository $TestimonialRepository;

    public function __construct(SqlTestimonialRepository $TestimonialRepository)
    {
        parent::__construct($TestimonialRepository);
        $this->TestimonialRepository = $TestimonialRepository;
    }

    public function create(array $data): array
    {
        $uploadService = app(\App\Services\UploadService::class);
        $uploadFields = [
            'image',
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
        return 'testimonial';
    }

    public function findModuleName(): string
    {
        return 'Testimonials';
    }
}