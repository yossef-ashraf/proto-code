**File Name:** `students_final_grade.php`

**Task Description:**

Create a function `finalGrade` that calculates the final grade of a student based on two parameters: `exam` (score from 0 to 100) and `projects` (number of completed projects, 0 and above).

The final grade is determined as follows:
- `100`, if `exam > 90` or `projects > 10`.
- `90`, if `exam > 75` and `projects >= 5`.
- `75`, if `exam > 50` and `projects >= 2`.
- `0`, in all other cases.

**Example:**

```php
Input:  exam = 100, projects = 12
Output: 100

Input:  exam = 85, projects = 5
Output: 90

Input:  exam = 55, projects = 3
Output: 75

Input:  exam = 55, projects = 0
Output: 0
```

**Requirements:**

- Evaluate conditions in descending grade order (`100`, `90`, `75`, `0`).
- Achieve **O(1)** time complexity and **O(1)** space complexity.
