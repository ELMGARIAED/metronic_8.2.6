<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\AdminContact;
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

class AdminContactsController extends Controller
{
    /**
     * Show the index page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index()
    {
        return view('admin.pages.admin_contacts.index');
    }

    /**
     * load admin contacts in index page
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request)
    {
        $admin_contacts = AdminContact::query();
        $id = $request->get('id', false);
        if ($id) {
            $admin_contacts->where('id', $id);
        }
        $email = $request->get('email', false);
        if ($email) {
            $admin_contacts->where(function ($query) use ($email) {
                $query->where('email', 'like', '%' . $email . '%');
            });
        }
        $subject = $request->get('subject', false);
        if ($subject) {
            $admin_contacts->where(function ($query) use ($subject) {
                $query->where('subject', 'like', '%' . $subject . '%');
            });
        }
        $status = $request->get('status', false);
        if ($status) {
            $admin_contacts->where('status', $status);
        }
        return DataTables::make($admin_contacts)
            ->escapeColumns([])
            ->addColumn('created_at', function ($admin_contact) {
                return Carbon::parse($admin_contact->created_at)->toDateString();
            })
            ->addColumn('actions', function ($admin_contact) {
                return null;
            })
            ->make();
    }


    /**
     * Show the details page.
     * @param $id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function show($id)
    {
        $data = AdminContact::query()->findOrFail($id);
        return view('admin.pages.admin_contacts.show', ['data' => $data]);

    }

    /**
     * Delete Item
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function destroy(Request $request)
    {
        $data = AdminContact::query()->findOrFail($request->get('id'));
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
        $data = AdminContact::query()->findOrFail($request->get('id'));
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
        $data = AdminContact::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'active';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

}
