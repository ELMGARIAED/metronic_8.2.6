<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddWalkthroughRequest;
use App\Http\Requests\Admin\UpdateWalkthroughRequest;
use App\Models\Walkthrough;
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

class WalkthroughsController extends Controller
{
    /**
     * Show the index page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index()
    {
        return view('admin.pages.settings.walkthroughs.index');
    }

    /**
     * load currencies in index page
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request)
    {
        $walkthroughs = Walkthrough::query();
        $id = $request->get('id', false);
        if ($id) {
            $walkthroughs->where('id',  $id );
        }
        $title = $request->get('title', false);
        if ($title) {
            $walkthroughs->where(function ($query) use ($title) {
                $query->where('en_title', 'like', '%' . $title . '%')
                    ->orWhere('ar_title', 'like', '%' . $title . '%');
                });
        }
        $status = $request->get('status', false);
        if ($status) {
            $walkthroughs->where('status',  $status );
        }
        return DataTables::make($walkthroughs)
            ->escapeColumns([])
            ->addColumn('created_at', function ($walkthrough) {
                return Carbon::parse($walkthrough->created_at)->toDateString();
            })
            ->addColumn('name', function ($walkthrough) {
                return $walkthrough->name;
            })
            ->addColumn('actions', function ($walkthrough) {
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
        return view('admin.pages.settings.walkthroughs.add');
    }

    /**
     * Store Walkthrough function
     * @param AddWalkthroughRequest $request
     * @return array
     */
    public function store(AddWalkthroughRequest $request)
    {
        $data = $request->only([
            'en_title','ar_title', 'en_description', 'ar_description',
        ]);
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $data['image'] = uploadFileImage($image, 'walkthroughs/images');
        }
        $item = Walkthrough::query()->create($data);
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
        $data = Walkthrough::query()->findOrFail($id);
        return view('admin.pages.settings.walkthroughs.edit', ['data' => $data]);

    }

    /**
     * Update Walkthrough Function
     * @param UpdateWalkthroughRequest $request
     * @return array
     */
    public function update(UpdateWalkthroughRequest $request)
    {
        $data = $request->only([
            'en_title','ar_title', 'en_description', 'ar_description',
        ]);
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $data['image'] = uploadFileImage($image, 'walkthroughs/images');
        }
        Walkthrough::query()->findOrFail($request->get('id'))->update($data);
        $item = Walkthrough::query()->findOrFail($request->get('id'));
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
        $data = Walkthrough::query()->findOrFail($request->get('id'));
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
        $data = Walkthrough::query()->findOrFail($request->get('id'));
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
        $data = Walkthrough::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'active';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

}
