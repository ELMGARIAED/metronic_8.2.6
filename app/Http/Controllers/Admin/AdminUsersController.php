<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddAdminUserRequest;
use App\Http\Requests\Admin\UpdateAdminUserRequest;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Yajra\DataTables\Exceptions\Exception;

class AdminUsersController extends Controller
{
    /**
     * Show the index page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index()
    {
        return view('admin.pages.users.admin_users.index');
    }

    /**
     * load in index page
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request)
    {
        $users = User::query()->where('role_id', '>', 3);
        $id = $request->get('id', false);
        if ($id) {
            $users->where('id', $id);
        }
        $first_name = $request->get('first_name', false);
        if ($first_name) {
            $users->where(function ($query) use ($first_name) {
                $query->where('first_name', 'like', '%' . $first_name . '%');
            });
        }
        $last_name = $request->get('last_name', false);
        if ($last_name) {
            $users->where(function ($query) use ($last_name) {
                $query->where('last_name', 'like', '%' . $last_name . '%');
            });
        }
        $email = $request->get('email', false);
        if ($email) {
            $users->where(function ($query) use ($email) {
                $query->where('email', 'like', '%' . $email . '%');
            });
        }
        $mobile = $request->get('mobile', false);
        if ($mobile) {
            $users->where(function ($query) use ($mobile) {
                $query->where('mobile', 'like', '%' . $mobile . '%');
            });
        }
        $status = $request->get('status', false);
        if ($status) {
            $users->where('status', $status);
        }
        $role_id = $request->get('role_id', false);
        if ($role_id) {
            $users->where('role_id', $role_id);
        }
        $country_id = $request->get('country_id', false);
        if ($country_id) {
            $users->where('country_id', $country_id);
        }
        $start_date = $request->get('start_date', false);
        if ($start_date) {
            $users = $users->whereDate('created_at', '>=', $start_date);
        }
        $end_date = $request->get('end_date', false);
        if ($end_date) {
            $users = $users->whereDate('created_at', '<=', $end_date);
        }
        return DataTables::make($users)
            ->escapeColumns([])
            ->addColumn('created_at', function ($user) {
                return Carbon::parse($user->created_at)->toDateString();
            })
            ->addColumn('full_name', function ($user) {
                return $user->full_name;
            })
            ->addColumn('full_mobile_number', function ($user) {
                return $user->full_mobile_number;
            })
            ->addColumn('country_name', function ($user) {
                return $user->country->name;
            })
            ->addColumn('actions', function ($user) {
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
        return view('admin.pages.users.admin_users.add');
    }

    /**
     * Store function
     * @param AddAdminUserRequest $request
     * @return array
     */
    public function store(AddAdminUserRequest $request)
    {
        $data = $request->only([
            'first_name', 'last_name', 'email', 'role_id', 'country_id', 'phone_code_id', 'currency_id', 'main_language',
        ]);
        $mobile = $request->get('mobile', false);
        if ($mobile) {
            $request['mobile'] = (int)$request['mobile'];
            $request['mobile'] = (string)$request['mobile'];
            $request->validate([
                'mobile' => ['required', 'numeric', Rule::unique('users', 'mobile')->where(function ($query) use ($request) {
                    return $query->whereNotIn('role_id', [2, 3]);
                })],
            ], [
                'mobile.unique' => admin('Mobile is exist'),
                'mobile.required' => admin('Mobile is required'),
                'mobile.numeric' => admin('Mobile is not correct'),
                'mobile.min' => admin('Mobile at least must be 6 digits'),
                'mobile.max' => admin('Mobile at least must be 11 digits'),
            ]);
            $data['mobile'] = (int)$request->get('mobile');
        }
        if ($request->hasFile('profile_image')) {
            $profile_image = $request->file('profile_image');
            $data['profile_image'] = uploadFileImage($profile_image, 'users/' . Role::query()->where('id', $request['role_id'])->first()->en_name);
        }
        $password = $request->get('password', false);
        if ($password) {
            $data['password'] = bcrypt($password);
        }
        $data['is_admin'] = 1;
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        $item = User::query()->create($data);
        if ($item) {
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
        $data = User::query()->findOrFail($id);
        return view('admin.pages.users.admin_users.edit', ['data' => $data]);

    }

    /**
     * Update Function
     * @param UpdateAdminUserRequest $request
     * @return array
     */
    public function update(UpdateAdminUserRequest $request)
    {
        $data = $request->only([
            'first_name', 'last_name', 'email', 'role_id', 'country_id', 'phone_code_id', 'currency_id', 'main_language',
        ]);
        $mobile = $request->get('mobile', false);
        if ($mobile) {
            $request['mobile'] = (int)$request['mobile'];
            $request['mobile'] = (string)$request['mobile'];
            $request->validate([
                'mobile' => ['required', 'numeric', Rule::unique('users', 'mobile')->where(function ($query) use ($request) {
                    return $query->whereNotIn('role_id', [2, 3])->where('id', '!=', $request->get('id'));
                })],
            ], [
                'mobile.unique' => admin('Mobile is exist'),
                'mobile.required' => admin('Mobile is required'),
                'mobile.numeric' => admin('Mobile is not correct'),
                'mobile.min' => admin('Mobile at least must be 6 digits'),
                'mobile.max' => admin('Mobile at least must be 11 digits'),
            ]);
            $data['mobile'] = (int)$request->get('mobile');
        }
        if ($request->hasFile('profile_image')) {
            $profile_image = $request->file('profile_image');
            $data['profile_image'] = uploadFileImage($profile_image, 'users/' . Role::query()->where('id', $request['role_id'])->first()->en_name);
        }
        $password = $request->get('password', false);
        if ($password) {
            $data['password'] = bcrypt($password);
        }
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        $item = User::query()->findOrFail($request->get('id'))->update($data);
        if ($item) {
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
        $data = User::query()->findOrFail($request->get('id'));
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
        $data = User::query()->findOrFail($request->get('id'));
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
        $data = User::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'active';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

}
