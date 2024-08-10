<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddCurrencyRequest;
use App\Http\Requests\Admin\UpdateCurrencyRequest;
use App\Models\Currency;
use App\Models\CurrencyRate;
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

class CurrenciesController extends Controller
{
    /**
     * Show the index page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index()
    {
        return view('admin.pages.settings.currencies.index');
    }

    /**
     * load currencies in index page
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request)
    {
        $currencies = Currency::query();
        $id = $request->get('id', false);
        if ($id) {
            $currencies->where('id',  $id );
        }
        $name = $request->get('name', false);
        if ($name) {
            $currencies->where(function ($query) use ($name) {
                $query->where('en_name', 'like', '%' . $name . '%')
                    ->orWhere('ar_name', 'like', '%' . $name . '%');
                });
        }
        $iso = $request->get('iso', false);
        if ($iso) {
            $currencies = $currencies->where('iso', 'like', '%' . $iso . '%');
        }
        $status = $request->get('status', false);
        if ($status) {
            $currencies->where('status',  $status );
        }
        return DataTables::make($currencies)
            ->escapeColumns([])
            ->addColumn('created_at', function ($currency) {
                return Carbon::parse($currency->created_at)->toDateString();
            })
            ->addColumn('name', function ($currency) {
                return $currency->name;
            })
            ->addColumn('change_factor', function ($currency) {
                return $currency->rate->change_factor;
            })
            ->addColumn('actions', function ($currency) {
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
        return view('admin.pages.settings.currencies.add');
    }

    /**
     * Store currency function
     * @param AddCurrencyRequest $request
     * @return array
     */
    public function store(AddCurrencyRequest $request)
    {
        $data = $request->only([
            'en_name', 'ar_name', 'iso',
        ]);
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        $item = Currency::query()->create($data);
        if ($item) {
            $newData['currency_id'] = $item->id;
            $newData['change_factor'] = $request->get('change_factor');
            CurrencyRate::query()->create($newData);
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
        $data = Currency::query()->findOrFail($id);
        return view('admin.pages.settings.currencies.edit', ['data' => $data]);

    }

    /**
     * Update Currency Function
     * @param UpdateCurrencyRequest $request
     * @return array
     */
    public function update(UpdateCurrencyRequest $request)
    {
        $data = $request->only([
            'en_name', 'ar_name', 'iso',
        ]);
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        Currency::query()->findOrFail($request->get('id'))->update($data);
        $item = Currency::query()->findOrFail($request->get('id'));
        if ($item) {
            CurrencyRate::query()->where('currency_id', $item->id)->update([
                'change_factor' => $request->get('change_factor'),
            ]);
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
        $data = Currency::query()->findOrFail($request->get('id'));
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
        $data = Currency::query()->findOrFail($request->get('id'));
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
        $data = Currency::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'active';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

}
