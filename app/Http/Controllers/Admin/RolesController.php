<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\RolePermission;
use Carbon\Carbon;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\DataTables;
use Yajra\DataTables\Exceptions\Exception;

class RolesController extends Controller
{
    /**
     * Show the index page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index()
    {
        return view('admin.pages.users.roles.index');
    }

    /**
     * load in index page
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request)
    {
        $roles = Role::query()->where('id', '>', 3);
        $id = $request->get('id', false);
        if ($id) {
            $roles->where('id', $id);
        }
        $name = $request->get('name', false);
        if ($name) {
            $roles->where(function ($query) use ($name) {
                $query->where('en_name', 'like', '%' . $name . '%')
                    ->orWhere('ar_name', 'like', '%' . $name . '%');
            });
        }
        $status = $request->get('status', false);
        if ($status) {
            $roles->where('status', $status);
        }
        return DataTables::make($roles)
            ->escapeColumns([])
            ->addColumn('created_at', function ($role) {
                return Carbon::parse($role->created_at)->toDateString();
            })
            ->addColumn('name', function ($role) {
                return $role->name;
            })
            ->addColumn('actions', function ($role) {
                return null;
            })
            ->make();
    }

    /**
     * Show the create page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function create()
    {
        $grouped_permissions = Permission::query()->get()->groupBy('tag');
        return view('admin.pages.users.roles.add', ['grouped_permissions' => $grouped_permissions]);
    }

    /**
     * Store function
     * @param AddRoleRequest $request
     * @return array
     */
    public function store(AddRoleRequest $request)
    {
        $data = $request->only([
            'en_name', 'ar_name',
        ]);
        $data['status'] = 'active';
        $item = Role::query()->create($data);
        if ($item) {
            foreach ($request->get('permission_ids', []) as $permission) {
                RolePermission::query()->create([
                    'role_id' => $item->id,
                    'permission_id' => $permission,
                ]);
            }
            $return = ["result" => "ok", "message" => admin("Add Operation Successfully")];
        } else {
            $return = ["result" => "error", "message" => admin("Add Operation Failed")];
        }
        return $return;
    }

    /**
     * Show the edit page.
     * @param $id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function edit($id)
    {
        $data = Role::query()->findOrFail($id);
        $grouped_permissions = Permission::query()->get()->groupBy('tag');
        $selected_permissions = RolePermission::query()->where('role_id', $id)->pluck('permission_id')->toArray();
        return view('admin.pages.users.roles.edit', ['data' => $data, 'grouped_permissions' => $grouped_permissions, 'selected_permissions' => $selected_permissions]);

    }

    /**
     * Update Function
     * @param UpdateRoleRequest $request
     * @return array
     */
    public function update(UpdateRoleRequest $request)
    {
        $data = $request->only([
            'en_name', 'ar_name',
        ]);
        $data['status'] = 'active';
        Role::query()->findOrFail($request->get('id'))->update($data);
        $item = Role::query()->findOrFail($request->get('id'));
        if ($item) {
            RolePermission::query()->where('role_id', $item->id)->delete();
            foreach ($request->get('permission_ids', []) as $permission) {
                RolePermission::query()->create([
                    'role_id' => $item->id,
                    'permission_id' => $permission,
                ]);
            }
            $return = ["result" => "ok", "message" => admin("Edit Operation Successfully")];
        } else {
            $return = ["result" => "error", "message" => admin("Edit Operation Failed")];
        }
        return $return;

    }

    /**
     * Delete Item
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function destroy(Request $request)
    {
        $data = Role::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        if ($data->delete()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

    /**
     * Disable Item
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function disable(Request $request)
    {
        $data = Role::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'inactive';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

    /**
     * Activate Item
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function activate(Request $request)
    {
        $data = Role::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'active';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

}
