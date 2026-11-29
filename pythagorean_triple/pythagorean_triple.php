<?php

function pythagoreanTriple(array $integers): bool {
    sort($integers);
    return ($integers[0] ** 2 + $integers[1] ** 2) === ($integers[2] ** 2);
}

// Test example
var_dump(pythagoreanTriple([5, 3, 4]));     // bool(true)
var_dump(pythagoreanTriple([13, 12, 5]));   // bool(true)
var_dump(pythagoreanTriple([100, 3, 999])); // bool(false)
