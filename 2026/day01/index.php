<?php

require_once __DIR__ . '/../common/Stopwatch.php';

$stopwatch = new Stopwatch();

$input = array_map('intval', explode("\n", file_get_contents(__DIR__ . '/input.txt')));

[[$valueCount, $top, $product1], $time1] = $stopwatch->measure(function () use ($input) {
    $valueCount = array_count_values($input);
    arsort($valueCount);
    $top = array_keys(array_slice($valueCount, 0, 3, true));

    return [$valueCount, $top, array_product($top)];
});

[[$bottom, $product2], $time2] = $stopwatch->measure(function () use ($valueCount) {
    $bottom = array_keys(array_slice($valueCount, -3, 3, true));

    return [$bottom, array_product($bottom)];
});

echo "Top 3 most frequent values: " . implode(", ", $top) . ". Their product: " . $product1 . PHP_EOL;
echo "Bottom 3 least frequent values: " . implode(", ", $bottom). ". Their product: ". $product2 . PHP_EOL;

echo "Part 1: $product1 ($time1)" . PHP_EOL;
echo "Part 2: $product2 ($time2)" . PHP_EOL;
