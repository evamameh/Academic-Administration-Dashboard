<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Database connection
$dsn = "mysql:host=localhost;dbname=usjr;charset=utf8";
$username = "root";
$password = "root";

try {
    $db = new PDO($dsn, $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed: " . $e->getMessage()]);
    exit();
}

$requestBody = file_get_contents('php://input');
$data = json_decode($requestBody, true);

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($data['studid'])) {
    $studid = $data['studid'];

    $query = "DELETE FROM students WHERE studid = :studid";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':studid', $studid, PDO::PARAM_INT);

    try {
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "Student deleted successfully."]);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Failed to delete the student."]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["message" => "Error: " . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Invalid request or missing student ID."]);
}
?>
