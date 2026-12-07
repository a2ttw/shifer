<?php declare(strict_types=1);

use App\Library\Monitoring\Metrics;

require __DIR__ . '/../src/init.php';

if (!Metrics::enabled()) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Metrics are disabled\n";
    exit;
}

header('Content-Type: text/plain; version=0.0.4; charset=utf-8');
echo Metrics::render();
