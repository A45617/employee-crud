<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config/database.php';

$database = new Database();
$db       = $database->getConnection();
$method   = $_SERVER['REQUEST_METHOD'];
$id       = isset($_GET['id']) ? intval($_GET['id']) : null;

switch ($method) {

    // ─── READ ALL or READ ONE ──────────────────────────────────────────────
    case 'GET':
        if ($id) {
            $stmt = $db->prepare("SELECT * FROM employees WHERE id = ?");
            $stmt->execute([$id]);
            $employee = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($employee) {
                http_response_code(200);
                echo json_encode($employee);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Employee not found."]);
            }
        } else {
            $stmt = $db->query("SELECT * FROM employees ORDER BY created_at DESC");
            $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            echo json_encode($employees);
        }
        break;

    // ─── CREATE ───────────────────────────────────────────────────────────
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);

        if (
            empty($data['name'])       ||
            empty($data['email'])      ||
            empty($data['department']) ||
            empty($data['position'])   ||
            empty($data['salary'])     ||
            empty($data['hired_at'])
        ) {
            http_response_code(400);
            echo json_encode(["message" => "All fields are required."]);
            break;
        }

        $stmt = $db->prepare("
            INSERT INTO employees (name, email, department, position, salary, hired_at)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        try {
            $stmt->execute([
                htmlspecialchars($data['name']),
                htmlspecialchars($data['email']),
                htmlspecialchars($data['department']),
                htmlspecialchars($data['position']),
                $data['salary'],
                $data['hired_at']
            ]);
            http_response_code(201);
            echo json_encode([
                "message" => "Employee created successfully.",
                "id"      => $db->lastInsertId()
            ]);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(["message" => "Email already exists."]);
        }
        break;

    // ─── UPDATE ───────────────────────────────────────────────────────────
    case 'PUT':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["message" => "Employee ID is required."]);
            break;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (
            empty($data['name'])       ||
            empty($data['email'])      ||
            empty($data['department']) ||
            empty($data['position'])   ||
            empty($data['salary'])     ||
            empty($data['hired_at'])
        ) {
            http_response_code(400);
            echo json_encode(["message" => "All fields are required."]);
            break;
        }

        $stmt = $db->prepare("
            UPDATE employees
            SET name=?, email=?, department=?, position=?, salary=?, hired_at=?
            WHERE id=?
        ");

        try {
            $stmt->execute([
                htmlspecialchars($data['name']),
                htmlspecialchars($data['email']),
                htmlspecialchars($data['department']),
                htmlspecialchars($data['position']),
                $data['salary'],
                $data['hired_at'],
                $id
            ]);

            if ($stmt->rowCount() > 0) {
                http_response_code(200);
                echo json_encode(["message" => "Employee updated successfully."]);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Employee not found or no changes made."]);
            }
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(["message" => "Email already in use by another employee."]);
        }
        break;

    // ─── DELETE ───────────────────────────────────────────────────────────
    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["message" => "Employee ID is required."]);
            break;
        }

        $stmt = $db->prepare("DELETE FROM employees WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            http_response_code(200);
            echo json_encode(["message" => "Employee deleted successfully."]);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Employee not found."]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed."]);
        break;
}
?>
