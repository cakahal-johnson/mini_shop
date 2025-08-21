<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../src/lib/session.php';
require_once __DIR__ . '/../src/lib/helpers.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        // login success
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        flash('success', 'Welcome back, ' . $user['name'], 'alert alert-success');
        redirect('/index.php');
    } else {
        $errors[] = 'Invalid email or password';
    }
}
?>
<?php include 'partials/header.php'; ?>

<h2>Login</h2>
<?= flash('success') ?>
<?php if ($errors): ?>
  <div class="alert alert-danger">
    <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
  </div>
<?php endif; ?>

<form method="post" class="col-md-6">
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Password</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Login</button>
</form>

<p class="mt-3">No account? <a href="register.php">Register here</a></p>

<?php include 'partials/footer.php'; ?>
