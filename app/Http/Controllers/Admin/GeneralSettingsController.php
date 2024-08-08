<?php

namespace App\Http\Controllers\Admin;

use App\Models\GeneralSetting;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class GeneralSettingsController extends Controller
{

    /**
     * Show the form for editing the specified resource.
     *
     * @return Factory|View
     */
    public function edit()
    {
        $data = GeneralSetting::query()->findOrFail(1);
        return view('admin.pages.settings.general.edit', ['data' => $data]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @return array
     */
    public function update(Request $request)
    {
        $request->validate([
            'app_logo' => photo_role(),
        ],[
            'app_logo.image'=>admin('Image is not correct'),
            'app_logo.max'=>admin('Image is too big'),
        ]);
        $data = $request->all();
        if($request->hasFile('app_logo')){
            $app_logo = $request->file('app_logo');
            $data['app_logo'] = uploadFileImage($app_logo, 'setting/app');
        }
        GeneralSetting::query()->findOrFail($request->get('id'))->update($data);
        return ["result" => "ok", "message" => admin("Edit Operation Successfully")];
    }
}
