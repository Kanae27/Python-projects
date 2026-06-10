<?php
require_once __DIR__ . '/db.php';
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $items = loadItems();
    $items = array_values(array_filter($items, function ($item) use ($id) {
        return $item['id'] !== $id;
    }));
    saveItems($items);
}
header('Location: index.php');
exit;
