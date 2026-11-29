**File Name:** `expressions_matter.php`

**Task Description:**

Given three positive integers `a`, `b`, and `c` (`1 <= a, b, c <= 10`), return the largest number obtained after inserting the operators `+`, `*`, and parentheses `()`.

You cannot swap the order of the operands, and you may use the same operator more than once.

**Example:**

```php
Input:  a = 1, b = 2, c = 3
Output: 9 // (1 + 2) * 3 = 9

Input:  a = 1, b = 1, c = 1
Output: 3 // 1 + 1 + 1 = 3

Input:  a = 9, b = 1, c = 1
Output: 18 // 9 * (1 + 1) = 18
```

**Requirements:**

- Evaluate all valid operator and parenthesis combinations without reordering operands.
- Return the maximum result.
- Achieve **O(1)** time complexity and **O(1)** space complexity.
