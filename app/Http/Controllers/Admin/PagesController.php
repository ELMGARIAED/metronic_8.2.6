<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use Illuminate\Http\Request;

class PagesController extends BaseAdminController
{
    protected string $modelClass = Page::class;
    protected string $viewPath = 'admin.pages.settings.Pages';
    protected array $formFields = ['en_name', 'ar_name', 'en_value', 'ar_value'];
    protected array $displayNameFields = ['name'];
    protected bool $useLogs = true;
    protected ?string $updateRequestClass = UpdatePageRequest::class;
}
