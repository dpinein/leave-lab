<?php
require __DIR__ . '/lib.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = [$_POST['officer'] ?? '', $_POST['start'] ?? '', $_POST['end'] ?? ''];
    $errors = validate_leave(...$in);
    if (!$errors) {
        db()->prepare('INSERT INTO leave_requests (officer, start_date, end_date) VALUES (?,?,?)')->execute($in);
        header('Location: /');
        exit;
    }
}
$h = fn($s) => htmlspecialchars((string) $s);
?>
<!doctype html>
<meta charset="utf-8">
<title>Leave Requests (practice)</title>
<h1>Leave Requests</h1>
<?php foreach ($errors as $e) echo '<p style="color:red">' . $h($e) . '</p>'; ?>
<form method="post">
  Officer <input name="officer">
  From <input type="date" name="start">
  To <input type="date" name="end">
  <button>Submit</button>
</form>
<ul>
<?php foreach (db()->query('SELECT * FROM leave_requests ORDER BY id DESC') as $r)
    echo '<li>' . $h($r['officer']) . ': ' . $h($r['start_date']) . ' to ' . $h($r['end_date']) . '</li>'; ?>
</ul>
