**File Name:** `grasshopper_grade_book.php`

**Task Description:**

Complete the function so that it finds the average of the three scores passed to it and returns the letter grade associated with that score:

- `90 <= score <= 100` -> `'A'`
- `80 <= score < 90` -> `'B'`
- `70 <= score < 80` -> `'C'`
- `60 <= score < 70` -> `'D'`
- `0 <= score < 60` -> `'F'`

**Example:**

```php
Input:  95, 90, 93
Output: "A"

Input:  70, 70, 100
Output: "B"

Input:  44, 55, 52
Output: "F"
```

**Requirements:**

- Calculate the arithmetic mean of the three scores.
- Map the average to the corresponding letter grade.
- Achieve **O(1)** time complexity and **O(1)** space complexity.
