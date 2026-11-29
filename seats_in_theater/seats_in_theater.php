<?php

function seatsInTheater(int $nCols, int $nRows, int $col, int $row): int {
    return ($nCols - $col + 1) * ($nRows - $row);
}

// Test example
echo seatsInTheater(16, 11, 5, 3) . "\n"; // 96
echo seatsInTheater(1, 1, 1, 1) . "\n";   // 0
