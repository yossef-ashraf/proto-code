**File Name:** `add_two_numbers.php`

**Task Description:**

You are given two non-empty linked lists representing two non-negative integers. The digits are stored in reverse order, and each of their nodes contains a single digit. Add the two numbers and return the sum as a linked list.

You may assume the two numbers do not contain any leading zero, except the number `0` itself.

**Example:**

```php
Input:  l1 = [2, 4, 3], l2 = [5, 6, 4]
Output: [7, 0, 8] // 342 + 465 = 807

Input:  l1 = [0], l2 = [0]
Output: [0]

Input:  l1 = [9, 9, 9, 9, 9, 9, 9], l2 = [9, 9, 9, 9]
Output: [8, 9, 9, 9, 0, 0, 0, 1] // 9999999 + 9999 = 10009998
```

**Requirements:**

- Traverse both linked lists simultaneously from least-significant digit to most-significant digit using a **Dummy Head** node.
- Track the **carry** (`intdiv($sum, 10)`) and append `$sum % 10` at each step while either list has nodes or `carry > 0`.
- Achieve **O(max(m, n))** time complexity and **O(max(m, n))** space complexity for the output list (**O(1)** extra auxiliary space).
