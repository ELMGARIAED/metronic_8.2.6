<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\PageResource;
use App\Models\Page;
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    /**
     * Return a static page by key.
     *
     * @param string $key
     * @return JsonResponse
     */
    public function page(string $key): JsonResponse
    {
        $pageKey = match ($key) {
            'privacy_policy' => 'privacy_policy',
            'terms_with_conditions' => 'term_conditions ',
            default => 'about_us',
        };
        $page = Page::query()->where('key', $pageKey)->firstOrFail();
        return $this->sendResponseApi(new PageResource($page), api('Data Returned Successfully'));
    }
}
