<?php

function pipeFix(array $numbers): array {
    if (empty($numbers)) {
        return [];
    }

    return range($numbers[0], end($numbers));
}

// Test example
print_r(pipeFix([1, 3, 5, 6, 7, 8])); // [1, 2, 3, 4, 5, 6, 7, 8]
print_r(pipeFix([-1, 4]));           // [-1, 0, 1, 2, 3, 4]
