<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\CurrencyResource;
use App\Models\Currency;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    /**
     * Return all active currencies.
     *
     * @return JsonResponse
     */
    public function currencies(): JsonResponse
    {
        $currencies = Currency::query()->where('status', 'active')->get();
        return $this->sendResponseApi(CurrencyResource::collection($currencies), api('Data Returned Successfully'));
    }
}
