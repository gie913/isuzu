<?php

namespace App\Services;

use App\Repositories\Sql\SqlPageContentRepository;

class PageContentService extends BaseService
{
    protected SqlPageContentRepository $PageContentRepository;

    public function __construct(SqlPageContentRepository $PageContentRepository)
    {
        parent::__construct($PageContentRepository);
        $this->PageContentRepository = $PageContentRepository;
    }

    public function syncForPage(string $pageId, array $contentIds): array
    {
        $this->PageContentRepository->syncForPage($pageId, $contentIds);

        return [
            'success' => true,
            'data'    => null,
            'message' => 'Page contents synced successfully.',
        ];
    }

    public function findModuleCode(): string
    {
        return 'page_content';
    }

    public function findModuleName(): string
    {
        return 'Page Contents';
    }
}