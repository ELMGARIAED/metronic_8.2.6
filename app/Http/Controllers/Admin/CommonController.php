<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Continent;
use App\Models\Country;
use App\Models\CountryPhoneCode;
use App\Models\Currency;
use App\Models\Log;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommonController extends Controller
{
    /**
     * load currencies
     * @param Request $request
     * @return JsonResponse
     */
    public function loadCurrencies(Request $request)
    {
        $query = Currency::query()->where('status', 'active');
        $search = strtolower($request->get('search', false));
        if ($search) {
            $query = $query->where(function ($query) use ($search) {
                return $query->whereRaw('lower(en_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(ar_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(iso) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(id) like (?)', ["%{$search}%"]);
            });
        }
        $data = $query->paginate(25);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => (bool)$data->nextPageUrl()]);
    }

    /**
     * load continents
     * @param Request $request
     * @return JsonResponse
     */
    public function loadContinents(Request $request)
    {
        $query = Continent::query()->where('status', 'active');
        $search = strtolower($request->get('search', false));
        if ($search) {
            $query = $query->where(function ($query) use ($search) {
                return $query->whereRaw('lower(en_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(ar_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(id) like (?)', ["%{$search}%"]);
            });
        }
        $data = $query->paginate(25);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => (bool)$data->nextPageUrl()]);
    }

    /**
     * load active countries
     * @param Request $request
     * @return JsonResponse
     */
    public function loadCountries(Request $request)
    {
        $query = Country::query()->where('status', 'active');
        $search = strtolower($request->get('search', false));
        if ($search) {
            $query = $query->where(function ($query) use ($search) {
                return $query->whereRaw('lower(en_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(ar_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(native_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(id) like (?)', ["%{$search}%"]);
            });
        }
        $data = $query->paginate(25);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => (bool)$data->nextPageUrl()]);
    }

    /**
     * load all countries
     * @param Request $request
     * @return JsonResponse
     */
    public function loadCountriesAll(Request $request)
    {
        $query = Country::query();
        $search = strtolower($request->get('search', false));
        if ($search) {
            $query = $query->where(function ($query) use ($search) {
                return $query->whereRaw('lower(en_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(ar_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(native_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(id) like (?)', ["%{$search}%"]);
            });
        }
        $data = $query->paginate(25);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => (bool)$data->nextPageUrl()]);
    }

    /**
     * load phone code related to country
     * @param Request $request
     * @return JsonResponse
     */
    public function loadPhoneCodes(Request $request)
    {
        $query = CountryPhoneCode::query()->where('status', 'active');
        $country_id = strtolower($request->get('country_id', false));
        if ($country_id) {
            $query = $query->where(function ($query) use ($country_id) {
                return $query->whereRaw('lower(country_id) like (?)', $country_id);
            });

        }
        $search = strtolower($request->get('search', false));
        if ($search) {
            $query = $query->where(function ($query) use ($search) {
                return $query->whereRaw('lower(code) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(id) like (?)', ["%{$search}%"]);
            });
        }
        $data = $query->paginate(25);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => (bool)$data->nextPageUrl()]);
    }

    /**
     * load all phone codes
     * @param Request $request
     * @return JsonResponse
     */
    public function loadPhoneCodesAll(Request $request)
    {
        $query = CountryPhoneCode::query()->where('status', 'active');
        $search = strtolower($request->get('search', false));
        if ($search) {
            $query = $query->where(function ($query) use ($search) {
                return $query->whereRaw('lower(code) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(id) like (?)', ["%{$search}%"]);
            });
        }
        $data = $query->paginate(25);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => $data->nextPageUrl() ? true : false]);
    }

    /**
     * load all admin roles
     * @param Request $request
     * @return JsonResponse
     */
    public function loadAdminRoles(Request $request)
    {
        $query = Role::query()->where('id','>',3)->where('status', 'active');
        $search = strtolower($request->get('search', false));
        if ($search) {
            $query = $query->where(function ($query) use ($search) {
                return $query->whereRaw('lower(en_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(ar_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(id) like (?)', ["%{$search}%"]);
            });
        }
        $data = $query->paginate(25);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => $data->nextPageUrl() ? true : false]);
    }

    /**
     * load all admins with editors
     * @param Request $request
     * @return JsonResponse
     */
    public function loadAdminsWithEditors(Request $request)
    {
        $query = User::query()->where('role_id', '>',3)->where('status', 'active');
        $search = strtolower($request->get('search', false));
        if ($search) {
            $query = $query->where(function ($query) use ($search) {
                return $query->whereRaw('lower(first_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(last_name) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(email) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(mobile) like (?)', ["%{$search}%"])
                    ->orwhereRaw('lower(id) like (?)', ["%{$search}%"]);
            });
        }
        $data = $query->orderBy('id','DESC')->paginate(25);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => (bool)$data->nextPageUrl()]);
    }

    /**
     * load all admin roles
     * @param Request $request
     * @return JsonResponse
     */
    public function loadModelTypes(Request $request)
    {
        $search = strtolower($request->get('search', false));
        $query = Log::query()->groupBy('model_type');
        if ($search) {
            $query = $query->where(function ($query) use ($search) {
                return $query->whereRaw('lower(model_type) like (?)', ["%{$search}%"]);

            });
        }
        $data = $query->paginate(25);
        return response()->json(['items' => $data->toArray()['data']]);
    }
}
