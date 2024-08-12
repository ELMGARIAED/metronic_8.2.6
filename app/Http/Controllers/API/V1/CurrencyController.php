<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\CurrencyResource;
use App\Models\Currency;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    /**
     * currencies function
     * @return JsonResponse
     */
    public function currencies(): JsonResponse
    {
        $data = Currency::query()->where('status', 'active')->get();
        return $this->sendResponseApi(CurrencyResource::collection($data), api('Data Returned Successfully'));
    }

}
