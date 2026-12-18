<?php
$conn = new mysqli('127.0.0.1', 'root', '', '', 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$oldDb = 'jeevan_setu_07_26';
$newDb = 'temp_db_compare';

// Get old tables
$oldTablesResult = $conn->query("SELECT TABLE_NAME FROM information_schema.tables WHERE TABLE_SCHEMA = '$oldDb'");
$oldTables = [];
while ($row = $oldTablesResult->fetch_assoc()) {
    $oldTables[] = $row['TABLE_NAME'];
}

// Get new tables
$newTablesResult = $conn->query("SELECT TABLE_NAME FROM information_schema.tables WHERE TABLE_SCHEMA = '$newDb'");
$newTables = [];
while ($row = $newTablesResult->fetch_assoc()) {
    $newTables[] = $row['TABLE_NAME'];
}

$addedTables = array_diff($newTables, $oldTables);
$removedTables = array_diff($oldTables, $newTables);
$commonTables = array_intersect($newTables, $oldTables);

echo "--- ADDED TABLES ---\n";
foreach ($addedTables as $table) {
    echo "- $table\n";
}

echo "\n--- REMOVED TABLES ---\n";
foreach ($removedTables as $table) {
    echo "- $table\n";
}

echo "\n--- COLUMN DIFFERENCES IN COMMON TABLES ---\n";
foreach ($commonTables as $table) {
    $oldColsRes = $conn->query("SELECT COLUMN_NAME, COLUMN_TYPE FROM information_schema.columns WHERE TABLE_SCHEMA = '$oldDb' AND TABLE_NAME = '$table'");
    $oldCols = [];
    while ($row = $oldColsRes->fetch_assoc()) {
        $oldCols[$row['COLUMN_NAME']] = $row['COLUMN_TYPE'];
    }

    $newColsRes = $conn->query("SELECT COLUMN_NAME, COLUMN_TYPE FROM information_schema.columns WHERE TABLE_SCHEMA = '$newDb' AND TABLE_NAME = '$table'");
    $newCols = [];
    while ($row = $newColsRes->fetch_assoc()) {
        $newCols[$row['COLUMN_NAME']] = $row['COLUMN_TYPE'];
    }

    $addedCols = array_diff_key($newCols, $oldCols);
    $removedCols = array_diff_key($oldCols, $newCols);
    $commonCols = array_intersect_key($newCols, $oldCols);

    $modCols = [];
    foreach ($commonCols as $col => $type) {
        if ($oldCols[$col] !== $newCols[$col]) {
            $modCols[$col] = "{$oldCols[$col]} -> {$newCols[$col]}";
        }
    }

    if (!empty($addedCols) || !empty($removedCols) || !empty($modCols)) {
        echo "\nTable: $table\n";
        foreach ($addedCols as $col => $type) {
            echo "  + Added: $col ($type)\n";
        }
        foreach ($removedCols as $col => $type) {
            echo "  - Removed: $col ($type)\n";
        }
        foreach ($modCols as $col => $diff) {
            echo "  ~ Modified: $col ($diff)\n";
        }
    }
}
$conn->close();
?>
