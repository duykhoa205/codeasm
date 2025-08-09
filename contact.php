<?php
require_once 'config.php';
$page_title = 'Contact';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required information!';
    } else {
        $sql = "INSERT INTO contacts (name, email, phone, message) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $phone, $message);
        
        if ($stmt->execute()) {
            $success = 'Contact sent successfully! We will respond as soon as possible.';
            // Reset form
            $_POST = array();
        } else {
            $error = 'An error occurred, please try again!';
        }
    }
}
?>

<?php include 'header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="mb-4">Contact us</h2>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full name *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">PhoneNumber</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Send contact</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h4 class="mb-4">Contact information</h4>
                    
                    <div class="contact-info">
                        <div class="mb-4">
                            <i class="bi bi-geo-alt-fill text-primary me-3"></i>
                            <div class="d-inline-block">
                                <strong>Addess:</strong><br>
                                No. 9, Lane 11, Tao Duong Village, Dan Hoa Commune<br>
                                Hanoi City
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <i class="bi bi-telephone-fill text-primary me-3"></i>
                            <div class="d-inline-block">
                                <strong>PhoneNumber:</strong><br>
                                <a href="tel:0123456789">0867 833 205</a>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <i class="bi bi-envelope-fill text-primary me-3"></i>
                            <div class="d-inline-block">
                                <strong>Email:</strong><br>
                                <a href="mailto:shopkhoa@email.com">nguyenduykhoa040325@email.com</a>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <i class="bi bi-clock-fill text-primary me-3"></i>
                            <div class="d-inline-block">
                                <strong>Working time:</strong><br>
                                Mon - Sar: 8:00 - 22:00<br>
                                Sun: 9:00 - 21:00
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h5>Follow us</h5>
                        <div class="d-flex gap-3 mt-3">
                            <a href="https://www.facebook.com/khoa.nguyenduy.7737769" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-facebook">Facebook</i>
                            </a>
                            <a href="https://www.instagram.com/khoa.nguyenduy.7737769" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-instagram">Instagram</i>    
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>