<?php
require "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT id, title, content, updated_at FROM notes WHERE user_id = ? ORDER BY updated_at DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$count = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Drawer — The Note Catalog</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page wide">
    <div class="topbar">
        <div>
            <div class="eyebrow">Drawer belonging to</div>
            <h1 style="margin-top:2px;"><?= htmlspecialchars($_SESSION['fullname']) ?></h1>
        </div>
        <div>
            <a href="add_note.php" class="stamp-btn small green">+ File a Note</a>
            <a href="logout.php" class="stamp-btn small">Logout</a>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="notice success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <?php if ($count === 0): ?>
        <div class="index-card empty-shelf">
            This drawer is empty.<br>File your first note to begin the catalog.
        </div>
    <?php else: ?>
        <div class="drawer">
            <?php $n = 1; while ($note = mysqli_fetch_assoc($result)): ?>
            <div class="index-card note-card">
                <div class="catalog-no">NO. <?= str_pad($note['id'], 3, '0', STR_PAD_LEFT) ?></div>
                <h3><?= htmlspecialchars($note['title']) ?></h3>
                <p><?= nl2br(htmlspecialchars(mb_strimwidth($note['content'], 0, 170, '...'))) ?></p>
                <div class="note-meta">FILED / UPDATED <?= date('M j, Y g:ia', strtotime($note['updated_at'])) ?></div>
                <a href="edit_note.php?id=<?= $note['id'] ?>" class="stamp-btn small green">Edit</a>
                <a href="delete_note.php?id=<?= $note['id'] ?>" class="stamp-btn small"
                   onclick="return confirm('Remove this card from the drawer?');">Delete</a>
            </div>
            <?php $n++; endwhile; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
