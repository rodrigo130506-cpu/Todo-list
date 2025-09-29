<?php
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_REQUEST['action'] ?? '';

function json($arr){ echo json_encode($arr, JSON_UNESCAPED_UNICODE); exit; }

try {
    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if ($title === '') json(['success'=>false, 'message'=>'Título obrigatório']);
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description) VALUES (:t, :d)");
        $stmt->execute([':t'=>$title, ':d'=>$description]);
        json(['success'=>true, 'id' => $pdo->lastInsertId()]);
    } elseif ($action === 'list') {
        $stmt = $pdo->query("SELECT id, title, description, completed, created_at FROM tasks ORDER BY created_at DESC");
        $tasks = $stmt->fetchAll();
        json(['success'=>true, 'data'=>$tasks]);
    } elseif ($action === 'toggle') {
        $id = (int)($_REQUEST['id'] ?? 0);
        if (!$id) json(['success'=>false]);
        // Alterna o valor
        $stmt = $pdo->prepare("UPDATE tasks SET completed = 1 - completed WHERE id = :id");
        $stmt->execute([':id'=>$id]);
        json(['success'=>true]);
    } elseif ($action === 'delete') {
        $id = (int)($_REQUEST['id'] ?? 0);
        if (!$id) json(['success'=>false]);
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->execute([':id'=>$id]);
        json(['success'=>true]);
    } else {
        json(['success'=>false, 'message'=>'Ação inválida']);
    }
} catch (Exception $e) {
    json(['success'=>false, 'message' => $e->getMessage()]);
}
