<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddCountryRequest;
use App\Http\Requests\Admin\UpdateCountryRequest;
use App\Models\Country;
use App\Models\CountryPhoneCode;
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

class CountriesController extends Controller
{
    /**
     * Show the index page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index()
    {
        return view('admin.pages.countries.index');
    }

    /**
     * load countries in index page
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request)
    {
        $countries = Country::query();
        $id = $request->get('id', false);
        if ($id) {
            $countries->where('id', $id);
        }
        $name = $request->get('name', false);
        if ($name) {
            $countries->where(function ($query) use ($name) {
                $query->where('en_name', 'like', '%' . $name . '%')
                    ->orWhere('ar_name', 'like', '%' . $name . '%')
                    ->orWhere('native_name', 'like', '%' . $name . '%');
            });
        }
        $code = $request->get('code', false);
        if ($code) {
            $countries->where('iso_code', $code);
        }
        $status = $request->get('status', false);
        if ($status) {
            $countries->where('status', $status);
        }
        return DataTables::make($countries)
            ->escapeColumns([])
            ->addColumn('created_at', function ($country) {
                return Carbon::parse($country->created_at)->toDateString();
            })
            ->addColumn('name', function ($country) {
                return $country->name;
            })
            ->addColumn('actions', function ($country) {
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
        return view('admin.pages.countries.add');
    }

    /**
     * Store Country function
     * @param AddCountryRequest $request
     * @return array
     */
    public function store(AddCountryRequest $request)
    {
        $data = $request->only([
            'continent_id', 'en_name', 'ar_name', 'native_name', 'iso_code',
        ]);
        $data['id'] = 1 + Country::query()->orderBy('id', 'desc')->first()->id;
        if ($request->hasFile('flag_image')) {
            $flag_image = $request->file('flag_image');
            $data['flag_image'] = uploadFileImage($flag_image, 'countries/flags');
        }
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        $item = Country::query()->create($data);
        if ($item) {
            $codes = $request->get('codes', false);
            if ($codes) {
                foreach ($codes as $code) {
                    if ($code['code'] != null) {
                        $newData['country_id'] = $item->id;
                        $newData['code'] = $code['code'];
                        CountryPhoneCode::query()->create($newData);
                    }
                }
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
        $data = Country::query()->findOrFail($id);
        return view('admin.pages.countries.edit', ['data' => $data]);

    }

    /**
     * Update Country Function
     * @param UpdateCountryRequest $request
     * @return array
     */
    public function update(UpdateCountryRequest $request)
    {
        $data = $request->only([
            'continent_id', 'en_name', 'ar_name', 'native_name', 'iso_code',
        ]);
        if ($request->hasFile('flag_image')) {
            $flag_image = $request->file('flag_image');
            $data['flag_image'] = uploadFileImage($flag_image, 'countries/flags');
        }
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        Country::query()->findOrFail($request->get('id'))->update($data);
        $item = Country::query()->findOrFail($request->get('id'));
        if ($item) {
            $codes = $request->get('codes', false);
            if ($codes) {
                foreach ($codes as $code) {
                    if ($code['code'] != null) {
                        $newData['country_id'] = $request->get('id');
                        $newData['code'] = $code['code'];
                        CountryPhoneCode::query()->create($newData);
                    }
                }
            }
            $oldCodes = $request->get('oldCode', false);
            if ($oldCodes && sizeof($oldCodes) > 0) {
                foreach ($oldCodes as $oldCode) {
                    if ($oldCode['code'] != null) {
                        CountryPhoneCode::query()->where('id', $oldCode['id'])->update(['code' => $oldCode['code']]);
                    }
                }
            }
            $return = ["result" => "ok", "message" => admin("Edit Operation Successfully")];
        } else {
            $return = ["result" => "error", "message" => admin("Edit Operation Failed")];
        }
        return $return;

    }

    /**
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function destroyPhoneCode(Request $request)
    {
        $data = CountryPhoneCode::query()->findOrFail($request->get('id'));
        $item = Country::query()->findOrFail($data->country_id);
        if (!$data) return response(["msg" => "not found"], 404);
        if ($data->delete()) {
            return response(["msg" => "success", 'data' => $item->phone_codes], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

    /**
     * Delete Item
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function destroy(Request $request)
    {
        $data = Country::query()->findOrFail($request->get('id'));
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
        $data = Country::query()->findOrFail($request->get('id'));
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
        $data = Country::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'active';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

}
