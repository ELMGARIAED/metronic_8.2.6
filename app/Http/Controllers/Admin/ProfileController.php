<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends BaseAdminController
{
    protected string $modelClass = User::class;
    protected string $viewPath = 'admin.pages.profile';
    protected array $formFields = [
        'first_name', 'last_name', 'email', 'country_id', 'phone_code_id',
        'currency_id', 'main_language', 'mobile'
    ];
    protected string $roleName;
    protected array $fileUploads = [];
    protected array $displayNameFields = ['full_name'];
    protected ?string $updateRequestClass = UpdateProfileRequest::class;
    protected bool $useLogs = true;


    public function __construct()
    {
        parent::__construct();
        $this->roleName = Auth::user()->role->en_name;
        $this->fileUploads = ['profile_image' => "users/{$this->roleName}"];
    }
    protected function afterUpdate(Request $request, $item): void
    {
        if ($password = $request->get('password')) {
            $item->password = bcrypt($password);
        }
        $item->status = 'active';
        $item->save();
    }
}
