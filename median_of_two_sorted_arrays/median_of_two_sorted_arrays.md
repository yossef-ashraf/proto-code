**File Name:** `median_of_two_sorted_arrays.php`

**Task Description:**

Given two sorted arrays `nums1` and `nums2` of size `m` and `n` respectively, return the median of the two sorted arrays.

Constraints:
- `nums1.length == m`
- `nums2.length == n`
- `0 <= m <= 1000`
- `0 <= n <= 1000`
- `1 <= m + n <= 2000`
- `-10^6 <= nums1[i], nums2[i] <= 10^6`

**Example:**

```php
Input:  nums1 = [1, 3], nums2 = [2]
Output: 2.00000 // Merged array = [1, 2, 3], median is 2

Input:  nums1 = [1, 2], nums2 = [3, 4]
Output: 2.50000 // Merged array = [1, 2, 3, 4], median is (2 + 3) / 2 = 2.5
```

**Requirements:**

- Merge both sorted arrays and sort the combined array (`array_merge` + `sort`).
- Return the middle element if the total count is odd, or the average of the two middle elements if even.
- Current implementation achieves **O((m + n) log(m + n))** time complexity and **O(m + n)** space complexity (problem target: **O(log(m + n))** using binary search).
