**File Name:** `find_numbers_which_are_divisible_by_given_number.php`

**Task Description:**

Complete the function that takes two arguments and returns all numbers in the array that are divisible by the given divisor. The first argument is an array of `numbers` and the second is the `divisor`.

**Example:**

```php
Input:  numbers = [1, 2, 3, 4, 5, 6], divisor = 2
Output: [2, 4, 6]
```

**Requirements:**

- Filter elements where `$num % $divisor === 0`.
- Preserve element order with sequential 0-based array keys.
- Achieve **O(n)** time complexity and **O(n)** space complexity.
