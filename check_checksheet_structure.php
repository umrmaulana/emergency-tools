<?php
define('BASEPATH', __DIR__ . '/');

$pdo = new PDO('mysql:host=127.0.0.1;dbname=msu', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "Checking TM_checksheet_templates structure...\n";
$result = $pdo->query("DESCRIBE TM_checksheet_templates");
while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    echo "  - {$row['Field']} ({$row['Type']})\n";
}

echo "\nSample data:\n";
$result = $pdo->query("SELECT * FROM TM_checksheet_templates LIMIT 3");
while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    echo "  - ID: {$row['id']}, Code: {$row['kode_equipment']}, Item: {$row['item_name']}\n";
}

echo "\nChecking what should be joined:\n";
echo "TM_master_equipment (individual equipment items):\n";
$result = $pdo->query("SELECT equipment_code, equipment_type, `desc` FROM TM_master_equipment LIMIT 3");
while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    echo "  - Code: {$row['equipment_code']}, Type: {$row['equipment_type']}, Desc: {$row['desc']}\n";
}
?>