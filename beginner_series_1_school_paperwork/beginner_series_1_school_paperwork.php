<?php

function paperwork(int $n, int $m): int {
    if ($n < 0 || $m < 0) {
        return 0;
    }

    return $n * $m;
}

// Test example
echo paperwork(5, 5) . "\n";  // 25
echo paperwork(-5, 5) . "\n"; // 0
echo paperwork(5, 0) . "\n";  // 0
