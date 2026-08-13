<?php
require "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email === "" || $password === "") {
        $error = "Please enter both email and password.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, fullname, email, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email']    = $user['email'];

            $update = mysqli_prepare($conn, "UPDATE users SET last_login = NOW() WHERE id = ?");
            mysqli_stmt_bind_param($update, "i", $user['id']);
            mysqli_stmt_execute($update);
            mysqli_stmt_close($update);

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "That card and password don't match our records.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login — The Note Catalog</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <div class="index-card">
        <div class="catalog-no">NO. 003 — CHECKOUT</div>
        <h2>Retrieve Your Card</h2>

        <?php if ($error): ?><div class="notice error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="POST" action="login.php">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <div style="margin-top:22px;">
                <button type="submit" class="stamp-btn solid">Login</button>
            </div>
        </form>

        <p style="margin-top:20px; font-size:14px;">
            Not catalogued yet? <a href="register.php" class="link">Register here</a>
        </p>
        <p style="margin-top:6px; font-size:14px;"><a href="index.php" class="link">Back to the drawer</a></p>
    </div>
</div>
</body>
</html>
