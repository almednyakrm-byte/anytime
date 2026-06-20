<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة إضافة تذكير
function addReminder($title, $description, $date) {
    // استعلام لإضافة تذكير جديد
    $query = 'INSERT INTO reminders (title, description, date) VALUES (?, ?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $title, $description, $date);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة تحديث تذكير
function updateReminder($id, $title, $description, $date) {
    // استعلام لتحديث التذكير
    $query = 'UPDATE reminders SET title = ?, description = ?, date = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sssi', $title, $description, $date, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة حذف تذكير
function deleteReminder($id) {
    // استعلام لحذف التذكير
    $query = 'DELETE FROM reminders WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة جلب جميع التذكيرات
function getReminders() {
    // استعلام لجلب جميع التذكيرات
    $query = 'SELECT * FROM reminders';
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
        $date = $_POST['date'];
        if (addReminder($title, $description, $date)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'update') {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $date = $_POST['date'];
        if (updateReminder($id, $title, $description, $date)) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'failed'));
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'get') {
        $reminders = getReminders();
        echo json_encode($reminders);
    }
}
?>