<?php
// src/lib/helpers.php
// -------------------

function redirect($path) {
    header("Location: " . BASE_URL . $path);
    exit;
}

function flash($name, $message = '', $class = 'alert alert-info') {
    if ($message) {
        $_SESSION['flash'][$name] = ['msg' => $message, 'class' => $class];
    } elseif (isset($_SESSION['flash'][$name])) {
        $flash = $_SESSION['flash'][$name];
        unset($_SESSION['flash'][$name]);
        return '<div class="' . $flash['class'] . '">' . htmlspecialchars($flash['msg']) . '</div>';
    }
    return '';
}

function priceFormat($num) {
    return '$' . number_format($num, 2);
}
