<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddCurrencyRequest;
use App\Http\Requests\Admin\UpdateCurrencyRequest;
use App\Models\Currency;
use App\Models\CurrencyRate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Yajra\DataTables\Exceptions\Exception;

class CurrenciesController extends BaseAdminController
{
    protected string $modelClass = Currency::class;
    protected string $viewPath = 'admin.pages.settings.currencies';
    protected array $formFields = ['en_name', 'ar_name', 'iso', 'status'];
    protected bool $useLogs = true;
    protected array $displayNameFields = ['name'];
    protected ?string $storeRequestClass = AddCurrencyRequest::class;
    protected ?string $updateRequestClass = UpdateCurrencyRequest::class;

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
        if ($iso = $request->get('iso')) {
            $query->where('iso', 'like', "%{$iso}%");
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
    }

    protected function getExtraColumns(): array
    {
        return [
            'created_at' => fn($item) => Carbon::parse($item->created_at)->toDateString(),
            'name' => fn($item) => $item->name,
            'change_factor' => fn($item) => optional($item->rate)->change_factor,
        ];
    }

    protected function afterStore(Request $request, $item): void
    {
        CurrencyRate::query()->create([
            'currency_id' => $item->id,
            'change_factor' => $request->get('change_factor'),
        ]);
    }

    protected function afterUpdate(Request $request, $item): void
    {
        CurrencyRate::query()->updateOrCreate(
            ['currency_id' => $item->id],
            ['change_factor' => $request->get('change_factor')]
        );
    }

    protected function injectLogDetails($item): array
    {
        return [
            'change_factor' => optional($item->rate)->change_factor,
        ];
    }
}
