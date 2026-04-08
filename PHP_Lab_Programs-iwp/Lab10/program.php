<?php
echo "========================================\n";
echo "   Lab 10: AJAX-Based Data Fetching\n";
echo "========================================\n\n";

// AJAX requires a web server & browser. Here we show the complete
// server-side PHP + client-side HTML/JS code with simulated output.

echo "--- Part A: Server-side PHP (search.php) ---\n";
$serverCode = <<<'CODE'
<?php
// search.php - Returns JSON for AJAX calls
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$pdo = new PDO("mysql:host=localhost;dbname=college", "root", "");
$query = isset($_GET['q']) ? trim($_GET['q']) : "";

$stmt = $pdo->prepare(
    "SELECT id, name, email, dept, marks FROM students
     WHERE name LIKE ? OR email LIKE ? ORDER BY name LIMIT 10"
);
$like = "%$query%";
$stmt->execute([$like, $like]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode(["status" => "ok", "count" => count($results), "data" => $results]);
CODE;
echo $serverCode . "\n\n";

echo "--- Part B: HTML + AJAX (index.html) ---\n";
$htmlCode = <<<'CODE'
<!DOCTYPE html>
<html>
<head>
  <title>Live Student Search</title>
  <style>
    body { font-family: Arial; padding: 20px; }
    input { padding: 8px; width: 300px; font-size: 16px; }
    table { border-collapse: collapse; margin-top: 15px; width: 100%; }
    th, td { border: 1px solid #ccc; padding: 8px 12px; }
    th { background: #4CAF50; color: white; }
    #status { color: gray; margin-top: 5px; }
  </style>
</head>
<body>
  <h2>Student Live Search (AJAX)</h2>
  <input type="text" id="searchBox" placeholder="Type student name or email..." oninput="fetchData()">
  <div id="status"></div>
  <table id="resultsTable">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Dept</th><th>Marks</th></tr></thead>
    <tbody id="resultsBody"></tbody>
  </table>

  <script>
    let timeout;
    function fetchData() {
      clearTimeout(timeout);
      timeout = setTimeout(() => {
        const q = document.getElementById('searchBox').value;
        document.getElementById('status').textContent = 'Searching...';
        fetch(`search.php?q=${encodeURIComponent(q)}`)
          .then(res => res.json())
          .then(json => {
            const tbody = document.getElementById('resultsBody');
            tbody.innerHTML = '';
            json.data.forEach(s => {
              tbody.innerHTML += `<tr>
                <td>${s.id}</td><td>${s.name}</td><td>${s.email}</td>
                <td>${s.dept}</td><td>${s.marks}</td>
              </tr>`;
            });
            document.getElementById('status').textContent = `${json.count} result(s) found.`;
          });
      }, 300);
    }
    fetchData(); // Load all on start
  </script>
</body>
</html>
CODE;
echo $htmlCode . "\n\n";

// Simulate AJAX response
echo "--- Simulated AJAX JSON Response (query='Al') ---\n";
$simulatedResponse = [
    "status" => "ok",
    "count"  => 1,
    "data"   => [
        ["id" => 1, "name" => "Alice Sharma", "email" => "alice@example.com", "dept" => "CS", "marks" => 95]
    ]
];
echo json_encode($simulatedResponse, JSON_PRETTY_PRINT) . "\n";
echo "\n========================================\n";
