<?php
require_once 'config.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$page_title = 'Shopping Cart';

// Xử lý tăng/giảm số lượng sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change'])) {
    $cart_id = intval($_POST['cart_id']);
    $change = intval($_POST['change']);

    $stmt = $conn->prepare("SELECT quantity FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $new_qty = $row['quantity'] + $change;
        if ($new_qty > 0) {
            $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            $update->bind_param("iii", $new_qty, $cart_id, $_SESSION['user_id']);
            $update->execute();
        } else {
            $del = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
            $del->bind_param("ii", $cart_id, $_SESSION['user_id']);
            $del->execute();
        }
    }
    header('Location: cart.php');
    exit();
}

// Xử lý xóa sản phẩm
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $_SESSION['user_id'], $remove_id);
    $stmt->execute();
    header('Location: cart.php');
    exit();
}



// Xử lý thanh toán
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['address']) && !isset($_POST['change'])) {
    $user_id = $_SESSION['user_id'];
    $address = trim($_POST['address']);
    $error_message = '';
    $success_message = '';

    // Lấy sản phẩm trong giỏ hàng
    $stmt = $conn->prepare("SELECT c.id as cart_id, c.product_id, c.quantity, p.price, p.name, p.stock_quantity FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $total = 0;
    $order_items = [];
    while ($row = $result->fetch_assoc()) {
        // Kiểm tra tồn kho
        if ($row['quantity'] > $row['stock_quantity']) {
            $error_message = "Product '" . htmlspecialchars($row['name']) . "' out of stock!";
            break;
        }
        $item_total = $row['price'] * $row['quantity'];
        $total += $item_total;
        $order_items[] = [
            'product_id' => $row['product_id'],
            'quantity' => $row['quantity'],
            'price' => $row['price']
        ];
    }

    if (!$error_message) {
        if ($total > 0 && $address) {
            // Tạo đơn hàng
            $insert = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address) VALUES (?, ?, ?)");
            $insert->bind_param("ids", $user_id, $total, $address);
            if ($insert->execute()) {
                $order_id = $insert->insert_id;

                // Thêm chi tiết đơn hàng
                $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                foreach ($order_items as $item) {
                    $item_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
                    $item_stmt->execute();
                }

                // Trừ tồn kho sản phẩm
                foreach ($order_items as $item) {
                    $update_stock = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
                    $update_stock->bind_param("ii", $item['quantity'], $item['product_id']);
                    $update_stock->execute();
                }

                // Xóa giỏ hàng
                $clear = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
                $clear->bind_param("i", $user_id);
                $clear->execute();

                $success_message = "Order successful! Order code: #" . $order_id;
                $_SESSION['order_success'] = $success_message;
            } else {
                $error_message = "Error creating order: " . $conn->error;
            }
        } else {
            $error_message = $address === '' ? "Please enter address!" : "Cart is empty, cannot checkout!";
        }
    }
}



// Kiểm tra thông báo thành công từ session
if (isset($_SESSION['order_success'])) {
    $success_message = $_SESSION['order_success'];
    unset($_SESSION['order_success']); // Xóa sau khi hiển thị
}

// Lấy danh sách sản phẩm trong giỏ
$stmt = $conn->prepare("SELECT c.*, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$total = 0;
?>

<?php include 'header.php'; ?>

<div class="container py-5">
    <h2><i class="bi bi-cart"></i> Shopping Cart</h2>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?= $error_message ?></div>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <?php if ($result->num_rows > 0): ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <?php while ($item = $result->fetch_assoc()):
                                $item_total = $item['price'] * $item['quantity'];
                                $total += $item_total;
                            ?>
                                <div class="cart-item border-bottom pb-3 mb-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            <img src="<?= htmlspecialchars($item['image']) ?>" class="img-fluid rounded">
                                        </div>
                                        <div class="col-md-4">
                                            <h5><?= htmlspecialchars($item['name']) ?></h5>
                                            <div class="text-muted"><?= number_format($item['price']) ?>đ</div>
                                        </div>
                                        <div class="col-md-3">
                                            <form method="POST" class="d-flex">
                                                <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                                <button name="change" value="-1" class="btn btn-outline-secondary btn-sm">-</button>
                                                <input type="text" class="form-control mx-1 text-center" style="width: 50px;" value="<?= $item['quantity'] ?>" readonly>
                                                <button name="change" value="1" class="btn btn-outline-secondary btn-sm">+</button>
                                            </form>
                                        </div>
                                        <div class="col-md-2">
                                            <strong><?= number_format($item_total) ?>đ</strong>
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <a href="cart.php?remove=<?= $item['product_id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this product?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">Order Summary</div>
                        <div class="card-body">
                            <p>Provisional: <strong><?= number_format($total) ?>đ</strong></p>
                            <p>Shipping fee: <strong>Free</strong></p>
                            <hr>
                            <p>Total: <strong class="text-primary"><?= number_format($total) ?>đ</strong></p>

                            <form method="POST">
                                <div class="mb-3">
                                    <label for="address" class="form-label">Shipping address</label>
                                    <input type="text" class="form-control" name="address" required>
                                </div>
                                <button type="submit" class="btn btn-success w-100">Pay</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="text-center my-5">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h4>Cart is empty</h4>
            <a href="index.php" class="btn btn-primary mt-3">Continue shopping</a>
        </div>
    <?php endif; ?>

    <!-- Thông báo thành công luôn hiển thị ở cuối -->
    <?php if (!empty($success_message)): ?>
        <div class="mt-5">
            <div class="alert alert-success">
                <h5><i class="bi bi-check-circle"></i> <?= $success_message ?></h5>
                <p class="mb-0">Thank you for your purchase! We will contact you soon.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="script.js"></script>