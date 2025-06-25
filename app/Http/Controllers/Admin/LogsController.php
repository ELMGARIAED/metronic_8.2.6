<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Log;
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

class LogsController extends Controller
{
    /**
     * Show the index page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index()
    {
        return view('admin.pages.logs.index');
    }

    /**
     * load in index page
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request)
    {
        $logs = Log::query()->whereNotIn('type', ['try_login', 'login']);
        $id = $request->get('id', false);
        if ($id) {
            $logs->where('id', $id);
        }
        $user_id = $request->get('user_id', false);
        if ($user_id) {
            $logs->where('user_id', $user_id);
        }
        $country_id = $request->get('country_id', false);
        if ($country_id) {
            $logs->where('country_id', $country_id);
        }
        $type = $request->get('type', false);
        if ($type) {
            $logs->where('type', $type);
        }
        $model_type = $request->get('model_type', false);
        if ($model_type) {
            $logs->where('model_type', $model_type);
        }
        $title = $request->get('title', false);
        if ($title) {
            // for elasticsearch
            // $idsArr = Log::query()->search($title)->keys()->toArray();
            // $logs = $logs->whereIn('id', $idsArr);
            $logs = $logs->where(function ($query) use ($title) {
                return $query->whereRaw('CONVERT(data_before USING utf8mb4) like (?)', ["%" . '\"display_name\":' . "%" . $title . "%"])->orWhereRaw('CONVERT(data_current USING utf8mb4) like (?)', ["%" . '\"display_name\":' . "%" . $title . "%"]);
            });
        }
        $start_date = $request->get('start_date', false);
        if ($start_date) {
            $logs->whereDate('created_at', '>=', $start_date);
        }
        $end_date = $request->get('end_date', false);
        if ($end_date) {
            $logs->whereDate('created_at', '<=', $end_date);
        }
        return DataTables::make($logs)
            ->escapeColumns([])
            ->addColumn('created_at', function ($log) {
                return Carbon::parse($log->created_at)->toDateString();
            })
            ->addColumn('country_name', function ($log) {
                return $log->country->name ?? '-';
            })
            ->addColumn('profile_image', function ($log) {
                return $log->user->profile_image;
            })
            ->addColumn('title', function ($log) {
                return json_decode($log->data_current)->display_name ?? (json_decode($log->data_before)->display_name ?? '-');
            })
            ->addColumn('email', function ($log) {
                return $log->user->email;
            })
            ->addColumn('full_name', function ($log) {
                return $log->user->full_name;
            })
            ->addColumn('full_mobile_number', function ($log) {
                return $log->user->full_mobile_number;
            })
            ->addColumn('actions', function ($question) {
                return null;
            })
            ->make();
    }

    /**
     * Show the index page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function logins()
    {
        return view('admin.pages.logs.logins');
    }

    /**
     * load logins in index page
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function load_logins(Request $request)
    {
        $logs = Log::query()->whereIn('type', ['try_login', 'login']);
        $id = $request->get('id', false);
        if ($id) {
            $logs->where('id', $id);
        }
        $user_id = $request->get('user_id', false);
        if ($user_id) {
            $logs->where('user_id', $user_id);
        }
        $country_id = $request->get('country_id', false);
        if ($country_id) {
            $logs->where('country_id', $country_id);
        }
        $type = $request->get('type', false);
        if ($type) {
            $logs->where('type', $type);
        }
        $title = $request->get('title', false);
        if ($title) {
            $logs->where(function ($query) use ($title) {
                return $query->whereRaw('CONVERT(data_before USING utf8mb4) like (?)', ["%" . '\"display_name\":' . "%" . $title . "%"])
                    ->orWhereRaw('CONVERT(data_current USING utf8mb4) like (?)', ["%" . '\"display_name\":' . "%" . $title . "%"]);
            });
        }
        $start_date = $request->get('start_date', false);
        if ($start_date) {
            $logs->whereDate('created_at', '>=', $start_date);
        }
        $end_date = $request->get('end_date', false);
        if ($end_date) {
            $logs->whereDate('created_at', '<=', $end_date);
        }
        return DataTables::make($logs)
            ->escapeColumns([])
            ->addColumn('created_at', function ($log) {
                return Carbon::parse($log->created_at)->toDateString();
            })
            ->addColumn('country_name', function ($log) {
                return $log->country->name ?? '-';
            })
            ->addColumn('profile_image', function ($log) {
                return $log->user->profile_image;
            })
            ->addColumn('title', function ($log) {
                return json_decode($log->data_current)->display_name ?? (json_decode($log->data_before)->display_name ?? '-');
            })
            ->addColumn('email', function ($log) {
                return $log->user->email;
            })
            ->addColumn('full_name', function ($log) {
                return $log->user->full_name;
            })
            ->addColumn('full_mobile_number', function ($log) {
                return $log->user->full_mobile_number;
            })
            ->addColumn('actions', function ($question) {
                return null;
            })
            ->make();
    }

    /**
     * Show the details page.
     * @param $id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function view($id)
    {
        $data = Log::query()->findOrFail($id);
        return view('admin.pages.logs.show', ['data' => $data]);

    }

    /**
     * Delete Item
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function destroy(Request $request)
    {
        $data = Log::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        if ($data->delete()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }
}
