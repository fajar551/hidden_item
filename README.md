# Hidden Item (PHP CLI)

Native PHP CLI for **TASK 2: HIDDEN ITEM**: the bundled **default map** is the official **8×6** layout from the brief (see `grids/task2-official.txt`). The player moves **A** steps **North**, then **B** **East**, then **C** **South**. The program prints every **probable** clear-path coordinate where the hidden item may lie, and (by default) the bonus grid with `$` markers.

## How to run

```bash
php hidden-item.php <A> <B> <C>
```

Optional:

- `--grid=path/to/file.txt` — load a custom grid (UTF-8 text).
- `--no-grid` — only print coordinates (skip bonus grid with `$` markers).

Examples:

```bash
php hidden-item.php 1 2 1
php hidden-item.php 2 3 1 --grid=grids/instruksi-match.txt
php hidden-item.php 1 1 1 --grid=grids/sample.txt
```

The first line uses the **official** default grid. The second line is a small alternate map that returns exactly `(2,3)` and `(3,3)` for `2 3 1` (useful for comparing with the Indonesian brief’s numeric example).

## Logic (brief)

- **Movement**: row `1` is the **top** of the map. **North** decreases the row index; **East** increases the column; **South** increases the row. `X` is treated as walkable ground (same as `.` for movement).
- **Invalid moves**: stepping **out of bounds** or onto `#` stops the simulation and yields an error (with which segment failed).
- **Possible item cells**: the item sits on exactly one `.` cell and blocks that cell like a wall. Because the player **did** finish the whole `A → B → C` route on the real map, the item cannot be on any `.` cell that lies on the **actual** step-by-step path (including the start cell’s tile type is `X`, not `.`, so it is not listed anyway). Every other `.` remains **possible** and is printed. In the bonus view, those cells are drawn as `$`.

## Output format

- Coordinates are **1-based** `(row, col)` with `row` counted from the top, matching the assessment example style.
- Bonus **Grid** section repeats the map with probable cells shown as `$` (start `X` and `#` stay as-is).

## Tests

```bash
php tests.php
```

## Project layout

- `hidden-item.php` — CLI entry.
- `src/` — small OOP core: `Grid`, `Position`, `PathSimulator`, `HiddenItemResolver`, `CliRenderer`.
- `grids/task2-official.txt` — default **TASK 2** map from the specification (`#` / `.` / `X`).
- `grids/` — additional sample grids for tests and demos.
