<?php
$dataFile = __DIR__ . '/data.json';
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode([]));
}

function loadItems()
{
    global $dataFile;
    $raw = file_get_contents($dataFile);
    return json_decode($raw, true) ?: [];
}

function saveItems(array $items)
{
    global $dataFile;
    file_put_contents($dataFile, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

function getNextId(array $items)
{
    return $items ? max(array_column($items, 'id')) + 1 : 1;
}

function h(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
