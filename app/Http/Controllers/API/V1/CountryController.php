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
     * countries function
     * @return JsonResponse
     */
    public function countries(): JsonResponse
    {
        $data = Country::query()->where('status', 'active')->get();
        return $this->sendResponseApi(CountryResource::collection($data), api('Data Returned Successfully'));
    }

    /**
     * phone codes function
     * @param Request $request
     * @return JsonResponse
     */
    public function phone_codes(Request $request): JsonResponse
    {
        $acceptLanguage = $request->header('Accept-Language', 'ar');
        $CountryPhoneCodes = CountryPhoneCode::query()->where('country_phone_codes.status', 'active')->join('countries', 'country_phone_codes.country_id', 'countries.id')->orderBy('countries.' . $acceptLanguage . '_name', 'asc')->select('country_phone_codes.*')->get();
        return $this->sendResponseApi(CountryPhoneCodeResource::collection($CountryPhoneCodes), api('Data Returned Successfully'));
    }

    /**
     * cities function
     * @param $country_id
     * @return JsonResponse
     */
    public function cities($country_id): JsonResponse
    {
        $cities = City::query()->where('country_id', $country_id)->where('status', 'active')->paginate(currentApiPageSize());
        return $this->sendResponseApi(['items' => CityResource::collection($cities), 'pagination' => paginate($cities)]);
    }
}
