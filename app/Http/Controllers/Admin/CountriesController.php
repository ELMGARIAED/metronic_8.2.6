<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddCountryRequest;
use App\Http\Requests\Admin\UpdateCountryRequest;
use App\Models\Country;
use App\Models\CountryPhoneCode;
use Illuminate\Http\Request;

class CountriesController extends BaseAdminController
{
    protected string $modelClass = Country::class;
    protected string $viewPath = 'admin.pages.countries';
    protected array $formFields = [
        'continent_id', 'en_name', 'ar_name', 'native_name', 'iso_code'
    ];
    protected bool $useLogs = false;
    protected array $fileUploads = [
        'flag_image' => 'countries/flags'
    ];
    protected array $displayNameFields = ['name'];
    protected ?string $storeRequestClass = AddCountryRequest::class;
    protected ?string $updateRequestClass = UpdateCountryRequest::class;

    /**
     * Custom filters for DataTables.
     */
    protected function getFilters(Request $request, $query): void
    {
        if ($id = $request->get('id')) {
            $query->where('id', $id);
        }

        if ($name = $request->get('name')) {
            $query->where(function ($q) use ($name) {
                $q->where('en_name', 'like', "%{$name}%")
                    ->orWhere('ar_name', 'like', "%{$name}%")
                    ->orWhere('native_name', 'like', "%{$name}%");
            });
        }

        if ($code = $request->get('code')) {
            $query->where('iso_code', $code);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
    }

    /**
     * Extra column to be added to DataTables response.
     */
    protected function getExtraColumns(): array
    {
        return [
            'name' => fn($country) => $country->name,
        ];
    }

    /**
     * Handle phone code logic after storing.
     */
    protected function afterStore(Request $request, $item): void
    {
        if ($request->has('codes')) {
            foreach ($request->input('codes') as $code) {
                if (!empty($code['code'])) {
                    CountryPhoneCode::create([
                        'country_id' => $item->id,
                        'code' => $code['code'],
                    ]);
                }
            }
        }
    }

    /**
     * Handle phone code logic after updating.
     */
    protected function afterUpdate(Request $request, $item): void
    {
        if ($request->has('codes')) {
            foreach ($request->input('codes') as $code) {
                if (!empty($code['code'])) {
                    CountryPhoneCode::create([
                        'country_id' => $item->id,
                        'code' => $code['code'],
                    ]);
                }
            }
        }

        if ($request->has('oldCode')) {
            foreach ($request->input('oldCode') as $oldCode) {
                if (!empty($oldCode['code'])) {
                    CountryPhoneCode::where('id', $oldCode['id'])->update([
                        'code' => $oldCode['code']
                    ]);
                }
            }
        }
    }

    /**
     * Inject additional details for logging.
     */
    protected function injectLogDetails($item): array
    {
        $codes = [];
        if (!$item->relationLoaded('phone_codes')) {
            $item->load('phone_codes');
        }
        foreach ($item->phone_codes as $code) {
            $codes[] = $code->code;
        }
        return [
            'display_phone_codes' => $codes,
        ];
    }

    /**
     * Delete specific phone code.
     */
    public function destroyPhoneCode(Request $request)
    {
        $data = CountryPhoneCode::query()->findOrFail($request->get('id'));
        $item = Country::query()->findOrFail($data->country_id);
        if ($data->delete()) {
            return response([
                'msg' => 'success',
                'data' => $item->phone_codes
            ], 200);
        }
        return response(['msg' => 'error'], 400);
    }
}
