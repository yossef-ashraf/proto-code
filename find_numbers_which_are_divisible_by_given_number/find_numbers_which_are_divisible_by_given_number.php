<?php

function divisibleBy(array $numbers, int $divisor): array {
    $result = [];

    foreach ($numbers as $num) {
        if ($num % $divisor === 0) {
            $result[] = $num;
        }
    }

    return $result;
}

// Test example
print_r(divisibleBy([1, 2, 3, 4, 5, 6], 2)); // [2, 4, 6]
print_r(divisibleBy([0, 1, 2, 3, 4, 5, 6], 4)); // [0, 4]
