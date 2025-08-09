<?php
require_once 'config.php';
$page_title = 'Trang chủ';

// Lấy sản phẩm nổi bậc
$sql = "SELECT p.*, c.name as category_name FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ORDER BY p.created_at DESC LIMIT 20";
$products = $conn->query($sql);

// // Lấy danh mục
// $categories_sql = "SELECT * FROM categories";
// $categories = $conn->query($categories_sql);
?>

<?php include 'header.php'; ?>

<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-primary">Khoa's Shop</h1>
                <p class="lead">Specializing in providing high-end jewelry, genuine gemstones with the best quality. Explore our unique collection.</p>
                <a href="#products" class="btn btn-primary btn-lg">View product</a>
            </div>
            <div class="col-lg-6">
                <img src="https://cdn.brvn.vn/editor_news/2022/09/Trang-suc-2_1662383258.jpg" class="img-fluid rounded shadow" alt="Jewelry Collection">
            </div>
        </div>
    </div>
</div>


<section class="py-5 bg-light" id="products">
    <div class="container">
        <h2 class="text-center mb-5">Featured Products</h2>
        <div class="row">
            <?php while ($product = $products->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card card h-100 shadow-sm">
                        <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <p class="card-text text-muted"><?php echo $product['description']; ?></p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-primary mb-0"><?php echo number_format($product['price']); ?>đ</span>
                                    <button class="btn btn-outline-primary btn-sm" onclick="addToCart(<?php echo $product['id']; ?>)">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <i class="bi bi-shield-check display-4 text-primary mb-3"></i>
                <h4>Quality assured</h4>
                <p>All products have quality certification and long-term warranty.</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <i class="bi bi-truck display-4 text-primary mb-3"></i>
                <h4>Fast delivery</h4>
                <p>Nationwide delivery, fast and safe to customers.</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <i class="bi bi-headset display-4 text-primary mb-3"></i>
                <h4>24/7 Support</h4>
                <p>Professional consulting team, ready to support anytime, anywhere.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>