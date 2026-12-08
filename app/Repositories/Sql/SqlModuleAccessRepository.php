<?php

namespace App\Repositories\Sql;

use App\Models\Module;
use App\Models\ModuleAccess;
use Illuminate\Support\Facades\DB;

class SqlModuleAccessRepository extends SqlBaseRepository
{
    public function __construct(ModuleAccess $model)
    {
        parent::__construct($model);
    }

    /**
     * Find access by role ID and module code/name.
     *
     * @param string $m_role_id
     * @param string $m_cms_module_code
     * @return object|null
     */
    public function findByMRoleIdByMCMSModuleCode(string $m_role_id, string $m_cms_module_code): ?object
    {
        $menu = Module::where('is_active', true)
            ->where(function ($q) use ($m_cms_module_code) {
                $q->where('name', $m_cms_module_code)
                    ->orWhere('id', $m_cms_module_code);
            })
            ->first();

        if (!$menu) {
            // For super-admin role, allow full access by default
            if (strtolower($m_role_id) === 'super-admin') {
                return (object) [
                    'is_submenu'        => 0,
                    'submenu_from_id'   => null,
                    'can_read'          => 1,
                    'can_create'        => 1,
                    'can_update'        => 1,
                    'can_delete'        => 1,
                ];
            }
            return null;
        }

        $access = $this->model->newQuery()
            ->where('m_role_id', $m_role_id)
            ->where('m_module_id', $menu->id)
            ->where('is_active', true)
            ->first();

        $canRead = $access ? (int) $access->can_read : 0;
        $canCreate = $access ? (int) $access->can_create : 0;
        $canUpdate = $access ? (int) $access->can_update : 0;
        $canDelete = $access ? (int) $access->can_delete : 0;

        // If user is super-admin and no record exists, allow full access by default
        if (!$access && strtolower($m_role_id) === 'super-admin') {
            $canRead = 1;
            $canCreate = 1;
            $canUpdate = 1;
            $canDelete = 1;
        }

        return (object) [
            'is_submenu'        => !empty($menu->parent_id) ? 1 : 0,
            'submenu_from_id'   => $menu->parent_id,
            'can_read'          => $canRead,
            'can_create'        => $canCreate,
            'can_update'        => $canUpdate,
            'can_delete'        => $canDelete,
            'm_cms_menu_code'   => $menu->name,
            'm_cms_menu_label'  => $menu->label,
            'm_module_id'       => $menu->id,
            'm_role_id'         => $m_role_id,
        ];
    }

    /**
     * Backward-compatible alias for findByMRoleIdByMCMSModuleCode.
     */
    public function findByMRoleIdByMCMSMenuCode(string $m_role_id, string $m_cms_menu_code): ?object
    {
        return $this->findByMRoleIdByMCMSModuleCode($m_role_id, $m_cms_menu_code);
    }

    /**
     * Resolve a user's role ID from m_user.
     */
    public function findRoleIdByUserId(string $userId): ?string
    {
        $user = DB::table('m_user')
            ->where('id', $userId)
            ->select('m_role_id')
            ->first();

        return $user?->m_role_id;
    }

    /**
     * Fetch active menubar modules accessible by the given role ID,
     * including any missing parent modules, ordered by sort_number.
     *
     * @param string $roleId
     * @return array<int, object>
     */
    public function findSidebarMenusByRoleId(string $roleId): array
    {
        $rows = DB::select("
            select m_m.id, m_m.icon, m_m.path, m_m.resource_class, m_m.parent_id, m_m.sort_number, m_m.label
            from t_module_access tma
            inner join m_module m_m on tma.m_module_id = m_m.id
            where tma.m_role_id = ?
              and m_m.is_active = 1
              and tma.is_active = 1
              and m_m.is_menubar = 1
            order by m_m.sort_number
        ", [$roleId]);

        $existingIds = array_column($rows, 'id');
        $missingParentIds = [];
        foreach ($rows as $r) {
            if (!empty($r->parent_id) && !in_array($r->parent_id, $existingIds)) {
                $missingParentIds[] = $r->parent_id;
            }
        }
        $missingParentIds = array_unique($missingParentIds);

        if (!empty($missingParentIds)) {
            $parentRows = Module::whereIn('id', $missingParentIds)
                ->where('is_active', 1)
                ->select('id', 'icon', 'path', 'resource_class', 'parent_id', 'sort_number', 'label')
                ->get();

            foreach ($parentRows as $pr) {
                $rows[] = $pr;
            }

            usort($rows, fn ($a, $b) => ($a->sort_number ?? 0) <=> ($b->sort_number ?? 0));
        }

        return $rows;
    }
}
