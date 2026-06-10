<?php
require_once __DIR__ . '/db.php';
$items = loadItems();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        th { background: #f4f4f4; }
        a.button { display: inline-block; padding: 8px 14px; margin-bottom: 12px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; }
        a.button.delete { background: #dc3545; }
        .action-links a { margin-right: 8px; }
    </style>
</head>
<body>
    <h1>Item List</h1>
    <a class="button" href="create.php">Create New Item</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        <?php if (count($items) > 0): ?>
            <?php foreach ($items as $row): ?>
                <tr>
                    <td><?php echo h($row['id']); ?></td>
                    <td><?php echo h($row['name']); ?></td>
                    <td><?php echo h($row['description']); ?></td>
                    <td class="action-links">
                        <a href="update.php?id=<?php echo h($row['id']); ?>">Edit</a>
                        <a class="button delete" href="delete.php?id=<?php echo h($row['id']); ?>" onclick="return confirm('Delete this item?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No items found.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
