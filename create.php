<?php
require_once __DIR__ . '/db.php';
$message = '';
$name = '';
$description = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name !== '') {
        $items = loadItems();
        $items[] = [
            'id' => getNextId($items),
            'name' => $name,
            'description' => $description,
        ];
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
    <title>Create Item</title>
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
    <h1>Create Item</h1>
    <?php if ($message): ?>
        <p class="message"><?php echo h($message); ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo h($name); ?>" required>
        <label>Description</label>
        <textarea name="description"><?php echo h($description); ?></textarea>
        <button type="submit">Save</button>
    </form>
    <p><a href="index.php">Back to List</a></p>
</body>
</html>
