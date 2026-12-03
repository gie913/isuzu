<?php

namespace App\Http\Controllers\Api;

use App\Services\NewsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NewsController extends BaseController
{
    protected NewsService $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->newsService = $newsService;
    }

    public function index(): JsonResponse
    {
        if (!$this->newsService->can('can_read')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        $res = $this->newsService->all();
        return $this->sendResponse($res['message'], $res['data']);
    }

    public function show(string $id): JsonResponse
    {
        if (!$this->newsService->can('can_read')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        $res = $this->newsService->find($id);

        if (!$res['success']) {
            return $this->sendError($res['message'], [], 404);
        }

        return $this->sendResponse($res['message'], $res['data']);
    }

    public function store(Request $request): JsonResponse
    {
        if (!$this->newsService->can('can_create')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        // ponytail: no validation on create
        $res = $this->newsService->create($request->all());
        return $this->sendResponse($res['message'], $res['data'], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        if (!$this->newsService->can('can_update')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        // ponytail: no validation on update
        $res = $this->newsService->update($id, $request->all());

        if (!$res['success']) {
            return $this->sendError($res['message'], [], 404);
        }

        return $this->sendResponse($res['message'], $res['data']);
    }

    public function destroy(string $id): JsonResponse
    {
        if (!$this->newsService->can('can_delete')) {
            return $this->sendError('Unauthorized access.', [], 403);
        }

        $res = $this->newsService->delete($id);

        if (!$res['success']) {
            return $this->sendError($res['message'], [], 404);
        }

        return $this->sendResponse($res['message']);
    }
}