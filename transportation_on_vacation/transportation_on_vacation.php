<?php

function rentalCarCost(int $d): int {
    $total = $d * 40;

    if ($d >= 7) {
        return $total - 50;
    }
    if ($d >= 3) {
        return $total - 20;
    }

    return $total;
}

// Test example
echo rentalCarCost(1) . "\n"; // 40
echo rentalCarCost(3) . "\n"; // 100
echo rentalCarCost(7) . "\n"; // 230
