<?php
require "config.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($fullname === "" || $email === "" || $password === "") {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "An account with this email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $fullname, $email, $hashed);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Card filed. Your account is ready — you can login now.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register — The Note Catalog</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <div class="index-card">
        <div class="catalog-no">NO. 002 — NEW ENTRY</div>
        <h2>New Library Card</h2>

        <?php if ($error): ?><div class="notice error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="notice success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

        <form method="POST" action="register.php">
            <label>Full Name</label>
            <input type="text" name="fullname" value="<?= isset($fullname) ? htmlspecialchars($fullname) : '' ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>

            <div style="margin-top:22px;">
                <button type="submit" class="stamp-btn solid">File This Card</button>
            </div>
        </form>

        <p style="margin-top:20px; font-size:14px;">
            Already catalogued? <a href="login.php" class="link">Login here</a>
        </p>
        <p style="margin-top:6px; font-size:14px;"><a href="index.php" class="link">Back to the drawer</a></p>
    </div>
</div>
</body>
</html>
