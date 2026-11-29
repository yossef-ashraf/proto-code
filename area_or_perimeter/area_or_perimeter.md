**File Name:** `area_or_perimeter.php`

**Task Description:**

You are given the `length` and `width` of a 4-sided polygon. The polygon can either be a rectangle or a square.

If it is a square (`length === width`), return its area. If it is a rectangle, return its perimeter.

**Example:**

```php
Input:  length = 6, width = 10
Output: 32 // 2 * (6 + 10) = 32

Input:  length = 3, width = 3
Output: 9  // 3 * 3 = 9
```

**Requirements:**

- Return `length * width` when `length === width`.
- Otherwise return `2 * (length + width)`.
- Achieve **O(1)** time complexity and **O(1)** space complexity.
