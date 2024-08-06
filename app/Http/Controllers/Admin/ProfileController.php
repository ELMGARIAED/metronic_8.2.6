<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Edit profile View
     * @param $id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function edit($id)
    {
        $data = User::query()->findOrFail($id);
        return view('admin.pages.profile.edit', ['data' => $data]);
    }

    /**
     * Edit profile function
     * @param UpdateProfileRequest $request
     * @return array
     */
    public function update(UpdateProfileRequest $request)
    {
        $data = $request->only([
            'first_name', 'last_name', 'email', 'country_id', 'phone_code_id', 'currency_id', 'main_language',
        ]);
        $mobile = $request->get('mobile', false);
        if ($mobile) {
            $request['mobile'] = (int)$request['mobile'];
            $request['mobile'] = (string)$request['mobile'];
            $request->validate([
                'mobile' => ['required', 'numeric', Rule::unique('users', 'mobile')->where(function ($query) use ($request) {
                    return $query->where('role_id','!=', 2)->where('id', '!=', $request->get('id'));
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
            $data['profile_image'] = uploadFileImage($profile_image, 'users/'.Auth::user()->role->en_name);
        }
        $password = $request->get('password', false);
        if ($password) {
            $data['password'] = bcrypt($password);
        }
        $item = User::query()->findOrFail($request->get('id'))->update($data);
        if ($item) {
            $return = ["result" => "ok", "message" => admin("Edit Operation Successfully")];
        } else {
            $return = ["result" => "error", "message" => admin("Edit Operation Failed")];
        }
        return $return;
    }

}
