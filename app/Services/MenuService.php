<?php

namespace App\Services;

use App\Repositories\Sql\SqlMenuRepository;

class MenuService extends BaseService
{
    protected SqlMenuRepository $MenuRepository;

    public function __construct(SqlMenuRepository $MenuRepository)
    {
        parent::__construct($MenuRepository);
        $this->MenuRepository = $MenuRepository;
    }

    public function create(array $data): array
    {
        $data = $this->prepareMenuAttributes($data);

        return parent::create($data);
    }

    public function update(string|int $id, array $data): array
    {
        $data = $this->prepareMenuAttributes($data, (string) $id);

        return parent::update($id, $data);
    }

    /**
     * Get eligible parent menus (submenu_level < 2) for dropdown selection.
     */
    public function getEligibleParents(?string $excludeId = null): array
    {
        return [
            'success' => true,
            'data'    => $this->MenuRepository->findEligibleParents($excludeId),
            'message' => 'Success',
        ];
    }

    /**
     * Build hierarchical menu trees grouped by category: menubar, sidebar, footer.
     */
    public function getGroupedTrees(): array
    {
        $all = $this->MenuRepository->findAllOrdered();
        $categories = ['menubar', 'sidebar', 'footer'];
        $trees = [
            'menubar' => collect(),
            'sidebar' => collect(),
            'footer'  => collect(),
        ];

        $counts = [
            'menubar' => 0,
            'sidebar' => 0,
            'footer'  => 0,
        ];

        foreach ($categories as $cat) {
            $catItems = $all->filter(function ($item) use ($cat) {
                $itemCat = strtolower(trim((string) ($item->category ?? '')));
                if ($itemCat === '') {
                    $itemCat = !empty($item->is_footer) ? 'footer' : 'menubar';
                }
                return $itemCat === $cat;
            })->values();

            $counts[$cat] = $catItems->count();
            $trees[$cat] = $this->buildTree($catItems);
        }

        return [
            'success' => true,
            'data'    => [
                'trees'  => $trees,
                'counts' => $counts,
                'total'  => $all->count(),
            ],
            'message' => 'Success',
        ];
    }

    /**
     * Build a nested tree collection from a flat collection of menus (max depth 2).
     */
    protected function buildTree($items)
    {
        $byId = [];
        foreach ($items as $item) {
            $item->setRelation('children', collect());
            $byId[$item->id] = $item;
        }

        $roots = collect();
        foreach ($items as $item) {
            $parentId = trim((string) ($item->submenu_from_id ?? ''));
            if ($parentId !== '' && isset($byId[$parentId]) && $parentId !== $item->id) {
                $byId[$parentId]->children->push($item);
            } else {
                $roots->push($item);
            }
        }

        return $roots;
    }

    /**
     * Normalize category, type, is_published, is_footer, is_submenu, and calculate submenu_level (max 2).
     */
    protected function prepareMenuAttributes(array $data, ?string $currentId = null): array
    {
        $allowedCategories = ['menubar', 'sidebar', 'footer'];
        $category = strtolower(trim((string) ($data['category'] ?? 'menubar')));
        if (!in_array($category, $allowedCategories, true)) {
            $category = 'menubar';
        }
        $data['category'] = $category;
        $data['is_footer'] = $category === 'footer' ? 1 : 0;

        $allowedTypes = ['_self', '_blank'];
        $type = trim((string) ($data['type'] ?? '_self'));
        $data['type'] = in_array($type, $allowedTypes, true) ? $type : '_self';

        $data['is_published'] = !empty($data['is_published']) ? 1 : 0;

        $parentId = trim((string) ($data['submenu_from_id'] ?? ''));
        if ($parentId === '' || ($currentId !== null && $parentId === $currentId)) {
            $data['submenu_from_id'] = null;
            $data['is_submenu'] = 0;
            $data['submenu_level'] = 0;
        } else {
            $depth = $this->calculateDepthFromParent($parentId);
            if ($depth > 2) {
                $depth = 2;
            }
            $data['submenu_from_id'] = $parentId;
            $data['is_submenu'] = 1;
            $data['submenu_level'] = $depth;
        }

        return $data;
    }

    /**
     * Calculate submenu_level based on ancestor chain (1 if parent is root, 2 if parent has a parent; max 2).
     */
    protected function calculateDepthFromParent(string $parentId): int
    {
        $depth = 1;
        $visited = [$parentId => true];
        $parent = $this->MenuRepository->find($parentId);

        while ($parent && !empty($parent->submenu_from_id) && $depth < 2) {
            $nextParentId = (string) $parent->submenu_from_id;
            if (isset($visited[$nextParentId])) {
                break;
            }
            $visited[$nextParentId] = true;
            $depth++;
            $parent = $this->MenuRepository->find($nextParentId);
        }

        return $depth;
    }

    public function findModuleCode(): string
    {
        return 'menu';
    }

    public function findModuleName(): string
    {
        return 'Menus';
    }
}