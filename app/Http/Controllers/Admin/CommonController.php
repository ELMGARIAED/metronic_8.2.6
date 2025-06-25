<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{
    Continent,
    Country,
    CountryPhoneCode,
    Currency,
    Log,
    Role,
    User
};
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class CommonController extends Controller
{
    /**
     * Generic method to handle searchable paginated data
     */
    private function loadPaginatedData(Builder $query, Request $request, array $searchFields): JsonResponse
    {
        $search = strtolower($request->get('search', ''));
        if ($search) {
            $query->where(function ($q) use ($search, $searchFields) {
                foreach ($searchFields as $field) {
                    $q->orWhereRaw("LOWER({$field}) LIKE ?", ["%{$search}%"]);
                }
            });
        }
        $data = $query->paginate(25);
        return response()->json(['items' => $data->items(), 'pagination' => (bool)$data->nextPageUrl(),]);
    }

    public function loadCurrencies(Request $request): JsonResponse
    {
        return $this->loadPaginatedData(
            Currency::query()->where('status', 'active'),
            $request,
            ['en_name', 'ar_name', 'iso', 'id']
        );
    }

    public function loadContinents(Request $request): JsonResponse
    {
        return $this->loadPaginatedData(
            Continent::query()->where('status', 'active'),
            $request,
            ['en_name', 'ar_name', 'id']
        );
    }

    public function loadCountries(Request $request): JsonResponse
    {
        return $this->loadPaginatedData(
            Country::query()->where('status', 'active'),
            $request,
            ['en_name', 'ar_name', 'native_name', 'id']
        );
    }

    public function loadCountriesAll(Request $request): JsonResponse
    {
        return $this->loadPaginatedData(
            Country::query(),
            $request,
            ['en_name', 'ar_name', 'native_name', 'id']
        );
    }

    public function loadPhoneCodes(Request $request): JsonResponse
    {
        $query = CountryPhoneCode::query()->where('status', 'active');
        if ($countryId = $request->get('country_id')) {
            $query->where('country_id', $countryId);
        }
        return $this->loadPaginatedData(
            $query,
            $request,
            ['code', 'id']
        );
    }

    public function loadPhoneCodesAll(Request $request): JsonResponse
    {
        return $this->loadPaginatedData(
            CountryPhoneCode::query()->where('status', 'active'),
            $request,
            ['code', 'id']
        );
    }

    public function loadAdminRoles(Request $request): JsonResponse
    {
        return $this->loadPaginatedData(
            Role::query()->where('id', '>', 3)->where('status', 'active'),
            $request,
            ['en_name', 'ar_name', 'id']
        );
    }

    public function loadAdminsWithEditors(Request $request): JsonResponse
    {
        $query = User::query()->where('role_id', '>', 3)->where('status', 'active')->orderByDesc('id');
        return $this->loadPaginatedData(
            $query,
            $request,
            ['first_name', 'last_name', 'email', 'mobile', 'id']
        );
    }

    public function loadModelTypes(Request $request): JsonResponse
    {
        $query = Log::query()->groupBy('model_type');
        return $this->loadPaginatedData(
            $query,
            $request,
            ['model_type']
        );
    }
}
