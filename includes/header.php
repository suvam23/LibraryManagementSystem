<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
</head>
<body>

<nav class="navbar">
    <div class="brand">Library Management System</div>
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="index.php">Home</a>
            <a href="search.php">Search</a>
            
            <!-- Super Admin Links -->
            <?php if (is_super_admin()): ?>
                <a href="users.php">Manage Admins</a>
            <?php endif; ?>

            <a href="logout.php" class="btn btn-sm btn-danger" style="margin-left: 15px;">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <?php
    $flash = get_flash_message();
    if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?>">
            <?php echo $flash['message']; ?>
        </div>
    <?php endif; ?>
