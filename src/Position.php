<?php

declare(strict_types=1);

/**
 * Immutable integer coordinate. Internal storage is 0-based (row, col) with row 0 at the top.
 */
final class Position
{
    public function __construct(
        public readonly int $row,
        public readonly int $col,
    ) {
    }

    public function add(int $dRow, int $dCol): self
    {
        return new self($this->row + $dRow, $this->col + $dCol);
    }

    /** 1-based output (row, col) as shown in the assessment example. */
    public function toOneBasedTuple(): array
    {
        return [$this->row + 1, $this->col + 1];
    }

    public function equals(self $other): bool
    {
        return $this->row === $other->row && $this->col === $other->col;
    }

    public function key(): string
    {
        return $this->row . ',' . $this->col;
    }
}
