<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة إضافة مهمة
function addTask($title, $description) {
    // استعلام لإضافة مهمة جديدة
    $query = 'INSERT INTO tasks (title, description) VALUES (?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $title, $description);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة تحديث مهمة
function updateTask($id, $title, $description) {
    // استعلام لتحديث المهمة
    $query = 'UPDATE tasks SET title = ?, description = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssi', $title, $description, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة حذف مهمة
function deleteTask($id) {
    // استعلام لحذف المهمة
    $query = 'DELETE FROM tasks WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة جلب جميع المهام
function getTasks() {
    // استعلام لجلب جميع المهام
    $query = 'SELECT * FROM tasks';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $title = $_POST['title'];
        $description = $_POST['description'];
        if (addTask($title, $description)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'update') {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        if (updateTask($id, $title, $description)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'get') {
        $tasks = getTasks();
        echo json_encode($tasks);
    }
}
?>