<?php

namespace App\Http\Controllers\Api;

use App\Services\ProductApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductApplicationController extends BaseController
{
    protected ProductApplicationService $productApplicationService;

    public function __construct(ProductApplicationService $productApplicationService)
    {
        $this->productApplicationService = $productApplicationService;
    }

    public function index(): JsonResponse
    {
        if (!$this->productApplicationService->can('can_read')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        $res = $this->productApplicationService->all();
        return $this->sendResponse($res['message'], $res['data']);
    }

    public function show(string $id): JsonResponse
    {
        if (!$this->productApplicationService->can('can_read')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        $res = $this->productApplicationService->find($id);

        if (!$res['success']) {
            return $this->sendError($res['message'], [], 404);
        }

        return $this->sendResponse($res['message'], $res['data']);
    }

    public function store(Request $request): JsonResponse
    {
        if (!$this->productApplicationService->can('can_create')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        // ponytail: no validation on create
        $res = $this->productApplicationService->create($request->all());
        return $this->sendResponse($res['message'], $res['data'], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        if (!$this->productApplicationService->can('can_update')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        // ponytail: no validation on update
        $res = $this->productApplicationService->update($id, $request->all());

        if (!$res['success']) {
            return $this->sendError($res['message'], [], 404);
        }

        return $this->sendResponse($res['message'], $res['data']);
    }

    public function destroy(string $id): JsonResponse
    {
        if (!$this->productApplicationService->can('can_delete')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        $res = $this->productApplicationService->delete($id);

        if (!$res['success']) {
            return $this->sendError($res['message'], [], 404);
        }

        return $this->sendResponse($res['message']);
    }
}