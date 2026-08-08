<?php
header('Content-Type: application/json');
require_once 'db.php';

$response = ['status' => 'error', 'message' => 'Invalid Request'];

if (isset($_GET['id'])) {
    $card_id = intval($_GET['id']);
    
    if ($card_id > 0) {
        // 1. ทำการบวกยอดผู้ชมขึ้น 1 ในฐานข้อมูล
        $update_stmt = $conn->prepare("UPDATE cards SET views = views + 1 WHERE id = ?");
        if ($update_stmt) {
            $update_stmt->bind_param("i", $card_id);
            $update_stmt->execute();
            $update_stmt->close();
            
            // 2. ดึงจำนวนยอดเข้าชมปัจจุบันกลับมา
            $select_stmt = $conn->prepare("SELECT views FROM cards WHERE id = ?");
            if ($select_stmt) {
                $select_stmt->bind_param("i", $card_id);
                $select_stmt->execute();
                $result = $select_stmt->get_result();
                
                if ($row = $result->fetch_assoc()) {
                    $response = [
                        'status' => 'success',
                        'new_views' => $row['views']
                    ];
                }
                $select_stmt->close();
            }
        }
    }
}

echo json_encode($response);
?>
