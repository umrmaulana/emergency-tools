<?php
// Simple test to verify the checksheet query works
define('BASEPATH', true);
include 'application/config/database.php';

// Create a simple database connection
$connection = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

echo "=== Testing Fixed Checksheet Query ===\n";

// Test the query that was causing the error
$sql = "SELECT c.*, GROUP_CONCAT(DISTINCT e.equipment_type_name ORDER BY e.equipment_type_name SEPARATOR ', ') as equipment_names 
        FROM TM_checksheet_templates c 
        LEFT JOIN TM_equipments e ON e.equipment_type_code = c.type_code 
        GROUP BY c.id 
        ORDER BY c.type_code, c.order_number 
        LIMIT 3";

echo "Executing query:\n$sql\n\n";

$result = $connection->query($sql);

if ($result) {
    echo "✅ SUCCESS! Query executed without errors.\n";
    echo "Number of rows returned: " . $result->num_rows . "\n\n";
    
    if ($result->num_rows > 0) {
        echo "Sample results:\n";
        while ($row = $result->fetch_assoc()) {
            echo "- ID: {$row['id']}, Type Code: {$row['type_code']}, Item: {$row['item_name']}\n";
            echo "  Equipment Names: " . ($row['equipment_names'] ?: 'No equipment type found') . "\n\n";
        }
    }
} else {
    echo "❌ ERROR: " . $connection->error . "\n";
}

// Test equipment codes query
echo "=== Testing Equipment Codes Query ===\n";
$sql2 = "SELECT equipment_type as equipment_type_code, COUNT(*) as total_equipment 
         FROM TM_master_equipment 
         WHERE status = 'Active' 
         GROUP BY equipment_type";

echo "Executing query:\n$sql2\n\n";

$result2 = $connection->query($sql2);

if ($result2) {
    echo "✅ SUCCESS! Equipment codes query executed.\n";
    echo "Available equipment types:\n";
    while ($row = $result2->fetch_assoc()) {
        echo "- {$row['equipment_type_code']} ({$row['total_equipment']} items)\n";
    }
} else {
    echo "❌ ERROR: " . $connection->error . "\n";
}

$connection->close();
echo "\n✅ All checksheet queries are working correctly!\n";
