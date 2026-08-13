<?php
require "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title   = trim($_POST['title']);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    if ($title === "" || $content === "") {
        $error = "A note needs both a title and something written on it.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iss", $user_id, $title, $content);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: dashboard.php?msg=" . urlencode("New card filed in the drawer."));
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>File a Note — The Note Catalog</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <div class="index-card">
        <div class="catalog-no">NO. NEW</div>
        <h2>File a New Note</h2>

        <?php if ($error): ?><div class="notice error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="POST" action="add_note.php">
            <label>Title</label>
            <input type="text" name="title" value="<?= isset($title) ? htmlspecialchars($title) : '' ?>" required>

            <label>Note</label>
            <textarea name="content" required><?= isset($content) ? htmlspecialchars($content) : '' ?></textarea>

            <div style="margin-top:22px;">
                <button type="submit" class="stamp-btn solid">Save to Drawer</button>
                <a href="dashboard.php" class="stamp-btn">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
