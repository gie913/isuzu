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

    public function findModuleCode(): string
    {
        return 'news';
    }

    public function findModuleName(): string
    {
        return 'beritas';
    }
}