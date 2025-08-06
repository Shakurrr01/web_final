<?php
require 'db.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'fetch') {
    $result = $conn->query('SELECT * FROM assets ORDER BY id DESC');
    $assets = [];
    while ($row = $result->fetch_assoc()) {
        $assets[] = $row;
    }
    echo json_encode($assets);
    exit;
}

if ($action === 'add') {
    $code = $conn->real_escape_string($_POST['code']);
    $name = $conn->real_escape_string($_POST['name']);
    $type = $conn->real_escape_string($_POST['type']);
    $status = $conn->real_escape_string($_POST['status']);
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];
    $conn->query("INSERT INTO assets (code, name, type, status, quantity, price) VALUES ('$code', '$name', '$type', '$status', $quantity, $price)");
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'edit') {
    $id = (int)$_POST['id'];
    $code = $conn->real_escape_string($_POST['code']);
    $name = $conn->real_escape_string($_POST['name']);
    $type = $conn->real_escape_string($_POST['type']);
    $status = $conn->real_escape_string($_POST['status']);
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];
    $conn->query("UPDATE assets SET code='$code', name='$name', type='$type', status='$status', quantity=$quantity, price=$price WHERE id=$id");
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM assets WHERE id=$id");
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['error' => 'Invalid action']);
