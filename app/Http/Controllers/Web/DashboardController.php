<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService) {}

    /**
     * Display the admin dashboard with live metrics.
     */
    public function index(): View
    {
        $res = $this->dashboardService->getDashboardData(5);
        $data = $res['data'] ?? [];

        return view('admin.dashboard', [
            'stats'               => $data['stats'] ?? [],
            'mostViewedProducts'  => $data['most_viewed_products'] ?? collect(),
            'mostViewedNews'      => $data['most_viewed_news'] ?? collect(),
            'mostViewedContents'  => $data['most_viewed_contents'] ?? collect(),
            'moduleName'          => __('label.dashboard'),
            'breadcrumbs'         => [
                ['name' => __('label.dashboard'), 'url' => route('admin.dashboard')],
            ],
        ]);
    }
}
