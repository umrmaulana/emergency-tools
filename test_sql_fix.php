<?php
// Test the fixed SQL query
define('BASEPATH', __DIR__ . '/');

try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=msu', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Testing fixed SQL query...\n";
    
    // Test the fixed query
    $sql = "
        SELECT 
            YEAR(tr.inspection_date) as year,
            MONTH(tr.inspection_date) as month,
            COUNT(tr.id) as inspection_count
        FROM TR_inspections tr
        JOIN TM_master_equipment te ON te.equipment_code = tr.equipment_code
        WHERE te.equipment_type = 'APAR'
        AND tr.inspection_date >= '2024-08-04'
        GROUP BY YEAR(tr.inspection_date), MONTH(tr.inspection_date)
        ORDER BY year, month
    ";
    
    $result = $pdo->query($sql);
    $data = $result->fetchAll(PDO::FETCH_ASSOC);
    
    echo "✓ Query executed successfully!\n";
    echo "✓ Found " . count($data) . " inspection records\n";
    
    if (count($data) > 0) {
        echo "Sample data:\n";
        foreach (array_slice($data, 0, 3) as $row) {
            echo "  - Year: {$row['year']}, Month: {$row['month']}, Count: {$row['inspection_count']}\n";
        }
    } else {
        echo "No inspection data found (this is normal if no inspections exist yet)\n";
    }
    
    echo "\n✅ SQL GROUP BY issue fixed!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
