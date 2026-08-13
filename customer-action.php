<?php
header('Content-Type: application/json');
include_once "connect.php";

$action = $_POST['action'] ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || !in_array($action, ['update', 'delete'], true)) { http_response_code(400); echo json_encode(['success' => false, 'message' => 'Invalid request.']); exit; }

if ($action === 'delete') {
    $stmt = $con->prepare('DELETE FROM customer WHERE CustomerID = ?');
    $stmt->bind_param('i', $id);
} else {
    $customer = trim($_POST['customer'] ?? ''); $contact = trim($_POST['contact'] ?? ''); $address = trim($_POST['address'] ?? ''); $city = trim($_POST['city'] ?? ''); $postal = trim($_POST['postal'] ?? ''); $country = trim($_POST['country'] ?? '');
    if ($customer === '') { http_response_code(400); echo json_encode(['success' => false, 'message' => 'Customer name is required.']); exit; }
    $stmt = $con->prepare('UPDATE customer SET CustomerName = ?, ContactName = ?, Address = ?, City = ?, PostalCode = ?, Country = ? WHERE CustomerID = ?');
    $stmt->bind_param('ssssssi', $customer, $contact, $address, $city, $postal, $country, $id);
}
if (!$stmt || !$stmt->execute()) { http_response_code(500); echo json_encode(['success' => false, 'message' => 'Unable to save this customer.']); exit; }
echo json_encode(['success' => true]);
