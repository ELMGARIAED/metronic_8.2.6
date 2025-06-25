<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddPermissionRequest;
use App\Http\Requests\Admin\UpdatePermissionRequest;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionsController extends BaseAdminController
{
    protected string $modelClass = Permission::class;
    protected string $viewPath = 'admin.pages.users.permissions';
    protected array $formFields = ['tag', 'key', 'en_name', 'ar_name'];
    protected bool $useLogs = true;
    protected array $displayNameFields = ['name'];
    protected ?string $storeRequestClass = AddPermissionRequest::class;
    protected ?string $updateRequestClass = UpdatePermissionRequest::class;

    /**
     * Apply filters to the query in the datatable.
     */
    protected function getFilters(Request $request, $query): void
    {
        if ($id = $request->get('id')) {
            $query->where('id', $id);
        }

        if ($tag = $request->get('tag')) {
            $query->where('tag', 'like', "%{$tag}%");
        }

        if ($key = $request->get('key')) {
            $query->where('key', 'like', "%{$key}%");
        }

        if ($name = $request->get('name')) {
            $query->where(function ($q) use ($name) {
                $q->where('en_name', 'like', "%{$name}%")
                    ->orWhere('ar_name', 'like', "%{$name}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
    }

    /**
     * Add extra computed columns for the datatable.
     */
    protected function getExtraColumns(): array
    {
        return [
            'name' => fn($item) => $item->name,
        ];
    }
}
