<?php
require_once 'config.php';
$page_title = 'Log in';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['login_user']);
    $password = $_POST['login_pass'];

    if (empty($username) || empty($password)) {
        $error = 'Please enter complete information!';
    } else {
        $sql = "SELECT id, username, password FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: index.php');
                exit();
            } else {
                $error = 'Wrong username or password!';
            }
        } else {
            $error = 'Wrong username or password!';
        }
    }
}
?>
<?php include 'header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">Log in</h2>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" autocomplete="off">
                        <div class="mb-3">
                            <label for="login_user" class="form-label">Username or Email</label>
                            <input type="text" class="form-control" id="login_user" name="login_user" required autocomplete="off">
                        </div>

                        <div class="mb-3">
                            <label for="login_pass" class="form-label">Password</label>
                            <input type="password" class="form-control" id="login_pass" name="login_pass" required autocomplete="new-password">
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember login</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Log in</button>
                    </form>

                    <div class="text-center mt-3">
                        <p>Don't have an account? <a href="register.php">Sign up now</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>