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
     * Contact us function
     * @param ContactUsRequest $request
     * @return JsonResponse
     */
    public function contact_us(ContactUsRequest $request): JsonResponse
    {
        $contact = AdminContact::query()->create([
            'email' => $request['email'],
            'subject' =>  $request['subject'],
            'content' => $request['content'],
        ]);
        // send notification
        event(new UserContactNotificationEvent($contact));
        // end send notification
        return $this->sendResponseApi(null, api('Feed back message sent successfully'));
    }
}
