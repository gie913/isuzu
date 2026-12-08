<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;

// Dynamically register frontend routes from cached t_page records (no file rewrites in Git)
foreach (GeneralHelper::getDynamicWebRoutes() as $pageRoute) {
    Route::get($pageRoute['uri'], [$pageRoute['controller'], $pageRoute['method']])
        ->name('page.' . $pageRoute['name']);

    if (!$pageRoute['is_root_or_home']) {
        Route::get($pageRoute['uri'] . '/{content_slug}', [$pageRoute['controller'], 'detail'])
            ->name('page.' . $pageRoute['name'] . '.detail');
    }
}
