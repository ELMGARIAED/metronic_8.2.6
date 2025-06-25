<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;

class RolesController extends BaseAdminController
{
    protected string $modelClass = Role::class;
    protected string $viewPath = 'admin.pages.users.roles';
    protected array $formFields = ['en_name', 'ar_name'];
    protected bool $useLogs = true;
    protected array $displayNameFields = ['name'];
    protected ?string $storeRequestClass = AddRoleRequest::class;
    protected ?string $updateRequestClass = UpdateRoleRequest::class;

    /**
     * Override to inject additional logic after storing a role.
     */
    protected function afterStore(Request $request, $item): void
    {
        foreach ($request->get('permission_ids', []) as $permissionId) {
            RolePermission::query()->create([
                'role_id' => $item->id,
                'permission_id' => $permissionId,
            ]);
        }
    }

    /**
     * Override to inject additional logic after updating a role.
     */
    protected function afterUpdate(Request $request, $item): void
    {
        RolePermission::query()->where('role_id', $item->id)->delete();
        foreach ($request->get('permission_ids', []) as $permissionId) {
            RolePermission::query()->create([
                'role_id' => $item->id,
                'permission_id' => $permissionId,
            ]);
        }
    }

    /**
     * Custom filters for roles list.
     */
    protected function getFilters(Request $request, $query): void
    {
        $query->where('id', '>', 3);

        if ($id = $request->get('id')) {
            $query->where('id', $id);
        }

        if ($name = $request->get('name')) {
            $query->where(function ($q) use ($name) {
                $q->where('en_name', 'like', "%{$name}%")
                    ->orWhere('ar_name', 'like', "%{$name}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
    }

    /**
     * Customize extra columns for datatable.
     */
    protected function getExtraColumns(): array
    {
        return [
            'name' => fn($role) => $role->name,
        ];
    }

    /**
     * Override create to include permissions.
     */
    public function create(): Factory|View|Application
    {
        $grouped_permissions = Permission::all()->groupBy('tag');
        return view("{$this->viewPath}.add", compact('grouped_permissions'));
    }

    /**
     * Override edit to include permissions and selected ones.
     */
    public function edit($id): Factory|View|Application
    {
        $data = Role::query()->findOrFail($id);
        $grouped_permissions = Permission::all()->groupBy('tag');
        $selected_permissions = RolePermission::query()->where('role_id', $id)->pluck('permission_id')->toArray();
        return view("{$this->viewPath}.edit", compact('data', 'grouped_permissions', 'selected_permissions'));
    }

    /**
     * Inject additional details for logging.
     */
    protected function injectLogDetails($item): array
    {
        $permissions = [];
        if (!$item->relationLoaded('permissions')) {
            $item->load('permissions');
        }
        foreach ($item->permissions as $item) {
            $permissions[] = $item->name;
        }
        return [
            'display_permissions' => $permissions,
        ];
    }

}
