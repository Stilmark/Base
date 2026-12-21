<?php
// REM-006F-C: source assertions for restrictive log modes in Stilmark Logger.
// Run inside Multipass: php tests/logger-modes.php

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

$src = file_get_contents(__DIR__ . '/../src/Logger.php');
check('no world-writable dir mode', str_contains($src, '0775'), false);
check('restrictive dir mode', str_contains($src, '0770'), true);
check('no world-readable file mode', str_contains($src, '0664'), false);
check('group-writable file mode', str_contains($src, '0660'), true);
check('LOG_PATH env honoured', str_contains($src, "Env::get('LOG_PATH')"), true);

echo "\n{$checks} checks, {$failures} failures\n";
exit($failures ? 1 : 0);
