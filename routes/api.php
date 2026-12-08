<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Public Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login']);
    });

    // Upload Endpoints (File and Cropped Upload)
    Route::post('upload-file', [\App\Http\Controllers\Api\UploadController::class, 'uploadFile']);
    Route::post('upload-cropped-image', [\App\Http\Controllers\Api\UploadController::class, 'uploadCroppedImage']);
    Route::get('upload-setup/config', [\App\Http\Controllers\Api\UploadSetupController::class, 'getConfiguration']);

    // Protected API routes using Laravel Passport
    Route::middleware('auth:api')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::get('profile', [AuthController::class, 'profile']);
            Route::post('logout', [AuthController::class, 'logout']);
        });

        // Users Resource API
        Route::prefix('users')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\UserController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\UserController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\UserController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\UserController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\UserController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\UserController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\UserController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\UserController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\UserController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\UserController::class, 'destroy']);
        });
        // Role Resource API
        Route::prefix('roles')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\RoleController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\RoleController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\RoleController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\RoleController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\RoleController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\RoleController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\RoleController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\RoleController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\RoleController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\RoleController::class, 'destroy']);
        });
        // Module Resource API
        Route::prefix('modules')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\ModuleController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\ModuleController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\ModuleController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\ModuleController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\ModuleController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\ModuleController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\ModuleController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\ModuleController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\ModuleController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\ModuleController::class, 'destroy']);
        });
        // GeneralData Resource API
        Route::prefix('general_datas')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\GeneralDataController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\GeneralDataController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\GeneralDataController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\GeneralDataController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\GeneralDataController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\GeneralDataController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\GeneralDataController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\GeneralDataController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\GeneralDataController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\GeneralDataController::class, 'destroy']);
        });
        // Upload Resource API
        Route::prefix('uploads')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\UploadController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\UploadController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\UploadController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\UploadController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\UploadController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\UploadController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\UploadController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\UploadController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\UploadController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\UploadController::class, 'destroy']);
        });
        // UploadSetup Resource API
        Route::prefix('upload_setups')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\UploadSetupController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\UploadSetupController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\UploadSetupController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\UploadSetupController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\UploadSetupController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\UploadSetupController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\UploadSetupController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\UploadSetupController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\UploadSetupController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\UploadSetupController::class, 'destroy']);
        });
        // TProductApplication Resource API
        Route::prefix('t_product_applications')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\ProductApplicationController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\ProductApplicationController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\ProductApplicationController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\ProductApplicationController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\ProductApplicationController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\ProductApplicationController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\ProductApplicationController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\ProductApplicationController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\ProductApplicationController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\ProductApplicationController::class, 'destroy']);
        });
        // Product Resource API
        Route::prefix('products')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\ProductController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\ProductController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\ProductController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\ProductController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\ProductController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\ProductController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\ProductController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\ProductController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\ProductController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\ProductController::class, 'destroy']);
        });
        // BaseSetup Resource API
        Route::prefix('base_setups')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\BaseSetupController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\BaseSetupController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\BaseSetupController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\BaseSetupController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\BaseSetupController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\BaseSetupController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\BaseSetupController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\BaseSetupController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\BaseSetupController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\BaseSetupController::class, 'destroy']);
        });
        // Page Resource API
        Route::prefix('pages')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\PageController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\PageController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\PageController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\PageController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\PageController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\PageController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\PageController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\PageController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\PageController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\PageController::class, 'destroy']);
        });
        // Attachment Resource API
        Route::prefix('attachments')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\AttachmentController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\AttachmentController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\AttachmentController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\AttachmentController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\AttachmentController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\AttachmentController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\AttachmentController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\AttachmentController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\AttachmentController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\AttachmentController::class, 'destroy']);
        });
        // Message Resource API
        Route::prefix('messages')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\MessageController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\MessageController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\MessageController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\MessageController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\MessageController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\MessageController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\MessageController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\MessageController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\MessageController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\MessageController::class, 'destroy']);
        });
        // Client Resource API
        Route::prefix('clients')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\ClientController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\ClientController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\ClientController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\ClientController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\ClientController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\ClientController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\ClientController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\ClientController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\ClientController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\ClientController::class, 'destroy']);
        });
        // Testimonial Resource API
        Route::prefix('testimonials')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\TestimonialController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\TestimonialController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\TestimonialController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\TestimonialController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\TestimonialController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\TestimonialController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\TestimonialController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\TestimonialController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\TestimonialController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\TestimonialController::class, 'destroy']);
        });
        // ProductApplication Resource API
        Route::prefix('product_applications')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\ProductApplicationController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\ProductApplicationController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\ProductApplicationController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\ProductApplicationController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\ProductApplicationController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\ProductApplicationController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\ProductApplicationController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\ProductApplicationController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\ProductApplicationController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\ProductApplicationController::class, 'destroy']);
        });
                // Brochure Resource API
        Route::prefix('brochures')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\BrochureController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\BrochureController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\BrochureController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\BrochureController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\BrochureController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\BrochureController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\BrochureController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\BrochureController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\BrochureController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\BrochureController::class, 'destroy']);
        });
                // Banner Resource API
        Route::prefix('banners')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\BannerController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\BannerController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\BannerController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\BannerController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\BannerController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\BannerController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\BannerController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\BannerController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\BannerController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\BannerController::class, 'destroy']);
        });
                // News Resource API
        Route::prefix('news')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\NewsController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\NewsController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\NewsController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\NewsController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\NewsController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\NewsController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\NewsController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\NewsController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\NewsController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\NewsController::class, 'destroy']);
        });
                // Content Resource API
        Route::prefix('contents')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\ContentController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\ContentController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\ContentController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\ContentController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\ContentController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\ContentController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\ContentController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\ContentController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\ContentController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\ContentController::class, 'destroy']);
        });
                // ContentDtl Resource API
        Route::prefix('content_dtls')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\ContentDtlController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\ContentDtlController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\ContentDtlController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\ContentDtlController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\ContentDtlController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\ContentDtlController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\ContentDtlController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\ContentDtlController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\ContentDtlController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\ContentDtlController::class, 'destroy']);
        });
                // PageContent Resource API
        Route::prefix('page_contents')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\PageContentController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\PageContentController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\PageContentController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\PageContentController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\PageContentController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\PageContentController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\PageContentController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\PageContentController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\PageContentController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\PageContentController::class, 'destroy']);
        });
                // Menu Resource API
        Route::prefix('menus')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\MenuController::class, 'index']);
            Route::get('/list', [\App\Http\Controllers\Api\MenuController::class, 'index']);
            Route::get('/list/data', [\App\Http\Controllers\Api\MenuController::class, 'index']);
            Route::post('/create', [\App\Http\Controllers\Api\MenuController::class, 'store']);
            Route::post('/', [\App\Http\Controllers\Api\MenuController::class, 'store']);
            Route::get('/{id}', [\App\Http\Controllers\Api\MenuController::class, 'show']);
            Route::put('/update/{id}', [\App\Http\Controllers\Api\MenuController::class, 'update']);
            Route::put('/{id}', [\App\Http\Controllers\Api\MenuController::class, 'update']);
            Route::delete('/delete/{id}', [\App\Http\Controllers\Api\MenuController::class, 'destroy']);
            Route::delete('/{id}', [\App\Http\Controllers\Api\MenuController::class, 'destroy']);
        });
        /*==new route==*/

    });
});
