<?php
echo "========================================\n";
echo "   Lab 9: PHP with XML Processing\n";
echo "========================================\n\n";

$xmlFile = __DIR__ . "/students.xml";

// --- Create XML with DOMDocument ---
echo "--- Step 1: Create students.xml ---\n";
$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;

$root = $dom->createElement('students');
$dom->appendChild($root);

$studentsData = [
    ["101", "Alice Sharma",  "alice@example.com",  "Computer Science", "A"],
    ["102", "Bob Verma",     "bob@example.com",    "Mathematics",      "B"],
    ["103", "Carol Singh",   "carol@example.com",  "Physics",          "A"],
];

foreach ($studentsData as [$id, $name, $email, $dept, $grade]) {
    $student = $dom->createElement('student');
    $student->setAttribute('id', $id);
    $student->appendChild($dom->createElement('name',  $name));
    $student->appendChild($dom->createElement('email', $email));
    $student->appendChild($dom->createElement('dept',  $dept));
    $student->appendChild($dom->createElement('grade', $grade));
    $root->appendChild($student);
}

$dom->save($xmlFile);
echo "students.xml created with " . count($studentsData) . " records.\n\n";

// Show raw XML
echo "--- Step 2: Raw XML Content ---\n";
echo $dom->saveXML() . "\n";

// --- Add a Student Dynamically ---
echo "--- Step 3: Add student dynamically ---\n";
$dom->load($xmlFile);
$root = $dom->getElementsByTagName('students')->item(0);
$newStu = $dom->createElement('student');
$newStu->setAttribute('id', '104');
$newStu->appendChild($dom->createElement('name',  'David Patel'));
$newStu->appendChild($dom->createElement('email', 'david@example.com'));
$newStu->appendChild($dom->createElement('dept',  'Chemistry'));
$newStu->appendChild($dom->createElement('grade', 'C'));
$root->appendChild($newStu);
$dom->save($xmlFile);
echo "Student David Patel added.\n\n";

// --- Parse with SimpleXML ---
echo "--- Step 4: Parse and Display using SimpleXML ---\n";
$xml = simplexml_load_file($xmlFile);
printf("%-4s %-15s %-25s %-18s %-5s\n", "ID","Name","Email","Department","Grade");
echo str_repeat("-", 72) . "\n";
foreach ($xml->student as $s) {
    printf("%-4s %-15s %-25s %-18s %-5s\n",
        (string)$s['id'], $s->name, $s->email, $s->dept, $s->grade);
}

// Cleanup
unlink($xmlFile);
echo "\n========================================\n";
