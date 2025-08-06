<?php
require 'db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=assets_backup_' . date('Ymd_His') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Code', 'Name', 'Type', 'Status', 'Quantity', 'Price']);

$result = $conn->query("SELECT * FROM assets");
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['id'],
        $row['code'],
        $row['name'],
        $row['type'],
        $row['status'],
        $row['quantity'],
        $row['price']
    ]);
}
fclose($output);
exit; 