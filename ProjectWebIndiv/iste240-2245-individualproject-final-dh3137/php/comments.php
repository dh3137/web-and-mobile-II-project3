<?php
$mysqli = new mysqli(
    'localhost',
    'dh3137',
    'Panhandle5!unsuppressed',
    'dh3137'
);

// Used mysqli api for this, comments are stored in the database, which is adminer database we created in class
if ($mysqli->connect_error) {
    die('Connection Error: ' . $mysqli->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $mysqli->real_escape_string($_POST['name']);
    $comment = $mysqli->real_escape_string($_POST['comment']);

    if ($name  !== '' && $comment !== '') {
        $sql = "INSERT INTO comments (name, comment, made)
                VALUES ('$name', '$comment', NOW())";

        if (!$mysqli->query($sql)) {
            die('Insert error: ' . $mysqli->error);
        };

        header('Location: comments.php');
        exit;
    }
}

$result = $mysqli->query("
        SELECT name, comment, made FROM comments
        ORDER BY id DESC
    ");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comments</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <header>
        <?php include __DIR__ . '/header.php'; ?>
    </header>

    <main class="comment">
        <h1 class="attraction">Comments</h1>
        <h3>You can leave a comment about the page here</h3>
        <form name="commentForm" action="comments.php" method="post" onsubmit="return formValidate()">
            <label>
                Name: <input type="text" name="name" required>
            </label><br>
            <label>
                Comment: <textarea name="comment" rows="5" required></textarea>
            </label><br>
            <button type="submit">Submit</button>
        </form>

        <!-- Making sure previous comment load and display -->
        <h3>Previous Comments</h3>
        <?php if ($result->num_rows > 0): ?>
            <ul>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <li style="margin-bottom: 0.5em;">
                        <strong><?= htmlspecialchars($row['name']) ?></strong>
                        <em style="font-size: 0.9em"><br><br>
                            (<?= $row['made'] ?>)
                        </em>
                        <?= nl2br(htmlspecialchars($row['comment'])) ?>
                    </li>
                <?php endwhile; ?>
            </ul>
            <?php else: ?>
                <p>No comments yet.</p>
        <?php endif ?>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>