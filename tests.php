#!/usr/bin/env php
<?php

declare(strict_types=1);

foreach (glob(__DIR__ . '/src/*.php') ?: [] as $file) {
    require_once $file;
}

function assert_true(bool $cond, string $msg): void
{
    if (!$cond) {
        fwrite(STDERR, "FAIL: {$msg}\n");
        exit(1);
    }
}

function assert_same(mixed $a, mixed $b, string $msg): void
{
    if ($a !== $b) {
        fwrite(STDERR, "FAIL: {$msg}\n");
        fwrite(STDERR, '  expected: ' . var_export($b, true) . "\n");
        fwrite(STDERR, '  actual:   ' . var_export($a, true) . "\n");
        exit(1);
    }
}

// --- Official TASK 2 grid (8×6) from specification ---
$officialRaw = file_get_contents(__DIR__ . '/grids/task2-official.txt') ?: '';
$official = Grid::fromString($officialRaw);
assert_same($official->height(), 6, 'official grid height');
assert_same($official->width(), 8, 'official grid width');
assert_same($official->cellAt(new Position(4, 1)), 'X', 'official start X at row 5 col 2 (1-based)');
$officialFirst = trim(explode("\n", $officialRaw)[0] ?? '');
assert_same($officialFirst, '########', 'official top wall');

$offSim = new PathSimulator($official);
[$offOk, , $offErr] = $offSim->simulate(1, 2, 1);
assert_true($offOk, '1,2,1 should succeed on official TASK2 grid');
assert_true($offErr === null, 'no simulator error on success');

// --- Grid parsing (spaced and compact) ---
$g1 = Grid::fromString(". #\nX .");
assert_same($g1->height(), 2, 'height spaced');
assert_same($g1->width(), 2, 'width spaced');
assert_same($g1->cellAt(new Position(0, 1)), '#', 'cell #');

$g2 = Grid::fromString(".#X\n..#");
assert_same($g2->cellAt(new Position(0, 2)), 'X', 'compact X');

// --- Path success on open 3x3 center ---
$gridOpen = Grid::fromString(file_get_contents(__DIR__ . '/grids/sample.txt') ?: '');
$sim = new PathSimulator($gridOpen);
[$ok, $visited, $err] = $sim->simulate(1, 1, 1);
assert_true($ok, '1,1,1 should succeed on sample grid');
assert_true($err === null, 'no error message on success');
// start (1,1) 0-based, north (0,1), east (0,2), south (1,2)
$end = $visited[count($visited) - 1];
assert_true($end->row === 1 && $end->col === 2, 'end position after NES');

// --- Out of bounds ---
[$bad] = $sim->simulate(99, 0, 0);
assert_true(!$bad, 'large north should fail');

// --- Obstacle block ---
$gridBlock = Grid::fromString(
    <<<G
X#
..
G
);
$simBlock = new PathSimulator($gridBlock);
[$bad2, , $msg] = $simBlock->simulate(0, 1, 0);
assert_true(!$bad2, 'east into # should fail');
assert_true(is_string($msg) && str_contains($msg, 'obstacle'), 'obstacle message');

// --- Resolver: possible cells are clear cells not on visited path ---
$resolver = new HiddenItemResolver($gridOpen, new PathSimulator($gridOpen));
[$okR, $prob, $e] = $resolver->resolve(1, 1, 1);
assert_true($okR, 'resolver ok');
assert_true($e === null, 'resolver no err');
$keys = array_map(static fn (Position $p): string => $p->key(), $prob);
// visited on success: (1,1),(0,1),(0,2),(1,2) in 0-based — all '.' except path cells removed from probables
assert_true(in_array('2,0', $keys, true), 'expects (2,0) 0-based = (3,1) 1-based as probable');
assert_true(in_array('2,2', $keys, true), 'expects corner probable');

// --- Renderer smoke ---
$ren = new CliRenderer();
$out = $ren->renderResult($gridOpen, $prob, true);
assert_true(str_contains($out, 'Possible Coordinates:'), 'renderer header');
assert_true(str_contains($out, 'Grid:'), 'grid section');

// --- Optional grid: exact two probables from assessment example ---
$gMatch = Grid::fromString(file_get_contents(__DIR__ . '/grids/instruksi-match.txt') ?: '');
$resMatch = new HiddenItemResolver($gMatch, new PathSimulator($gMatch));
[$okM, $probM] = $resMatch->resolve(2, 3, 1);
assert_true($okM, 'instruksi-match grid should allow 2,3,1');
$tuples = array_map(static function (Position $p): string {
    [$r, $c] = $p->toOneBasedTuple();

    return "{$r},{$c}";
}, $probM);
assert_same($tuples, ['2,3', '3,3'], 'assessment-style coordinate pair');

fwrite(STDOUT, "All tests passed.\n");
exit(0);
