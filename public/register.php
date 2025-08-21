<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../src/lib/session.php';
require_once __DIR__ . '/../src/lib/helpers.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass1 = $_POST['password'];
    $pass2 = $_POST['password_confirm'];

    // basic validation
    if ($name === '') $errors[] = 'Name is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if ($pass1 !== $pass2) $errors[] = 'Passwords do not match';
    if (strlen($pass1) < 6) $errors[] = 'Password must be at least 6 characters';

    if (empty($errors)) {
        // check duplicate email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered';
        } else {
            $hash = password_hash($pass1, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?,?,?, 'user')");
            $stmt->execute([$name, $email, $hash]);
            flash('success', 'Registration successful! You can now login.', 'alert alert-success');
            redirect('/login.php');
        }
    }
}
?>
<?php include 'partials/header.php'; ?>

<h2>Register</h2>
<?php if ($errors): ?>
  <div class="alert alert-danger">
    <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
  </div>
<?php endif; ?>

<form method="post" class="col-md-6">
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
  </div>
  <div class="mb-3">
    <label>Password</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Confirm Password</label>
    <input type="password" name="password_confirm" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Register</button>
</form>

<?php include 'partials/footer.php'; ?>
