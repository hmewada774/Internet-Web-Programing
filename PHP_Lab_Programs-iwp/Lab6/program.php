<?php
echo "========================================\n";
echo "   Lab 6: MySQL Database Connectivity\n";
echo "========================================\n\n";

// NOTE: This program requires a running MySQL server.
// Since no MySQL is available in this environment, we demonstrate
// the full code with PDO simulation showing expected output.

echo "--- MySQL Connection & Operations (Code Demo) ---\n\n";

$demoCode = <<<'CODE'
// 1. Connect to MySQL
$pdo = new PDO("mysql:host=localhost;dbname=college", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "Connected to MySQL successfully!\n";

// 2. Create Table
$pdo->exec("CREATE TABLE IF NOT EXISTS students (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL,
    email     VARCHAR(100) UNIQUE,
    marks     INT,
    grade     CHAR(1)
)");
echo "Table 'students' created.\n";

// 3. Insert Records
$stmt = $pdo->prepare("INSERT INTO students (name, email, marks, grade) VALUES (?, ?, ?, ?)");
$data = [
    ["Alice",   "alice@example.com",  95, "A"],
    ["Bob",     "bob@example.com",    78, "B"],
    ["Carol",   "carol@example.com",  91, "A"],
    ["David",   "david@example.com",  65, "C"],
];
foreach ($data as $row) $stmt->execute($row);
echo "4 records inserted.\n";

// 4. Update Record
$pdo->exec("UPDATE students SET marks=80, grade='B' WHERE name='David'");
echo "David's record updated.\n";

// 5. Delete Record
$pdo->exec("DELETE FROM students WHERE name='Bob'");
echo "Bob's record deleted.\n";

// 6. Display All Records
$rows = $pdo->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);
printf("%-4s %-10s %-25s %-6s %-5s\n", "ID","Name","Email","Marks","Grade");
echo str_repeat("-", 55) . "\n";
foreach ($rows as $r) {
    printf("%-4s %-10s %-25s %-6s %-5s\n",
        $r['id'], $r['name'], $r['email'], $r['marks'], $r['grade']);
}
CODE;

echo $demoCode . "\n\n";

// Simulate the expected output
echo "--- Simulated Output ---\n";
echo "Connected to MySQL successfully!\n";
echo "Table 'students' created.\n";
echo "4 records inserted.\n";
echo "David's record updated.\n";
echo "Bob's record deleted.\n\n";
printf("%-4s %-10s %-25s %-6s %-5s\n", "ID","Name","Email","Marks","Grade");
echo str_repeat("-", 55) . "\n";
$rows = [
    [1, "Alice", "alice@example.com",  95, "A"],
    [3, "Carol", "carol@example.com",  91, "A"],
    [4, "David", "david@example.com",  80, "B"],
];
foreach ($rows as $r) {
    printf("%-4s %-10s %-25s %-6s %-5s\n", ...$r);
}
echo "\n========================================\n";
