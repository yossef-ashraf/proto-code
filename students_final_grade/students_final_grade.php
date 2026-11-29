<?php

function finalGrade(int $exam, int $projects): int {
    if ($exam > 90 || $projects > 10) {
        return 100;
    }
    if ($exam > 75 && $projects >= 5) {
        return 90;
    }
    if ($exam > 50 && $projects >= 2) {
        return 75;
    }

    return 0;
}

// Test example
echo finalGrade(100, 12) . "\n"; // 100
echo finalGrade(85, 5) . "\n";   // 90
echo finalGrade(55, 3) . "\n";   // 75
echo finalGrade(55, 0) . "\n";   // 0
