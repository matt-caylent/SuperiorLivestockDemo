<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../database.php';

$db = new Database();
$conn = $db->getConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $result = $conn->query("SELECT * FROM todos ORDER BY created_at DESC");
        $todos = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $stmt = $conn->prepare("INSERT INTO todos (title) VALUES (?)");
        $stmt->bindValue(1, $input['title'], SQLITE3_TEXT);
        $stmt->execute();
        echo json_encode(['id' => $conn->lastInsertRowID()]);
        break;
        
    case 'PUT':
        $id = $_GET['id'];
        $input = json_decode(file_get_contents('php://input'), true);
        $stmt = $conn->prepare("UPDATE todos SET completed = ? WHERE id = ?");
        $stmt->bindValue(1, $input['completed'], SQLITE3_INTEGER);
        $stmt->bindValue(2, $id, SQLITE3_INTEGER);
        $stmt->execute();
        echo json_encode(['success' => true]);
        break;
        
    case 'DELETE':
        $id = $_GET['id'];
        $stmt = $conn->prepare("DELETE FROM todos WHERE id = ?");
        $stmt->bindValue(1, $id, SQLITE3_INTEGER);
        $stmt->execute();
        echo json_encode(['success' => true]);
        break;
}
?>