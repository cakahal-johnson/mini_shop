<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../src/lib/session.php';
require_once __DIR__ . '/../src/lib/helpers.php';

// fetch some active products
$stmt = $pdo->query("SELECT id, name, price, image FROM products WHERE is_active = 1 LIMIT 6");
$products = $stmt->fetchAll();
?>
<?php include 'partials/header.php'; ?>

<h1 class="mb-4">Welcome to <?= APP_NAME ?></h1>

<div class="row">
  <?php foreach ($products as $p): ?>
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="assets/img/<?= htmlspecialchars($p['image'] ?? 'default.png') ?>" class="card-img-top" alt="<?= htmlspecialchars($p['name']) ?>">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
          <p class="card-text"><?= priceFormat($p['price']) ?></p>
          <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-primary mt-auto">View</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include 'partials/footer.php'; ?>
