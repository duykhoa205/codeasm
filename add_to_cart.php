<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập!']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'] ?: 1;
    $user_id = $_SESSION['user_id'];
    
    // Kiểm tra sản phẩm có tồn tại
    $check_sql = "SELECT id FROM products WHERE id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $product_id);
    $check_stmt->execute();
    
    if ($check_stmt->get_result()->num_rows == 0) {
        echo json_encode(['success' => false, 'message' => 'Product does not exist!']);
        exit();
    }
    
    // Kiểm tra đã có trong giỏ hàng chưa
    $cart_check_sql = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
    $cart_check_stmt = $conn->prepare($cart_check_sql);
    $cart_check_stmt->bind_param("ii", $user_id, $product_id);
    $cart_check_stmt->execute();
    $cart_result = $cart_check_stmt->get_result();
    
    if ($cart_result->num_rows > 0) {
        // Cập nhật số lượng
        $cart_item = $cart_result->fetch_assoc();
        $new_quantity = $cart_item['quantity'] + $quantity;
        $update_sql = "UPDATE cart SET quantity = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ii", $new_quantity, $cart_item['id']);
        $success = $update_stmt->execute();
    } else {
        // Thêm mới vào giỏ hàng
        $insert_sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("iii", $user_id, $product_id, $quantity);
        $success = $insert_stmt->execute();
    }
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Added to cart!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'An error occurred!']);
    }
}
?>