<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddFaqRequest;
use App\Http\Requests\Admin\UpdateFaqRequest;
use App\Models\Faq;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

class FaqsController extends BaseAdminController
{
    protected string $modelClass = Faq::class;
    protected string $viewPath = 'admin.pages.settings.faqs';
    protected array $formFields = ['ar_name', 'en_name', 'ar_value', 'en_value', 'status'];
    protected bool $useLogs = false;
    protected array $displayNameFields = ['name'];
    protected ?string $storeRequestClass = AddFaqRequest::class;
    protected ?string $updateRequestClass = UpdateFaqRequest::class;
    protected function getExtraColumns(): array
    {
        return [
            'name' => fn($item) => $item->name,
            'created_at' => fn($item) => $item->created_at ? $item->created_at->toDateString() : '',
        ];
    }

    protected function getFilters(Request $request, $query): void
    {
        if ($id = $request->get('id')) {
            $query->where('id', $id);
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
}
