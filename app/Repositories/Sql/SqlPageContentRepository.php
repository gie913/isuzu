<?php

namespace App\Repositories\Sql;

use App\Models\PageContent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SqlPageContentRepository extends SqlBaseRepository
{
    public function __construct(PageContent $model)
    {
        parent::__construct($model);
    }

    /**
     * Find record by ID with creator, updater, page, and content relationships.
     *
     * @param string|int $id
     * @return PageContent|null
     */
    public function find(string|int $id): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model->newQuery()
            ->with(['creator', 'updater', 'page', 'content'])
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Sync ordered content IDs for a given page.
     * Soft-deletes removed items and creates/updates sort_number for assigned items.
     *
     * @param string $pageId
     * @param array $contentIds
     * @return void
     */
    public function syncForPage(string $pageId, array $contentIds): void
    {
        $userId = Auth::id();
        $orderedIds = array_values(array_unique(array_filter($contentIds, fn ($id) => is_string($id) && trim($id) !== '')));

        $existing = $this->model->newQuery()
            ->where('t_page_id', $pageId)
            ->where('is_active', true)
            ->get()
            ->keyBy('t_content_id');

        // Soft-delete items that were removed from the list
        foreach ($existing as $contentId => $record) {
            if (!in_array($contentId, $orderedIds, true)) {
                $record->is_active = false;
                $record->updated_by = $userId;
                $record->save();
            }
        }

        // Create or update sort_number for assigned items
        foreach ($orderedIds as $index => $contentId) {
            $sortNumber = $index + 1;

            if ($existing->has($contentId)) {
                $record = $existing->get($contentId);
                $record->sort_number = $sortNumber;
                $record->updated_by = $userId;
                $record->save();
            } else {
                $this->model->newQuery()->create([
                    'id'           => (string) Str::uuid(),
                    't_page_id'    => $pageId,
                    't_content_id' => $contentId,
                    'sort_number'  => $sortNumber,
                    'is_active'    => true,
                    'created_by'   => $userId,
                    'updated_by'   => $userId,
                ]);
            }
        }
    }
}