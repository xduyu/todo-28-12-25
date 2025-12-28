<?php
$host = 'localhost';
$dbname = 'task_list';
$username = 'root';
$password = 'mysql';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Set the PDO error mode to exception for better error handling
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // echo "Connected successfully"; 

} catch(PDOException $e) {
    // Handle connection error
    echo "Connection failed: " . $e->getMessage();
}

// To close the connection, set the connection object to null
// $conn = null;
?>