<?php
require_once __DIR__ . '/../src/lib/session.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../src/lib/helpers.php';

session_destroy();
session_start(); // restart empty session to allow flash
flash('success', 'You have been logged out.', 'alert alert-info');
redirect('/login.php');
