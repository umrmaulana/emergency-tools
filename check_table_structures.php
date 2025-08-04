<?php
// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'msu';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check TM_equipments structure
    echo "=== TM_equipments structure ===\n";
    $stmt = $pdo->query('DESCRIBE TM_equipments');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['Field'] . ' - ' . $row['Type'] . ' - ' . $row['Key'] . "\n";
    }
    
    // Check TM_master_equipment structure
    echo "\n=== TM_master_equipment structure ===\n";
    $stmt = $pdo->query('DESCRIBE TM_master_equipment');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['Field'] . ' - ' . $row['Type'] . ' - ' . $row['Key'] . "\n";
    }
    
    // Check sample data from both tables
    echo "\n=== Sample TM_equipments data ===\n";
    $stmt = $pdo->query('SELECT * FROM TM_equipments LIMIT 3');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    }
    
    echo "\n=== Sample TM_master_equipment data ===\n";
    $stmt = $pdo->query('SELECT * FROM TM_master_equipment LIMIT 3');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    }
    
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
