**File Name:** `total_amount_of_points.php`

**Task Description:**

Our football team has finished the championship. Match results are recorded in an array of strings in the format `"x:y"`, where `x` is our team's score and `y` is the opponent's score.

Points are awarded for each match as follows:
- If `x > y`: 3 points (win)
- If `x < y`: 0 points (loss)
- If `x == y`: 1 point (tie)

Return the total number of points our team earned in the championship.

**Example:**

```php
Input:  ["3:1", "2:2", "0:1"]
Output: 4 // 3 + 1 + 0 = 4
```

**Requirements:**

- Parse `x` and `y` from each `"x:y"` match string.
- Accumulate points according to the win/tie/loss rules.
- Achieve **O(n)** time complexity and **O(1)** space complexity.
