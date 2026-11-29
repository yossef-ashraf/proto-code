<?php

function expressionMatter(int $a, int $b, int $c): int {
    return max(
        $a + $b + $c,
        $a * $b * $c,
        $a + $b * $c,
        $a * $b + $c,
        ($a + $b) * $c,
        $a * ($b + $c)
    );
}

// Test example
echo expressionMatter(1, 2, 3) . "\n"; // 9
echo expressionMatter(1, 1, 1) . "\n"; // 3
echo expressionMatter(9, 1, 1) . "\n"; // 18
