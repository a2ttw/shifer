<?php declare(strict_types=1);

namespace App\Library\Monitoring;

use Throwable;

final class Metrics {
    private const array COUNTERS = [
        'http_requests_total'                 => 'Количество обработанных HTTP-запросов',
        'http_request_duration_seconds_count' => 'Количество замеров времени обработки запроса',
        'boards_created_total'                => 'Количество созданных досок',
        'boards_deleted_total'                => 'Количество удалённых досок',
        'board_columns_created_total'         => 'Количество созданных колонок',
        'board_columns_deleted_total'         => 'Количество удалённых колонок',
        'board_columns_moved_total'           => 'Количество перемещений колонок',
        'users_registered_total'              => 'Количество регистраций',
    ];

    private const array LABELS = [
        'http_requests_total'                 => ['method', 'route', 'status'],
        'http_request_duration_seconds_count' => ['method', 'route'],
        'boards_created_total'                => [],
        'boards_deleted_total'                => [],
        'board_columns_created_total'         => [],
        'board_columns_deleted_total'         => [],
        'board_columns_moved_total'           => [],
        'users_registered_total'              => [],
    ];

    private const string DURATION_SUM = 'http_request_duration_seconds_sum';

    public static function enabled(): bool {
        return getenv('APP_METRICS_ENABLED') === '1';
    }

    public static function recordRequest(string $method, string $route, int $status, float $duration): void {
        self::mutate(static function (array &$store) use ($method, $route, $status, $duration): void {
            self::incInStore($store, 'http_requests_total', [$method, $route, (string) $status]);
            self::incInStore($store, 'http_request_duration_seconds_count', [$method, $route]);

            $sumKey = self::makeKey(self::DURATION_SUM, [$method, $route]);
            $store['sums'][$sumKey] = ($store['sums'][$sumKey] ?? 0) + $duration;
        });
    }

    public static function increment(string $name, array $labelValues = []): void {
        self::mutate(static function (array &$store) use ($name, $labelValues): void {
            self::incInStore($store, $name, $labelValues);
        });
    }

    public static function render(): string {
        $store = self::read();
        $lines = [];

        foreach (self::COUNTERS as $name => $help) {
            $lines[] = "# HELP {$name} {$help}";
            $lines[] = "# TYPE {$name} counter";
            foreach ($store['counters'] as $key => $value) {
                if (self::matchesName($key, $name)) {
                    $lines[] = $name . self::formatLabels($name, $key) . ' ' . $value;
                }
            }
        }

        $lines[] = '# HELP ' . self::DURATION_SUM . ' Суммарное время обработки запросов';
        $lines[] = '# TYPE ' . self::DURATION_SUM . ' gauge';
        foreach ($store['sums'] as $key => $value) {
            if (self::matchesName($key, self::DURATION_SUM)) {
                $lines[] = self::DURATION_SUM . self::formatLabels(self::DURATION_SUM, $key) . ' ' . sprintf('%.6F', (float) $value);
            }
        }

        return implode("\n", $lines) . "\n";
    }

    private static function incInStore(array &$store, string $name, array $labelValues): void {
        if (!isset(self::COUNTERS[$name])) {
            return;
        }

        $key = self::makeKey($name, $labelValues);
        $store['counters'][$key] = ($store['counters'][$key] ?? 0) + 1;
    }

    private static function makeKey(string $name, array $labelValues): string {
        return $name . '|' . implode('|', $labelValues);
    }

    private static function matchesName(string $key, string $name): bool {
        return str_starts_with($key, $name . '|');
    }

    private static function formatLabels(string $name, string $key): string {
        $labelNames  = self::LABELS[$name] ?? [];
        $labelValues = explode('|', substr($key, strlen($name) + 1));
        $parts       = [];

        foreach ($labelNames as $index => $labelName) {
            $value = str_replace(['\\', '"', "\n"], ['\\\\', '\\"', '\\n'], $labelValues[$index] ?? '');
            $parts[] = $labelName . '="' . $value . '"';
        }

        return $parts ? '{' . implode(',', $parts) . '}' : '';
    }

    private static function mutate(callable $callback): void {
        if (!self::enabled()) {
            return;
        }

        try {
            $file = fopen(self::filePath(), 'c+b');
            if ($file === false) {
                return;
            }

            flock($file, LOCK_EX);
            $store = json_decode((string) stream_get_contents($file), true);
            if (!is_array($store)) {
                $store = [];
            }
            $store['counters'] ??= [];
            $store['sums']     ??= [];

            $callback($store);

            rewind($file);
            ftruncate($file, 0);
            fwrite($file, json_encode($store, JSON_UNESCAPED_UNICODE));
            fflush($file);
            flock($file, LOCK_UN);
            fclose($file);
        } catch (Throwable $e) {
            error_log('metrics: ' . $e->getMessage());
        }
    }

    private static function read(): array {
        try {
            $file = @fopen(self::filePath(), 'rb');
            if ($file === false) {
                return ['counters' => [], 'sums' => []];
            }

            flock($file, LOCK_SH);
            $store = json_decode((string) stream_get_contents($file), true);
            flock($file, LOCK_UN);
            fclose($file);

            if (!is_array($store)) {
                return ['counters' => [], 'sums' => []];
            }

            $store['counters'] ??= [];
            $store['sums']     ??= [];
            return $store;
        } catch (Throwable) {
            return ['counters' => [], 'sums' => []];
        }
    }

    private static function filePath(): string {
        return sys_get_temp_dir() . '/vyatgu-trello-metrics.json';
    }
}
