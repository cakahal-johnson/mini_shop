<ul class="navbar-nav ms-auto">
  <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/cart.php">Cart</a></li>
  <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/favorites.php">Favorites</a></li>
  <?php if (!empty($_SESSION['user'])): ?>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/profile.php"><?= htmlspecialchars($_SESSION['user']['name']) ?></a></li>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/logout.php">Logout</a></li>
  <?php else: ?>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Login</a></li>
  <?php endif; ?>
</ul>
