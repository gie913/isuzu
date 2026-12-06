<?php

namespace App\Http\Controllers\Api;

use App\Services\BannerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BannerController extends BaseController
{
    protected BannerService $bannerService;

    public function __construct(BannerService $bannerService)
    {
        $this->bannerService = $bannerService;
    }

    public function index(): JsonResponse
    {
        if (!$this->bannerService->can('can_read')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        $res = $this->bannerService->all();
        if ($res['data'] instanceof \Illuminate\Database\Eloquent\Collection) {
            $res['data']->makeHidden('image_small');
        }
        return $this->sendResponse($res['message'], $res['data']);
    }

    public function show(string $id): JsonResponse
    {
        if (!$this->bannerService->can('can_read')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        $res = $this->bannerService->find($id);

        if (!$res['success']) {
            return $this->sendError($res['message'], [], 404);
        }

        if ($res['data'] instanceof \Illuminate\Database\Eloquent\Model) {
            $res['data']->makeHidden('image_small');
        }

        return $this->sendResponse($res['message'], $res['data']);
    }

    public function store(Request $request): JsonResponse
    {
        if (!$this->bannerService->can('can_create')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        // ponytail: no validation on create
        $res = $this->bannerService->create($request->all());
        if ($res['data'] instanceof \Illuminate\Database\Eloquent\Model) {
            $res['data']->makeHidden('image_small');
        }
        return $this->sendResponse($res['message'], $res['data'], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        if (!$this->bannerService->can('can_update')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        // ponytail: no validation on update
        $res = $this->bannerService->update($id, $request->all());

        if (!$res['success']) {
            return $this->sendError($res['message'], [], 404);
        }

        if ($res['data'] instanceof \Illuminate\Database\Eloquent\Model) {
            $res['data']->makeHidden('image_small');
        }

        return $this->sendResponse($res['message'], $res['data']);
    }

    public function destroy(string $id): JsonResponse
    {
        if (!$this->bannerService->can('can_delete')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        $res = $this->bannerService->delete($id);

        if (!$res['success']) {
            return $this->sendError($res['message'], [], 404);
        }

        return $this->sendResponse($res['message']);
    }
}