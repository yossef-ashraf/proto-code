<?php

function index(array $array, int $n): int|float {
    if ($n < 0 || $n >= count($array)) {
        return -1;
    }

    return $array[$n] ** $n;
}

// Test example
echo index([1, 2, 3, 4], 2) . "\n"; // 9
echo index([1, 2, 3], 3) . "\n";    // -1
echo index([1, 2], 0) . "\n";       // 1
