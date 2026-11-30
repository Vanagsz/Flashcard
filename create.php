<?php

// How many cards? Comes from the address (?count=5). Limit it to 1-50.
$count = (int)($_GET['count'] ?? 0);
$count = max(0, min($count, 50));

$error = '';
$title = '';
$questions = [];
$answers = [];

// Runs only when the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = trim($_POST['title'] ?? '');
    $questions = $_POST['question'] ?? [];
    $answers   = $_POST['answer'] ?? [];
    $count     = count($questions);

    // Keep only pairs where both boxes were filled in
    $pairs = [];
    foreach ($questions as $i => $q) {
        $q = trim($q);
        $a = trim($answers[$i] ?? '');
        if ($q !== '' && $a !== '') {
            $pairs[] = [$q, $a];
        }
    }

    if ($title === '') {
        $error = 'Give your project a name.';
    } elseif (count($pairs) === 0) {
        $error = 'Add at least one complete question and answer.';
    } else {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('INSERT INTO decks (user_id, title) VALUES (?, ?)');
        $stmt->execute([$_SESSION['user_id'], $title]);
        $deckId = $pdo->lastInsertId();

        $stmt = $pdo->prepare('INSERT INTO cards (deck_id, question, answer) VALUES (?, ?, ?)');
        foreach ($pairs as $pair) {
            $stmt->execute([$deckId, $pair[0], $pair[1]]);
        }

        $pdo->commit();

        header('Location: index.php');   // change to deck.php?id=... later
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Create a new project</h1>

    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($count === 0): ?>

        <form method="get">
            <label>How many cards?</label>
            <input type="number" name="count" min="1" max="50" value="5" required>
            <button type="submit">Next</button>
        </form>

    <?php else: ?>

        <form method="post">
            <label>Project name</label>
            <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required>

            <?php for ($i = 0; $i < $count; $i++): ?>
                <div class="card-pair">
                    <h3>Card <?= $i + 1 ?></h3>
                    <input type="text" name="question[]" placeholder="Question"
                           value="<?= htmlspecialchars($questions[$i] ?? '') ?>">
                    <input type="text" name="answer[]" placeholder="Answer"
                           value="<?= htmlspecialchars($answers[$i] ?? '') ?>">
                </div>
            <?php endfor; ?>

            <button type="submit">Create</button>
        </form>

    <?php endif; ?>

    <a href="index.php">Back</a>
</body>
</html>