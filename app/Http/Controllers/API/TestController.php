<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * test function
     * @return JsonResponse
     */
    public function test(): JsonResponse
    {
        $data = User::query()->findOrFail(1);
        return $this->sendResponseApi($data, 'DataReturnedSuccessfully');
    }
}
