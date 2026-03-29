<?php
// เชื่อมต่อฐานข้อมูล [cite: 43, 46]
include '../config/db.php';

// รับค่า Action ที่ส่งมาจาก AJAX [cite: 47]
$action = $_POST['action'] ?? '';

try {
    // 1. ฟีเจอร์เพิ่มข้อมูล (Create) [cite: 48, 50]
    if ($action == 'add') {
        $member_id = $_POST['member_id'];
        $fullname  = $_POST['fullname'];
        $faculty   = $_POST['faculty'];

        $sql = "INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$member_id, $fullname, $faculty]);

        echo json_encode(['status' => 'success', 'message' => 'เพิ่มข้อมูลสำเร็จ']);
    }

    // 2. ฟีเจอร์แก้ไขข้อมูล (Update) [cite: 48, 53]
    if ($action == 'update') {
        $id        = $_POST['id'];
        $member_id = $_POST['member_id'];
        $fullname  = $_POST['fullname'];
        $faculty   = $_POST['faculty'];

        $sql = "UPDATE members SET member_id = ?, fullname = ?, faculty = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$member_id, $fullname, $faculty, $id]);

        echo json_encode(['status' => 'success', 'message' => 'แก้ไขข้อมูลสำเร็จ']);
    }

    // 3. ฟีเจอร์ลบข้อมูล (Delete) [cite: 48, 54]
    if ($action == 'delete') {
        $id = $_POST['id'];

        $sql = "DELETE FROM members WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        echo json_encode(['status' => 'success', 'message' => 'ลบข้อมูลสำเร็จ']);
    }

} catch (PDOException $e) {
    // ส่งข้อความ Error กลับในรูปแบบ JSON 
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>