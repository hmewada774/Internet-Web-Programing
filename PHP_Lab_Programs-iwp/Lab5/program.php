<?php
echo "========================================\n";
echo "   Lab 5: Date and Time Application\n";
echo "========================================\n\n";

// --- Current Date & Time ---
echo "--- Current Date & Time ---\n";
$now = new DateTime();
echo "  Date & Time : " . $now->format("d-m-Y H:i:s") . "\n";
echo "  Day         : " . $now->format("l") . "\n";
echo "  Month       : " . $now->format("F") . " (" . $now->format("m") . ")\n";
echo "  Year        : " . $now->format("Y") . "\n";
echo "  Time (12hr) : " . $now->format("h:i:s A") . "\n";
echo "  Timestamp   : " . $now->getTimestamp() . "\n\n";

// --- Age Calculator ---
echo "--- Age Calculator ---\n";
$dobs = [
    "2000-06-15",
    "1995-12-01",
    "2003-03-22",
];
foreach ($dobs as $dob) {
    $birthDate = new DateTime($dob);
    $age = $now->diff($birthDate);
    echo "  DOB: $dob => Age: " . $age->y . " years, " . $age->m . " months, " . $age->d . " days\n";
}

echo "\n--- Separate Day, Month, Year ---\n";
$sampleDates = ["2024-08-15", "1947-08-15", "2026-01-26"];
foreach ($sampleDates as $d) {
    $dt = new DateTime($d);
    echo "  $d => Day: " . $dt->format("d") . ", Month: " . $dt->format("F") . ", Year: " . $dt->format("Y") . "\n";
}

echo "\n========================================\n";
