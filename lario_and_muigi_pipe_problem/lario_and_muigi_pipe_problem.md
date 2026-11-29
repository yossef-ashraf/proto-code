**File Name:** `lario_and_muigi_pipe_problem.php`

**Task Description:**

Given a list of unique `numbers` sorted in ascending order, return a new list where the values increment by `1` for each index from the minimum value up to the maximum value (both inclusive).

**Example:**

```php
Input:  [1, 3, 5, 6, 7, 8]
Output: [1, 2, 3, 4, 5, 6, 7, 8]

Input:  [-1, 4]
Output: [-1, 0, 1, 2, 3, 4]
```

**Requirements:**

- Fill all missing integer values between the minimum and maximum elements.
- Preserve ascending order with step `1`.
- Achieve **O(k)** time complexity and **O(k)** space complexity, where `k = max - min + 1`.
