<?php require_once __DIR__ . '/../../config/constants.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= APP_NAME ?></title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>/index.php"><?= APP_NAME ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/cart.php">Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/favorites.php">Favorites</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container my-4">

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

