<?php
// api/apply.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

$database = new Database();
$db = $database->getConnection();

$stmt = $db->prepare("INSERT INTO applications (deal_id, creator_id, message) VALUES (?, ?, ?)");
if ($stmt->execute([$input['deal_id'], $input['creator_id'], $input['message']])) {
    echo json_encode(['message' => 'Application submitted successfully']);
} else {
    echo json_encode(['message' => 'Failed to apply']);
}
?>