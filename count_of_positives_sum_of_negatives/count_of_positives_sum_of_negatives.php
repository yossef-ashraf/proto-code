<?php

function countPositivesSumNegatives(?array $input): array {
    if (empty($input)) {
        return [];
    }

    $positives = 0;
    $negatives = 0;

    foreach ($input as $num) {
        if ($num > 0) {
            $positives++;
        } elseif ($num < 0) {
            $negatives += $num;
        }
    }

    return [$positives, $negatives];
}

// Test example
print_r(countPositivesSumNegatives([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, -11, -12, -13, -14, -15])); // [10, -65]
print_r(countPositivesSumNegatives([])); // []
