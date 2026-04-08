<?php
echo "========================================\n";
echo "   Lab 1: PHP Array Operations\n";
echo "========================================\n\n";

// Indexed Array
$fruits = ["Apple", "Banana", "Cherry", "Date", "Elderberry"];
echo "--- Indexed Array ---\n";
echo "Original: ";
foreach ($fruits as $f) echo "$f ";
echo "\n";

// Insertion
$fruits[] = "Fig";
echo "After Insert (Fig): ";
foreach ($fruits as $f) echo "$f ";
echo "\n";

// Deletion
unset($fruits[1]); // Remove Banana
$fruits = array_values($fruits); // Re-index
echo "After Delete (Banana): ";
foreach ($fruits as $f) echo "$f ";
echo "\n";

// Sorting
sort($fruits);
echo "After Sort: ";
foreach ($fruits as $f) echo "$f ";
echo "\n\n";

// Associative Array
$student = ["name" => "Ravi Kumar", "age" => 20, "grade" => "A", "city" => "Bhilai"];
echo "--- Associative Array ---\n";
echo "Student Details:\n";
foreach ($student as $key => $value) {
    echo "  $key => $value\n";
}

// Insert
$student["email"] = "ravi@example.com";
echo "After Insert (email): \n";
foreach ($student as $k => $v) echo "  $k => $v\n";

// Delete
unset($student["city"]);
echo "After Delete (city): \n";
foreach ($student as $k => $v) echo "  $k => $v\n";

// Sort by key
ksort($student);
echo "After ksort: \n";
foreach ($student as $k => $v) echo "  $k => $v\n";
echo "\n========================================\n";
