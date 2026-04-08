<?php
// search.php — AJAX endpoint: query products table, return JSON array
header('Content-Type: application/json; charset=UTF-8');

require 'db_connect.php';

$query    = trim($_GET['q']   ?? '');
$category = trim($_GET['cat'] ?? '');

// Build SQL dynamically — always use prepared statements
$sql    = "SELECT id, name, category, price FROM products WHERE 1=1";
$params = [];
$types  = "";

if ($query !== '') {
    $sql     .= " AND name LIKE ?";
    $params[] = "%{$query}%";
    $types   .= "s";
}

if ($category !== '') {
    $sql     .= " AND category = ?";
    $params[] = $category;
    $types   .= "s";
}

$sql .= " ORDER BY name ASC LIMIT 50";

$stmt = mysqli_prepare($conn, $sql);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result   = mysqli_stmt_get_result($stmt);
$products = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = [
        'id'       => (int)    $row['id'],
        'name'     => (string) $row['name'],
        'category' => (string) $row['category'],
        'price'    => (float)  $row['price'],
    ];
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

echo json_encode($products, JSON_UNESCAPED_UNICODE);
?>
