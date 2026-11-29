**File Name:** `transportation_on_vacation.php`

**Task Description:**

Every day you rent a car costs `$40`. If you rent the car for 7 or more days, you get `$50` off your total. Alternatively, if you rent the car for 3 or more days, you get `$20` off your total.

Write a function that calculates the total rental cost for `d` days.

**Example:**

```php
Input:  d = 1
Output: 40

Input:  d = 3
Output: 100 // (3 * 40) - 20 = 100

Input:  d = 7
Output: 230 // (7 * 40) - 50 = 230
```

**Requirements:**

- Multiply the number of days by `40`.
- Apply `$50` discount for `7+` days, or `$20` discount for `3-6` days.
- Achieve **O(1)** time complexity and **O(1)** space complexity.
