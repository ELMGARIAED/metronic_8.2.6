<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddMemberRequest;
use App\Http\Requests\Admin\UpdateMemberRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends BaseAdminController
{
    protected string $modelClass = User::class;
    protected string $viewPath = 'admin.pages.users.members';
    protected array $formFields = [
        'first_name', 'last_name', 'email', 'country_id', 'phone_code_id',
        'currency_id', 'main_language', 'mobile'
    ];
    protected string $roleName;
    protected array $fileUploads = [];
    protected array $displayNameFields = ['full_name'];
    protected ?string $storeRequestClass = AddMemberRequest::class;
    protected ?string $updateRequestClass = UpdateMemberRequest::class;
    protected bool $useLogs = true;

    public function __construct()
    {
        parent::__construct();
        $this->roleName = Role::query()->where('id', 2)->value('en_name') ?? 'member';
        $this->fileUploads = ['profile_image' => "users/{$this->roleName}"];
    }


    /**
     * Add custom filters for the datatable.
     */
    protected function getFilters(Request $request, $query): void
    {
        $query->where('role_id', 2);

        if ($id = $request->get('id')) {
            $query->where('id', $id);
        }

        foreach (['first_name', 'last_name', 'email', 'mobile'] as $field) {
            if ($value = $request->get($field)) {
                $query->where($field, 'like', "%{$value}%");
            }
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($countryId = $request->get('country_id')) {
            $query->where('country_id', $countryId);
        }

        if ($startDate = $request->get('start_date')) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate = $request->get('end_date')) {
            $query->whereDate('created_at', '<=', $endDate);
        }
    }

    /**
     * Add computed columns for DataTables.
     */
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
        $item->is_admin = 0;
        $item->role_id = 2;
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
