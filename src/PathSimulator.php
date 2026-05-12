<?php

declare(strict_types=1);

/**
 * Simulates fixed-order moves: A steps North, B East, C South.
 * North decreases row index (row 0 is top).
 */
final class PathSimulator
{
    private const DELTA_NORTH = [-1, 0];
    private const DELTA_EAST = [0, 1];
    private const DELTA_SOUTH = [1, 0];

    public function __construct(private readonly Grid $grid)
    {
    }

    /**
     * @return array{0: bool, 1: list<Position>, 2?: string} [ok, visited ordered unique cells, error?]
     */
    public function simulate(int $northSteps, int $eastSteps, int $southSteps): array
    {
        $current = $this->grid->start();
        /** @var array<string, Position> */
        $visited = [];
        $visited[$current->key()] = $current;

        $segments = [
            ['label' => 'North', 'steps' => $northSteps, 'delta' => self::DELTA_NORTH],
            ['label' => 'East', 'steps' => $eastSteps, 'delta' => self::DELTA_EAST],
            ['label' => 'South', 'steps' => $southSteps, 'delta' => self::DELTA_SOUTH],
        ];

        foreach ($segments as $seg) {
            for ($i = 0; $i < $seg['steps']; $i++) {
                $next = $current->add($seg['delta'][0], $seg['delta'][1]);
                if (!$this->grid->inBounds($next)) {
                    return [false, array_values($visited), sprintf(
                        'Out of bounds after %s move %d/%d (to row %d, col %d).',
                        $seg['label'],
                        $i + 1,
                        $seg['steps'],
                        $next->row + 1,
                        $next->col + 1
                    )];
                }
                if (!$this->grid->isWalkable($next)) {
                    return [false, array_values($visited), sprintf(
                        'Blocked by obstacle after %s move %d/%d (cell %s at row %d, col %d).',
                        $seg['label'],
                        $i + 1,
                        $seg['steps'],
                        $this->grid->cellAt($next),
                        $next->row + 1,
                        $next->col + 1
                    )];
                }
                $current = $next;
                $visited[$current->key()] = $current;
            }
        }

        return [true, array_values($visited), null];
    }
}
