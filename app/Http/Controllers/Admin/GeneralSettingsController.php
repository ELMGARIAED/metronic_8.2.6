<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateGeneralSettingRequest;
use App\Models\GeneralSetting;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

class GeneralSettingsController extends BaseAdminController
{
    protected string $modelClass = GeneralSetting::class;
    protected string $viewPath = 'admin.pages.settings.general';
    protected array $formFields = [
        'ar_name', 'en_name', 'ar_description', 'en_description', 'ar_company_name', 'en_company_name',
        'ar_address', 'en_address', 'mobile', 'email', 'fax', 'telephone', 'whatsapp', 'viber', 'snapchat',
        'facebook', 'twitter', 'instagram', 'google', 'linkedin', 'application_commission', 'app_logo', 'status',
    ];
    protected array $fileUploads = ['app_logo' => 'setting/app'];
    protected array $displayNameFields = ['name'];
    protected bool $useLogs = true;
    protected ?string $updateRequestClass = UpdateGeneralSettingRequest::class;

    public function edit($id =1): Application|View|Factory
    {
        $data = $this->modelClass::findOrFail($id);
        return view("{$this->viewPath}.edit", compact('data'));
    }
}
