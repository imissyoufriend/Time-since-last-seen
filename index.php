<?php
// index.php - saves form data into SQLite database file dat.db
$dbFile = __DIR__ . '/dat.db';
$message = '';

try {
    $db = new PDO('sqlite:' . $dbFile);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create table on first run
    $db->exec("CREATE TABLE IF NOT EXISTS notes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        note TEXT NOT NULL,
        created_at TEXT NOT NULL
    )");

    // Save new entry
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $note = trim($_POST['note'] ?? '');

        if ($name !== '' && $note !== '') {
            $stmt = $db->prepare("INSERT INTO notes (name, note, created_at) VALUES (?, ?, ?)");
            $stmt->execute([$name, $note, date('Y-m-d H:i:s')]);
            $message = 'Saved!';
        } else {
            $message = 'Please fill both fields.';
        }
    }

    $entries = $db->query("SELECT * FROM notes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $entries = [];
    $message = 'Database error: ' . $e->getMessage();
}

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sample Save Page</title>
  <style>
    body { font-family: sans-serif; max-width: 500px; margin: 30px auto; padding: 0 16px; }
    input, textarea, button { width: 100%; padding: 10px; margin: 6px 0; box-sizing: border-box; }
    button { background: #2563eb; color: #fff; border: 0; border-radius: 6px; }
    .entry { border-bottom: 1px solid #ddd; padding: 8px 0; }
    small { color: #777; }
  </style>
</head>
<body>
  <h2>Leave a note</h2>
  <?php if ($message): ?><p><b><?= e($message) ?></b></p><?php endif; ?>

  <form method="post">
    <input type="text" name="name" placeholder="Your name" required>
    <textarea name="note" placeholder="Your note" rows="3" required></textarea>
    <button type="submit">Save</button>
  </form>

  <h3>Saved entries</h3>
  <?php foreach ($entries as $row): ?>
    <div class="entry">
      <b><?= e($row['name']) ?></b><br>
      <?= e($row['note']) ?><br>
      <small><?= e($row['created_at']) ?></small>
    </div>
  <?php endforeach; ?>
</body>
</html>
