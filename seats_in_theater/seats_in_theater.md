**File Name:** `seats_in_theater.php`

**Task Description:**

Given the total number of columns `nCols` and rows `nRows` in a theater, along with your 1-indexed column `col` and row `row`, return the number of people sitting strictly behind you and in your column or in the columns to your left (assuming all seats are occupied).

**Example:**

```php
Input:  nCols = 16, nRows = 11, col = 5, row = 3
Output: 96 // (16 - 5 + 1) * (11 - 3) = 12 * 8 = 96
```

**Requirements:**

- Count columns from your column to the rightmost edge (`nCols - col + 1`).
- Count rows strictly behind your row (`nRows - row`).
- Achieve **O(1)** time complexity and **O(1)** space complexity.
