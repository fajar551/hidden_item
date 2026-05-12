<?php

declare(strict_types=1);

/**
 * Rectangular ASCII grid: '#' obstacle, '.' clear, 'X' start (walkable).
 * Bounds checks and cell queries are centralized here.
 */
final class Grid
{
    /** @var list<list<string>> */
    private array $cells;

    private ?Position $start = null;

    /**
     * @param list<list<string>> $rows Each row is a list of single-character tokens
     */
    public function __construct(array $rows)
    {
        $this->cells = $rows;
        $this->start = $this->findStart();
    }

    /**
     * Parse multiline string; supports ". . #" or ".#X" per row.
     */
    public static function fromString(string $raw): self
    {
        $lines = preg_split("/\r\n|\n|\r/", trim($raw)) ?: [];
        $rows = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (str_contains($line, ' ')) {
                $rows[] = array_values(array_filter(preg_split('/\s+/', $line) ?: [], static fn (string $t): bool => $t !== ''));
            } else {
                $rows[] = str_split($line);
            }
        }

        return new self($rows);
    }

    public function height(): int
    {
        return count($this->cells);
    }

    public function width(): int
    {
        return $this->height() === 0 ? 0 : count($this->cells[0]);
    }

    public function start(): Position
    {
        if ($this->start === null) {
            throw new RuntimeException('Grid must contain exactly one starting position X.');
        }

        return $this->start;
    }

    public function inBounds(Position $p): bool
    {
        return $p->row >= 0 && $p->col >= 0 && $p->row < $this->height() && $p->col < $this->width();
    }

    public function cellAt(Position $p): string
    {
        return $this->cells[$p->row][$p->col];
    }

    /** Treat X as walkable floor for movement checks. */
    public function isWalkable(Position $p): bool
    {
        if (!$this->inBounds($p)) {
            return false;
        }

        $c = $this->cellAt($p);

        return $c === '.' || $c === 'X';
    }

    /** Clear path tile (candidate hidden item cell), excluding the start marker. */
    public function isClearPathCandidate(Position $p): bool
    {
        return $this->inBounds($p) && $this->cellAt($p) === '.';
    }

    /**
     * @return list<Position>
     */
    public function allClearPathCandidates(): array
    {
        $out = [];
        for ($r = 0; $r < $this->height(); $r++) {
            for ($c = 0; $c < $this->width(); $c++) {
                $pos = new Position($r, $c);
                if ($this->isClearPathCandidate($pos)) {
                    $out[] = $pos;
                }
            }
        }

        return $out;
    }

    private function findStart(): ?Position
    {
        $found = null;
        for ($r = 0; $r < $this->height(); $r++) {
            for ($c = 0; $c < $this->width(); $c++) {
                if ($this->cells[$r][$c] === 'X') {
                    if ($found !== null) {
                        throw new InvalidArgumentException('Grid must contain at most one X.');
                    }
                    $found = new Position($r, $c);
                }
            }
        }

        return $found;
    }

    /**
     * Render grid for CLI; probable positions are shown as '$' (bonus output).
     *
     * @param array<string, true> $probableKeys keys from Position::key()
     */
    public function renderWithProbables(array $probableKeys): string
    {
        $lines = [];
        for ($r = 0; $r < $this->height(); $r++) {
            $tokens = [];
            for ($c = 0; $c < $this->width(); $c++) {
                $p = new Position($r, $c);
                $ch = $this->cellAt($p);
                if ($ch === '.' && isset($probableKeys[$p->key()])) {
                    $tokens[] = '$';
                } else {
                    $tokens[] = $ch;
                }
            }
            $lines[] = implode(' ', $tokens);
        }

        return implode("\n", $lines);
    }
}
