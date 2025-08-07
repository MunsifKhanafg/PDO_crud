<?php

$host = "localhost";
$db_name = 'dbase';  // Ensure this database exists
$username = 'munsif';
$password = "";

try {
    // Attempt to connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle the error
    echo "Error: " . $e->getMessage();
}


    
    



    

?>