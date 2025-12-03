<?php
// Simple REST API for Aj's Todo List (MySQL)
// Place this file in your XAMPP htdocs folder (e.g., C:\xampp\htdocs\AjTodo\api.php)
// DB: create database and table using init_db.sql or phpMyAdmin

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// DB config - adjust if your XAMPP uses a password for root
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'ajtodolist';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    http_response_code(500);
    echo json_encode(['error' => 'DB connect failed: ' . $mysqli->connect_error]);
    exit;
}

// helper to read JSON body
function read_body() {
    $raw = file_get_contents('php://input');
    if (!$raw) return null;
    $data = json_decode($raw, true);
    return $data;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $res = $mysqli->query("SELECT id,title,status,date,time,tags,assignee,description FROM tasks ORDER BY title ASC");
        $out = [];
        while ($row = $res->fetch_assoc()) {
            $row['tags'] = $row['tags'] ? json_decode($row['tags'], true) : [];
            $row['desc'] = $row['description'];
            unset($row['description']);
            $out[] = $row;
        }
        echo json_encode($out);
        exit;
    }

    if ($method === 'POST') {
        $data = read_body();
        if (!$data) { http_response_code(400); echo json_encode(['error'=>'invalid json']); exit; }
        $id = isset($data['id']) ? $data['id'] : uniqid('t_', true);
        $title = $mysqli->real_escape_string($data['title'] ?? 'Untitled');
        $status = $mysqli->real_escape_string($data['status'] ?? 'todo');
        $date = $mysqli->real_escape_string($data['date'] ?? '');
        $time = $mysqli->real_escape_string($data['time'] ?? '');
        $tags = isset($data['tags']) ? json_encode($data['tags']) : json_encode([]);
        $assignee = $mysqli->real_escape_string($data['assignee'] ?? '');
        $description = $mysqli->real_escape_string($data['desc'] ?? '');

        $stmt = $mysqli->prepare("INSERT INTO tasks (id,title,status,date,time,tags,assignee,description) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param('ssssssss', $id, $title, $status, $date, $time, $tags, $assignee, $description);
        if (!$stmt->execute()) {
            http_response_code(500);
            echo json_encode(['error'=>'insert failed','detail'=>$stmt->error]);
            exit;
        }
        echo json_encode(['id'=>$id,'title'=>$data['title'],'status'=>$status,'date'=>$date,'time'=>$time,'tags'=>json_decode($tags),'assignee'=>$assignee,'desc'=>$description]);
        exit;
    }

    if ($method === 'PUT') {
        $id = $_GET['id'] ?? null;
        $data = read_body();
        if (!$id || !$data) { http_response_code(400); echo json_encode(['error'=>'missing id or body']); exit; }
        $title = $mysqli->real_escape_string($data['title'] ?? 'Untitled');
        $status = $mysqli->real_escape_string($data['status'] ?? 'todo');
        $date = $mysqli->real_escape_string($data['date'] ?? '');
        $time = $mysqli->real_escape_string($data['time'] ?? '');
        $tags = isset($data['tags']) ? json_encode($data['tags']) : json_encode([]);
        $assignee = $mysqli->real_escape_string($data['assignee'] ?? '');
        $description = $mysqli->real_escape_string($data['desc'] ?? '');

        $stmt = $mysqli->prepare("UPDATE tasks SET title=?, status=?, date=?, time=?, tags=?, assignee=?, description=? WHERE id=?");
        $stmt->bind_param('ssssssss', $title, $status, $date, $time, $tags, $assignee, $description, $id);
        if (!$stmt->execute()) {
            http_response_code(500);
            echo json_encode(['error'=>'update failed','detail'=>$stmt->error]);
            exit;
        }
        echo json_encode(['id'=>$id,'title'=>$title,'status'=>$status,'date'=>$date,'time'=>$time,'tags'=>json_decode($tags),'assignee'=>$assignee,'desc'=>$description]);
        exit;
    }

    if ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;
        if (!$id) { http_response_code(400); echo json_encode(['error'=>'missing id']); exit; }
        $stmt = $mysqli->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->bind_param('s', $id);
        if (!$stmt->execute()) {
            http_response_code(500);
            echo json_encode(['error'=>'delete failed','detail'=>$stmt->error]);
            exit;
        }
        echo json_encode(['ok'=>true]);
        exit;
    }

    http_response_code(405);
    echo json_encode(['error'=>'method not allowed']);
} catch (Exception $ex) {
    http_response_code(500);
    echo json_encode(['error'=>$ex->getMessage()]);
}

$mysqli->close();

