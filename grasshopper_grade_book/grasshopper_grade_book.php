<?php

function getGrade(int $a, int $b, int $c): string {
    $average = ($a + $b + $c) / 3;

    if ($average >= 90) {
        return 'A';
    }
    if ($average >= 80) {
        return 'B';
    }
    if ($average >= 70) {
        return 'C';
    }
    if ($average >= 60) {
        return 'D';
    }

    return 'F';
}

// Test example
echo getGrade(95, 90, 93) . "\n";  // A
echo getGrade(70, 70, 100) . "\n"; // B
echo getGrade(44, 55, 52) . "\n";  // F
