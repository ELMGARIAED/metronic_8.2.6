<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Foundation\Application;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Contracts\View\Factory as FactoryContract;
use Illuminate\Contracts\Routing\ResponseFactory;

abstract class BaseAdminController extends Controller
{
    protected string $modelClass;
    protected string $viewPath;
    protected array $formFields = [];
    protected bool $useLogs = false;

    // Example: ['image' => 'categories/images', 'icon' => 'categories/icons']
    protected array $fileUploads = [];

    /**
     * List of attribute names to use for display name in logs, in priority order.
     * Example: ['name', 'title', 'description']
     */
    protected array $displayNameFields = [];

    /**
     * Fully qualified class name of FormRequest to use for store validation.
     * Example: \App\Http\Requests\Admin\AddCategoryRequest::class
     */
    protected ?string $storeRequestClass = null;

    /**
     * Fully qualified class name of FormRequest to use for update validation.
     * Example: \App\Http\Requests\Admin\UpdateCategoryRequest::class
     */
    protected ?string $updateRequestClass = null;

    public function __construct()
    {
    }

    public function index(): FactoryContract|ViewContract|Application
    {
        return view("{$this->viewPath}.index");
    }

    public function load(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = $this->modelClass::query();

        $this->getFilters($request, $query);

        $dataTable = DataTables::make($query)
            ->escapeColumns([])
            ->addColumn('created_at', fn($item) => Carbon::parse($item->created_at)->toDateTimeString())
            ->addColumn('actions', fn($item) => null);

        foreach ($this->getExtraColumns() as $key => $callback) {
            $dataTable->addColumn($key, $callback);
        }

        return $dataTable->make();
    }

    public function create(): FactoryContract|ViewContract|Application
    {
        return view("{$this->viewPath}.add");
    }

    public function store(Request $request): array
    {
        // If a custom FormRequest class is specified for store, instantiate and validate it
        if ($this->storeRequestClass) {
            /** @var FormRequest $validatedRequest */
            $validatedRequest = app($this->storeRequestClass);
            $validatedRequest->setContainer(app())->setRedirector(app('redirect'));
            $validatedRequest->validateResolved();

            $request = $validatedRequest; // Replace with validated request
        }

        $data = $request->only($this->formFields);
        $this->handleFileUploads($request, $data);
        $data['status'] = $request->input('status') === 'on' ? 'active' : 'inactive';
        $this->beforeStore($request, $data);
        $item = $this->modelClass::create($data);

        if ($item) {
            $this->afterStore($request, $item);

            if ($this->useLogs) {
                $item->display_name = $this->getDisplayName($item);

                if (method_exists($this, 'injectLogDetails')) {
                    foreach ($this->injectLogDetails($item) as $key => $value) {
                        $item->{$key} = $value;
                    }
                }

                addLog(auth()->id(), null, $item, 'add', $this->modelClass, $item->id);
            }

            return ["result" => "ok", "message" => admin("Add Operation Successfully")];
        }

        return ["result" => "error", "message" => admin("Add Operation Failed")];
    }

    public function edit($id): FactoryContract|ViewContract|Application
    {
        $data = $this->modelClass::findOrFail($id);
        return view("{$this->viewPath}.edit", ['data' => $data]);
    }

