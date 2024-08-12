<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\WalkthroughResource;
use App\Models\Walkthrough;
use Illuminate\Http\JsonResponse;

class WalkthroughController extends Controller
{
    /**
     * walkthroughs function
     * @return JsonResponse
     */
    public function walkthroughs(): JsonResponse
    {
        $data = Walkthrough::query()->where('status', 'active')->get();
        return $this->sendResponseApi(WalkthroughResource::collection($data), api('Data Returned Successfully'));
    }

}
