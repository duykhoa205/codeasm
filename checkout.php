<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to checkout!']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy các sản phẩm trong giỏ hàng
$sql = "SELECT * FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty!']);
    exit();
}

// Tạo đơn hàng mới
$order_sql = "INSERT INTO orders (user_id, total_amount, status, shopping_address, created_at) VALUES (?, 0, 'pending', '', NOW())";
$order_stmt = $conn->prepare($order_sql);
$order_stmt->bind_param("i", $user_id);
$order_stmt->execute();
$order_id = $conn->insert_id;

// Thêm chi tiết đơn hàng
while ($row = $result->fetch_assoc()) {
    $detail_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
    $detail_stmt = $conn->prepare($detail_sql);
    $detail_stmt->bind_param("iii", $order_id, $row['product_id'], $row['quantity'] , $row['price'] );
    $detail_stmt->execute();
}

// Xóa giỏ hàng
$delete_sql = "DELETE FROM cart WHERE user_id = ?";
$delete_stmt = $conn->prepare($delete_sql);
$delete_stmt->bind_param("i", $user_id);
$delete_stmt->execute();

echo json_encode(['success' => true, 'message' => 'Order successful!']);
?>