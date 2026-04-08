<?php
echo "========================================\n";
echo "   Lab 4: File Handling System\n";
echo "========================================\n\n";

$filename = __DIR__ . "/data.txt";

// --- Create and Write ---
echo "--- Step 1: Create & Write to file ---\n";
$fp = fopen($filename, "w");
fwrite($fp, "Student 1: Alice | Grade: A | Marks: 95\n");
fwrite($fp, "Student 2: Bob   | Grade: B | Marks: 78\n");
fwrite($fp, "Student 3: Carol | Grade: A | Marks: 91\n");
fclose($fp);
echo "File created and data written.\n\n";

// --- Read and Display ---
echo "--- Step 2: Read file contents ---\n";
$content = file_get_contents($filename);
echo $content;

// --- Append ---
echo "\n--- Step 3: Append new data ---\n";
$fp = fopen($filename, "a");
fwrite($fp, "Student 4: David | Grade: C | Marks: 65\n");
fwrite($fp, "Student 5: Eva   | Grade: A | Marks: 98\n");
fclose($fp);
echo "New data appended.\n\n";

// --- Read again ---
echo "--- Step 4: File contents after append ---\n";
$lines = file($filename);
foreach ($lines as $lineNum => $line) {
    echo "  Line " . ($lineNum + 1) . ": " . trim($line) . "\n";
}

echo "\nTotal lines: " . count($lines) . "\n";
echo "File size : " . filesize($filename) . " bytes\n";

// Cleanup
unlink($filename);
echo "\n========================================\n";
