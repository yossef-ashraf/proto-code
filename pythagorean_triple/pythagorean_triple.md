**File Name:** `pythagorean_triple.php`

**Task Description:**

Given an unsorted array of 3 positive integers `[n1, n2, n3]`, determine whether it is possible to form a Pythagorean Triple using those 3 integers such that `a^2 + b^2 = c^2`.

**Example:**

```php
Input:  [5, 3, 4]
Output: true // 3^2 + 4^2 = 5^2 (9 + 16 = 25)

Input:  [13, 12, 5]
Output: true // 5^2 + 12^2 = 13^2 (25 + 144 = 169)

Input:  [100, 3, 999]
Output: false
```

**Requirements:**

- Sort the three integers in ascending order so the largest value is `c`.
- Check whether `a^2 + b^2 === c^2`.
- Achieve **O(1)** time complexity and **O(1)** space complexity.
