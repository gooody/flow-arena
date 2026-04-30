<?php

namespace App\Common\Base\Http\Controllers;

abstract class Controller
{
    protected function successJsonResponse($data)
    {
        return response()->json($data, 200)->getData();
    }


    protected function failureJsonResponse($message, $errors = [])
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], 422);
    }

}
    