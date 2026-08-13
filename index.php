<?php
require "config.php";
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>The Note Catalog</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <div class="index-card">
        <div class="catalog-no">NO. 001 — MAIN</div>
        <div class="eyebrow">Est. for keeping things filed</div>
        <h1>The Note Catalog</h1>
        <p class="tagline">A drawer for every thought worth keeping.</p>
        <a href="login.php" class="stamp-btn solid">Login</a>
        <a href="register.php" class="stamp-btn green">Register</a>
    </div>
</div>
</body>
</html>
