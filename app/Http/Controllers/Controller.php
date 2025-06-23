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
     * @param bool|null $success
     * @return JsonResponse
     */
    final public function sendResponseApi($result, string|null $message = null, int|null $code = null, bool|null $success = null): JsonResponse
    {
        $success ??= true;
        $code ??= 200;
        $message ??= 'success';
        return response()->json([
            'success' => $success,
            'data' => $result,
            'message' => $message,
            'status' => $code,
        ], $code);
    }

    /**
     * send error api json
     * @param string $error
     * @param int|null $code
     * @param array|null $errorMessages
     * @return JsonResponse
     */
    final public function sendErrorApi(string $error, int|null $code = null, array|null $errorMessages = null): JsonResponse
    {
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
