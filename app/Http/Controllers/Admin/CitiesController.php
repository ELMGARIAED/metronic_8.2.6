<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddCityRequest;
use App\Http\Requests\Admin\UpdateCityRequest;
use App\Models\City;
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

class CitiesController extends Controller
{
    /**
     * Show the index page.
     * @param $country_id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index($country_id)
    {
        return view('admin.pages.countries.cities.index', ['country_id' => $country_id]);
    }

    /**
     * load cities in index page
     * @param Request $request
     * @param $country_id
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request, $country_id)
    {
        $cities = City::query()->where('country_id', $country_id);
        $id = $request->get('id', false);
        if ($id) {
            $cities->where('id', $id);
        }
        $name = $request->get('name', false);
        if ($name) {
            $cities->where(function ($query) use ($name) {
                $query->where('en_name', 'like', '%' . $name . '%')
                    ->orWhere('ar_name', 'like', '%' . $name . '%');
            });
        }
        $status = $request->get('status', false);
        if ($status) {
            $cities->where('status', $status);
        }
        return DataTables::make($cities)
            ->escapeColumns([])
            ->addColumn('created_at', function ($city) {
                return Carbon::parse($city->created_at)->toDateString();
            })
            ->addColumn('name', function ($city) {
                return $city->name;
            })
            ->addColumn('country_name', function ($city) {
                return $city->country->name;
            })
            ->addColumn('actions', function ($city) {
                return null;
            })
            ->make();
    }

    /**
     * Show the create page.
     * @param $country_id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function create($country_id)
    {
        return view('admin.pages.countries.cities.add', ['country_id' => $country_id]);
    }

    /**
     * Store city function
     * @param $country_id
     * @param AddCityRequest $request
     * @return array
     */
    public function store(AddCityRequest $request, $country_id)
    {
        $data = $request->only([
             'en_name', 'ar_name'
        ]);
        $data['country_id'] = $country_id;
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        $item = City::query()->create($data);
        if ($item) {
            $return = ["result" => "ok", "message" => admin("Add Operation Successfully")];
        } else {
            $return = ["result" => "error", "message" => admin("Add Operation Failed")];
        }
        return $return;
    }

    /**
     * Show the edit page.
     * @param $country_id
     * @param $id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function edit($country_id, $id)
    {
        $data = City::query()->findOrFail($id);
        return view('admin.pages.countries.cities.edit', ['data' => $data, 'country_id' => $country_id]);
    }

    /**
     * Update Country Function
     * @param UpdateCityRequest $request
     * @param $country_id
     * @return array
     */
    public function update(UpdateCityRequest $request, $country_id)
    {
        $data = $request->only([
            'en_name', 'ar_name'
        ]);
        $data['country_id'] = $country_id;
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        City::query()->findOrFail($request->get('id'))->update($data);
        $item = City::query()->findOrFail($request->get('id'));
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
     * @param $country_id
     * @return ResponseFactory|Application|Response
     */
    public function destroy(Request $request, $country_id)
    {
        $data = City::query()->findOrFail($request->get('id'));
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
     * @param $country_id
     * @return ResponseFactory|Application|Response
     */
    public function disable(Request $request, $country_id)
    {
        $data = City::query()->findOrFail($request->get('id'));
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
     * @param $country_id
     * @return ResponseFactory|Application|Response
     */
    public function activate(Request $request, $country_id)
    {
        $data = City::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'active';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

}
