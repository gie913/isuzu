<?php

namespace App\Services;

use App\Repositories\Sql\SqlProductApplicationRepository;

class ProductApplicationService extends BaseService
{
    protected SqlProductApplicationRepository $ProductApplicationRepository;

    public function __construct(SqlProductApplicationRepository $ProductApplicationRepository)
    {
        parent::__construct($ProductApplicationRepository);
        $this->ProductApplicationRepository = $ProductApplicationRepository;
    }

    public function findModuleCode(): string
    {
        return 'product_application';
    }

    public function findModuleName(): string
    {
        return 'Aplikasi Produks';
    }
}