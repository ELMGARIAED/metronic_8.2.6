<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\SettingsResource;
use App\Models\GeneralSetting;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    /**
     * settings function
     * @return JsonResponse
     */
    public function settings(): JsonResponse
    {
        $data = GeneralSetting::query()->where('id', 1)->firstOrFail();
        return $this->sendResponseApi(new SettingsResource($data), api('Data Returned Successfully'));
    }

}
