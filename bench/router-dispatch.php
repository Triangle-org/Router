<?php

declare(strict_types=1);

use Triangle\Router;
use Triangle\Router\Dispatcher;

require dirname(__DIR__) . '/vendor/autoload.php';

function readCount(array $options, string $name, int $default): int
{
    $value = $options[$name] ?? (string)$default;
    if (!is_string($value) || !ctype_digit($value) || (int)$value < 1) {
        fwrite(STDERR, "--$name must be a positive integer\n");
        exit(2);
    }

    return (int)$value;
}

$options = [];
foreach (array_slice($argv, 1) as $argument) {
    if (!preg_match('/^--(iterations|warmup)=(\d+)$/', $argument, $matches)) {
        fwrite(STDERR, "Usage: php bench/router-dispatch.php [--iterations=100000] [--warmup=10000]\n");
        exit(2);
    }
    $options[$matches[1]] = $matches[2];
}

$iterations = readCount($options, 'iterations', 100000);
$warmup = readCount($options, 'warmup', 10000);
$routeCount = 500;

for ($i = 0; $i < $routeCount; $i++) {
    Router::get("/bench/static/$i", static fn() => null);
}
Router::get('/bench/users/{id}', static fn(string $id) => $id);
Router::post('/bench/submit', static fn() => null);
Router::collect([]);

$workload = [
    ['GET', '/bench/static/0', Dispatcher::FOUND, []],
    ['GET', '/bench/static/499', Dispatcher::FOUND, []],
    ['GET', '/bench/users/12345', Dispatcher::FOUND, ['id' => '12345']],
    ['GET', '/bench/missing', Dispatcher::NOT_FOUND, null],
    ['DELETE', '/bench/submit', Dispatcher::METHOD_NOT_ALLOWED, null],
];
$workloadSize = count($workload);

$check = static function (int $index) use ($workload, $workloadSize): void {
    [$method, $path, $expectedStatus, $expectedParams] = $workload[$index % $workloadSize];
    $result = Router::dispatch($method, $path);
    if (($result[0] ?? null) !== $expectedStatus || ($result[2] ?? null) !== $expectedParams) {
        throw new RuntimeException("Unexpected dispatch result for $method $path");
    }
};

for ($i = 0; $i < $warmup; $i++) {
    $check($i);
}

$startedAt = hrtime(true);
for ($i = 0; $i < $iterations; $i++) {
    $check($i);
}
$elapsedSeconds = (hrtime(true) - $startedAt) / 1_000_000_000;

printf(
    "Routes: %d; workload cases: %d; warmup: %d; iterations: %d\nElapsed: %.6f s; throughput: %.0f ops/s\n",
    $routeCount + 2,
    $workloadSize,
    $warmup,
    $iterations,
    $elapsedSeconds,
    $iterations / $elapsedSeconds
);
