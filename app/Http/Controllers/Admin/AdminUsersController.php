<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddAdminUserRequest;
use App\Http\Requests\Admin\UpdateAdminUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class AdminUsersController extends BaseAdminController
{
    protected string $modelClass = User::class;
    protected string $viewPath = 'admin.pages.users.admin_users';
    protected array $formFields = [
        'first_name', 'last_name', 'email', 'role_id', 'country_id',
        'phone_code_id', 'currency_id', 'main_language', 'mobile'
    ];
    protected array $fileUploads = ['profile_image' => 'users'];
    protected array $displayNameFields = ['full_name'];
    protected bool $useLogs = true;
    protected ?string $storeRequestClass = AddAdminUserRequest::class;
    protected ?string $updateRequestClass = UpdateAdminUserRequest::class;

    protected function getFilters(Request $request, $query): void
    {
        $query->where('role_id', '>', 3);

        foreach ([
                     'id', 'first_name', 'last_name', 'email', 'mobile', 'status',
                     'role_id', 'country_id'
                 ] as $field) {
            $value = $request->get($field);
            if ($value !== null && $value !== false) {
                $query->where($field, 'like', "%{$value}%");
            }
        }

        if ($start = $request->get('start_date')) {
            $query->whereDate('created_at', '>=', $start);
        }

        if ($end = $request->get('end_date')) {
            $query->whereDate('created_at', '<=', $end);
        }
    }

    protected function getExtraColumns(): array
    {
        return [
            'full_name' => fn($user) => $user->full_name,
            'full_mobile_number' => fn($user) => $user->full_mobile_number,
            'country_name' => fn($user) => optional($user->country)->name,
        ];
    }

    protected function afterStore(Request $request, $item): void
    {
        $item->is_admin = 1;
        if ($password = $request->get('password')) {
            $item->password = bcrypt($password);
        }
        $item->save();
    }

    protected function afterUpdate(Request $request, $item): void
    {
        if ($password = $request->get('password')) {
            $item->password = bcrypt($password);
            $item->save();
        }
    }
}
