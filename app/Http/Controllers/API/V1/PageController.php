<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\PageResource;
use App\Models\Page;
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    /**
     * static pages function
     * @param $key
     * @return JsonResponse
     */
    public function page($key): JsonResponse
    {
        $id = match ($key) {
            'privacy_policy' => 'privacy_policy',
            'terms_with_conditions' => 'term_conditions ',
            default => 'about_us',
        };
        $data = Page::query()->where('key', $id)->firstOrFail();
        return $this->sendResponseApi(new PageResource($data), api('Data Returned Successfully'));
    }
}
