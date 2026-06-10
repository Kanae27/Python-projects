<?php
require_once __DIR__ . '/db.php';
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = (int) $_GET['id'];
$items = loadItems();
$item = null;
foreach ($items as $row) {
    if ($row['id'] === $id) {
        $item = $row;
        break;
    }
}
if (!$item) {
    header('Location: index.php');
    exit;
}
$message = '';
$name = $item['name'];
$description = $item['description'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name !== '') {
        foreach ($items as &$row) {
            if ($row['id'] === $id) {
                $row['name'] = $name;
                $row['description'] = $description;
                break;
            }
        }
        saveItems($items);
        header('Location: index.php');
        exit;
    }
    $message = 'Name is required.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 500px; }
        label { display: block; margin-top: 12px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 4px; }
        button { margin-top: 12px; padding: 10px 16px; }
        .message { color: red; }
    </style>
</head>
<body>
    <h1>Edit Item</h1>
    <?php if ($message): ?>
        <p class="message"><?php echo h($message); ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo h($name); ?>" required>
        <label>Description</label>
        <textarea name="description"><?php echo h($description); ?></textarea>
        <button type="submit">Update</button>
    </form>
    <p><a href="index.php">Back to List</a></p>
</body>
</html>
