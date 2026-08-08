<?php
header('Content-Type: application/json');
require_once 'db.php';

$response = ['status' => 'error', 'message' => 'เกิดข้อผิดพลาดในการประมวลผลการลบ'];

// ยินยอมให้ลบข้อมูลเมื่อได้ค่า id ทาง POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $card_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    if ($card_id > 0) {
        // 1. ดึงที่อยู่ของไฟล์ภาพการ์ดออกมาเพื่อทำการลบไฟล์จริงออกจากเครื่อง
        $select_stmt = $conn->prepare("SELECT image FROM cards WHERE id = ?");
        if ($select_stmt) {
            $select_stmt->bind_param("i", $card_id);
            $select_stmt->execute();
            $result = $select_stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                $image_path = $row['image'];
                
                // ลบรูปภาพจากโฟลเดอร์ uploads จริง
                if (file_exists($image_path)) {
                    @unlink($image_path);
                }
                
                // 2. ลบแถวข้อมูลการ์ดในฐานข้อมูล
                $delete_stmt = $conn->prepare("DELETE FROM cards WHERE id = ?");
                if ($delete_stmt) {
                    $delete_stmt->bind_param("i", $card_id);
                    if ($delete_stmt->execute()) {
                        $response = [
                            'status' => 'success',
                            'message' => 'ทำลายประวัติและการ์ดใบที่เลือกเรียบร้อยแล้ว!'
                        ];
                    } else {
                        $response['message'] = 'ไม่สามารถลบแถวข้อมูลในฐานข้อมูลได้: ' . $delete_stmt->error;
                    }
                    $delete_stmt->close();
                }
            } else {
                $response['message'] = 'ไม่พบรหัสการ์ดใบที่เลือกในระบบ';
            }
            $select_stmt->close();
        }
    } else {
        $response['message'] = 'รหัสการ์ดระบบไม่ถูกต้อง';
    }
}

echo json_encode($response);
?>
