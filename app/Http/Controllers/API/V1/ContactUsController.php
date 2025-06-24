<?php

namespace App\Http\Controllers\API\V1;

use App\Events\API\UserContactNotificationEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\ContactUsRequest;
use App\Models\AdminContact;
use Illuminate\Http\JsonResponse;

class ContactUsController extends Controller
{
    /**
     * Handle contact us form submission.
     *
     * @param ContactUsRequest $request
     * @return JsonResponse
     */
    public function contact_us(ContactUsRequest $request): JsonResponse
    {
        $data = $request->only(['email', 'subject', 'content']);
        $contact = AdminContact::query()->create($data);
        // send notification
        event(new UserContactNotificationEvent($contact));
        // end send notification
        return $this->sendResponseApi(null, api('Feed back message sent successfully'));
    }
}
