<?php
require_once 'includes/db_config.php';

$sql = file_get_contents('migration_payments_table.sql');

if ($conn->multi_query($sql)) {
    echo "Payments table migration completed successfully!\n";
    echo "You can now proceed with payment integration.\n";
} else {
    echo "Migration failed: " . $conn->error . "\n";
}
?>