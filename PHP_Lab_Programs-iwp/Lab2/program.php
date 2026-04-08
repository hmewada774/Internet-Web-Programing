<?php
echo "========================================\n";
echo "   Lab 2: PHP Functions Implementation\n";
echo "========================================\n\n";

// Factorial Function
function factorial($n) {
    if ($n < 0) return "Invalid";
    if ($n == 0 || $n == 1) return 1;
    return $n * factorial($n - 1);
}

// Prime Check Function
function isPrime($n) {
    if ($n < 2) return false;
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
    }
    return true;
}

// String Reversal Function
function reverseString($str) {
    return strrev($str);
}

// --- Factorial ---
echo "--- Factorial ---\n";
$testNums = [0, 1, 5, 7, 10];
foreach ($testNums as $n) {
    echo "  factorial($n) = " . factorial($n) . "\n";
}

// --- Prime Check ---
echo "\n--- Prime Number Check ---\n";
$testNums2 = [1, 2, 3, 4, 13, 17, 20, 29];
foreach ($testNums2 as $n) {
    $result = isPrime($n) ? "Prime" : "Not Prime";
    echo "  $n => $result\n";
}

// --- String Reversal ---
echo "\n--- String Reversal ---\n";
$strings = ["Hello", "PHP", "Bhilai", "OpenAI"];
foreach ($strings as $s) {
    echo "  reverseString(\"$s\") = \"" . reverseString($s) . "\"\n";
}
echo "\n========================================\n";
