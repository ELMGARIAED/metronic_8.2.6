<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\FaqResource;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;

class FaqController extends Controller
{
    /**
     * Return paginated active FAQs.
     *
     * @return JsonResponse
     */
    public function faqs(): JsonResponse
    {
        $faqs = Faq::query()->where('status', 'active')->paginate(currentApiPageSize());
        return $this->sendResponseApi(['items' => FaqResource::collection($faqs), 'pagination' => paginate($faqs)]);
    }
}
