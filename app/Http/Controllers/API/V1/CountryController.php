<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\CityResource;
use App\Http\Resources\API\V1\CountryPhoneCodeResource;
use App\Http\Resources\API\V1\CountryResource;
use App\Models\City;
use App\Models\Country;
use App\Models\CountryPhoneCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Return all active countries.
     *
     * @return JsonResponse
     */
    public function countries(): JsonResponse
    {
        $countries = Country::query()->where('status', 'active')->get();
        return $this->sendResponseApi(CountryResource::collection($countries), api('Data Returned Successfully'));
    }

    /**
     * Return all active country phone codes, ordered by country name based on Accept-Language header.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function phone_codes(Request $request): JsonResponse
    {
        $lang = $request->header('Accept-Language', 'ar');
        $phoneCodes = CountryPhoneCode::query()
            ->where('country_phone_codes.status', 'active')
            ->join('countries', 'country_phone_codes.country_id', '=', 'countries.id')
            ->orderBy("countries.{$lang}_name", 'asc')
            ->select('country_phone_codes.*')
            ->get();
        return $this->sendResponseApi(CountryPhoneCodeResource::collection($phoneCodes), api('Data Returned Successfully'));
    }

    /**
     * Return paginated list of active cities for a given country.
     *
     * @param int $country_id
     * @return JsonResponse
     */
    public function cities(int $country_id): JsonResponse
    {
        $cities = City::query()->where('country_id', $country_id)->where('status', 'active')->paginate(currentApiPageSize());
        return $this->sendResponseApi(['items' => CityResource::collection($cities), 'pagination' => paginate($cities)]);
    }
}
