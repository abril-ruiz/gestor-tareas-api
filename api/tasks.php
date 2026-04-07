<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

// Conexión a la base de datos
require_once __DIR__ . '/../config/database.php';

// Obtener el método HTTP usado
$method = $_SERVER['REQUEST_METHOD'];

//         Crear tarea
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['title']) || empty(trim($data['title']))) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "El campo 'title' es obligatorio"]);
        exit;
    }
    
    $sql = "INSERT INTO tasks (title, description, completed) VALUES (:title, :description, :completed)";
    $stmt = $pdo->prepare($sql);
    
    $title = htmlspecialchars(strip_tags($data['title']));
    $description = isset($data['description']) ? htmlspecialchars(strip_tags($data['description'])) : '';
    $completed = isset($data['completed']) && $data['completed'] === true ? 1 : 0;
    
    try {
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':completed' => $completed
        ]);
        
        http_response_code(201);
        echo json_encode([
            "success" => true,
            "message" => "Tarea creada exitosamente",
            "data" => [
                "id" => $pdo->lastInsertId(),
                "title" => $title,
                "description" => $description,
                "completed" => $completed
            ]
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Error al crear la tarea: " . $e->getMessage()]);
    }
    
    exit;
}

//      Listar tareas / Obtener tarea por ID
if ($method === 'GET') {
    
    if (isset($_GET['id'])) {
        // Obtener una tarea por ID
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        
        if (!$id) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "ID inválido"]);
            exit;
        }
        
        $sql = "SELECT * FROM tasks WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        $task = $stmt->fetch();
        
        if ($task) {
            http_response_code(200);
            echo json_encode(["success" => true, "data" => $task]);
        } else {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "Tarea no encontrada"]);
        }
        
    } else {
        // Listar todas las tareas
        $sql = "SELECT * FROM tasks ORDER BY created_at DESC";
        $stmt = $pdo->query($sql);
        $tasks = $stmt->fetchAll();
        
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "count" => count($tasks),
            "data" => $tasks
        ]);
    }
    
    exit;
}

//      Actualizar tarea
if ($method === 'PUT') {
    
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "ID de tarea es requerido"]);
        exit;
    }
    
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "ID inválido"]);
        exit;
    }
    
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (empty($data)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "No se proporcionaron datos para actualizar"]);
        exit;
    }
    
    // Verificar que la tarea existe
    $checkSql = "SELECT id FROM tasks WHERE id = :id";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([':id' => $id]);
    
    if ($checkStmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Tarea no encontrada"]);
        exit;
    }
    
    // Preparar los campos a actualizar
    $fields = [];
    $params = [':id' => $id];
    
    if (isset($data['title'])) {
        $fields[] = "title = :title";
        $params[':title'] = htmlspecialchars(strip_tags($data['title']));
    }
    
    if (isset($data['description'])) {
        $fields[] = "description = :description";
        $params[':description'] = htmlspecialchars(strip_tags($data['description']));
    }
    
    if (isset($data['completed'])) {
        $fields[] = "completed = :completed";
        $params[':completed'] = $data['completed'] === true ? 1 : 0;
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "No hay campos válidos para actualizar"]);
        exit;
    }
    
    $sql = "UPDATE tasks SET " . implode(', ', $fields) . " WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute($params);
        
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Tarea actualizada exitosamente",
            "data" => ["id" => $id, "updated_fields" => $fields]
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Error al actualizar: " . $e->getMessage()]);
    }
    
    exit;
}

//      Eliminar tarea
if ($method === 'DELETE') {
    
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "ID de tarea es requerido"]);
        exit;
    }
    
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "ID inválido"]);
        exit;
    }
    
    // Verificar que la tarea existe
    $checkSql = "SELECT id FROM tasks WHERE id = :id";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([':id' => $id]);
    
    if ($checkStmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Tarea no encontrada"]);
        exit;
    }
    
    // Eliminar la tarea
    $sql = "DELETE FROM tasks WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute([':id' => $id]);
        
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Tarea eliminada exitosamente",
            "data" => ["id" => $id]
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Error al eliminar: " . $e->getMessage()]);
    }
    
    exit;
}


// MÉTODOS NO SOPORTADOS
http_response_code(405);
echo json_encode(["success" => false, "message" => "Método no permitido"]);
?>