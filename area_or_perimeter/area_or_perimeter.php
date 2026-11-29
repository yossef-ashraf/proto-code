<?php

function areaOrPerimeter(int $l, int $w): int {
    return ($l === $w) ? ($l * $w) : (2 * ($l + $w));
}

// Test example
echo areaOrPerimeter(6, 10) . "\n"; // 32
echo areaOrPerimeter(3, 3) . "\n";  // 9
