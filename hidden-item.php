#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Hidden Item — CLI entry.
 * Usage: php hidden-item.php <A> <B> <C> [--grid=path] [--no-grid] [-h|--help]
 */

foreach (glob(__DIR__ . '/src/*.php') ?: [] as $file) {
    require_once $file;
}

/**
 * Default grid: official TASK 2 layout (8×6) from the assessment brief.
 * Coordinates in output are 1-based (row, col), row 1 = top.
 */
function default_grid_string(): string
{
    $path = __DIR__ . DIRECTORY_SEPARATOR . 'grids' . DIRECTORY_SEPARATOR . 'task2-official.txt';
    if (is_readable($path)) {
        $raw = file_get_contents($path);
        if ($raw !== false) {
            return $raw;
        }
    }

    return <<<GRID
########
#......#
#.###..#
#...#.##
#X#....#
########
GRID;
}

function print_usage(): void
{
    $msg = <<<TXT
Hidden Item — possible clear-cell coordinates after moves A↑ B→ C↓.

Usage:
  php hidden-item.php <A> <B> <C> [--grid=FILE] [--no-grid]

Arguments:
  A, B, C   Non-negative integers (North, East, South step counts).

Options:
  --grid=   Optional path to a grid file (same format as README).
  --no-grid Skip bonus grid rendering.
  -h, --help

Examples:
  php hidden-item.php 1 2 1
  php hidden-item.php 2 3 1 --grid=grids/instruksi-match.txt
TXT;
    fwrite(STDERR, $msg . "\n");
}

/** @return array{0: int, 1: int, 2: int, gridFile: ?string, showGrid: bool} */
function parse_cli(array $argv): array
{
    $rest = array_slice($argv, 1);
    $gridFile = null;
    $showGrid = true;
    $nums = [];

    foreach ($rest as $arg) {
        if ($arg === '-h' || $arg === '--help') {
            print_usage();
            exit(0);
        }
        if ($arg === '--no-grid') {
            $showGrid = false;
            continue;
        }
        if (str_starts_with($arg, '--grid=')) {
            $gridFile = substr($arg, strlen('--grid='));
            if ($gridFile === '') {
                fwrite(STDERR, "Error: --grid= requires a file path.\n");
                exit(2);
            }
            continue;
        }
        if (str_starts_with($arg, '--')) {
            fwrite(STDERR, "Error: unknown option {$arg}\n");
            print_usage();
            exit(2);
        }
        if (ctype_digit($arg) || (str_starts_with($arg, '-') && ctype_digit(substr($arg, 1)))) {
            // negative not allowed for step counts
            if (str_starts_with($arg, '-')) {
                fwrite(STDERR, "Error: step counts must be non-negative integers.\n");
                exit(2);
            }
            $nums[] = (int) $arg;
            continue;
        }
        fwrite(STDERR, "Error: unexpected argument {$arg}\n");
        print_usage();
        exit(2);
    }

    if (count($nums) !== 3) {
        fwrite(STDERR, "Error: provide exactly three integers A B C.\n");
        print_usage();
        exit(2);
    }

    return [$nums[0], $nums[1], $nums[2], $gridFile, $showGrid];
}

[$a, $b, $c, $gridFile, $showGrid] = parse_cli($argv);

if ($gridFile !== null) {
    if (!is_readable($gridFile)) {
        fwrite(STDERR, "Error: grid file not readable: {$gridFile}\n");
        exit(2);
    }
    $contents = file_get_contents($gridFile);
    if ($contents === false) {
        fwrite(STDERR, "Error: failed to read grid file: {$gridFile}\n");
        exit(2);
    }
    $raw = $contents;
} else {
    $raw = default_grid_string();
}

try {
    $grid = Grid::fromString($raw);
} catch (Throwable $e) {
    fwrite(STDERR, 'Error parsing grid: ' . $e->getMessage() . "\n");
    exit(2);
}

$sim = new PathSimulator($grid);
$resolver = new HiddenItemResolver($grid, $sim);
$renderer = new CliRenderer();

[$ok, $probables, $err] = $resolver->resolve($a, $b, $c);

if (!$ok) {
    fwrite(STDERR, "Movement invalid for this grid and A={$a}, B={$b}, C={$c}.\n");
    fwrite(STDERR, ($err ?? 'Unknown error') . "\n");
    exit(1);
}

echo $renderer->renderResult($grid, $probables, $showGrid) . "\n";
exit(0);
