<?php
// Bypass CodeIgniter security
define('BASEPATH', true);
define('ENVIRONMENT', 'development');
$config = include 'application/config/database.php';
var_dump($config['default']);
echo "\n";
$conn = new mysqli($config['default']['hostname'], $config['default']['username'], $config['default']['password'], $config['default']['database']);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$result = $conn->query('DESCRIBE users');
if ($result) {
    echo "Users table structure:\n";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . ' - ' . $row['Type'] . ' - ' . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . ' - ' . $row['Default'] . "\n";
    }
} else {
    echo 'Error: ' . $conn->error;
}
$conn->close();
