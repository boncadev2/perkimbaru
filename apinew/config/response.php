<?php
/**
 * Helper Standarisasi Response JSON untuk Android SIPKP & PSU
 */

function sendJsonResponse($message = 'sukses', $data = [], $extra = []) {
    header('Content-Type: application/json; charset=utf-8');
    
    $response = [
        'message' => $message,
        'data'    => $data
    ];

    if (!empty($extra) && is_array($extra)) {
        foreach ($extra as $key => $val) {
            $response[$key] = $val;
        }
    }

    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

function sendPsuResponse($message = 'sukses', $data = null, $error = 0, $total = null) {
    header('Content-Type: application/json; charset=utf-8');

    $response = [
        'message' => $message,
        'error'   => $error,
        'data'    => $data
    ];

    if ($total !== null) {
        $response['total'] = (int)$total;
    }

    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

function sendErrorResponse($message = 'Terjadi kesalahan sistem', $statusCode = 200, $data = null) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'message' => $message,
        'error'   => 1,
        'data'    => $data
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

function mobileServerError(Throwable $error): void
{
    error_log($error->getMessage());
    sendErrorResponse('Terjadi kesalahan sistem', 500);
}
