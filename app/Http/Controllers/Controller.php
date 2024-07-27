<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
    /**
     * send success api result json
     * @param $result
     * @param string|null $message
     * @param int|null $code
     * @param bool $success
     * @return JsonResponse
     */
    final public function sendResponseApi($result, string|null $message = null, int|null $code = null, bool|null $success = null): JsonResponse
    {
        $success ??= true;
        $code ??= 200;
        $message ??= 'success';
        $data =  $result;
        $response = [
            'success' => $success,
            'data' => $data,
            'message' => $message,
            'status' => $code,
        ];
        return response()->json($response);
    }

    /**
     * send error api json
     * @param $error
     * @param int|null $code
     * @param array|null $errorMessages
     * @return JsonResponse
     */
    final public function sendErrorApi($error, int|null $code = null, array|null $errorMessages = null): JsonResponse
    {
        $errorMessages ??= [];
        $code ??= 404;
        $response = [
            'success' => false,
            'message' => $error,
            'status' => $code,
        ];
        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }
        return response()->json($response, $code);
    }


}
