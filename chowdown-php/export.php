<?php
include 'db.php';
requireAdmin();
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="chowdown-inventory.csv"');
$filename = 'chowdown-inventory.csv';
$output = fopen('php://output', 'w');
fputcsv($output, ['Item Code', 'Name', 'Category', 'Unit Price (R)', 'Stock Count']);
$result = $mysqli->query('SELECT item_code, name, category, price, stock FROM inventory ORDER BY id DESC');
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['item_code'], $row['name'], $row['category'], $row['price'], $row['stock']]);
}
fclose($output);
exit;
