<?php
// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'msu';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check checksheet table structure
    echo "=== TM_checksheet_templates structure ===\n";
    $stmt = $pdo->query('DESCRIBE TM_checksheet_templates');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['Field'] . ' - ' . $row['Type'] . ' - ' . $row['Key'] . "\n";
    }
    
    // Check some sample data
    echo "\n=== Sample checksheet data ===\n";
    $stmt = $pdo->query('SELECT * FROM TM_checksheet_templates LIMIT 3');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    }
    
    // Check what type_code values exist
    echo "\n=== Distinct type_code in checksheet ===\n";
    $stmt = $pdo->query('SELECT DISTINCT type_code FROM TM_checksheet_templates LIMIT 10');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['type_code'] . "\n";
    }
    
    // Check if these codes exist in TM_master_equipment
    echo "\n=== Checking if type_code exists in TM_master_equipment ===\n";
    $stmt = $pdo->query('SELECT equipment_code, name FROM TM_master_equipment WHERE equipment_code IN (SELECT DISTINCT type_code FROM TM_checksheet_templates) LIMIT 5');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['equipment_code'] . ' - ' . $row['name'] . "\n";
    }
    
    // Check if these codes exist in TM_equipments (equipment types)
    echo "\n=== Checking if type_code exists in TM_equipments ===\n";
    $stmt = $pdo->query('SELECT type_code, type_name FROM TM_equipments WHERE type_code IN (SELECT DISTINCT type_code FROM TM_checksheet_templates) LIMIT 5');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['type_code'] . ' - ' . $row['type_name'] . "\n";
    }
    
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
