<?php

declare(strict_types=1);

/** Human-readable CLI output (assessment UX). */
final class CliRenderer
{
    /**
     * @param list<Position> $probables
     */
    public function renderResult(Grid $grid, array $probables, bool $showGrid): string
    {
        $lines = [];
        $lines[] = 'Possible Coordinates:';
        if ($probables === []) {
            $lines[] = '(none — every clear path cell on this route was stepped on)';
        } else {
            foreach ($probables as $p) {
                [$r1, $c1] = $p->toOneBasedTuple();
                $lines[] = sprintf('(%d,%d)', $r1, $c1);
            }
        }

        if ($showGrid) {
            $lines[] = '';
            $lines[] = 'Grid:';
            $keys = [];
            foreach ($probables as $p) {
                $keys[$p->key()] = true;
            }
            $lines[] = $grid->renderWithProbables($keys);
        }

        return implode("\n", $lines);
    }
}
