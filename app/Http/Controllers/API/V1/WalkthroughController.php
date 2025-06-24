<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\WalkthroughResource;
use App\Models\Walkthrough;
use Illuminate\Http\JsonResponse;

class WalkthroughController extends Controller
{
    /**
     * Return all active walkthroughs.
     *
     * @return JsonResponse
     */
    public function walkthroughs(): JsonResponse
    {
        $walkthroughs = Walkthrough::query()->where('status', 'active')->get();
        return $this->sendResponseApi(WalkthroughResource::collection($walkthroughs), api('Data Returned Successfully'));
    }
}
