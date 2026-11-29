<?php

function sum(array $a): int|float {
    return array_sum($a);
}

// Test example
echo sum([1, 5.2, 4, 0, -1]) . "\n"; // 9.2
echo sum([-2.398]) . "\n";           // -2.398
echo sum([]) . "\n";                 // 0
