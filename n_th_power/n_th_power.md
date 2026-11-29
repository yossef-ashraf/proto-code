**File Name:** `n_th_power.php`

**Task Description:**

You are given an array with positive numbers and a non-negative integer `n`. Find the `n`-th power of the element at index `n` in the array. If `n` is outside the bounds of the array, return `-1`.

**Example:**

```php
Input:  array = [1, 2, 3, 4], n = 2
Output: 9 // 3^2 = 9

Input:  array = [1, 2, 3], n = 3
Output: -1 // Index 3 is out of bounds
```

**Requirements:**

- Check if index `n` is within `[0, count($array) - 1]`.
- Return `-1` if `n` is out of bounds; otherwise return `$array[$n] ** $n`.
- Achieve **O(1)** time complexity and **O(1)** space complexity.
