<?php
require "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$error = "";

$stmt = mysqli_prepare($conn, "SELECT id, title, content FROM notes WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$note = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);

if (!$note) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title   = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title === "" || $content === "") {
        $error = "A note needs both a title and something written on it.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE notes SET title = ?, content = ? WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "ssii", $title, $content, $id, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: dashboard.php?msg=" . urlencode("Card updated and refiled."));
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Note — The Note Catalog</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <div class="index-card">
        <div class="catalog-no">NO. <?= str_pad($note['id'], 3, '0', STR_PAD_LEFT) ?></div>
        <h2>Revise This Card</h2>

        <?php if ($error): ?><div class="notice error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="POST" action="edit_note.php?id=<?= $note['id'] ?>">
            <label>Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($note['title']) ?>" required>

            <label>Note</label>
            <textarea name="content" required><?= htmlspecialchars($note['content']) ?></textarea>

            <div style="margin-top:22px;">
                <button type="submit" class="stamp-btn solid">Update Card</button>
                <a href="dashboard.php" class="stamp-btn">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
