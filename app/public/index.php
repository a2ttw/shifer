<?php declare(strict_types=1);

use App\Library\Framework\Routing\ControllerAbstract;
use App\Library\Monitoring\Metrics;
use App\Library\Super;

require __DIR__ . '/../src/init.php';

$requestMethod  = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$requestUri     = $_SERVER['REQUEST_URI'] ?? '';
$requestStartAt = hrtime(true);

$requestPath = parse_url($requestUri, PHP_URL_PATH) ?: '';
if (preg_match('#^/api/frontend/[\w-]+$#', $requestPath)) {
    $requestPath = '/api/frontend/{action}';
}
if (!preg_match('#^/[A-Za-z0-9_/{}\-]*$#', $requestPath)) {
    $requestPath = 'other';
}

ob_start();
try {
    ControllerAbstract::processRequest();
} finally {
    $responseBody = ob_get_clean();
    $status       = (int) http_response_code();

    Super::log('requests')->info('http', [
        'method'   => $requestMethod,
        'uri'      => $requestUri,
        'status'   => $status,
        'response' => $responseBody,
    ]);

    Metrics::recordRequest(
        $requestMethod,
        $requestPath,
        $status,
        (hrtime(true) - $requestStartAt) / 1e9,
    );

    echo $responseBody;
}
