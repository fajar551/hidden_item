<?php

declare(strict_types=1);

/**
 * Resolves which '.' cells could hide the item.
 *
 * Model: the hidden item occupies exactly one clear cell and behaves like an invisible wall.
 * The player completed the full North A → East B → South C sequence successfully on the real
 * grid, so the item cannot lie on any cell the player must traverse. Any other '.' cell is
 * still a possible hiding place.
 */
final class HiddenItemResolver
{
    public function __construct(
        private readonly Grid $grid,
        private readonly PathSimulator $simulator,
    ) {
    }

    /**
     * @return array{0: bool, 1: list<Position>, 2?: string} ok, probables sorted, error message
     */
    public function resolve(int $a, int $b, int $c): array
    {
        [$ok, $visited, $err] = $this->simulator->simulate($a, $b, $c);
        if (!$ok) {
            return [false, [], $err ?? 'Movement failed.'];
        }

        $visitedKeys = [];
        foreach ($visited as $p) {
            $visitedKeys[$p->key()] = true;
        }

        $probables = [];
        foreach ($this->grid->allClearPathCandidates() as $p) {
            if (!isset($visitedKeys[$p->key()])) {
                $probables[] = $p;
            }
        }

        usort($probables, static function (Position $x, Position $y): int {
            if ($x->row !== $y->row) {
                return $x->row <=> $y->row;
            }

            return $x->col <=> $y->col;
        });

        return [true, $probables, null];
    }
}
