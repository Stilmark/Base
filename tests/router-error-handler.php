<?php
// REM-006F-B2: synthetic verification of Router::setControllerErrorHandler.
// Each scenario dispatches in a subprocess because Render::json() exits;
// the scenario emits the response JSON plus an HTTP_STATUS trailer line
// captured via register_shutdown_function.
// Run inside Multipass: php tests/router-error-handler.php

$checks = 0;
$failures = 0;

function check(string $name, $actual, $expected): void
{
    global $checks, $failures;
    $checks++;
    if ($actual !== $expected) {
        $failures++;
        echo "FAIL {$name}: expected " . json_encode($expected) . ", got " . json_encode($actual) . "\n";
    }
}

function dispatch(string $scenario): array
{
    $out = [];
    $code = -1;
    exec(PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/scenarios/' . $scenario . '.php') . ' 2>&1', $out, $code);
    $raw = implode("\n", $out);

    $status = null;
    $json = null;
    if (preg_match('/^HTTP_STATUS:(\d+)$/m', $raw, $m)) {
        $status = (int)$m[1];
        $raw = trim(str_replace($m[0], '', $raw));
    }
    $json = json_decode($raw, true);

    return ['exit' => $code, 'status' => $status, 'json' => $json, 'raw' => $raw];
}

function scenario(string $name, int $status, ?array $body): void
{
    global $failures;
    $r = dispatch($name);
    check("$name subprocess exits cleanly", $r['exit'], 0);
    check("$name http status", $r['status'], $status);
    check("$name response body", $r['json'], $body);
    if ($failures && $r['json'] === null) {
        echo "  raw output: " . $r['raw'] . "\n";
    }
}

// Backwards compatibility: no handler -> default body with real message.
scenario('default', 500, ['error' => 'Server Error', 'message' => 'synthetic controller failure']);
// Valid handler -> custom body and custom status honoured.
scenario('handled', 503, ['error' => 'Internal Server Error']);
// Handler failures -> generic 500, original exception never exposed.
scenario('handler-throws', 500, ['error' => 'Server Error']);
scenario('handler-invalid', 500, ['error' => 'Server Error']);
// Body without status -> default 500.
scenario('handler-default-status', 500, ['error' => 'Maintenance']);

// Source assertions: hook exists, generic fallback present, chosen
// status is passed to Render::json.
$router = file_get_contents(__DIR__ . '/../src/Router.php');
check('setControllerErrorHandler defined', str_contains($router, 'setControllerErrorHandler'), true);
check('generic fallback present', str_contains($router, "Render::json(['error' => 'Server Error'], 500)"), true);
check('handler status wired to Render::json', str_contains($router, 'Render::json($body, $status'), true);

echo "\n{$checks} checks, {$failures} failures\n";
exit($failures ? 1 : 0);
