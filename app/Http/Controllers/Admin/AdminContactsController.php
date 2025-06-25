<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdminContact;
use Illuminate\Http\Request;

class AdminContactsController extends BaseAdminController
{
    protected string $modelClass = AdminContact::class;
    protected string $viewPath = 'admin.pages.admin_contacts';
    protected array $displayNameFields = ['email', 'subject'];
    protected bool $useLogs = false;

    // No form fields or request validation needed (no create/update)

    protected function getExtraColumns(): array
    {
        return [
            'created_at' => fn($item) => $item->created_at?->toDateString(),
        ];
    }

    protected function getFilters(Request $request, $query): void
    {
        if ($id = $request->get('id')) {
            $query->where('id', $id);
        }

        if ($email = $request->get('email')) {
            $query->where('email', 'like', "%{$email}%");
        }

        if ($subject = $request->get('subject')) {
            $query->where('subject', 'like', "%{$subject}%");
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
    }

    public function show($id)
    {
        $data = $this->modelClass::findOrFail($id);
        return view("{$this->viewPath}.show", compact('data'));
    }
}
