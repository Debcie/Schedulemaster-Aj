<?php
// AJ's Todo List - RESTful API
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$request = isset($_GET['action']) ? $_GET['action'] : '';

switch ($method) {
    case 'GET':
        getTasks($conn);
        break;
    case 'POST':
        createTask($conn);
        break;
    case 'PUT':
        updateTask($conn);
        break;
    case 'DELETE':
        deleteTask($conn);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

function getTasks($conn) {
    $status = isset($_GET['status']) ? $_GET['status'] : null;
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    
    $sql = "SELECT id, title, status, date, time, tags, assignee, description, created_at FROM tasks WHERE 1=1";
    
    if ($status) {
        $status = $conn->real_escape_string($status);
        $sql .= " AND status = '$status'";
    }
    
    if ($search) {
        $search = $conn->real_escape_string($search);
        $sql .= " AND (title LIKE '%$search%' OR description LIKE '%$search%' OR tags LIKE '%$search%')";
    }
    
    $sql .= " ORDER BY date ASC, time ASC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
        return;
    }
    
    $tasks = [];
    while ($row = $result->fetch_assoc()) {
        $row['tags'] = json_decode($row['tags'], true) ?: [];
        $tasks[] = $row;
    }
    
    echo json_encode($tasks);
}

function createTask($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['title'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Title is required']);
        return;
    }
    
    $title = $conn->real_escape_string($data['title']);
    $status = isset($data['status']) ? $conn->real_escape_string($data['status']) : 'todo';
    $date = isset($data['date']) ? $conn->real_escape_string($data['date']) : null;
    $time = isset($data['time']) ? $conn->real_escape_string($data['time']) : null;
    $tags = isset($data['tags']) ? json_encode($data['tags']) : '[]';
    $assignee = isset($data['assignee']) ? $conn->real_escape_string($data['assignee']) : '';
    $description = isset($data['description']) ? $conn->real_escape_string($data['description']) : '';
    
    $date_val = $date ? "'$date'" : 'NULL';
    $time_val = $time ? "'$time'" : 'NULL';
    
    $sql = "INSERT INTO tasks (title, status, date, time, tags, assignee, description) 
            VALUES ('$title', '$status', $date_val, $time_val, '$tags', '$assignee', '$description')";
    
    if ($conn->query($sql)) {
        $id = $conn->insert_id;
        http_response_code(201);
        echo json_encode(['id' => $id, 'message' => 'Task created']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
}

function updateTask($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID is required']);
        return;
    }
    
    $id = intval($data['id']);
    $updates = [];
    
    if (isset($data['title'])) {
        $updates[] = "title = '" . $conn->real_escape_string($data['title']) . "'";
    }
    if (isset($data['status'])) {
        $updates[] = "status = '" . $conn->real_escape_string($data['status']) . "'";
    }
    if (isset($data['date'])) {
        $date = $data['date'] ? "'" . $conn->real_escape_string($data['date']) . "'" : 'NULL';
        $updates[] = "date = $date";
    }
    if (isset($data['time'])) {
        $time = $data['time'] ? "'" . $conn->real_escape_string($data['time']) . "'" : 'NULL';
        $updates[] = "time = $time";
    }
    if (isset($data['tags'])) {
        $updates[] = "tags = '" . json_encode($data['tags']) . "'";
    }
    if (isset($data['assignee'])) {
        $updates[] = "assignee = '" . $conn->real_escape_string($data['assignee']) . "'";
    }
    if (isset($data['description'])) {
        $updates[] = "description = '" . $conn->real_escape_string($data['description']) . "'";
    }
    
    if (empty($updates)) {
        http_response_code(400);
        echo json_encode(['error' => 'No fields to update']);
        return;
    }
    
    $sql = "UPDATE tasks SET " . implode(", ", $updates) . " WHERE id = $id";
    
    if ($conn->query($sql)) {
        echo json_encode(['message' => 'Task updated']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
}

function deleteTask($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID is required']);
        return;
    }
    
    $id = intval($data['id']);
    $sql = "DELETE FROM tasks WHERE id = $id";
    
    if ($conn->query($sql)) {
        echo json_encode(['message' => 'Task deleted']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
}

$conn->close();
?>
