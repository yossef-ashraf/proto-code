<?php

function greet(string $name): string {
    return "Hello, $name how are you doing today?";
}

// Test example
echo greet("Ryan") . "\n"; // Hello, Ryan how are you doing today?
echo greet("Shingles") . "\n"; // Hello, Shingles how are you doing today?
