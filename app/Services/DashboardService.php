<?php

namespace App\Services;

use App\Repositories\Sql\SqlDashboardRepository;

class DashboardService
{
    protected SqlDashboardRepository $dashboardRepository;

    public function __construct(SqlDashboardRepository $dashboardRepository)
    {
        $this->dashboardRepository = $dashboardRepository;
    }

    /**
     * Get dashboard summary metrics.
     *
     * @return array{success: bool, data: array<string, int>, message: string}
     */
    public function getSummaryMetrics(): array
    {
        return [
            'success' => true,
            'data'    => $this->dashboardRepository->getSummaryMetrics(),
            'message' => 'Success',
        ];
    }

    /**
     * Get dashboard overview data including summary metrics and most viewed lists.
     *
     * @param int $topLimit
     * @return array{success: bool, data: array<string, mixed>, message: string}
     */
    public function getDashboardData(int $topLimit = 5): array
    {
        return [
            'success' => true,
            'data'    => [
                'stats'                => $this->dashboardRepository->getSummaryMetrics(),
                'most_viewed_products' => $this->dashboardRepository->getMostViewedProducts($topLimit),
                'most_viewed_news'     => $this->dashboardRepository->getMostViewedNews($topLimit),
                'most_viewed_contents' => $this->dashboardRepository->getMostViewedContents($topLimit),
            ],
            'message' => 'Success',
        ];
    }
}
