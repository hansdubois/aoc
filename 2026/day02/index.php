<?php

declare(strict_types=1);

require_once __DIR__ . '/../common/Stopwatch.php';

/*
 * Day 2: Fulminating Farmland
 *
 * The waypoints repeat endlessly in the pattern "roygbv". We therefore never
 * need the full waypoint string: the robot's position is simply an index
 * 0..5 into "roygbv" (the position modulo 6).
 *
 * Distance between two colors:
 *   From index $from, the next waypoint of index $to is ((to - from + 5) % 6) + 1
 *   steps away. That is always 1..6: the next color is 1 step away, and the same
 *   color is a full lap (6 steps) away.
 */

const COLORS = 'roygbv';

$program = "ygrvvrygryygggroogvyvygyryvvrygyvorooovggrovvyggyooggyvygrygyryoyygryryrygogrorygyrgygogvrggrogyyvgorggoggrryrrgrgyyrrogyrygryyvyyrygvoroyyrrygryyooyrygyyryoyvgyyrvgvrygggvyoggvgyogrvgyyvvgoygyggvrgvvrryyyggyryvyvovyggroyryyyogrryygygyrgyyvgvggggrvyorrrvyyygoryrgogyyyrryyoyoyvryoyooyrgyoorrggyggyyoggyoggogvyggrgoovyygyrygoygygyvvrgrrvrgrgrvgvyoyygrogovryygoygygvyggggrvyrgrgggyyryryyyyryvygrgrrorgoyyrorvgygggoryyoyrryrggyvoggrrgyyoyggoyyyyorrgoygoogyryrvryvggygrgrrggyyrrgorygrgyyyyvyvrryrogyvgrvvryggvgyogryyvoggvyyryrgorrorryrgrrgvygorrrvyrgyyoyyogyyoggvyvgrgoovrryrrrroyoygyygvvgrvyorrgvgyvyvgyrrrryrgyogyogyoyryvyoyvyryyggorryrrvygyvyyygroygrvggyrrgyvyyrrrgvrrggyyvggvgrorrryorvrgrgyvryoorygoygoyyrvvgryyyryyryggvvvrrvgogyryorogrgrrrrryoygyyyrrgrryyyvvgvrorgyvgyvyogryryyrvgyyrgyovygyvrgryggggyggyyrgggggoyyyygrrgryryyyvryorygyvvgrgrgvgogyygyvyryryyogggryyrrygygyygvgrryvorryoygyooryorrrgoyyyvoyyvgvryygrygvoygvyryyvyygggyvoorgogygyrorvvrrrryryggyyogrvvr";

/**
 * Part 1: execute the program in the given order.
 * For each instruction, add the distance to the next waypoint of that color.
 */
function part1(string $program): int
{
    $position = 0; // start at red (index 0)
    $total = 0;

    foreach (str_split($program) as $color) {
        $target = strpos(COLORS, $color);
        $total += (($target - $position + 5) % 6) + 1;
        $position = $target;
    }

    return $total;
}

/**
 * Part 2: rearrange the program so every step travels as far as possible.
 *   distance 6 -> same color as current position
 *   distance 5 -> the color just before it
 *   ...
 *   distance 1 -> the color just after it
 *
 * Each step checks at most 6 colors, so this runs in O(n).
 */
function part2(string $program): int
{
    // Instructions still available per color, e.g. ['r' => 120, 'o' => 45, ...]
    $remaining = count_chars($program, 1);
    $remaining = array_combine(array_map('chr', array_keys($remaining)), $remaining);

    $position = 0; // start at red (index 0)
    $total = 0;

    for ($step = 0; $step < strlen($program); $step++) {
        // Look for the furthest color that is still available.
        for ($distance = 6; $distance >= 1; $distance--) {
            $color = COLORS[($position + $distance) % 6];
            if (($remaining[$color] ?? 0) > 0) {
                break;
            }
        }

        $remaining[$color]--;
        $total += $distance;
        $position = ($position + $distance) % 6;
    }

    return $total;
}

// Examples from the puzzle text: [program, part 1, part 2] (null = not given)
$examples = [
    ['obbvb', 16, null],
    ['roygbv', 11, null],
    ['vbgyor', 30, null],
    ['vvvvvv', 35, null],
    ['rybryb', null, 32],
    ['vrvbvg', null, 33],
    ['groovyyoyo', null, 55],
    ['roygbvroygbvroygbv', null, 103],
];

foreach ($examples as [$example, $expected1, $expected2]) {
    assert($expected1 === null || part1($example) === $expected1, "part1($example)");
    assert($expected2 === null || part2($example) === $expected2, "part2($example)");
}

$stopwatch = new Stopwatch();

[$answer1, $time1] = $stopwatch->measure(fn() => part1($program));
echo "Part 1: $answer1 ($time1)" . PHP_EOL;

[$answer2, $time2] = $stopwatch->measure(fn() => part2($program));
echo "Part 2: $answer2 ($time2)" . PHP_EOL;