    public function update(Request $request): array
    {
        // If a custom FormRequest class is specified for update, instantiate and validate it
        if ($this->updateRequestClass) {
            /** @var FormRequest $validatedRequest */
            $validatedRequest = app($this->updateRequestClass);
            $validatedRequest->setContainer(app())->setRedirector(app('redirect'));
            $validatedRequest->validateResolved();

            $request = $validatedRequest; // Replace with validated request
        }

        $id = $request->input('id');
        $data = $request->only($this->formFields);
        $this->handleFileUploads($request, $data);
        $data['status'] = $request->input('status') === 'on' ? 'active' : 'inactive';
        $this->beforeUpdate($request, $data);
        $itemBefore = $this->modelClass::findOrFail($id);
        $itemBefore->display_name = $this->getDisplayName($itemBefore);
        if (method_exists($this, 'injectLogDetails')) {
            foreach ($this->injectLogDetails($itemBefore) as $key => $value) {
                $itemBefore->{$key} = $value;
            }
        }
        $this->modelClass::findOrFail($id)->update($data);
        $item = $this->modelClass::findOrFail($id);

        if ($item) {
            $this->afterUpdate($request, $item);

            if ($this->useLogs) {
                $item->display_name = $this->getDisplayName($item);

                if (method_exists($this, 'injectLogDetails')) {
                    foreach ($this->injectLogDetails($item) as $key => $value) {
                        $item->{$key} = $value;
                    }
                }

                addLog(auth()->id(), $itemBefore, $item, 'edit', $this->modelClass, $item->id);
            }

            return ["result" => "ok", "message" => admin("Edit Operation Successfully")];
        }

        return ["result" => "error", "message" => admin("Edit Operation Failed")];
    }

    public function destroy(Request $request): Response|Application|ResponseFactory
    {
        $id = $request->input('id');
        $item = $this->modelClass::findOrFail($id);
        $item->display_name = $this->getDisplayName($item);

        if ($this->useLogs) {
            if (method_exists($this, 'injectLogDetails')) {
                foreach ($this->injectLogDetails($item) as $key => $value) {
                    $item->{$key} = $value;
                }
            }

            addLog(auth()->id(), $item, null, 'delete', $this->modelClass, $id);
        }

        return $item->delete()
            ? response(["msg" => "success"], 200)
            : response(["msg" => "error"], 400);
    }

    public function disable(Request $request): Response|Application|ResponseFactory
    {
        return $this->changeStatus($request, 'inactive', 'disable');
    }

    public function activate(Request $request): Response|Application|ResponseFactory
    {
        return $this->changeStatus($request, 'active', 'activate');
    }

    protected function changeStatus(Request $request, string $status, string $action): Response|Application|ResponseFactory
    {
        $id = $request->input('id');
        $item = $this->modelClass::findOrFail($id);
        $itemBefore = clone $item;
        $itemBefore->display_name = $this->getDisplayName($itemBefore);
        if (method_exists($this, 'injectLogDetails')) {
            foreach ($this->injectLogDetails($itemBefore) as $key => $value) {
                $itemBefore->{$key} = $value;
            }
        }
        $item->status = $status;
        $saved = $item->save();

        if ($saved && $this->useLogs) {
            $item->refresh();
            $item->display_name = $this->getDisplayName($item);
            if (method_exists($this, 'injectLogDetails')) {
                foreach ($this->injectLogDetails($item) as $key => $value) {
                    $item->{$key} = $value;
                }
            }

            addLog(auth()->id(), $itemBefore, $item, $action, $this->modelClass, $item->id);
        }

        return $saved
            ? response(["msg" => "success"], 200)
            : response(["msg" => "error"], 400);
    }

    protected function handleFileUploads(Request $request, array &$data): void
    {
        foreach ($this->fileUploads as $field => $path) {
            if ($request->hasFile($field)) {
                $data[$field] = uploadFileImage($request->file($field), $path);
            }
        }
    }
    protected function beforeStore(Request $request, array &$data): void {}
    protected function beforeUpdate(Request $request, array &$data): void {}
    protected function afterStore(Request $request, $item): void {}
    protected function afterUpdate(Request $request, $item): void {}
    protected function getFilters(Request $request, $query): void {}
    protected function getExtraColumns(): array { return []; }

    protected function getDisplayName($item): string
    {
        foreach ($this->displayNameFields as $field) {
            if (isset($item->{$field}) && !empty($item->{$field})) {
                return (string)$item->{$field};
            }
        }
        return '';
    }
}
