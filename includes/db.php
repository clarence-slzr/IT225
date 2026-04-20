<?php
$host = 'localhost';
$dbname = 'lizas_bakeshop';
$username = 'root';
$password = '';

try {
    // Gumawa ng bagong PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // I-set ang error mode sa exception para sa mas maayos na error handling
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Kung may error sa connection, itigil ang script at ipakita ang error message
    die("Connection failed: " . $e->getMessage());
}
?>