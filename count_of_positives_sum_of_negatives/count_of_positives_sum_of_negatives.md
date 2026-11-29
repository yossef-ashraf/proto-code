**File Name:** `count_of_positives_sum_of_negatives.php`

**Task Description:**

Given an array of integers, return an array where the first element is the count of positive numbers and the second element is the sum of negative numbers. `0` is neither positive nor negative.

If the input is an empty array or `null`, return an empty array.

**Example:**

```php
Input:  [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, -11, -12, -13, -14, -15]
Output: [10, -65]

Input:  []
Output: []
```

**Requirements:**

- Return `[]` if the input array is empty or `null`.
- Count positive numbers (`> 0`) and sum negative numbers (`< 0`), ignoring `0`.
- Achieve **O(n)** time complexity and **O(1)** extra space complexity.
