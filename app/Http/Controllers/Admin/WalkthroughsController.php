<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddWalkthroughRequest;
use App\Http\Requests\Admin\UpdateWalkthroughRequest;
use App\Models\Walkthrough;
use Illuminate\Http\Request;

class WalkthroughsController extends BaseAdminController
{
    protected string $modelClass = Walkthrough::class;
    protected string $viewPath = 'admin.pages.settings.walkthroughs';
    protected array $formFields = [
        'en_title', 'ar_title', 'en_description', 'ar_description'
    ];
    protected array $fileUploads = ['image' => 'walkthroughs/images'];
    protected array $displayNameFields = ['title'];
    protected ?string $storeRequestClass = AddWalkthroughRequest::class;
    protected ?string $updateRequestClass = UpdateWalkthroughRequest::class;
    protected bool $useLogs = true;

    /**
     * Customize datatable filters.
     */
    protected function getFilters(Request $request, $query): void
    {
        if ($id = $request->get('id')) {
            $query->where('id', $id);
        }

        if ($title = $request->get('title')) {
            $query->where(function ($q) use ($title) {
                $q->where('en_title', 'like', "%{$title}%")
                    ->orWhere('ar_title', 'like', "%{$title}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
    }
}
