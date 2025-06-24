<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\SettingsResource;
use App\Models\GeneralSetting;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    /**
     * Retrieve the general settings.
     *
     * @return JsonResponse
     */
    public function settings(): JsonResponse
    {
        $settings = GeneralSetting::query()->findOrFail(1);
        return $this->sendResponseApi(new SettingsResource($settings), api('Data Returned Successfully'));
    }
}
