<?php

declare(strict_types=1);

class Stopwatch {
    private ?float $start;

    public function __construct() {
    }

    public function start(): void {
        $this->start = hrtime(true);
    }

    public function ellapsed(): string {
        return $this->format(hrtime(true) - $this->start);
    }

    public function ellapsedMS(): float {
        return round((hrtime(true) - $this->start) / 1000000);
    }

    /**
     * Runs $fn $runs times and returns [result, median duration]. The median smooths out
     * noise like cold caches and CPU scaling that a single measurement suffers from.
     */
    public function measure(callable $fn, int $runs = 100): array {
        $durations = [];
        for ($i = 0; $i < $runs; $i++) {
            $start = hrtime(true);
            $result = $fn();
            $durations[] = hrtime(true) - $start;
        }
        sort($durations);

        return [$result, $this->format($durations[intdiv($runs, 2)])];
    }

    private function format(float $nanoSeconds): string {
        if ($nanoSeconds > 1000000000) {
            return "\e[31m" . round($nanoSeconds / 1000000000, 1) . "s\e[0m";
        } elseif ($nanoSeconds > 1000000) {
            return round($nanoSeconds / 1000000, 1) . 'ms';
        } elseif ($nanoSeconds > 1000) {
            return "\e[32m" . round($nanoSeconds / 1000, 1) . "μs\e[0m";
        } else {
            return "\e[1;32m" . $nanoSeconds . "ns\e[0;0m";
        }
    }
}
