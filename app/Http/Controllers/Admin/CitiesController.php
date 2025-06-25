<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddCityRequest;
use App\Http\Requests\Admin\UpdateCityRequest;
use App\Models\City;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

class CitiesController extends BaseAdminController
{
    protected string $modelClass = City::class;
    protected string $viewPath = 'admin.pages.countries.cities';
    protected array $formFields = ['en_name', 'ar_name', 'country_id'];
    protected bool $useLogs = false;
    protected array $displayNameFields = ['name'];
    protected ?string $storeRequestClass = AddCityRequest::class;
    protected ?string $updateRequestClass = UpdateCityRequest::class;

    public function index(): View|Factory|Application
    {
        $country_id = request()->route('country_id');
        return view("{$this->viewPath}.index", compact('country_id'));
    }

    public function create(): View|Factory|Application
    {
        $country_id = request()->route('country_id');
        return view("{$this->viewPath}.add", compact('country_id'));
    }

    public function edit($id): Factory|View|Application
    {
        $data = $this->modelClass::findOrFail($id);
        $country_id = request()->route('country_id');
        return view("{$this->viewPath}.edit", compact('data', 'country_id'));
    }
    public function store(Request $request): array
    {
        $country_id = $request->route('country_id');
        $request->merge(['country_id' => $country_id]);
        return parent::store($request);
    }

    public function update(Request $request): array
    {
        $country_id = $request->route('country_id');
        $request->merge(['country_id' => $country_id]);
        return parent::update($request);
    }

    protected function getFilters(Request $request, $query): void
    {
        $country_id = $request->route('country_id');
        $query->where('country_id', $country_id);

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

    protected function getExtraColumns(): array
    {
        return [
            'name' => fn($city) => $city->name,
            'country_name' => fn($city) => optional($city->country)->name,
        ];
    }
}
