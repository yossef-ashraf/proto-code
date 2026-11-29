<?php

function points(array $games): int {
    $total = 0;

    foreach ($games as $game) {
        [$x, $y] = explode(':', $game);
        $ourScore = (int) $x;
        $oppScore = (int) $y;

        if ($ourScore > $oppScore) {
            $total += 3;
        } elseif ($ourScore === $oppScore) {
            $total += 1;
        }
    }

    return $total;
}

// Test example
echo points(["3:1", "2:2", "0:1"]) . "\n"; // 4
echo points(["1:0", "2:0", "3:0", "4:0", "2:1", "3:1", "4:1", "3:2", "4:2", "4:3"]) . "\n"; // 30
