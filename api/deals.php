<?php
// api/deals.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$action = $_GET['action'] ?? 'list';

switch($action) {
    case 'list':
        $stmt = $db->query("
            SELECT d.*, u.name as brand_name 
            FROM deals d 
            JOIN users u ON d.brand_id = u.id 
            WHERE d.status = 'active' 
            ORDER BY d.created_at DESC
        ");
        $deals = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($deals);
        break;
        
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            // Add authentication check here
            $stmt = $db->prepare("INSERT INTO deals (brand_id, title, budget, platform, description) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$input['brand_id'], $input['title'], $input['budget'], $input['platform'], $input['description']])) {
                echo json_encode(['message' => 'Deal created', 'deal_id' => $db->lastInsertId()]);
            }
        }
        break;
}
?>