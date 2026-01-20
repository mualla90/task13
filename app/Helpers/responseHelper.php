<?php

function successRessponse($data = [], $message = 'success', $status = 200)
{
    return response()->json([
        'data' => $data,
        'message' => $message,
    ],$status);
}

function failedRessponse($data = [], $message = 'failed', $status = 400)
{
    return response()->json([
        'data' => $data,
        'message' => $message,
    ],$status);
}
