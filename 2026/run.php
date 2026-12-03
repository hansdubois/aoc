<?php

declare(strict_types=1);

// Runs every day in its own process (days share function names) and collects the "Part N: answer (time)" lines.
$rows = [['Day', 'Part 1', 'Part 2']];

foreach (glob(__DIR__ . '/day*/index.php') as $file) {
    preg_match_all('/^Part ([12]): .*\((.+)\)$/m', shell_exec('php ' . escapeshellarg($file)) ?? '', $matches, PREG_SET_ORDER);
    $times = array_column($matches, 2, 1);
    $rows[] = [basename(dirname($file)), $times[1] ?? '-', $times[2] ?? '-'];
}

// Visible width, ignoring ANSI color codes.
$width = fn(string $s): int => mb_strlen(preg_replace('/\e\[[\d;]*m/', '', $s));
$widths = array_map(fn($i) => max(array_map(fn($row) => $width($row[$i]), $rows)), [0, 1, 2]);

foreach ($rows as $row) {
    echo implode(' | ', array_map(fn($cell, $w) => $cell . str_repeat(' ', $w - $width($cell)), $row, $widths)) . PHP_EOL;
}
