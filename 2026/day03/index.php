<?php

declare(strict_types=1);

require_once __DIR__ . '/../common/Stopwatch.php';

$input = explode("\n", file_get_contents(__DIR__ . '/input.txt'));

$grid = new Grid();

for($y = 0; $y < count($input); $y++) {
    for ($x = 0; $x < strlen($input[$y]); $x++) {
        if ($input[$y][$x] === '#') {
            $grid->addPoint(new Point($x, $y));
        }
    }
}

$stopwatch = new Stopwatch();

[$answer1, $time1] = $stopwatch->measure(fn() => $grid->findSquares());
echo "Part 1: $answer1 ($time1)" . PHP_EOL;

[$answer2, $time2] = $stopwatch->measure(fn() => $grid->findRotatedSquares());
echo "Part 2: $answer2 ($time2)" . PHP_EOL;


class Grid {
    private $gridY = [];

    function addPoint(Point $point): void
    {
        if (!isset($this->gridY[$point->y])) {
            $this->gridY[$point->y] = [];
        }

        // Add point to grid
        if(!isset($this->gridY[$point->y][$point->x])) {
            $this->gridY[$point->y][$point->x] = $point;
        }
    }

    function findSquares(): int
    {
        $squares = 0;

        // For each point find every other point in the same row and column
        // and check if the other two points exist to form a square
        foreach ($this->gridY as $y => $row) {
            foreach ($row as $x => $point) {
                // Find all points on the same row only to the right of the current point
                foreach ($row as $x2 => $point2) {
                    if ($x < $x2) {
                        // Check if the other two points exist to form a square with the same distance
                        $distance = $x2 - $x;

                        if (isset($this->gridY[$y + $distance][$x]) && isset($this->gridY[$y + $distance][$x2])) {
                            $squares += 1;
                        }
                    }
                }
            }
        }

        return $squares;
    }

    function findRotatedSquares(): int
    {
        $squares = 0;

        // For each point, use every other point as the second corner of one side of the square
        foreach ($this->gridY as $y => $row) {
            foreach ($row as $x => $point) {
                foreach ($this->gridY as $y2 => $row2) {
                    foreach ($row2 as $x2 => $point2) {
                        // The side from point 1 to point 2
                        $distanceX = $x2 - $x;
                        $distanceY = $y2 - $y;

                        // Only look at sides going right (and maybe down), so every square is counted once
                        if ($distanceX <= 0 || $distanceY < 0) {
                            continue;
                        }

                        // Turn the side a quarter to find the other two corners
                        $x3 = $x - $distanceY;
                        $y3 = $y + $distanceX;
                        $x4 = $x2 - $distanceY;
                        $y4 = $y2 + $distanceX;

                        if (isset($this->gridY[$y3][$x3]) && isset($this->gridY[$y4][$x4])) {
                            $squares += 1;
                        }
                    }
                }
            }
        }

        return $squares;
    }
}

class Point {
    public function __construct(
        public int $x,
        public int $y
    ) {}
}